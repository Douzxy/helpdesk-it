@extends('public.layout')

@section('title', 'Direktori Tim IT - Helpdesk IT')

@section('content')
<main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12 space-y-8">

    <!-- Header & Breadcrumb -->
    <div class="space-y-2 text-center max-w-2xl mx-auto">
        <nav class="flex items-center justify-center gap-2 text-xs text-slate-400">
            <a href="{{ route('public.home') }}" class="hover:text-brand-600 transition">Beranda</a>
            <span>/</span>
            <span class="text-slate-800 font-semibold">Tim IT</span>
        </nav>
        <h1 class="text-2xl sm:text-3xl font-viga text-slate-900 tracking-tight">
            Direktori Tim Helpdesk IT
        </h1>
        <p class="text-xs sm:text-sm text-slate-500">
            Personil resmi penanggung jawab infrastruktur teknologi, sistem informasi, jaringan, hardware, dan multimedia publikasi.
        </p>
    </div>

    <!-- 4 IT Officers Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 max-w-5xl mx-auto">
        @foreach($officers as $officer)
        @php
            $custom = $officer->custom_fields ?? [];
            $initials = $custom['initials'] ?? 'IT';
            $jabatan = $officer->identity ?? ($custom['jabatan'] ?? 'Staff IT');
            $keahlian = $custom['keahlian'] ?? '-';
        @endphp
        <div class="bg-white rounded-xl ring-1 ring-slate-950/5 p-6 shadow-xs flex flex-col justify-between hover:ring-brand-500/30 transition duration-200">
            <div class="space-y-4">
                <div class="flex items-start gap-3.5">
                    <div class="w-12 h-12 rounded-xl bg-brand-600 text-white font-bold text-base flex items-center justify-center flex-shrink-0 shadow-xs">
                        {{ $initials }}
                    </div>
                    <div class="min-w-0">
                        <div class="flex items-center gap-2">
                            <h2 class="font-viga text-slate-900 text-sm sm:text-base leading-snug truncate">{{ $officer->name }}</h2>
                            <span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded text-[10px] font-semibold bg-emerald-50 text-emerald-700 ring-1 ring-inset ring-emerald-600/20">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Aktif
                            </span>
                        </div>
                        <span class="inline-block text-xs font-semibold text-brand-700 bg-brand-50 border border-brand-200 px-2 py-0.5 rounded mt-1">
                            {{ $jabatan }}
                        </span>
                    </div>
                </div>

                <div class="border-t border-slate-100 pt-3 space-y-1">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block">Bidang Tugas & Keahlian:</span>
                    <p class="text-xs text-slate-600 leading-relaxed">
                        {{ $keahlian }}
                    </p>
                </div>
            </div>

            <div class="pt-4 mt-4 border-t border-slate-100 flex items-center justify-between text-xs">
                <div class="flex items-center gap-1.5 text-slate-500 font-mono text-[11px] truncate">
                    <i class="fas fa-envelope text-[10px] text-slate-400"></i>
                    <span class="truncate">{{ $officer->email }}</span>
                </div>
                <span class="inline-flex items-center gap-1 text-[11px] font-medium text-slate-500">
                    <i class="fas fa-shield-alt text-[10px] text-brand-500"></i>
                    <span>Personil Resmi</span>
                </span>
            </div>
        </div>
        @endforeach
    </div>

    <!-- Quick Ticket Creation Banner -->
    <div class="max-w-3xl mx-auto p-6 rounded-2xl bg-gradient-to-r from-brand-600 to-brand-700 text-white text-center space-y-3 shadow-sm">
        <h3 class="font-bold text-base sm:text-lg">Butuh Bantuan IT Sekarang?</h3>
        <p class="text-xs sm:text-sm text-brand-100 max-w-xl mx-auto leading-relaxed">
            Tidak perlu menunggu lama, kirimkan permohonan bantuan atau laporan kendala Anda langsung melalui formulir pengaduan publik kami.
        </p>
        <div class="pt-2">
            <a href="{{ route('public.form') }}" style="background-color: #0d9488 !important; color: #ffffff !important;" class="btn-brand-primary inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-xs sm:text-sm font-viga shadow-xs transition border border-white/25">
                <i class="fas fa-paper-plane text-xs"></i>
                <span>Buat Pengaduan Sekarang</span>
            </a>
        </div>
    </div>

</main>
@endsection
