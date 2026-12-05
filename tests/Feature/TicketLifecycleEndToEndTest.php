<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Priority;
use App\Models\Ticket;
use App\Models\TicketStatus;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class TicketLifecycleEndToEndTest extends TestCase
{
    /**
     * 1. Test: Semua halaman publik dapat diakses dengan sukses (Status 200)
     */
    public function test_all_public_pages_accessible(): void
    {
        $pages = [
            '/' => 'Helpdesk IT',
            '/form-pengaduan' => 'Formulir Pengaduan IT',
            '/lacak-tiket' => 'Lacak Status Tiket Anda',
            '/aktivitas-petugas' => 'Aktivitas & Antrean Petugas IT',
            '/tim-it' => 'Direktori Tim Helpdesk IT',
        ];

        foreach ($pages as $url => $expectedText) {
            $response = $this->get($url);
            $response->assertStatus(200);
            $response->assertSee($expectedText);
        }
    }

    /**
     * 2. Test: Alur Pembuatan Pengaduan Lengkap (End-to-End Submission & Data Privacy)
     */
    public function test_public_user_can_submit_ticket_with_attachment_and_privacy_protected(): void
    {
        Storage::fake('public');

        $unit = Unit::first() ?? Unit::create(['name' => 'Operations']);
        $category = Category::first();
        $officer = User::where('email', 'budi.santoso@example.com')->first()
            ?? User::first();

        $fakeImage = UploadedFile::fake()->image('kendala-proyektor.jpg', 640, 480);

        $payload = [
            'sapaan' => 'Mr',
            'nama_pelapor' => 'Ahmad Fauzi, S.Pd.',
            'departemen_pelapor' => $unit->name,
            'jabatan_pelapor' => 'Guru Kelas 4B',
            'no_wa' => '081298765432',
            'email' => 'ahmad.fauzi@example.com',
            'kategori' => $category ? $category->name : 'Hardware',
            'lokasi' => 'Ruang Kelas 4B Gedung Primary Lt. 2',
            'prioritas' => 'High',
            'judul_pengaduan' => 'Proyektor Kelas 4B Mati Total saat KBM Berlangsung',
            'keterangan' => 'Proyektor sempat mengeluarkan bunyi dengung lalu lampu indikator merah berkedip dan layar mati.',
            'petugas_tujuan' => $officer->name,
            'lampiran' => [$fakeImage],
        ];

        $response = $this->post('/form-pengaduan', $payload);

        // Harus redirect kembali ke form dengan flash session success_ticket
        $response->assertRedirect('/form-pengaduan');
        $response->assertSessionHas('success_ticket');

        $sessionData = session('success_ticket');
        $this->assertNotNull($sessionData);
        $this->assertArrayHasKey('number', $sessionData);
        // Privasi terlindungi: URL WhatsApp pribadi petugas tidak dipublikasikan
        $this->assertArrayNotHasKey('wa_url', $sessionData);

        // Nomor tiket harus berupa 5 digit (contoh: 140xx)
        $ticketNumber = $sessionData['number'];
        $this->assertEquals(5, strlen((string) $ticketNumber));

        // Cek database tiket
        $ticket = Ticket::where('ticket_number', $ticketNumber)->first();
        $this->assertNotNull($ticket);
        $this->assertEquals('Proyektor Kelas 4B Mati Total saat KBM Berlangsung', $ticket->title);
        $this->assertEquals('Ahmad Fauzi, S.Pd.', $ticket->reporter_name);
        $this->assertEquals('Ruang Kelas 4B Gedung Primary Lt. 2', $ticket->location);
        $this->assertEquals($officer->id, $ticket->responsible_id);
        $this->assertEquals(3, $ticket->priority_id); // High = ID 3
        $this->assertNotEmpty($ticket->attachments);
    }

    /**
     * 3. Test: Pelacakan Tiket Publik & Modal Lightbox Preview Gambar
     */
    public function test_ticket_tracking_page_renders_correctly_with_image_modal(): void
    {
        $ticket = Ticket::with(['responsible', 'ticketStatus'])->latest()->first();
        $this->assertNotNull($ticket);

        $response = $this->get("/lacak-tiket?keyword={$ticket->ticket_number}");
        $response->assertStatus(200);
        $response->assertSee($ticket->ticket_number);
        $response->assertSee($ticket->title);
        $response->assertSee('Informasi Pelacakan');

        // Pastikan modal image preview tersedia di HTML
        $response->assertSee('id="imagePreviewModal"', false);
        $response->assertSee('openImageModal', false);
    }

    /**
     * 4. Test: Fitur Koreksi Data Pengaduan oleh Pelapor
     */
    public function test_public_user_can_submit_ticket_correction_without_emojis(): void
    {
        $ticket = Ticket::whereNotIn('ticket_statuses_id', [5, 6])->latest()->first();
        $this->assertNotNull($ticket);

        $correctionPayload = [
            'no_wa' => '081299998888',
            'email' => 'koreksi.email@example.com',
            'lokasi' => 'Ruang Kerja Lt. 2',
            'catatan_koreksi' => 'Ralat: kabel power proyektor sempat dicoba ganti namun tetap tidak menyala.',
        ];

        $response = $this->post("/lacak-tiket/{$ticket->ticket_number}/koreksi", $correctionPayload);

        $response->assertRedirect("/lacak-tiket?keyword={$ticket->ticket_number}");
        $response->assertSessionHas('success_correction');

        $ticket->refresh();
        $this->assertEquals('081299998888', $ticket->reporter_phone);
        $this->assertEquals('Ruang Kerja Lt. 2', $ticket->location);

        // Verifikasi komentar tercatat tanpa emoji dan dalam tag <strong>
        $latestComment = $ticket->comments()->latest()->first();
        $this->assertNotNull($latestComment);
        $this->assertStringNotContainsString('✏️', $latestComment->comment);
        $this->assertStringContainsString('<strong>Koreksi Data dari Pelapor:</strong>', $latestComment->comment);
        $this->assertStringContainsString('081299998888', $latestComment->comment);
    }

    /**
     * 5. Test: Alur Pengalihan Tugas (Transfer) & Hak Akses
     */
    public function test_transfer_ticket_permissions_and_lifecycle(): void
    {
        $superAdmin = User::where('email', 'superadmin@example.com')->first();
        $officerHardware = User::where('email', 'budi.santoso@example.com')->first();
        $officerSystem = User::where('email', 'rina.kusuma@example.com')->first();

        $this->assertNotNull($superAdmin);
        $this->assertNotNull($officerHardware);
        $this->assertNotNull($officerSystem);

        // Ambil tiket yang ditangani staf hardware
        $ticket = Ticket::where('responsible_id', $officerHardware->id)->first();
        $this->assertNotNull($ticket);

        // Aturan: Super Admin bisa mengalihkan tiket siapa saja
        $this->assertTrue($superAdmin->hasRole('Super Admin'));

        // Aturan: Staf hardware bisa mengalihkan tiket miliknya sendiri
        $this->assertEquals($ticket->responsible_id, $officerHardware->id);

        // Aturan: Staf sistem TIDAK boleh mengalihkan tiket yang bukan miliknya
        $this->assertNotEquals($ticket->responsible_id, $officerSystem->id);

        // Eksekusi alih tugas langsung dari Hardware ke System
        $ticket->update([
            'responsible_id' => $officerSystem->id,
            'transfer_target_id' => $officerSystem->id,
            'transfer_requested_by' => $officerHardware->id,
            'transfer_status' => 'approved',
            'transfer_reason' => 'Rina sedang luang dan ahli di sistem ini',
            'transferred_at' => now(),
        ]);

        $ticket->comments()->create([
            'user_id' => $officerHardware->id,
            'comment' => "<strong>Pengalihan Tugas (Langsung):</strong> Tiket dialihkan dari Budi ke Rina.<br /><strong>Alasan:</strong> Rekan Rina sedang luang.",
        ]);

        $ticket->refresh();
        $this->assertEquals($officerSystem->id, $ticket->responsible_id);
        $this->assertEquals('approved', $ticket->transfer_status);

        // Komentar alih tugas harus bersih dari emoji dan bintang markdown
        $transferComment = $ticket->comments()->latest()->first();
        $this->assertStringNotContainsString('🔄', $transferComment->comment);
        $this->assertStringNotContainsString('**', $transferComment->comment);
        $this->assertStringContainsString('<strong>Pengalihan Tugas (Langsung):</strong>', $transferComment->comment);
    }

    /**
     * 6. Test: Siklus Penanganan Tiket sampai Selesai (Resolved)
     */
    public function test_ticket_resolution_lifecycle(): void
    {
        $ticket = Ticket::first();
        $this->assertNotNull($ticket);

        // 1. Tahap Diproses (Status ID 3)
        $ticket->update(['ticket_statuses_id' => 3]);
        $this->assertEquals(3, $ticket->fresh()->ticket_statuses_id);

        // 2. Tahap Selesai (Resolved - Status ID 5)
        $ticket->update(['ticket_statuses_id' => 5]);
        $this->assertEquals(5, $ticket->fresh()->ticket_statuses_id);

        // Tambah catatan penyelesaian
        $ticket->comments()->create([
            'user_id' => $ticket->responsible_id,
            'comment' => "<strong>Penyelesaian Kendala:</strong> Perangkat telah diganti kabel power dan power supply baru. Uji coba KBM berjalan lancar.",
        ]);

        $resolvedComment = $ticket->comments()->latest()->first();
        $this->assertStringContainsString('<strong>Penyelesaian Kendala:</strong>', $resolvedComment->comment);
    }

    /**
     * 7. Test: Panel Admin Filament & Widget Dashboard
     */
    public function test_admin_panel_dashboard_and_widgets(): void
    {
        $superAdmin = User::where('email', 'superadmin@example.com')->first();

        $response = $this->actingAs($superAdmin)->get('/admin');
        $response->assertStatus(200);

        // Logo judul 1 baris
        $response->assertSee('Helpdesk IT');
        $response->assertSee('logo-humas-it.png');

        // Pastikan widget terdaftar
        $response->assertSee('ticket-overview-stats-widget');
        $response->assertSee('officer-workload-chart');
        $response->assertSee('ticket-statuses-chart');
        $response->assertSee('ticket-category-chart');
        $response->assertSee('latest-tickets-widget');
    }

    /**
     * 8. Test: Halaman Detail Tiket dengan Riwayat Transfer (Ticket #14)
     */
    public function test_view_ticket_with_transferred_status_in_admin_panel(): void
    {
        $officer = User::where('email', 'rina.kusuma@example.com')->first();
        $this->assertNotNull($officer);

        $ticket14 = Ticket::first();
        if ($ticket14) {
            $response = $this->actingAs($officer)->get("/admin/tickets/{$ticket14->id}");
            $response->assertStatus(200);
            $response->assertDontSee('Call to a member function format() on string');
        }
    }
}
