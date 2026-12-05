@extends('public.layout')

@section('title', 'Helpdesk IT')

@section('content')

<!-- Hero Section with Homepage Illustration & Font Viga -->
<header class="bg-gradient-to-b from-white via-teal-50/40 to-white border-b border-slate-200/80 py-10 lg:py-14">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">

            <!-- Visual Illustration (Homepage SVG) -->
            <div class="lg:col-span-5 flex justify-center order-1 lg:order-2">
                <div class="relative w-full max-w-xs sm:max-w-sm lg:max-w-md">
                    <img
                        src="{{ asset('assets/img/homepage.svg') }}"
                        class="w-full h-auto max-h-[340px] object-contain drop-shadow-sm"
                        alt="Helpdesk IT Illustration" />
                </div>
            </div>

            <!-- Text & Ticket Tracking Search Column -->
            <div class="lg:col-span-7 space-y-5 text-center lg:text-left order-2 lg:order-1">
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-semibold bg-brand-50 text-brand-700 border border-brand-200/80">
                    <i class="fas fa-headset text-brand-600 text-xs"></i>
                    <span class="font-viga">Pusat Layanan Dukungan IT, Sistem & Infrastruktur</span>
                </div>

                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-viga text-slate-900 leading-tight tracking-tight">
                    Layanan Bantuan & <br class="hidden sm:inline"> Helpdesk IT
                </h1>

                <p class="text-sm sm:text-base text-slate-600 max-w-xl mx-auto lg:mx-0 leading-relaxed">
                    Laporkan kendala komputer, jaringan internet WiFi, proyektor ruang meeting, printer, sistem informasi & database, atau ajukan kebutuhan desain dan perlengkapan IT secara mandiri tanpa login.
                </p>

                <!-- Ticket Tracking Search Form (Like original helpdesk) -->
                <div class="bg-white p-4 sm:p-5 rounded-2xl border border-slate-200 shadow-sm max-w-lg mx-auto lg:mx-0 text-left">
                    <form method="GET" action="{{ route('public.track') }}" class="space-y-3">
                        <label for="keyword" class="block text-xs font-viga uppercase tracking-wider text-slate-700">
                            <i class="fas fa-search text-brand-600 mr-1"></i> Lacak Status Tiket Anda
                        </label>

                        <div class="flex gap-2">
                            <div class="relative flex-1">
                                <span class="absolute left-3.5 top-3 text-slate-400 text-xs">
                                    <i class="fas fa-hashtag"></i>
                                </span>
                                <input
                                    type="text"
                                    required
                                    name="keyword"
                                    id="keyword"
                                    placeholder="Masukkan Nomor Tiket (Contoh: 14045)"
                                    class="w-full pl-9 pr-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm text-slate-900 focus:bg-white focus:border-brand-600 focus:ring-2 focus:ring-brand-500/20 outline-none transition font-mono"
                                    value="">
                            </div>
                            <button
                                type="submit"
                                style="background-color: #0d9488 !important; color: #ffffff !important;"
                                class="btn-brand-primary px-5 sm:px-6 py-2.5 rounded-xl transition text-xs sm:text-sm font-viga flex items-center gap-1.5 shadow-sm flex-shrink-0">
                                <i class="fas fa-search text-xs"></i>
                                <span>Lacak</span>
                            </button>
                        </div>
                    </form>

                    <div class="mt-3 pt-3 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
                        <span>Butuh bantuan tim IT?</span>
                        <a href="{{ route('public.form') }}" class="text-brand-600 font-bold hover:underline inline-flex items-center gap-1 font-viga">
                            <span>Buat Pengaduan Baru</span>
                            <i class="fas fa-arrow-right text-[10px]"></i>
                        </a>
                    </div>
                </div>

                <!-- Quick Action Buttons -->
                <div class="pt-1 flex flex-wrap items-center justify-center lg:justify-start gap-3">
                    <a href="{{ route('public.form') }}" style="background-color: #0d9488 !important; color: #ffffff !important;" class="btn-brand-primary px-5 py-2.5 rounded-xl text-xs sm:text-sm font-viga shadow-sm transition flex items-center gap-2">
                        <i class="fas fa-plus text-xs"></i>
                        <span>Buat Pengaduan Sekarang</span>
                    </a>
                    <a href="{{ route('public.track') }}" class="px-5 py-2.5 rounded-xl text-xs sm:text-sm font-viga text-slate-700 bg-white hover:bg-slate-50 border border-slate-300 transition flex items-center gap-2 shadow-xs">
                        <i class="fas fa-search text-xs text-brand-600"></i>
                        <span>Lacak Status Tiket</span>
                    </a>
                </div>

            </div>
        </div>
    </div>
</header>

<!-- Live Stat Cards (Matching original Helpdesk Style) -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-6 z-10 relative">
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">

        <!-- Stat 1: Antrean -->
        <div class="bg-white p-4 sm:p-5 rounded-2xl border border-slate-200/90 shadow-sm flex items-center gap-3 sm:gap-4 hover:border-slate-300 transition">
            <div class="w-11 h-11 sm:w-12 sm:h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center text-lg flex-shrink-0 border border-amber-100">
                <i class="fas fa-clock"></i>
            </div>
            <div>
                <span class="text-[10px] sm:text-[11px] font-viga uppercase tracking-wider text-slate-400 block">Antrean</span>
                <div class="flex items-baseline gap-1 mt-0.5">
                    <span class="text-2xl sm:text-3xl font-viga text-slate-900">{{ $waitingCount }}</span>
                    <span class="text-[11px] text-slate-500 font-medium">tiket</span>
                </div>
            </div>
        </div>

        <!-- Stat 2: Dikerjakan -->
        <div class="bg-white p-4 sm:p-5 rounded-2xl border border-slate-200/90 shadow-sm flex items-center gap-3 sm:gap-4 hover:border-slate-300 transition">
            <div class="w-11 h-11 sm:w-12 sm:h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-lg flex-shrink-0 border border-blue-100">
                <i class="fas fa-tools"></i>
            </div>
            <div>
                <span class="text-[10px] sm:text-[11px] font-viga uppercase tracking-wider text-slate-400 block">Dikerjakan</span>
                <div class="flex items-baseline gap-1 mt-0.5">
                    <span class="text-2xl sm:text-3xl font-viga text-slate-900">{{ $inProgressCount }}</span>
                    <span class="text-[11px] text-slate-500 font-medium">aktif</span>
                </div>
            </div>
        </div>

        <!-- Stat 3: Selesai -->
        <div class="bg-white p-4 sm:p-5 rounded-2xl border border-slate-200/90 shadow-sm flex items-center gap-3 sm:gap-4 hover:border-slate-300 transition">
            <div class="w-11 h-11 sm:w-12 sm:h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-lg flex-shrink-0 border border-emerald-100">
                <i class="fas fa-check-circle"></i>
            </div>
            <div>
                <span class="text-[10px] sm:text-[11px] font-viga uppercase tracking-wider text-slate-400 block">Selesai</span>
                <div class="flex items-baseline gap-1 mt-0.5">
                    <span class="text-2xl sm:text-3xl font-viga text-slate-900">{{ $resolvedCount }}</span>
                    <span class="text-[11px] text-slate-500 font-medium">teratasi</span>
                </div>
            </div>
        </div>

        <!-- Stat 4: Total Tiket -->
        <div class="bg-white p-4 sm:p-5 rounded-2xl border border-slate-200/90 shadow-sm flex items-center gap-3 sm:gap-4 hover:border-slate-300 transition">
            <div class="w-11 h-11 sm:w-12 sm:h-12 rounded-xl bg-teal-50 text-brand-600 flex items-center justify-center text-lg flex-shrink-0 border border-teal-100">
                <i class="fas fa-layer-group"></i>
            </div>
            <div>
                <span class="text-[10px] sm:text-[11px] font-viga uppercase tracking-wider text-slate-400 block">Total Tiket</span>
                <div class="flex items-baseline gap-1 mt-0.5">
                    <span class="text-2xl sm:text-3xl font-viga text-slate-900">{{ $totalCount }}</span>
                    <span class="text-[11px] text-slate-500 font-medium">tercatat</span>
                </div>
            </div>
        </div>

    </div>
</section>

<!-- Feature Sections Grid (Clean Navigation Cards) -->
<main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-10">

    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">

        <!-- Card 1: Lacak Tiket -->
        <div class="bg-white rounded-2xl border border-slate-200/90 p-5 shadow-xs hover:border-brand-300 transition flex flex-col justify-between group">
            <div class="space-y-3">
                <div class="w-10 h-10 rounded-xl bg-brand-50 text-brand-600 border border-brand-200 flex items-center justify-center text-base">
                    <i class="fas fa-search"></i>
                </div>
                <div>
                    <h3 class="font-viga text-slate-900 text-base group-hover:text-brand-600 transition">
                        Lacak Status Tiket
                    </h3>
                    <p class="text-xs text-slate-500 mt-1 leading-relaxed">
                        Cek progres pengerjaan kendala Anda secara langsung dengan memasukkan nomor tiket pengaduan.
                    </p>
                </div>
            </div>
            <div class="pt-4 mt-2 border-t border-slate-100">
                <a href="{{ route('public.track') }}" class="text-xs font-viga text-brand-600 hover:text-brand-700 inline-flex items-center gap-1.5">
                    <span>Lacak Pengaduan</span>
                    <i class="fas fa-arrow-right text-[10px] transition transform group-hover:translate-x-1"></i>
                </a>
            </div>
        </div>

        <!-- Card 2: Aktivitas Petugas -->
        <div class="bg-white rounded-2xl border border-slate-200/90 p-5 shadow-xs hover:border-brand-300 transition flex flex-col justify-between group">
            <div class="space-y-3">
                <div class="w-10 h-10 rounded-xl bg-sky-50 text-sky-600 border border-sky-200 flex items-center justify-center text-base">
                    <i class="fas fa-tasks"></i>
                </div>
                <div>
                    <h3 class="font-viga text-slate-900 text-base group-hover:text-brand-600 transition">
                        Aktivitas & Antrean Petugas
                    </h3>
                    <p class="text-xs text-slate-500 mt-1 leading-relaxed">
                        Pantau transparansi penanganan kendala yang sedang dikerjakan secara aktif oleh 4 personil tim IT.
                    </p>
                </div>
            </div>
            <div class="pt-4 mt-2 border-t border-slate-100">
                <a href="{{ route('public.activity') }}" class="text-xs font-viga text-brand-600 hover:text-brand-700 inline-flex items-center gap-1.5">
                    <span>Buka Papan Aktivitas</span>
                    <i class="fas fa-arrow-right text-[10px] transition transform group-hover:translate-x-1"></i>
                </a>
            </div>
        </div>

        <!-- Card 3: Direktori Tim IT -->
        <div class="bg-white rounded-2xl border border-slate-200/90 p-5 shadow-xs hover:border-brand-300 transition flex flex-col justify-between group">
            <div class="space-y-3">
                <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 border border-emerald-200 flex items-center justify-center text-base">
                    <i class="fas fa-users"></i>
                </div>
                <div>
                    <h3 class="font-viga text-slate-900 text-base group-hover:text-brand-600 transition">
                        Direktori Tim IT
                    </h3>
                    <p class="text-xs text-slate-500 mt-1 leading-relaxed">
                        Kenali personil resmi penanggung jawab infrastruktur, jaringan, website SIMS, dan desain multimedia.
                    </p>
                </div>
            </div>
            <div class="pt-4 mt-2 border-t border-slate-100">
                <a href="{{ route('public.team') }}" class="text-xs font-viga text-brand-600 hover:text-brand-700 inline-flex items-center gap-1.5">
                    <span>Lihat Profil Tim IT</span>
                    <i class="fas fa-arrow-right text-[10px] transition transform group-hover:translate-x-1"></i>
                </a>
            </div>
        </div>

    </div>

    <!-- Overview Laporan Terbaru -->
    <div class="bg-white rounded-2xl border border-slate-200/90 p-5 sm:p-6 shadow-xs space-y-4">
        <div class="flex items-center justify-between pb-3 border-b border-slate-100">
            <div>
                <h2 class="text-sm sm:text-base font-viga text-slate-900">Aktivitas Pelayanan Terbaru</h2>
                <p class="text-xs text-slate-500 mt-0.5">Ringkasan status pengerjaan tiket kendala terkini di lingkungan sekolah.</p>
            </div>
            <a href="{{ route('public.activity') }}" class="text-xs font-viga text-brand-600 hover:text-brand-700">
                Lihat Semua &rarr;
            </a>
        </div>

        <div class="divide-y divide-slate-100">
            @forelse($recentTickets as $ticket)
            <div class="py-3 flex flex-col sm:flex-row sm:items-center justify-between gap-2 hover:bg-slate-50/60 transition rounded-xl px-2">
                <div class="flex items-start gap-3 min-w-0">
                    <span class="inline-flex items-center justify-center w-7 h-7 rounded-lg bg-brand-50 text-brand-600 font-mono text-[11px] font-bold flex-shrink-0 mt-0.5">
                        #
                    </span>
                    <div class="min-w-0">
                        <h4 class="text-xs font-bold text-slate-900 truncate">{{ $ticket->title }}</h4>
                        <div class="flex items-center gap-2 text-[11px] text-slate-400 mt-0.5">
                            <span>{{ $ticket->category->name ?? 'Teknis' }}</span>
                            <span>&bull;</span>
                            <span>{{ $ticket->unit->name ?? 'Staf' }}</span>
                        </div>
                    </div>
                </div>

                <div class="flex items-center gap-3 sm:flex-shrink-0 pl-10 sm:pl-0">
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[10px] font-semibold"
                          style="background-color: {{ $ticket->ticketStatus->color ? $ticket->ticketStatus->color . '20' : '#f1f5f9' }}; color: {{ $ticket->ticketStatus->color ?? '#334155' }};">
                        <span class="w-1.5 h-1.5 rounded-full" style="background-color: {{ $ticket->ticketStatus->color ?? '#334155' }};"></span>
                        {{ $ticket->ticketStatus->name ?? 'Dalam Proses' }}
                    </span>
                    <a href="{{ route('public.track', ['keyword' => $ticket->ticket_number]) }}" class="font-mono text-[11px] text-brand-600 hover:underline font-bold">
                        #{{ $ticket->ticket_number }}
                    </a>
                </div>
            </div>
            @empty
            <div class="text-center py-6 text-xs text-slate-400">
                Belum ada aktivitas terbaru yang tercatat.
            </div>
            @endforelse
        </div>
    </div>

</main>

@endsection
