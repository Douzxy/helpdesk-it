<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Priority;
use App\Models\Ticket;
use App\Models\TicketStatus;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PublicTicketController extends Controller
{
    /**
     * Official / Dummy IT Staff Emails in priority order
     */
    protected array $staffEmails = [
        'edo.priyatna@example.com',
        'budi.santoso@example.com',
        'dimas.pratama@example.com',
        'rina.kusuma@example.com',
        'fajar.nugroho@example.com',
    ];

    /**
     * Helper to get sorted IT officers collection
     */
    protected function getOfficers()
    {
        $officers = User::whereIn('email', $this->staffEmails)
            ->with(['tickets' => function ($q) {
                $q->latest()->limit(5);
            }])
            ->get()
            ->sortBy(function ($model) {
                return array_search($model->email, $this->staffEmails);
            })
            ->values();

        if ($officers->isEmpty()) {
            $officers = User::whereNotNull('identity')
                ->where('email', '!=', 'superadmin@example.com')
                ->get();
        }

        return $officers;
    }

    /**
     * 1. Public Homepage (Ringkasan Layanan, Metrik & Akses Cepat)
     */
    public function index()
    {
        // Live Statistics
        $waitingCount = Ticket::where('ticket_statuses_id', 1)->count();
        $inProgressCount = Ticket::whereIn('ticket_statuses_id', [2, 3, 4])->count();
        $resolvedCount = Ticket::whereIn('ticket_statuses_id', [5, 6])->count();
        $totalCount = Ticket::count();

        // Recent resolved tickets for social proof / transparency
        $recentTickets = Ticket::with(['ticketStatus', 'category', 'unit'])
            ->whereIn('ticket_statuses_id', [3, 5])
            ->latest('updated_at')
            ->limit(4)
            ->get();

        return view('public.index', compact(
            'waitingCount',
            'inProgressCount',
            'resolvedCount',
            'totalCount',
            'recentTickets'
        ));
    }

    /**
     * 2. Dedicated Page: Lacak Status Tiket
     */
    public function track(Request $request)
    {
        $keyword = trim((string) ($request->input('keyword') ?? $request->query('keyword')));
        $trackedTicket = null;
        $searchError = null;

        if ($keyword !== '') {
            $trackedTicket = Ticket::with(['ticketStatus', 'priority', 'unit', 'category', 'responsible', 'comments.user'])
                ->where('ticket_number', $keyword)
                ->orWhere('id', $keyword)
                ->first();

            if (! $trackedTicket) {
                $searchError = "Tiket dengan nomor \"{$keyword}\" tidak ditemukan. Pastikan 5 digit nomor tiket yang Anda masukkan sudah benar.";
            }
        }

        return view('public.track', compact('keyword', 'trackedTicket', 'searchError'));
    }

    /**
     * 2b. Koreksi / Pembaruan Data Pengaduan oleh Pelapor
     */
    public function updateTicket(Request $request, string $ticketNumber)
    {
        $ticket = Ticket::where('ticket_number', $ticketNumber)->firstOrFail();

        // Check if ticket is not already completed
        if (in_array($ticket->ticket_statuses_id, [5, 6])) {
            return redirect()->route('public.track', ['keyword' => $ticketNumber])
                ->with('error_correction', 'Tiket ini telah selesai ditangani, sehingga data pengaduan tidak dapat diubah lagi.');
        }

        $validated = $request->validate([
            'no_wa' => 'required|string|max:50',
            'email' => 'nullable|email|max:255',
            'lokasi' => 'required|string|max:255',
            'catatan_koreksi' => 'required|string|max:1000',
        ], [
            'no_wa.required' => 'Nomor WhatsApp wajib diisi.',
            'lokasi.required' => 'Lokasi ruangan / titik kendala wajib diisi.',
            'catatan_koreksi.required' => 'Rincian perbaikan atau catatan tambahan wajib diisi.',
        ]);

        $ticket->update([
            'reporter_phone' => $validated['no_wa'],
            'reporter_email' => $validated['email'],
            'location' => $validated['lokasi'],
        ]);

        // Record a comment for the IT officer without emojis
        $ticket->comments()->create([
            'user_id' => null,
            'comment' => "<strong>Koreksi Data dari Pelapor:</strong><br />"
                . "• WhatsApp: " . e($validated['no_wa']) . "<br />"
                . "• Lokasi: " . e($validated['lokasi']) . "<br />"
                . "• Catatan Koreksi: " . e($validated['catatan_koreksi']),
        ]);

        if ($ticket->responsible) {
            \Filament\Notifications\Notification::make()
                ->title('Koreksi Data Pengaduan')
                ->body("Pelapor tiket #{$ticket->ticket_number} telah memperbarui rincian informasi pengaduan.")
                ->info()
                ->sendToDatabase($ticket->responsible);
        }

        return redirect()->route('public.track', ['keyword' => $ticketNumber])
            ->with('success_correction', 'Data pengaduan berhasil diperbarui! Catatan koreksi Anda telah otomatis diteruskan ke petugas IT penangan.');
    }

    /**
     * 3. Dedicated Page: Aktivitas & Antrean Petugas IT
     */
    public function activity(Request $request)
    {
        $officers = $this->getOfficers();
        $activeFilter = $request->query('officer', 'all');

        $officersData = $officers->map(function ($officer) {
            $activeTasks = Ticket::with(['ticketStatus', 'priority', 'unit', 'category'])
                ->where('responsible_id', $officer->id)
                ->whereIn('ticket_statuses_id', [1, 2, 3, 4])
                ->latest()
                ->get();

            $activeCount = $activeTasks->count();

            $completedCount = Ticket::where('responsible_id', $officer->id)
                ->whereIn('ticket_statuses_id', [5, 6])
                ->count();

            $shortName = explode(' ', $officer->name)[0];
            $slug = Str::slug($shortName);

            return [
                'user' => $officer,
                'short_name' => $shortName,
                'slug' => $slug,
                'active_tasks' => $activeTasks,
                'active_count' => $activeCount,
                'completed_count' => $completedCount,
            ];
        });

        $totalActive = Ticket::whereIn('ticket_statuses_id', [1, 2, 3, 4])->count();
        $totalResolved = Ticket::whereIn('ticket_statuses_id', [5, 6])->count();

        return view('public.activity', compact('officersData', 'activeFilter', 'totalActive', 'totalResolved'));
    }

    /**
     * 4. Dedicated Page: Direktori Tim IT
     */
    public function team()
    {
        $officers = $this->getOfficers();

        return view('public.team', compact('officers'));
    }

    /**
     * 5. Dedicated Page: Formulir Pengaduan Publik
     */
    public function create()
    {
        // Generate random 5-digit ticket number
        do {
            $ticketNumber = (string) mt_rand(10000, 99999);
        } while (Ticket::where('ticket_number', $ticketNumber)->exists());

        $units = Unit::orderBy('id')->get();
        $categories = Category::orderBy('id')->get();
        $officers = $this->getOfficers();

        return view('public.form', compact('ticketNumber', 'units', 'categories', 'officers'));
    }

    /**
     * Store a new public ticket without login.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'sapaan' => 'required|in:Mr,Ms',
            'nama_pelapor' => 'required|string|max:255',
            'departemen_pelapor' => 'required|string|max:255',
            'jabatan_pelapor' => 'required|string|max:255',
            'no_wa' => 'required|string|max:50',
            'email' => 'nullable|email|max:255',
            'kategori' => 'required|string|max:255',
            'lokasi' => 'required|string|max:255',
            'prioritas' => 'required|in:Low,Medium,High',
            'judul_pengaduan' => 'required|string|max:255',
            'keterangan' => 'required|string',
            'petugas_tujuan' => 'required|string|max:255',
            'lampiran.*' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
        ], [
            'nama_pelapor.required' => 'Nama lengkap pelapor wajib diisi.',
            'departemen_pelapor.required' => 'Divisi atau unit kerja wajib dipilih.',
            'jabatan_pelapor.required' => 'Jabatan pelapor wajib diisi.',
            'no_wa.required' => 'Nomor WhatsApp wajib diisi untuk konfirmasi pengerjaan.',
            'kategori.required' => 'Kategori permasalahan wajib dipilih.',
            'lokasi.required' => 'Lokasi ruangan / titik kendala wajib diisi.',
            'judul_pengaduan.required' => 'Judul pengaduan wajib diisi.',
            'keterangan.required' => 'Keterangan lengkap masalah wajib diisi.',
            'petugas_tujuan.required' => 'Silakan pilih salah satu petugas IT penangan.',
            'lampiran.*.max' => 'Ukuran file lampiran maksimal 5MB per file.',
            'lampiran.*.mimes' => 'Format file yang didukung hanya JPG, PNG, atau PDF.',
        ]);

        // Map Unit ID
        $unitName = $validated['departemen_pelapor'];
        $unit = Unit::where('name', $unitName)
            ->orWhere('name', 'like', "%{$unitName}%")
            ->first();

        if (! $unit) {
            $unit = Unit::create(['name' => $unitName, 'code' => null]);
        }

        // Map Category ID
        $catName = $validated['kategori'];
        $category = Category::where('name', $catName)
            ->orWhere('name', 'like', "%{$catName}%")
            ->first();

        if (! $category) {
            $category = Category::create(['name' => $catName]);
        }

        // Map Priority ID
        $prioName = strtolower($validated['prioritas']);
        $priorityId = 2; // Medium default
        if (str_contains($prioName, 'high') || str_contains($prioName, 'tinggi')) {
            $priorityId = 3;
        } elseif (str_contains($prioName, 'low') || str_contains($prioName, 'rendah')) {
            $priorityId = 1;
        }

        // Map Responsible IT Officer
        $officerTarget = $validated['petugas_tujuan'];
        $officer = User::where('name', $officerTarget)
            ->orWhere('name', 'like', "%{$officerTarget}%")
            ->orWhere('email', $officerTarget)
            ->first();

        // Fallback officer based on category if target not found
        if (! $officer) {
            $catLower = strtolower($catName);
            if (str_contains($catLower, 'kebijakan') || str_contains($catLower, 'pengadaan') || str_contains($catLower, 'supervisi')) {
                $officer = User::where('email', 'edo.priyatna@example.com')->first();
            } elseif (str_contains($catLower, 'cctv') || str_contains($catLower, 'website') || str_contains($catLower, 'sistem') || str_contains($catLower, 'akun') || str_contains($catLower, 'database')) {
                $officer = User::where('email', 'rina.kusuma@example.com')->first();
            } elseif (str_contains($catLower, 'desain') || str_contains($catLower, 'konten') || str_contains($catLower, 'publikasi')) {
                $officer = User::where('email', 'dimas.pratama@example.com')->first();
            } elseif (str_contains($catLower, 'audio') || str_contains($catLower, 'sound') || str_contains($catLower, 'tv') || str_contains($catLower, 'display')) {
                $officer = User::where('email', 'fajar.nugroho@example.com')->first();
            } else {
                $officer = User::where('email', 'budi.santoso@example.com')->first();
            }
            $officer = $officer ?? User::first();
        }

        // Handle up to 5 file attachments
        $attachments = [];
        if ($request->hasFile('lampiran')) {
            $files = array_slice($request->file('lampiran'), 0, 5);
            foreach ($files as $file) {
                if ($file && $file->isValid()) {
                    $originalName = $file->getClientOriginalName();
                    $ext = $file->getClientOriginalExtension();
                    $filename = time() . '_' . uniqid() . '.' . $ext;
                    $path = $file->storeAs('attachments', $filename, 'public');

                    $attachments[] = [
                        'name' => $originalName,
                        'path' => $path,
                        'url' => Storage::url($path),
                        'size' => $file->getSize(),
                    ];
                }
            }
        }

        // Use submitted 5-digit ticket number if valid & available, or generate a fresh unique one
        $submittedNumber = $request->input('ticket_number');
        if ($submittedNumber && preg_match('/^\d{5}$/', $submittedNumber) && ! Ticket::where('ticket_number', $submittedNumber)->exists()) {
            $ticketNumber = $submittedNumber;
        } else {
            do {
                $ticketNumber = (string) mt_rand(10000, 99999);
            } while (Ticket::where('ticket_number', $ticketNumber)->exists());
        }

        // Create Ticket
        $ticket = Ticket::create([
            'ticket_number' => $ticketNumber,
            'reporter_salutation' => $validated['sapaan'],
            'reporter_name' => $validated['nama_pelapor'],
            'reporter_position' => $validated['jabatan_pelapor'],
            'reporter_phone' => $validated['no_wa'],
            'reporter_email' => $validated['email'] ?? null,
            'unit_id' => $unit->id,
            'category_id' => $category->id,
            'location' => $validated['lokasi'],
            'priority_id' => $priorityId,
            'title' => $validated['judul_pengaduan'],
            'description' => $validated['keterangan'],
            'attachments' => $attachments,
            'ticket_statuses_id' => 1, // Status: Baru
            'status_updated_at' => now(),
            'responsible_id' => $officer?->id,
            'owner_id' => null, // Guest public reporter
        ]);

        return redirect()->route('public.form')->with('success_ticket', [
            'number' => $ticket->ticket_number,
            'title' => $ticket->title,
            'officer_name' => $officer?->name ?? 'Tim IT',
        ]);
    }
}
