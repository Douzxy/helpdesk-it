<?php

namespace App\Filament\Widgets;

use App\Models\Ticket;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class TicketOverviewStatsWidget extends BaseWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $totalTickets = Ticket::count();
        $activeTickets = Ticket::whereIn('ticket_statuses_id', [1, 2, 3, 4])->count();
        $urgentTickets = Ticket::where('priority_id', 3)->count();
        $resolvedTickets = Ticket::whereIn('ticket_statuses_id', [5, 6])->count();

        // Calculate resolution rate
        $rate = $totalTickets > 0 ? round(($resolvedTickets / $totalTickets) * 100) : 0;

        return [
            Stat::make('Total Pengaduan', $totalTickets)
                ->description('Seluruh tiket yang tercatat di sistem')
                ->descriptionIcon('heroicon-m-ticket')
                ->color('primary')
                ->chart([3, 5, 7, 10, 14, 18, $totalTickets]),

            Stat::make('Tiket Aktif / Diproses', $activeTickets)
                ->description('Memerlukan tindakan tim IT')
                ->descriptionIcon('heroicon-m-clock')
                ->color('warning')
                ->chart([8, 6, 9, 7, 5, 6, $activeTickets]),

            Stat::make('Prioritas Tinggi (High)', $urgentTickets)
                ->description('Mendesak / kendala KBM & ujian')
                ->descriptionIcon('heroicon-m-exclamation-triangle')
                ->color('danger')
                ->chart([2, 1, 3, 2, 4, 3, $urgentTickets]),

            Stat::make('Tiket Tuntas (Resolved)', $resolvedTickets)
                ->description("Tingkat penyelesaian: {$rate}%")
                ->descriptionIcon('heroicon-m-check-badge')
                ->color('success')
                ->chart([1, 2, 4, 6, 8, 10, $resolvedTickets]),
        ];
    }
}

