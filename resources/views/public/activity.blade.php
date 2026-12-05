@extends('public.layout')

@section('title', 'Aktivitas & Antrean Petugas IT - Helpdesk IT')

@section('content')
<main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12 space-y-8">

    <!-- Header & Breadcrumb -->
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 pb-4 border-b border-slate-200">
        <div class="space-y-1.5">
            <nav class="flex items-center gap-2 text-xs text-slate-400">
                <a href="{{ route('public.home') }}" class="hover:text-brand-600 transition">Beranda</a>
                <span>/</span>
                <span class="text-slate-800 font-semibold">Aktivitas Petugas</span>
            </nav>
            <h1 class="text-2xl sm:text-3xl font-viga text-slate-900 tracking-tight">
                Aktivitas & Antrean Petugas IT
            </h1>
            <p class="text-xs sm:text-sm text-slate-500">
                Pantau pengerjaan penanganan kendala yang sedang berjalan pada masing-masing personil tim IT.
            </p>
        </div>

        <!-- Interactive Officer Filter Tabs (Original Helpdesk Style) -->
        <div class="flex items-center gap-2 overflow-x-auto pb-1 max-w-full flex-shrink-0">
            <button
                type="button"
                onclick="filterOfficer('all')"
                data-officer="all"
                class="officer-tab-btn px-3.5 py-1.5 rounded-xl text-xs sm:text-sm font-viga bg-brand-600 text-white shadow-sm border border-brand-600 whitespace-nowrap transition">
                <i class="fas fa-th-large mr-1.5"></i> Semua Personil
            </button>
            @foreach($officersData as $item)
            <button
                type="button"
                onclick="filterOfficer('{{ $item['slug'] }}')"
                data-officer="{{ $item['slug'] }}"
                class="officer-tab-btn px-3.5 py-1.5 rounded-xl text-xs sm:text-sm font-viga bg-white text-slate-700 hover:bg-slate-50 border border-slate-200 whitespace-nowrap transition flex items-center gap-2">
                <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                <span>{{ $item['short_name'] }}</span>
                <span class="text-[10px] px-1.5 py-0.5 rounded-full bg-slate-100 text-slate-600 font-sans font-bold">{{ $item['active_count'] }}</span>
            </button>
            @endforeach
        </div>
    </div>

    <!-- Transparency Notice Banner -->
    <div class="p-3.5 rounded-xl bg-brand-50 border border-brand-200/80 text-xs text-brand-800 flex items-start gap-2.5">
        <i class="fas fa-shield-alt text-brand-600 text-sm mt-0.5 flex-shrink-0"></i>
        <div class="space-y-0.5 leading-relaxed">
            <strong class="font-semibold text-brand-900">Transparansi Pelayanan Publik:</strong>
            <p class="text-brand-700">Papan ini menampilkan status penanganan kendala secara langsung untuk memastikan akuntabilitas kerja tim IT. Informasi rahasia dan kontak pribadi pelapor dilindungi.</p>
        </div>
    </div>

    <!-- Officer Activity Cards Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6" id="officerCardsGrid">
        @foreach($officersData as $item)
        @php
            $user = $item['user'];
            $custom = $user->custom_fields ?? [];
            $initials = $custom['initials'] ?? 'IT';
            $jabatan = $user->identity ?? ($custom['jabatan'] ?? 'Staff IT');
        @endphp
        <div
            data-officer="{{ $item['slug'] }}"
            class="officer-activity-card bg-white rounded-xl ring-1 ring-slate-950/5 shadow-xs hover:ring-brand-500/20 transition flex flex-col justify-between overflow-hidden">

            <!-- Officer Profile Header -->
            <div class="p-5 border-b border-slate-100 bg-slate-50/50">
                <div class="flex items-start justify-between gap-3">
                    <div class="flex items-center gap-3">
                        <div class="w-11 h-11 rounded-lg bg-brand-600 text-white font-bold flex items-center justify-center text-sm flex-shrink-0 shadow-xs">
                            {{ $initials }}
                        </div>
                        <div class="min-w-0">
                            <div class="flex items-center gap-2">
                                <h3 class="font-bold text-slate-900 text-sm sm:text-base truncate">{{ $user->name }}</h3>
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-medium bg-emerald-50 text-emerald-700 ring-1 ring-inset ring-emerald-600/20">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Siaga
                                </span>
                            </div>
                            <span class="text-xs text-slate-500 font-medium block truncate mt-0.5">
                                {{ $jabatan }}
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Metrics Counter Bar -->
                <div class="mt-4 pt-3 border-t border-slate-200/60 flex items-center justify-between text-xs text-slate-500">
                    <div class="flex items-center gap-3">
                        <span>Tugas Berjalan: <strong class="text-slate-900 font-bold">{{ $item['active_count'] }}</strong></span>
                        <span>&bull;</span>
                        <span>Tuntas: <strong class="text-emerald-700 font-bold">{{ $item['completed_count'] }}</strong></span>
                    </div>
                    <span class="text-[11px] text-slate-400">Antrean pengerjaan</span>
                </div>
            </div>

            <!-- Active Tasks Feed -->
            <div class="p-5 space-y-3 flex-1">
                @forelse($item['active_tasks'] as $task)
                <div class="p-3.5 rounded-lg border border-slate-200/80 bg-white hover:bg-slate-50/70 transition space-y-2">
                    <div class="flex items-center justify-between gap-2">
                        <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-semibold bg-slate-100 text-slate-700">
                            {{ $task->category->name ?? 'Teknis' }}
                        </span>
                        <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-full text-[10px] font-semibold {{ $task->ticket_statuses_id == 1 ? 'bg-blue-50 text-blue-700 ring-1 ring-inset ring-blue-600/20' : 'bg-amber-50 text-amber-700 ring-1 ring-inset ring-amber-600/20' }}">
                            <span class="w-1.5 h-1.5 rounded-full {{ $task->ticket_statuses_id == 1 ? 'bg-blue-500' : 'bg-amber-500' }}"></span>
                            {{ $task->ticketStatus->name ?? 'Aktif' }}
                        </span>
                    </div>

                    <p class="text-xs font-bold text-slate-900 leading-snug">
                        {{ $task->title }}
                    </p>

                    <div class="flex items-center justify-between text-[11px] text-slate-400 pt-1.5 border-t border-slate-100">
                        <span class="truncate"><i class="fas fa-map-marker-alt text-brand-600 mr-1"></i> {{ $task->location ?? $task->unit?->name ?? 'Kantor Pusat' }}</span>
                        <a href="{{ route('public.track', ['keyword' => $task->ticket_number]) }}" class="font-mono text-brand-600 hover:underline font-bold flex-shrink-0" title="Klik untuk melacak tiket ini">
                            #{{ $task->ticket_number ?? $task->id }}
                        </a>
                    </div>
                </div>
                @empty
                <div class="text-center py-8 text-slate-400 text-xs italic">
                    <i class="fas fa-check text-emerald-500 text-lg block mb-1"></i>
                    Semua tugas saat ini telah tuntas diselesaikan.
                </div>
                @endforelse
            </div>

        </div>
        @endforeach
    </div>

</main>
@endsection

@push('scripts')
<script>
    // Officer Tab Filter Script
    function filterOfficer(slug) {
        const tabs = document.querySelectorAll('.officer-tab-btn');
        tabs.forEach(tab => {
            if (tab.getAttribute('data-officer') === slug) {
                tab.classList.add('bg-brand-600', 'text-white', 'border-brand-600', 'shadow-sm');
                tab.classList.remove('bg-white', 'text-slate-700', 'border-slate-200');
            } else {
                tab.classList.remove('bg-brand-600', 'text-white', 'border-brand-600', 'shadow-sm');
                tab.classList.add('bg-white', 'text-slate-700', 'border-slate-200');
            }
        });

        const cards = document.querySelectorAll('.officer-activity-card');
        cards.forEach(card => {
            if (slug === 'all' || card.getAttribute('data-officer') === slug) {
                card.style.display = 'flex';
            } else {
                card.style.display = 'none';
            }
        });
    }
</script>
@endpush
