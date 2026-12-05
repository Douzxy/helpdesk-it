@extends('public.layout')

@section('title', 'Buat Pengaduan IT - Helpdesk IT')

@section('content')
<main class="max-w-3xl mx-auto px-4 sm:px-6 py-8 sm:py-12 space-y-6">

    <!-- Breadcrumb & Header -->
    <div class="space-y-2">
        <nav class="flex items-center gap-2 text-xs text-slate-400">
            <a href="{{ route('public.home') }}" class="hover:text-slate-700 transition">Beranda</a>
            <span>/</span>
            <span class="text-slate-800 font-medium">Buat Pengaduan</span>
        </nav>
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl sm:text-3xl font-viga text-slate-900 tracking-tight">
                    Formulir Pengaduan IT
                </h1>
                <p class="text-xs sm:text-sm text-slate-500 mt-1">
                    Silakan isi rincian kendala teknis atau pengajuan IT Anda. Tidak perlu login.
                </p>
            </div>
            <!-- Auto Ticket Badge -->
            <div class="hidden sm:flex flex-col items-end">
                <span class="text-[10px] font-semibold uppercase text-slate-400">No. Tiket Baru</span>
                <span class="font-mono text-base font-bold text-slate-900">#{{ $ticketNumber }}</span>
            </div>
        </div>
    </div>

    <!-- Error Validation Alert -->
    @if($errors->any())
    <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-xs text-rose-700 space-y-1">
        <div class="flex items-center gap-2 font-semibold text-rose-800">
            <i class="fas fa-exclamation-circle"></i>
            <span>Terdapat beberapa kolom yang perlu diperbaiki:</span>
        </div>
        <ul class="list-disc list-inside space-y-0.5 text-rose-600 pl-4">
            @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <!-- Form Container -->
    <form action="{{ route('public.form.submit') }}" method="POST" enctype="multipart/form-data" id="helpdeskForm" class="space-y-6">
        @csrf
        <input type="hidden" name="ticket_number" value="{{ $ticketNumber }}">

        <!-- Section 1: Data & Kontak Pelapor (Filament Section Style) -->
        <div class="bg-white rounded-xl ring-1 ring-slate-950/5 shadow-xs p-5 sm:p-6 space-y-5">
            <div class="border-b border-slate-100 pb-3">
                <h2 class="text-sm sm:text-base font-bold text-slate-900">Data & Kontak Pelapor</h2>
                <p class="text-xs text-slate-500 mt-0.5">Identitas pelapor untuk konfirmasi dan update penanganan.</p>
            </div>

            <div class="space-y-4">
                <!-- Sapaan & Nama Lengkap -->
                <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
                    <!-- Sapaan -->
                    <div class="sm:col-span-1">
                        <label class="block text-xs font-semibold text-slate-700 mb-1.5">
                            Sapaan <span class="text-rose-500">*</span>
                        </label>
                        <div class="grid grid-cols-2 gap-2">
                            <label class="salutation-option flex items-center justify-center py-2 px-3 rounded-lg border border-slate-300 text-xs font-semibold cursor-pointer transition hover:bg-slate-50 {{ old('sapaan', 'Mr') == 'Mr' ? 'bg-brand-600 text-white border-brand-600' : 'bg-white text-slate-700' }}">
                                <input type="radio" name="sapaan" value="Mr" class="sr-only" {{ old('sapaan', 'Mr') == 'Mr' ? 'checked' : '' }}>
                                <span>Mr.</span>
                            </label>
                            <label class="salutation-option flex items-center justify-center py-2 px-3 rounded-lg border border-slate-300 text-xs font-semibold cursor-pointer transition hover:bg-slate-50 {{ old('sapaan') == 'Ms' ? 'bg-brand-600 text-white border-brand-600' : 'bg-white text-slate-700' }}">
                                <input type="radio" name="sapaan" value="Ms" class="sr-only" {{ old('sapaan') == 'Ms' ? 'checked' : '' }}>
                                <span>Ms.</span>
                            </label>
                        </div>
                    </div>

                    <!-- Nama Lengkap -->
                    <div class="sm:col-span-3">
                        <label for="nama_pelapor" class="block text-xs font-semibold text-slate-700 mb-1.5">
                            Nama Lengkap Pelapor <span class="text-rose-500">*</span>
                        </label>
                        <input
                            type="text"
                            name="nama_pelapor"
                            id="nama_pelapor"
                            required
                            value="{{ old('nama_pelapor') }}"
                            placeholder="Masukkan nama lengkap Anda..."
                            class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm text-slate-900 placeholder:text-slate-400 focus:border-brand-600 focus:ring-1 focus:ring-brand-600 outline-none transition bg-white shadow-xs">
                    </div>
                </div>

                <!-- Divisi & Jabatan -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <!-- Divisi / Unit Kerja (Tanpa Kode) -->
                    <div>
                        <label for="departemen_select" class="block text-xs font-semibold text-slate-700 mb-1.5">
                            Divisi / Unit Kerja <span class="text-rose-500">*</span>
                        </label>
                        <select
                            id="departemen_select"
                            required
                            class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm text-slate-900 focus:border-brand-600 focus:ring-1 focus:ring-brand-600 outline-none transition bg-white shadow-xs">
                            <option value="" disabled {{ old('departemen_pelapor') ? '' : 'selected' }}>-- Pilih Unit Kerja --</option>
                            @foreach($units as $unit)
                            <option value="{{ $unit->name }}" {{ old('departemen_pelapor') == $unit->name ? 'selected' : '' }}>
                                {{ $unit->name }}
                            </option>
                            @endforeach
                            <option value="Lainnya" {{ old('departemen_pelapor') && !$units->contains('name', old('departemen_pelapor')) ? 'selected' : '' }}>Lainnya...</option>
                        </select>
                        <input type="hidden" name="departemen_pelapor" id="departemen_pelapor" value="{{ old('departemen_pelapor') }}">

                        <div id="departemen_lainnya_wrapper" class="hidden mt-2">
                            <input
                                type="text"
                                id="departemen_lainnya"
                                placeholder="Sebutkan nama divisi / unit kerja Anda..."
                                class="w-full px-3 py-1.5 rounded-lg border border-slate-300 text-xs focus:border-brand-600 focus:ring-1 focus:ring-brand-600 outline-none bg-white">
                        </div>
                    </div>

                    <!-- Jabatan -->
                    <div>
                        <label for="jabatan_pelapor" class="block text-xs font-semibold text-slate-700 mb-1.5">
                            Jabatan / Peran <span class="text-rose-500">*</span>
                        </label>
                        <input
                            type="text"
                            name="jabatan_pelapor"
                            id="jabatan_pelapor"
                            required
                            value="{{ old('jabatan_pelapor') }}"
                            placeholder="Contoh: Guru Kelas 4, Staff HRD, Koordinator Lab"
                            class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm text-slate-900 placeholder:text-slate-400 focus:border-brand-600 focus:ring-1 focus:ring-brand-600 outline-none transition bg-white shadow-xs">
                    </div>
                </div>

                <!-- No WhatsApp & Email -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <!-- No WhatsApp -->
                    <div>
                        <label for="no_wa" class="block text-xs font-semibold text-slate-700 mb-1.5">
                            Nomor WhatsApp <span class="text-rose-500">*</span>
                        </label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400 text-xs">
                                <i class="fab fa-whatsapp text-emerald-600"></i>
                            </span>
                            <input
                                type="tel"
                                name="no_wa"
                                id="no_wa"
                                required
                                value="{{ old('no_wa') }}"
                                placeholder="Contoh: 081234567890"
                                class="w-full pl-8 pr-3.5 py-2 rounded-lg border border-slate-300 text-sm text-slate-900 placeholder:text-slate-400 focus:border-brand-600 focus:ring-1 focus:ring-brand-600 outline-none transition bg-white shadow-xs">
                        </div>
                        <span class="text-[11px] text-slate-400 mt-1 block">Untuk konfirmasi langsung penanganan oleh petugas.</span>
                    </div>

                    <!-- Email (Opsional) -->
                    <div>
                        <label for="email" class="block text-xs font-semibold text-slate-700 mb-1.5">
                            Email <span class="text-slate-400 font-normal text-[11px]">(Opsional)</span>
                        </label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400 text-xs">
                                <i class="fas fa-envelope"></i>
                            </span>
                            <input
                                type="email"
                                name="email"
                                id="email"
                                value="{{ old('email') }}"
                                placeholder="nama@example.com"
                                class="w-full pl-8 pr-3.5 py-2 rounded-lg border border-slate-300 text-sm text-slate-900 placeholder:text-slate-400 focus:border-brand-600 focus:ring-1 focus:ring-brand-600 outline-none transition bg-white shadow-xs">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Section 2: Detail Permasalahan -->
        <div class="bg-white rounded-xl ring-1 ring-slate-950/5 shadow-xs p-5 sm:p-6 space-y-5">
            <div class="border-b border-slate-100 pb-3">
                <h2 class="text-sm sm:text-base font-bold text-slate-900">Detail Permasalahan</h2>
                <p class="text-xs text-slate-500 mt-0.5">Jelaskan lokasi, prioritas, dan rincian kendala teknis Anda.</p>
            </div>

            <div class="space-y-4">
                <!-- Kategori & Lokasi -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <!-- Kategori -->
                    <div>
                        <label for="kategori" class="block text-xs font-semibold text-slate-700 mb-1.5">
                            Kategori Masalah <span class="text-rose-500">*</span>
                        </label>
                        <select
                            name="kategori"
                            id="kategori"
                            required
                            class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm text-slate-900 focus:border-brand-600 focus:ring-1 focus:ring-brand-600 outline-none transition bg-white shadow-xs">
                            <option value="" disabled {{ old('kategori') ? '' : 'selected' }}>-- Pilih Kategori Masalah --</option>
                            @foreach($categories as $cat)
                            <option value="{{ $cat->name }}" {{ old('kategori') == $cat->name ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                            @endforeach
                        </select>
                        <span class="text-[11px] text-slate-400 mt-1 block">Otomatis memandu rekomendasi petugas di bawah.</span>
                    </div>

                    <!-- Lokasi Ruangan -->
                    <div>
                        <label for="lokasi" class="block text-xs font-semibold text-slate-700 mb-1.5">
                            Lokasi Ruangan / Titik Kendala <span class="text-rose-500">*</span>
                        </label>
                        <input
                            type="text"
                            name="lokasi"
                            id="lokasi"
                            required
                            value="{{ old('lokasi') }}"
                            placeholder="Contoh: Ruang Guru Primary Lt. 2, Kelas 4B"
                            class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm text-slate-900 placeholder:text-slate-400 focus:border-brand-600 focus:ring-1 focus:ring-brand-600 outline-none transition bg-white shadow-xs">
                    </div>
                </div>

                <!-- Prioritas Kendala (3 Filament-style cards) -->
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">
                        Tingkat Prioritas <span class="text-rose-500">*</span>
                    </label>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">

                        <!-- Low -->
                        <label class="prioritas-option flex items-start gap-2.5 p-3 rounded-lg border cursor-pointer transition {{ old('prioritas') == 'Low' ? 'border-brand-600 bg-brand-50/40 ring-1 ring-brand-600' : 'border-slate-200 bg-white hover:bg-slate-50/70' }}">
                            <input type="radio" name="prioritas" value="Low" class="sr-only" {{ old('prioritas') == 'Low' ? 'checked' : '' }}>
                            <span class="w-2 h-2 rounded-full bg-emerald-500 mt-1 flex-shrink-0"></span>
                            <div class="min-w-0">
                                <span class="text-xs font-semibold text-slate-900 block">Rendah (Low)</span>
                                <span class="text-[11px] text-slate-400 block mt-0.5">Tidak mendesak / terjadwal</span>
                            </div>
                        </label>

                        <!-- Medium -->
                        <label class="prioritas-option flex items-start gap-2.5 p-3 rounded-lg border cursor-pointer transition {{ old('prioritas', 'Medium') == 'Medium' ? 'border-brand-600 bg-brand-50/40 ring-1 ring-brand-600' : 'border-slate-200 bg-white hover:bg-slate-50/70' }}">
                            <input type="radio" name="prioritas" value="Medium" class="sr-only" {{ old('prioritas', 'Medium') == 'Medium' ? 'checked' : '' }}>
                            <span class="w-2 h-2 rounded-full bg-amber-500 mt-1 flex-shrink-0"></span>
                            <div class="min-w-0">
                                <span class="text-xs font-semibold text-slate-900 block">Sedang (Medium)</span>
                                <span class="text-[11px] text-slate-400 block mt-0.5">Kendala harian normal</span>
                            </div>
                        </label>

                        <!-- High -->
                        <label class="prioritas-option flex items-start gap-2.5 p-3 rounded-lg border cursor-pointer transition {{ old('prioritas') == 'High' ? 'border-brand-600 bg-brand-50/40 ring-1 ring-brand-600' : 'border-slate-200 bg-white hover:bg-slate-50/70' }}">
                            <input type="radio" name="prioritas" value="High" class="sr-only" {{ old('prioritas') == 'High' ? 'checked' : '' }}>
                            <span class="w-2 h-2 rounded-full bg-rose-500 mt-1 flex-shrink-0"></span>
                            <div class="min-w-0">
                                <span class="text-xs font-semibold text-slate-900 block">Tinggi (High)</span>
                                <span class="text-[11px] text-slate-400 block mt-0.5">Mendesak, ganggu KBM / ujian</span>
                            </div>
                        </label>

                    </div>
                </div>

                <!-- Judul Pengaduan -->
                <div>
                    <label for="judul_pengaduan" class="block text-xs font-semibold text-slate-700 mb-1.5">
                        Judul Pengaduan <span class="text-rose-500">*</span>
                    </label>
                    <input
                        type="text"
                        name="judul_pengaduan"
                        id="judul_pengaduan"
                        required
                        value="{{ old('judul_pengaduan') }}"
                        placeholder="Contoh: WiFi Ruang Guru Sering Terputus, Kebutuhan Desain Banner Wisuda"
                        class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm text-slate-900 placeholder:text-slate-400 focus:border-brand-600 focus:ring-1 focus:ring-brand-600 outline-none transition bg-white shadow-xs">
                </div>

                <!-- Keterangan Masalah -->
                <div>
                    <label for="keterangan" class="block text-xs font-semibold text-slate-700 mb-1.5">
                        Keterangan Lengkap Masalah <span class="text-rose-500">*</span>
                    </label>
                    <textarea
                        name="keterangan"
                        id="keterangan"
                        rows="4"
                        required
                        placeholder="Jelaskan kendala secara spesifik, kronologi waktu kejadian, pesan error yang muncul, atau rincian kebutuhan pekerjaan..."
                        class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 text-sm text-slate-900 placeholder:text-slate-400 focus:border-brand-600 focus:ring-1 focus:ring-brand-600 outline-none transition bg-white shadow-xs resize-y leading-relaxed">{{ old('keterangan') }}</textarea>
                </div>

                <!-- Multi-File Attachment Dropzone -->
                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label class="text-xs font-semibold text-slate-700">
                            Lampiran Foto / Screenshot / Dokumen <span class="text-slate-400 font-normal">(Maks. 5 file)</span>
                        </label>
                        <span id="fileCountBadge" class="text-[11px] font-medium text-slate-500">
                            0 dari 5 file terpilih
                        </span>
                    </div>

                    <!-- Dropzone Area -->
                    <div id="dropzone" class="border border-dashed border-slate-300 hover:border-slate-400 rounded-xl p-6 text-center cursor-pointer transition bg-slate-50/50 hover:bg-slate-50">
                        <i class="fas fa-cloud-upload-alt text-2xl text-slate-400 mb-1.5"></i>
                        <p class="text-xs font-semibold text-slate-700">
                            Klik untuk memilih file atau tarik ke sini
                        </p>
                        <p class="text-[11px] text-slate-400 mt-0.5">
                            Format JPG, PNG, atau PDF (maksimal 5MB per file)
                        </p>
                        <input type="file" id="lampiran" name="lampiran[]" multiple accept=".jpg,.jpeg,.png,.pdf" class="hidden">
                    </div>

                    <div id="previewGrid" class="grid grid-cols-1 sm:grid-cols-2 gap-2 mt-2.5"></div>
                </div>
            </div>
        </div>

        <!-- Section 3: Pilih Petugas IT Penangan (4 Real Officers) -->
        <div class="bg-white rounded-xl ring-1 ring-slate-950/5 shadow-xs p-5 sm:p-6 space-y-4">
            <div class="border-b border-slate-100 pb-3 flex items-center justify-between">
                <div>
                    <h2 class="text-sm sm:text-base font-bold text-slate-900">Petugas IT Penangan</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Pilih salah satu personil, atau ikuti rekomendasi otomatis kategori kendala Anda.</p>
                </div>
            </div>

            <!-- Dynamic 4 Officer Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3" id="petugasContainer">
                @foreach($officers as $officer)
                @php
                    $custom = $officer->custom_fields ?? [];
                    $initials = $custom['initials'] ?? 'IT';
                    $jabatan = $officer->identity ?? ($custom['jabatan'] ?? 'Staff IT');
                    $keahlian = $custom['keahlian'] ?? '-';
                @endphp
                <label class="petugas-card relative p-3.5 rounded-xl border border-slate-200 cursor-pointer transition hover:border-slate-300 block bg-white"
                       data-petugas="{{ $officer->name }}"
                       data-keahlian="{{ $keahlian }}">
                    <input type="radio" name="petugas_tujuan" value="{{ $officer->name }}" class="sr-only" {{ old('petugas_tujuan') == $officer->name ? 'checked' : '' }}>

                    <div class="flex items-start gap-3">
                        <div class="w-9 h-9 rounded-lg bg-brand-600 text-white font-bold flex items-center justify-center text-xs flex-shrink-0 shadow-xs">
                            {{ $initials }}
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center justify-between">
                                <h3 class="font-bold text-slate-900 text-xs sm:text-sm truncate">{{ $officer->name }}</h3>
                                <span class="check-icon hidden text-brand-600 text-xs"><i class="fas fa-check-circle"></i></span>
                            </div>
                            <span class="inline-block text-[10px] font-semibold text-brand-700 bg-brand-50 border border-brand-200 px-1.5 py-0.5 rounded mt-0.5">
                                {{ $jabatan }}
                            </span>
                            <p class="text-[11px] text-slate-500 mt-1 leading-snug line-clamp-2">
                                {{ $keahlian }}
                            </p>

                            <div class="rekomendasi-badge hidden mt-2">
                                <span class="inline-flex items-center gap-1 text-[10px] font-bold px-2 py-0.5 rounded-md bg-amber-100 text-amber-800 border border-amber-300">
                                    <i class="fas fa-star text-[9px] text-amber-700"></i> Rekomendasi Kategori
                                </span>
                            </div>
                        </div>
                    </div>
                </label>
                @endforeach
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="flex flex-col sm:flex-row items-center justify-between gap-3 pt-2">
            <button
                type="button"
                id="resetBtn"
                class="w-full sm:w-auto px-4 py-2.5 rounded-lg border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 text-xs font-semibold transition">
                Reset Formulir
            </button>

            <button
                type="submit"
                id="submitBtn"
                style="background-color: #0d9488 !important; color: #ffffff !important;"
                class="btn-brand-primary w-full sm:w-auto px-6 py-2.5 rounded-xl font-viga text-xs sm:text-sm font-bold shadow-xs transition flex items-center justify-center gap-2">
                <i class="fas fa-paper-plane text-xs"></i>
                <span>Kirim Pengajuan Sekarang</span>
            </button>
        </div>
    </form>
</main>

<!-- Modal Sukses Pengaduan (Filament Modal Style) -->
@if(session('success_ticket'))
@php $success = session('success_ticket'); @endphp
<div id="successModal" class="fixed inset-0 bg-slate-950/50 backdrop-blur-xs flex items-center justify-center z-50 p-4 transition duration-150">
    <div class="bg-white rounded-2xl ring-1 ring-slate-950/10 shadow-xl max-w-md w-full mx-auto p-6 space-y-5 text-center">

        <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center mx-auto text-2xl ring-1 ring-inset ring-emerald-600/20">
            <i class="fas fa-check"></i>
        </div>

        <div class="space-y-1">
            <h3 class="font-bold text-slate-900 text-base">Pengajuan Berhasil Dikirim</h3>
            <p class="text-xs text-slate-500">Tiket pengaduan Anda telah tercatat ke dalam sistem Helpdesk IT.</p>
        </div>

        <div class="bg-slate-50 p-3.5 rounded-xl border border-slate-200 space-y-1">
            <span class="text-[10px] uppercase font-bold tracking-wider text-slate-400">Nomor Tiket Anda</span>
            <div class="text-xl font-mono font-bold text-brand-700 tracking-tight flex items-center justify-center gap-2">
                <span id="ticketNumberDisplay">#{{ $success['number'] }}</span>
                <button type="button" onclick="copyTicketNumber('{{ $success['number'] }}')" class="text-slate-400 hover:text-slate-700 text-xs p-1" title="Salin nomor tiket">
                    <i id="copyIcon" class="fas fa-copy"></i>
                </button>
            </div>
            <p id="copyText" class="text-[10px] text-slate-400">Simpan nomor ini untuk melacak status pengerjaan.</p>
        </div>

        <div class="space-y-2 pt-1 text-xs">
            <a href="{{ route('public.track', ['keyword' => $success['number']]) }}" class="btn-brand-primary w-full py-2.5 rounded-xl font-viga text-xs sm:text-sm font-bold shadow-xs transition flex items-center justify-center gap-1.5" style="background-color: #0d9488 !important; color: #ffffff !important;">
                <i class="fas fa-search text-xs"></i>
                <span>Lacak Status Tiket Ini</span>
            </a>

            <button type="button" onclick="document.getElementById('successModal').style.display='none'" class="text-[11px] text-slate-400 hover:text-slate-600 pt-1 block mx-auto">
                Tutup Jendela Ini
            </button>
        </div>

    </div>
</div>
@endif

@endsection

@push('scripts')
<script>
    // Sapaan Toggle
    const salutationOptions = document.querySelectorAll('.salutation-option');
    salutationOptions.forEach(opt => {
        opt.addEventListener('click', function() {
            salutationOptions.forEach(o => {
                o.classList.remove('bg-brand-600', 'text-white', 'border-brand-600');
                o.classList.add('bg-white', 'text-slate-700');
            });
            this.classList.remove('bg-white', 'text-slate-700');
            this.classList.add('bg-brand-600', 'text-white', 'border-brand-600');
            this.querySelector('input[type="radio"]').checked = true;
        });
    });

    // Prioritas Toggle
    const prioritasOptions = document.querySelectorAll('.prioritas-option');
    prioritasOptions.forEach(opt => {
        opt.addEventListener('click', function() {
            prioritasOptions.forEach(o => {
                o.classList.remove('border-brand-600', 'bg-brand-50/40', 'ring-1', 'ring-brand-600');
                o.classList.add('border-slate-200', 'bg-white');
            });
            this.classList.remove('border-slate-200', 'bg-white');
            this.classList.add('border-brand-600', 'bg-brand-50/40', 'ring-1', 'ring-brand-600');
            this.querySelector('input[type="radio"]').checked = true;
        });
    });

    // Divisi Select & Lainnya
    const depSelect = document.getElementById('departemen_select');
    const depHidden = document.getElementById('departemen_pelapor');
    const depLainnyaWrapper = document.getElementById('departemen_lainnya_wrapper');
    const depLainnya = document.getElementById('departemen_lainnya');

    depSelect.addEventListener('change', function() {
        if (this.value === 'Lainnya') {
            depLainnyaWrapper.classList.remove('hidden');
            depLainnya.required = true;
            depLainnya.focus();
            depHidden.value = depLainnya.value.trim();
        } else {
            depLainnyaWrapper.classList.add('hidden');
            depLainnya.required = false;
            depHidden.value = this.value;
        }
    });

    depLainnya.addEventListener('input', function() {
        depHidden.value = this.value.trim();
    });

    // Petugas Selection & Card State
    const cards = document.querySelectorAll('.petugas-card');
    function selectCard(card) {
        cards.forEach(c => {
            c.classList.remove('active-selected');
            const check = c.querySelector('.check-icon');
            if (check) check.classList.add('hidden');
            const radio = c.querySelector('input[type="radio"]');
            if (radio) radio.checked = false;
        });

        card.classList.add('active-selected');
        const check = card.querySelector('.check-icon');
        if (check) check.classList.remove('hidden');
        const radio = card.querySelector('input[type="radio"]');
        if (radio) radio.checked = true;
    }

    cards.forEach(card => {
        card.addEventListener('click', function() {
            selectCard(this);
        });
        const radio = card.querySelector('input[type="radio"]');
        if (radio && radio.checked) {
            selectCard(card);
        }
    });

    // Dynamic Recommendation Engine for Category to IT Officer
    const kategoriSelect = document.getElementById('kategori');
    kategoriSelect.addEventListener('change', function() {
        const val = (this.value || '').trim();
        document.querySelectorAll('.rekomendasi-badge').forEach(b => b.classList.add('hidden'));
        cards.forEach(c => c.classList.remove('is-recommended'));

        if (!val) return;

        cards.forEach(card => {
            const keahlianStr = (card.getAttribute('data-keahlian') || '').toLowerCase();
            const petugasName = (card.getAttribute('data-petugas') || '').toLowerCase();
            let isMatch = false;

            if (val.includes('Kebijakan') || val.includes('Pengadaan') || val.includes('Supervisi') || val.includes('Koordinasi')) {
                if (petugasName.includes('edo') || keahlianStr.includes('kebijakan') || keahlianStr.includes('pimpinan') || keahlianStr.includes('supervisi')) {
                    isMatch = true;
                }
            } else if (val.includes('CCTV') || val.includes('Keamanan Digital')) {
                if (petugasName.includes('rina') || petugasName.includes('budi') || keahlianStr.includes('cctv')) {
                    isMatch = true;
                }
            } else if (val.includes('Proyektor')) {
                if (petugasName.includes('budi') || keahlianStr.includes('proyektor')) {
                    isMatch = true;
                }
            } else if (val.includes('Printer') || val.includes('Scanner')) {
                if (petugasName.includes('budi') || keahlianStr.includes('printer')) {
                    isMatch = true;
                }
            } else if (val.includes('Komputer') || val.includes('Laptop')) {
                if (petugasName.includes('budi') || petugasName.includes('rina') || keahlianStr.includes('komputer')) {
                    isMatch = true;
                }
            } else if (val.includes('Jaringan') || val.includes('WiFi') || val.includes('LAN')) {
                if (petugasName.includes('budi') || keahlianStr.includes('wifi') || keahlianStr.includes('jaringan') || keahlianStr.includes('lan')) {
                    isMatch = true;
                }
            } else if (val.includes('Website') || val.includes('Sistem') || val.includes('Database')) {
                if (petugasName.includes('rina') || keahlianStr.includes('website') || keahlianStr.includes('sistem') || keahlianStr.includes('database')) {
                    isMatch = true;
                }
            } else if (val.includes('Akun') || val.includes('Email') || val.includes('Lisensi')) {
                if (petugasName.includes('rina') || keahlianStr.includes('akun') || keahlianStr.includes('email') || keahlianStr.includes('lisensi')) {
                    isMatch = true;
                }
            } else if (val.includes('Desain') || val.includes('Publikasi') || val.includes('Dokumentasi')) {
                if (petugasName.includes('dimas') || keahlianStr.includes('desain') || keahlianStr.includes('multimedia') || keahlianStr.includes('publikasi')) {
                    isMatch = true;
                }
            } else if (val.includes('Audio') || val.includes('Sound')) {
                if (petugasName.includes('fajar') || petugasName.includes('budi') || keahlianStr.includes('audio') || keahlianStr.includes('sound')) {
                    isMatch = true;
                }
            } else if (val.includes('Smart TV') || val.includes('Display')) {
                if (petugasName.includes('fajar') || petugasName.includes('budi') || keahlianStr.includes('tv') || keahlianStr.includes('display')) {
                    isMatch = true;
                }
            } else if (val.includes('Kendala Teknis') || val.includes('Bantuan Umum')) {
                if (petugasName.includes('budi') || petugasName.includes('fajar') || petugasName.includes('rina') || keahlianStr.includes('bantuan')) {
                    isMatch = true;
                }
            }

            if (isMatch) {
                card.classList.add('is-recommended');
                const badge = card.querySelector('.rekomendasi-badge');
                if (badge) badge.classList.remove('hidden');
            }
        });
    });

    // Multiple File Upload Handling
    const dropzone = document.getElementById('dropzone');
    const fileInput = document.getElementById('lampiran');
    const previewGrid = document.getElementById('previewGrid');
    const fileCountBadge = document.getElementById('fileCountBadge');
    const MAX_FILES = 5;
    let selectedFiles = [];

    dropzone.addEventListener('click', () => fileInput.click());
    dropzone.addEventListener('dragover', (e) => {
        e.preventDefault();
        dropzone.classList.add('border-slate-500', 'bg-slate-100/60');
    });
    dropzone.addEventListener('dragleave', () => {
        dropzone.classList.remove('border-slate-500', 'bg-slate-100/60');
    });
    dropzone.addEventListener('drop', (e) => {
        e.preventDefault();
        dropzone.classList.remove('border-slate-500', 'bg-slate-100/60');
        if (e.dataTransfer.files.length) {
            addFiles(e.dataTransfer.files);
        }
    });

    fileInput.addEventListener('change', (e) => {
        if (e.target.files.length) {
            addFiles(e.target.files);
        }
    });

    function addFiles(files) {
        for (let i = 0; i < files.length; i++) {
            if (selectedFiles.length >= MAX_FILES) {
                alert('Maksimal lampiran adalah 5 file.');
                break;
            }
            const file = files[i];
            if (file.size > 5 * 1024 * 1024) {
                alert(`File ${file.name} melebihi batas 5MB.`);
                continue;
            }
            selectedFiles.push(file);
        }
        renderPreviews();
        syncDataTransfer();
    }

    function removeFile(index) {
        selectedFiles.splice(index, 1);
        renderPreviews();
        syncDataTransfer();
    }

    function syncDataTransfer() {
        const dt = new DataTransfer();
        selectedFiles.forEach(f => dt.items.add(f));
        fileInput.files = dt.files;
    }

    function renderPreviews() {
        previewGrid.innerHTML = '';
        fileCountBadge.textContent = `${selectedFiles.length} dari ${MAX_FILES} file terpilih`;

        selectedFiles.forEach((file, index) => {
            const card = document.createElement('div');
            card.className = 'flex items-center justify-between p-2 rounded-lg bg-slate-50 border border-slate-200 text-xs';

            const isImg = file.type.startsWith('image/');
            const icon = isImg ? 'fa-image text-blue-500' : 'fa-file-pdf text-red-500';

            card.innerHTML = `
                <div class="flex items-center gap-2 min-w-0 pr-2">
                    <i class="fas ${icon} text-sm"></i>
                    <div class="min-w-0">
                        <p class="font-medium text-slate-800 truncate">${escapeHtml(file.name)}</p>
                        <p class="text-[10px] text-slate-400">${(file.size / 1024).toFixed(1)} KB</p>
                    </div>
                </div>
                <button type="button" onclick="removeFile(${index})" class="text-slate-400 hover:text-rose-600 p-1 transition" title="Hapus file">
                    <i class="fas fa-times"></i>
                </button>
            `;
            previewGrid.appendChild(card);
        });
    }

    function escapeHtml(text) {
        return text.replace(/[&<>"']/g, function(m) {
            return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' }[m];
        });
    }

    // Reset Button
    document.getElementById('resetBtn').addEventListener('click', function() {
        if (confirm('Apakah Anda yakin ingin mengosongkan formulir ini?')) {
            document.getElementById('helpdeskForm').reset();
            selectedFiles = [];
            renderPreviews();
            depLainnyaWrapper.classList.add('hidden');
            cards.forEach(c => {
                c.classList.remove('active-selected', 'is-recommended');
                c.querySelector('.check-icon')?.classList.add('hidden');
                c.querySelector('.rekomendasi-badge')?.classList.add('hidden');
            });
        }
    });

    // Copy Ticket Number Function
    function copyTicketNumber(num) {
        navigator.clipboard.writeText(num).then(() => {
            const icon = document.getElementById('copyIcon');
            const text = document.getElementById('copyText');
            if (icon) {
                icon.classList.remove('fa-copy');
                icon.classList.add('fa-check', 'text-emerald-500');
            }
            if (text) {
                text.textContent = 'Nomor tiket berhasil disalin ke clipboard!';
                text.classList.add('text-emerald-600', 'font-medium');
            }
            setTimeout(() => {
                if (icon) {
                    icon.classList.remove('fa-check', 'text-emerald-500');
                    icon.classList.add('fa-copy');
                }
                if (text) {
                    text.textContent = 'Simpan nomor ini untuk melacak status pengerjaan.';
                    text.classList.remove('text-emerald-600', 'font-medium');
                }
            }, 3000);
        });
    }
</script>
@endpush
