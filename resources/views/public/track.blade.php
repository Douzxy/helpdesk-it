@extends('public.layout')

@section('title', 'Lacak Status Tiket - Helpdesk IT')

@section('content')
<main class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12 space-y-8">

    <!-- Breadcrumb & Header -->
    <div class="space-y-2 text-center max-w-xl mx-auto">
        <nav class="flex items-center justify-center gap-2 text-xs text-slate-400">
            <a href="{{ route('public.home') }}" class="hover:text-brand-600 transition">Beranda</a>
            <span>/</span>
            <span class="text-slate-800 font-semibold">Lacak Tiket</span>
        </nav>
        <h1 class="text-2xl sm:text-3xl font-viga text-slate-900 tracking-tight">
            Lacak Status Tiket Anda
        </h1>
        <p class="text-xs sm:text-sm text-slate-500">
            Masukkan 5 digit nomor tiket pengaduan yang Anda dapatkan saat mengirim laporan.
        </p>
    </div>

    <!-- Search Box Form (Filament Minimalist Style in Brand Teal) -->
    <div class="bg-white rounded-xl ring-1 ring-slate-950/5 shadow-xs p-5 max-w-2xl mx-auto">
        <form method="GET" action="{{ route('public.track') }}" class="flex flex-col sm:flex-row gap-2.5">
            <div class="relative flex-1">
                <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none text-slate-400">
                    <i class="fas fa-search text-xs"></i>
                </span>
                <input
                    type="text"
                    required
                    name="keyword"
                    id="keyword"
                    placeholder="Masukkan nomor tiket (contoh: 14045)"
                    value="{{ $keyword }}"
                    class="w-full pl-9 pr-3.5 py-2.5 rounded-lg border border-slate-300 bg-white text-sm text-slate-900 placeholder:text-slate-400 focus:border-brand-600 focus:ring-1 focus:ring-brand-600 outline-none transition shadow-xs font-mono">
            </div>
            <button
                type="submit"
                style="background-color: #0d9488 !important; color: #ffffff !important;"
                class="btn-brand-primary px-6 py-2.5 rounded-xl text-xs sm:text-sm font-viga transition shadow-sm flex items-center justify-center gap-1.5 flex-shrink-0">
                <i class="fas fa-search text-xs"></i>
                <span>Cari Tiket</span>
            </button>
        </form>

        <div class="mt-3 flex items-center justify-between text-xs text-slate-400">
            <span>Contoh nomor tiket uji coba: <strong class="font-mono text-slate-600">14045</strong>, <strong class="font-mono text-slate-600">14046</strong></span>
            <a href="{{ route('public.form') }}" class="text-brand-600 font-bold hover:underline">
                Buat Laporan Baru &rarr;
            </a>
        </div>
    </div>

    <!-- Flash Message for Correction -->
    @if(session('success_correction'))
    <div class="bg-emerald-50 rounded-xl ring-1 ring-emerald-500/20 p-4 max-w-2xl mx-auto flex items-start gap-3 text-xs text-emerald-800 shadow-xs">
        <i class="fas fa-check-circle text-emerald-600 text-base mt-0.5 flex-shrink-0"></i>
        <div class="space-y-0.5">
            <strong class="font-bold text-emerald-900">Pembaruan Berhasil Dikirim:</strong>
            <p>{{ session('success_correction') }}</p>
        </div>
    </div>
    @endif

    @if(session('error_correction'))
    <div class="bg-rose-50 rounded-xl ring-1 ring-rose-500/20 p-4 max-w-2xl mx-auto flex items-start gap-3 text-xs text-rose-800 shadow-xs">
        <i class="fas fa-exclamation-circle text-rose-600 text-base mt-0.5 flex-shrink-0"></i>
        <div class="space-y-0.5">
            <strong class="font-bold text-rose-900">Peringatan:</strong>
            <p>{{ session('error_correction') }}</p>
        </div>
    </div>
    @endif

    <!-- Result 1: Error Not Found -->
    @if($searchError)
    <div class="bg-white rounded-xl ring-1 ring-slate-950/5 shadow-xs p-6 max-w-2xl mx-auto text-center space-y-3">
        <div class="w-12 h-12 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center mx-auto text-xl ring-1 ring-inset ring-rose-500/20">
            <i class="fas fa-exclamation-triangle"></i>
        </div>
        <div class="space-y-1">
            <h3 class="font-bold text-slate-900 text-sm sm:text-base">Nomor Tiket Tidak Ditemukan</h3>
            <p class="text-xs text-slate-500 max-w-md mx-auto">
                {{ $searchError }}
            </p>
        </div>
    </div>
    @endif

    <!-- Result 2: Ticket Found Infolist (Filament Style Card) -->
    @if($trackedTicket)
    <div class="bg-white rounded-xl ring-1 ring-slate-950/5 shadow-xs max-w-2xl mx-auto overflow-hidden divide-y divide-slate-100">

        <!-- Header Card: Number & Status -->
        <div class="p-5 sm:p-6 bg-slate-50/50 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block">Nomor Pengaduan</span>
                <div class="flex items-center gap-2 mt-0.5">
                    <span class="text-2xl font-mono font-bold text-slate-900">#{{ $trackedTicket->ticket_number ?? $trackedTicket->id }}</span>
                    <span class="text-xs px-2 py-0.5 rounded bg-brand-50 text-brand-700 font-semibold border border-brand-200">
                        {{ $trackedTicket->unit->name ?? 'Staf' }}
                    </span>
                </div>
            </div>

            <div class="flex flex-col sm:items-end">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold"
                      style="background-color: {{ $trackedTicket->ticketStatus->color ? $trackedTicket->ticketStatus->color . '20' : '#e0e7ff' }}; color: {{ $trackedTicket->ticketStatus->color ?? '#3730a3' }};">
                    <span class="w-1.5 h-1.5 rounded-full" style="background-color: {{ $trackedTicket->ticketStatus->color ?? '#3730a3' }};"></span>
                    {{ $trackedTicket->ticketStatus->name ?? 'Dalam Proses' }}
                </span>
                <span class="text-[11px] text-slate-400 mt-1">
                    Dilaporkan: {{ $trackedTicket->created_at ? $trackedTicket->created_at->format('d M Y, H:i') : '-' }} WIB
                </span>
            </div>
        </div>

        <!-- Issue Description -->
        <div class="p-5 sm:p-6 space-y-3">
            <div>
                <span class="text-[10px] font-bold uppercase text-slate-400 block">Judul Pengaduan</span>
                <h2 class="text-base font-bold text-slate-900 mt-0.5">{{ $trackedTicket->title }}</h2>
            </div>

            <div>
                <span class="text-[10px] font-bold uppercase text-slate-400 block">Keterangan Kendala</span>
                <p class="text-xs text-slate-600 bg-slate-50 p-3.5 rounded-lg border border-slate-200/60 leading-relaxed mt-1">
                    {{ $trackedTicket->description }}
                </p>
            </div>

            <!-- Infolist Grid: Pelapor & Lokasi -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-2">
                <div class="p-3 bg-slate-50 rounded-lg border border-slate-200/60 text-xs">
                    <span class="text-[10px] font-bold uppercase text-slate-400 block">Data Pelapor</span>
                    <strong class="text-slate-800 block mt-0.5">
                        {{ $trackedTicket->reporter_salutation ? $trackedTicket->reporter_salutation . '. ' : '' }}{{ $trackedTicket->reporter_name ?? 'Tamu' }}
                    </strong>
                    <span class="text-[11px] text-slate-500 block">
                        {{ $trackedTicket->reporter_position ?? '-' }}
                    </span>
                </div>

                <div class="p-3 bg-slate-50 rounded-lg border border-slate-200/60 text-xs">
                    <span class="text-[10px] font-bold uppercase text-slate-400 block">Lokasi & Kategori</span>
                    <strong class="text-slate-800 block mt-0.5">
                        {{ $trackedTicket->location ?? '-' }}
                    </strong>
                    <span class="text-[11px] text-slate-500 block truncate">
                        {{ $trackedTicket->category->name ?? 'Teknis' }}
                    </span>
                </div>
            </div>

            <!-- Attachments Gallery (Visual Image Previews) -->
            @if(!empty($trackedTicket->attachments))
            <div class="pt-2">
                <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block mb-2">Lampiran File & Foto Kendala</span>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    @foreach($trackedTicket->attachments as $att)
                    @php
                        $attUrl = asset('storage/' . ($att['path'] ?? ''));
                        $attName = $att['name'] ?? 'Lampiran';
                        $ext = strtolower(pathinfo($attName, PATHINFO_EXTENSION));
                        $isImg = in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif']);
                    @endphp
                    @if($isImg)
                    <div class="rounded-xl border border-slate-200 bg-white overflow-hidden shadow-xs hover:shadow-md transition">
                        <button type="button" onclick="openImageModal('{{ $attUrl }}', '{{ addslashes($attName) }}')" class="block w-full aspect-video bg-slate-100 overflow-hidden group cursor-pointer text-left focus:outline-none">
                            <img src="{{ $attUrl }}" alt="{{ $attName }}" class="w-full h-full object-cover transition duration-300 group-hover:scale-105">
                        </button>
                        <div class="p-2.5 flex items-center justify-between text-xs border-t border-slate-100">
                            <span class="font-semibold text-slate-800 truncate max-w-[140px]" title="{{ $attName }}">{{ $attName }}</span>
                            <div class="flex items-center gap-1.5">
                                <button type="button" onclick="openImageModal('{{ $attUrl }}', '{{ addslashes($attName) }}')" class="px-2.5 py-1 rounded-md text-[11px] font-semibold bg-brand-50 text-brand-700 hover:bg-brand-100 transition cursor-pointer">
                                    <i class="fas fa-eye mr-1"></i>Lihat
                                </button>
                                <a href="{{ $attUrl }}" download class="px-2.5 py-1 rounded-md text-[11px] font-semibold bg-slate-100 text-slate-700 hover:bg-slate-200 transition">
                                    <i class="fas fa-download mr-1"></i>Unduh
                                </a>
                            </div>
                        </div>
                    </div>
                    @else
                    <div class="rounded-xl border border-slate-200 bg-slate-50 p-3 flex items-center justify-between shadow-xs">
                        <div class="flex items-center gap-2.5 min-w-0">
                            <span class="w-8 h-8 rounded-lg bg-rose-100 text-rose-600 font-bold text-xs flex items-center justify-center flex-shrink-0">PDF</span>
                            <span class="text-xs font-semibold text-slate-800 truncate" title="{{ $attName }}">{{ $attName }}</span>
                        </div>
                        <a href="{{ $attUrl }}" download class="px-2.5 py-1 rounded text-xs font-bold text-brand-600 hover:bg-brand-50 transition">Unduh</a>
                    </div>
                    @endif
                    @endforeach
                </div>
            </div>
            @endif

            <!-- Riwayat Catatan & Komentar (Jika ada) -->
            @if($trackedTicket->comments && $trackedTicket->comments->isNotEmpty())
            <div class="pt-3 border-t border-slate-100 space-y-2">
                <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block">Riwayat Catatan & Update Penanganan</span>
                <div class="space-y-2">
                    @foreach($trackedTicket->comments as $comment)
                    <div class="p-3 rounded-lg bg-slate-50 border border-slate-200/60 text-xs space-y-1">
                        <div class="flex items-center justify-between text-[11px] text-slate-400">
                            <span class="font-bold text-slate-700">{{ $comment->user?->name ?? 'Catatan Pelapor' }}</span>
                            <span>{{ $comment->created_at ? $comment->created_at->format('d M Y, H:i') : '' }} WIB</span>
                        </div>
                        <div class="text-slate-600 leading-relaxed font-sans text-xs">{!! $comment->formatted_comment !!}</div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            <!-- Action: Tombol Koreksi Data Pengaduan -->
            @if(!in_array($trackedTicket->ticket_statuses_id, [5, 6]))
            <div class="pt-2 flex items-center justify-between border-t border-slate-100">
                <div class="text-[11px] text-slate-400">
                    Ada kesalahan data kontak, ruangan, atau kronologi kendala?
                </div>
                <button
                    type="button"
                    onclick="document.getElementById('editTicketModal').classList.remove('hidden')"
                    class="px-3.5 py-1.5 rounded-lg bg-brand-50 hover:bg-brand-100 text-brand-700 text-xs font-bold border border-brand-200/80 transition flex items-center gap-1.5 shadow-2xs">
                    <i class="fas fa-edit text-[10px]"></i>
                    <span>Koreksi / Perbarui Informasi</span>
                </button>
            </div>
            @endif
        </div>

        <!-- Assigned IT Officer -->
        @if($trackedTicket->responsible)
        <div class="p-5 sm:p-6 bg-slate-50/50 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-lg bg-brand-600 text-white font-bold text-xs flex items-center justify-center flex-shrink-0 shadow-xs">
                    {{ $trackedTicket->responsible->custom_fields['initials'] ?? 'IT' }}
                </div>
                <div>
                    <span class="text-[10px] font-bold uppercase text-slate-400 block">Petugas IT Penangan</span>
                    <strong class="text-sm text-slate-900 block leading-tight">{{ $trackedTicket->responsible->name }}</strong>
                    <span class="text-[11px] text-slate-500 font-medium">{{ $trackedTicket->responsible->identity ?? 'Staff IT' }}</span>
                </div>
            </div>
            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold bg-brand-50 text-brand-700 border border-brand-200">
                <i class="fas fa-user-check text-[10px]"></i>
                <span>Ditugaskan ke Tiket Ini</span>
            </span>
        </div>
        @endif

    </div>

    <!-- Modal Koreksi Data Pengaduan (Filament Style Dialog) -->
    <div id="editTicketModal" class="hidden fixed inset-0 bg-slate-950/50 backdrop-blur-xs flex items-center justify-center z-50 p-4 transition">
        <div class="bg-white rounded-2xl ring-1 ring-slate-950/10 shadow-xl max-w-lg w-full mx-auto p-6 space-y-5">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-lg bg-brand-50 text-brand-600 flex items-center justify-center text-sm font-bold">
                        <i class="fas fa-edit"></i>
                    </div>
                    <div>
                        <h3 class="font-bold text-slate-900 text-sm sm:text-base">Koreksi Data Pengaduan</h3>
                        <span class="text-xs text-slate-400 font-mono">Tiket #{{ $trackedTicket->ticket_number }}</span>
                    </div>
                </div>
                <button
                    type="button"
                    onclick="document.getElementById('editTicketModal').classList.add('hidden')"
                    class="text-slate-400 hover:text-slate-600 text-sm p-1">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <form action="{{ route('public.track.update', $trackedTicket->ticket_number) }}" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label for="no_wa" class="block text-xs font-semibold text-slate-700 mb-1">
                        Nomor WhatsApp Pelapor <span class="text-rose-500">*</span>
                    </label>
                    <input
                        type="text"
                        name="no_wa"
                        id="no_wa"
                        required
                        value="{{ old('no_wa', $trackedTicket->reporter_phone) }}"
                        class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm text-slate-900 focus:border-brand-600 focus:ring-1 focus:ring-brand-600 outline-none transition bg-white shadow-xs">
                </div>

                <div>
                    <label for="email" class="block text-xs font-semibold text-slate-700 mb-1">
                        Email Pelapor (Opsional)
                    </label>
                    <input
                        type="email"
                        name="email"
                        id="email"
                        value="{{ old('email', $trackedTicket->reporter_email) }}"
                        class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm text-slate-900 focus:border-brand-600 focus:ring-1 focus:ring-brand-600 outline-none transition bg-white shadow-xs">
                </div>

                <div>
                    <label for="lokasi" class="block text-xs font-semibold text-slate-700 mb-1">
                        Lokasi Ruangan / Kendala <span class="text-rose-500">*</span>
                    </label>
                    <input
                        type="text"
                        name="lokasi"
                        id="lokasi"
                        required
                        value="{{ old('lokasi', $trackedTicket->location) }}"
                        class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm text-slate-900 focus:border-brand-600 focus:ring-1 focus:ring-brand-600 outline-none transition bg-white shadow-xs">
                </div>

                <div>
                    <label for="catatan_koreksi" class="block text-xs font-semibold text-slate-700 mb-1">
                        Rincian Koreksi / Catatan Tambahan <span class="text-rose-500">*</span>
                    </label>
                    <textarea
                        name="catatan_koreksi"
                        id="catatan_koreksi"
                        rows="3"
                        required
                        placeholder="Contoh: Ralat nomor WhatsApp yang benar di atas, dan mohon pengecekan kabel LAN di meja pojok kanan..."
                        class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm text-slate-900 focus:border-brand-600 focus:ring-1 focus:ring-brand-600 outline-none transition bg-white shadow-xs resize-y">{{ old('catatan_koreksi') }}</textarea>
                </div>

                <div class="flex items-center justify-end gap-2.5 pt-2 border-t border-slate-100">
                    <button
                        type="button"
                        onclick="document.getElementById('editTicketModal').classList.add('hidden')"
                        class="px-4 py-2 rounded-lg border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 text-xs font-semibold transition">
                        Batal
                    </button>
                    <button
                        type="submit"
                        style="background-color: #0d9488 !important; color: #ffffff !important;"
                        class="btn-brand-primary px-5 py-2.5 rounded-xl text-xs sm:text-sm font-viga transition shadow-xs flex items-center gap-1.5">
                        <i class="fas fa-save text-xs"></i>
                        <span>Simpan & Teruskan ke Petugas</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
    @endif

    <!-- Help & FAQ Section -->
    <div class="max-w-2xl mx-auto space-y-4 pt-4 border-t border-slate-200 text-xs text-slate-500">
        <h4 class="font-bold text-slate-800 text-sm">Informasi Pelacakan</h4>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="p-3.5 rounded-lg bg-white border border-slate-200 space-y-1">
                <strong class="text-slate-900 font-semibold block">Di mana nomor tiket ditemukan?</strong>
                <p class="leading-relaxed">Nomor tiket 5 digit muncul di layar setelah Anda berhasil mengirim pengaduan melalui form.</p>
            </div>
            <div class="p-3.5 rounded-lg bg-white border border-slate-200 space-y-1">
                <strong class="text-slate-900 font-semibold block">Kapan laporan ditindaklanjuti?</strong>
                <p class="leading-relaxed">Petugas IT yang ditunjuk akan merespons sesuai tingkat prioritas kendala dan antrean tugas.</p>
            </div>
        </div>
    </div>

</main>

<!-- Modal Lightbox Preview Gambar (Tanpa Redirect Blank) -->
<div id="imagePreviewModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-image-title" role="dialog" aria-modal="true">
    <!-- Backdrop Blur -->
    <div class="fixed inset-0 bg-slate-950/80 backdrop-blur-sm transition-opacity" onclick="closeImageModal()"></div>

    <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-6">
        <div class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-3xl border border-slate-200 flex flex-col max-h-[90vh]">
            <!-- Modal Header -->
            <div class="bg-slate-900 px-4 py-3 sm:px-6 flex items-center justify-between text-white flex-shrink-0">
                <div class="flex items-center gap-2 min-w-0">
                    <i class="fas fa-image text-brand-400"></i>
                    <h3 class="text-sm font-semibold truncate" id="modalImageTitle">Preview Gambar</h3>
                </div>
                <div class="flex items-center gap-2">
                    <a id="modalDownloadLink" href="#" download class="px-2.5 py-1 rounded-lg text-xs font-medium bg-slate-800 text-slate-200 hover:bg-slate-700 hover:text-white transition inline-flex items-center gap-1.5">
                        <i class="fas fa-download"></i>
                        <span>Unduh</span>
                    </a>
                    <button type="button" onclick="closeImageModal()" class="w-8 h-8 rounded-lg bg-slate-800 hover:bg-rose-600 text-slate-300 hover:text-white flex items-center justify-center transition cursor-pointer" title="Tutup">
                        <i class="fas fa-times text-sm"></i>
                    </button>
                </div>
            </div>

            <!-- Modal Body (Image Container) -->
            <div class="p-3 sm:p-5 bg-slate-950/5 flex items-center justify-center overflow-auto flex-1">
                <img id="modalImagePreview" src="" alt="Preview Lampiran" class="max-w-full max-h-[72vh] object-contain rounded-lg shadow-md mx-auto">
            </div>

            <!-- Modal Footer -->
            <div class="bg-white px-4 py-3 sm:px-6 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500 flex-shrink-0">
                <span>Tekan tombol <kbd class="px-1.5 py-0.5 rounded bg-slate-100 border border-slate-200 text-[10px] font-mono">ESC</kbd> atau klik di luar untuk menutup</span>
                <button type="button" onclick="closeImageModal()" class="px-4 py-1.5 rounded-lg border border-slate-200 bg-white font-medium text-slate-700 hover:bg-slate-50 transition cursor-pointer">
                    Tutup
                </button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function openImageModal(url, title) {
        const modal = document.getElementById('imagePreviewModal');
        const img = document.getElementById('modalImagePreview');
        const titleEl = document.getElementById('modalImageTitle');
        const downloadLink = document.getElementById('modalDownloadLink');

        if (!modal || !img) return;

        img.src = url;
        if (titleEl) titleEl.textContent = title || 'Preview Lampiran';
        if (downloadLink) {
            downloadLink.href = url;
            downloadLink.setAttribute('download', title || 'lampiran.jpg');
        }

        modal.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }

    function closeImageModal() {
        const modal = document.getElementById('imagePreviewModal');
        if (!modal) return;

        modal.classList.add('hidden');
        document.body.style.overflow = '';
    }

    // Close on Escape Key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeImageModal();
        }
    });
</script>
@endpush
@endsection
