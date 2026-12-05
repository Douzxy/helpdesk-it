<?php

namespace App\Filament\Resources\TicketResource\Pages;

use App\Filament\Resources\TicketResource;
use App\Models\Ticket;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use Filament\Resources\Pages\ListRecords\Tab;

class ListTickets extends ListRecords
{
    protected static string $resource = TicketResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
                ->label(__('Open Ticket')),
        ];
    }

    public function getTabs(): array
    {
        $userId = auth()->id();

        $myCount = Ticket::where('responsible_id', $userId)->count();
        $pendingTransferCount = Ticket::where('transfer_target_id', $userId)->where('transfer_status', 'pending')->count();
        $inProgressCount = Ticket::where('ticket_statuses_id', 3)->count();
        $resolvedCount = Ticket::whereIn('ticket_statuses_id', [5, 6])->count();
        $totalCount = Ticket::count();

        $tabs = [
            'all' => Tab::make('Semua Tiket')
                ->badge($totalCount),

            'my' => Tab::make('Tugas Saya')
                ->badge($myCount)
                ->badgeColor('info')
                ->modifyQueryUsing(fn ($query) => $query->where('responsible_id', $userId)),
        ];

        if ($pendingTransferCount > 0) {
            $tabs['pending_transfer'] = Tab::make('Permintaan Masuk')
                ->badge($pendingTransferCount)
                ->badgeColor('warning')
                ->modifyQueryUsing(fn ($query) => $query->where('transfer_target_id', $userId)->where('transfer_status', 'pending'));
        }

        $tabs['in_progress'] = Tab::make('Sedang Diproses')
            ->badge($inProgressCount)
            ->badgeColor('amber')
            ->modifyQueryUsing(fn ($query) => $query->where('ticket_statuses_id', 3));

        $tabs['resolved'] = Tab::make('Selesai')
            ->badge($resolvedCount)
            ->badgeColor('success')
            ->modifyQueryUsing(fn ($query) => $query->whereIn('ticket_statuses_id', [5, 6]));

        return $tabs;
    }
}

