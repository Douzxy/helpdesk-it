<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\TicketResource;
use App\Models\Ticket;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class LatestTicketsWidget extends BaseWidget
{
    protected static ?int $sort = 5;

    protected int | string | array $columnSpan = 'full';

    protected static ?string $heading = 'Pengaduan Terbaru Masuk';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Ticket::query()->with(['unit', 'responsible', 'owner', 'priority', 'ticketStatus'])->latest()->limit(6)
            )
            ->columns([
                Tables\Columns\TextColumn::make('ticket_number')
                    ->label('No. Tiket')
                    ->badge()
                    ->color('gray'),

                Tables\Columns\TextColumn::make('title')
                    ->label('Judul Kendala')
                    ->limit(35)
                    ->tooltip(fn (Ticket $record) => $record->title)
                    ->weight('bold'),

                Tables\Columns\TextColumn::make('reporter_name')
                    ->label('Pelapor')
                    ->formatStateUsing(fn (?string $state, Ticket $record) => ($record->reporter_salutation ? $record->reporter_salutation . '. ' : '') . ($state ?? $record->owner?->name ?? '-'))
                    ->limit(20),

                Tables\Columns\TextColumn::make('unit.name')
                    ->label('Unit Kerja')
                    ->badge()
                    ->color('info'),

                Tables\Columns\TextColumn::make('responsible.name')
                    ->label('Petugas Penangan')
                    ->formatStateUsing(fn ($state) => $state ?? 'Belum Ditugaskan')
                    ->badge()
                    ->color(fn ($state) => $state ? 'success' : 'gray'),

                Tables\Columns\TextColumn::make('priority.name')
                    ->label('Prioritas')
                    ->badge()
                    ->color(fn (?Ticket $ticket) => match($ticket?->priority_id) {
                        3 => 'danger',
                        2 => 'warning',
                        default => 'gray',
                    }),

                Tables\Columns\TextColumn::make('ticketStatus.name')
                    ->label('Status')
                    ->badge()
                    ->color(fn (?Ticket $ticket) => match($ticket?->ticket_statuses_id) {
                        1 => 'info',
                        2 => 'primary',
                        3 => 'warning',
                        4 => 'amber',
                        5, 6 => 'success',
                        default => 'gray',
                    }),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Waktu Masuk')
                    ->dateTime('d M Y, H:i')
                    ->since(),
            ])
            ->actions([
                Tables\Actions\Action::make('view')
                    ->label('Detail')
                    ->icon('heroicon-m-arrow-top-right-on-square')
                    ->url(fn (Ticket $record): string => TicketResource::getUrl('view', ['record' => $record])),
            ])
            ->paginated(false);
    }
}

