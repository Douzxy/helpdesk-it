<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TicketResource\Pages;
use App\Filament\Resources\TicketResource\RelationManagers\CommentsRelationManager;
use App\Models\Category;
use App\Models\Priority;
use App\Models\Ticket;
use App\Models\TicketStatus;
use App\Models\Unit;
use App\Models\User;
use App\Settings\GeneralSettings;
use App\Settings\TicketSettings;
use Filament\Forms;
use Filament\Forms\Components\Section;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Support\Colors\Color;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class TicketResource extends Resource
{
    protected static ?string $model = Ticket::class;

    protected static ?string $navigationIcon = 'heroicon-o-ticket';

    protected static ?int $navigationSort = 3;

    public static function getModelLabel(): string
    {
        return __('Ticket');
    }

    public static function getNavigationItems(): array
    {
        $navigationsItems = parent::getNavigationItems();
        $navigationsItems[0]->isActiveWhen(function () {
            return request()->routeIs(static::getRouteBaseName().'.*')
                && ! collect(request()->query())->dot()->get('tableFilters.only_my_tickets.isActive');
        });

        return $navigationsItems;
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Permohonan Alih Tugas Menunggu Persetujuan')
                    ->visible(fn (?Ticket $record) => $record && $record->transfer_status === 'pending')
                    ->schema([
                        Forms\Components\Placeholder::make('transfer_alert')
                            ->label('')
                            ->content(function (?Ticket $record) {
                                if (! $record || $record->transfer_status !== 'pending') return '';
                                $from = e($record->transferRequester?->name ?? 'Petugas');
                                $to = e($record->transferTarget?->name ?? 'Petugas Tujuan');
                                $reason = e($record->transfer_reason ?? '-');
                                $isTarget = auth()->id() === $record->transfer_target_id;
                                $targetNote = $isTarget ? "<span class='inline-block px-2 py-0.5 rounded bg-amber-200 text-amber-900 font-bold ml-2'>Tiket ini diajukan kepada Anda</span>" : "";
                                return new \Illuminate\Support\HtmlString("
                                    <div class='p-3.5 rounded-xl bg-amber-50 border border-amber-300 text-xs text-amber-900 space-y-2'>
                                        <div class='font-bold flex items-center justify-between'>
                                            <span>Pengalihan: <strong>{$from}</strong> &rarr; <strong>{$to}</strong> {$targetNote}</span>
                                            <span class='px-2 py-0.5 rounded text-[10px] font-bold bg-amber-200 text-amber-800 uppercase'>Pending</span>
                                        </div>
                                        <div class='bg-white/80 p-2.5 rounded-lg border border-amber-200'>
                                            <strong>Alasan Pengalihan:</strong> {$reason}
                                        </div>
                                    </div>
                                ");
                            }),
                    ])
                    ->columnSpanFull(),

                Section::make('Informasi Pengaduan')->schema([
                    Forms\Components\TextInput::make('ticket_number')
                        ->label('Nomor Tiket')
                        ->disabled()
                        ->dehydrated(false)
                        ->visible(fn (?Ticket $record) => (bool) $record?->ticket_number),

                    Forms\Components\Select::make('unit_id')
                        ->label('Divisi / Unit Kerja')
                        ->options(Unit::pluck('name', 'id'))
                        ->searchable()
                        ->required()
                        ->reactive(),

                    Forms\Components\Select::make('category_id')
                        ->label('Kategori Permasalahan')
                        ->options(Category::pluck('name', 'id'))
                        ->searchable()
                        ->required(),

                    Forms\Components\TextInput::make('location')
                        ->label('Lokasi Ruangan / Kendala')
                        ->placeholder('Misal: Ruang Guru Primary Lt. 2')
                        ->maxLength(255),

                    Forms\Components\TextInput::make('title')
                        ->label('Judul Pengaduan')
                        ->required()
                        ->maxLength(255)
                        ->columnSpanFull(),

                    Forms\Components\Textarea::make('description')
                        ->label('Keterangan Masalah')
                        ->required()
                        ->rows(4)
                        ->columnSpanFull(),

                    Forms\Components\Placeholder::make('lampiran_preview')
                        ->label('Lampiran File & Foto Kendala')
                        ->content(function (?Ticket $record) {
                            if (! $record || empty($record->attachments)) {
                                return new \Illuminate\Support\HtmlString('<span class="text-xs text-slate-400 italic">Tidak ada file lampiran</span>');
                            }
                            $html = "<div x-data=\"{ previewOpen: false, previewUrl: '', previewName: '' }\">";
                            $html .= '<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3 mt-1.5">';
                            foreach ($record->attachments as $att) {
                                $path = $att['path'] ?? '';
                                $url = asset('storage/' . $path);
                                $name = e($att['name'] ?? 'Lampiran');
                                $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
                                $isImage = in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif']);

                                if ($isImage) {
                                    $html .= "
                                    <div class='rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 overflow-hidden shadow-xs hover:shadow-md transition flex flex-col justify-between'>
                                        <div @click=\"previewOpen = true; previewUrl = '{$url}'; previewName = '{$name}'\" class='block aspect-video bg-slate-100 dark:bg-slate-900 overflow-hidden group cursor-pointer'>
                                            <img src='{$url}' alt='{$name}' class='w-full h-full object-cover transition duration-300 group-hover:scale-105' />
                                        </div>
                                        <div class='p-2.5 flex items-center justify-between text-xs border-t border-slate-100 dark:border-slate-700'>
                                            <span class='font-semibold text-slate-800 dark:text-slate-200 truncate max-w-[140px]' title='{$name}'>{$name}</span>
                                            <div class='flex items-center gap-1.5'>
                                                <button type='button' @click=\"previewOpen = true; previewUrl = '{$url}'; previewName = '{$name}'\" class='px-2.5 py-1 rounded text-[11px] font-semibold bg-rose-50 text-rose-600 hover:bg-rose-100 dark:bg-rose-950/40 dark:text-rose-400 transition cursor-pointer'>Lihat</button>
                                                <a href='{$url}' download class='px-2.5 py-1 rounded text-[11px] font-semibold bg-slate-100 text-slate-700 hover:bg-slate-200 dark:bg-slate-700 dark:text-slate-200 transition'>Unduh</a>
                                            </div>
                                        </div>
                                    </div>";
                                } else {
                                    $html .= "
                                    <div class='rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 p-3.5 flex items-center justify-between shadow-xs hover:bg-slate-100 transition'>
                                        <div class='flex items-center gap-2.5 min-w-0'>
                                            <span class='w-8 h-8 rounded-lg bg-rose-100 text-rose-600 font-bold text-xs flex items-center justify-center flex-shrink-0'>PDF</span>
                                            <span class='text-xs font-semibold text-slate-800 dark:text-slate-200 truncate' title='{$name}'>{$name}</span>
                                        </div>
                                        <a href='{$url}' download class='px-2.5 py-1 rounded text-xs font-bold text-rose-600 hover:bg-rose-50 transition'>Unduh</a>
                                    </div>";
                                }
                            }
                            $html .= '</div>';

                            // Teleported modal to prevent blank redirects
                            $html .= "
                            <template x-teleport=\"body\">
                                <div x-show=\"previewOpen\" 
                                     x-transition:enter=\"transition ease-out duration-200\" 
                                     x-transition:enter-start=\"opacity-0\" 
                                     x-transition:enter-end=\"opacity-100\" 
                                     x-transition:leave=\"transition ease-in duration-150\" 
                                     x-transition:leave-start=\"opacity-100\" 
                                     x-transition:leave-end=\"opacity-0\" 
                                     class=\"fixed inset-0 z-[999999] flex items-center justify-center p-4 bg-slate-950/80 backdrop-blur-sm\" 
                                     style=\"display: none;\" 
                                     @keydown.escape.window=\"previewOpen = false\">
                                    
                                    <div @click.away=\"previewOpen = false\" class=\"relative bg-white dark:bg-slate-900 rounded-2xl max-w-4xl w-full shadow-2xl overflow-hidden border border-slate-200 dark:border-slate-800 flex flex-col max-h-[90vh]\">
                                        <div class=\"px-5 py-3.5 bg-slate-900 text-white flex items-center justify-between border-b border-slate-800 flex-shrink-0\">
                                            <span class=\"font-semibold text-sm truncate\" x-text=\"previewName\">Preview Lampiran</span>
                                            <div class=\"flex items-center gap-2\">
                                                <a :href=\"previewUrl\" :download=\"previewName\" class=\"px-3 py-1 rounded-lg text-xs font-medium bg-slate-800 text-slate-200 hover:bg-slate-700 hover:text-white transition flex items-center gap-1\">
                                                    Unduh
                                                </a>
                                                <button type=\"button\" @click=\"previewOpen = false\" class=\"w-7 h-7 rounded-lg bg-slate-800 hover:bg-rose-600 text-slate-300 hover:text-white flex items-center justify-center transition cursor-pointer\">
                                                    ✕
                                                </button>
                                            </div>
                                        </div>
                                        <div class=\"p-4 bg-slate-950/5 dark:bg-slate-950 flex items-center justify-center overflow-auto flex-1\">
                                            <img :src=\"previewUrl\" :alt=\"previewName\" class=\"max-w-full max-h-[72vh] object-contain rounded-lg shadow-md mx-auto\" />
                                        </div>
                                        <div class=\"px-5 py-2.5 bg-slate-50 dark:bg-slate-800/50 flex justify-between items-center text-xs text-slate-500 flex-shrink-0\">
                                            <span>Tekan <kbd class=\"px-1.5 py-0.5 rounded bg-slate-200 dark:bg-slate-700 font-mono text-[10px]\">ESC</kbd> untuk menutup</span>
                                            <button type=\"button\" @click=\"previewOpen = false\" class=\"px-4 py-1.5 rounded-lg text-xs font-semibold bg-slate-200 dark:bg-slate-700 text-slate-700 dark:text-slate-200 hover:bg-slate-300 transition cursor-pointer\">
                                                Tutup
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </template>
                            </div>";
                            return new \Illuminate\Support\HtmlString($html);
                        })
                        ->columnSpanFull(),
                ])->columns(2)->columnSpan(2),

                Section::make('Kontak & Penanganan')->schema([
                    Forms\Components\TextInput::make('reporter_name')
                        ->label('Nama Pelapor')
                        ->formatStateUsing(fn (?Ticket $record) => $record ? ($record->reporter_salutation ? $record->reporter_salutation . '. ' : '') . ($record->reporter_name ?? $record->owner?->name ?? '-') : null),

                    Forms\Components\TextInput::make('reporter_position')
                        ->label('Jabatan Pelapor'),

                    Forms\Components\TextInput::make('reporter_phone')
                        ->label('No. WhatsApp Pelapor'),

                    Forms\Components\TextInput::make('reporter_email')
                        ->label('Email Pelapor'),

                    Forms\Components\Select::make('priority_id')
                        ->label('Tingkat Prioritas')
                        ->options(Priority::all()->pluck('name', 'id'))
                        ->default(app(TicketSettings::class)->default_priority)
                        ->searchable()
                        ->required(),

                    Forms\Components\Select::make('ticket_statuses_id')
                        ->label('Status Tiket')
                        ->options(TicketStatus::all()->pluck('name', 'id'))
                        ->searchable()
                        ->required(),

                    Forms\Components\Select::make('responsible_id')
                        ->label('Petugas IT Penangan')
                        ->options(User::whereNotNull('name')->pluck('name', 'id'))
                        ->searchable()
                        ->required(),

                    Forms\Components\Placeholder::make('transfer_history')
                        ->label('Riwayat Pengalihan')
                        ->visible(fn (?Ticket $record) => $record && $record->transfer_status === 'approved')
                        ->content(function (?Ticket $record) {
                            $target = e($record->transferTarget?->name ?? $record->responsible?->name ?? '-');
                            $reason = e($record->transfer_reason ?? '-');
                            $time = $record->transferred_at ? \Illuminate\Support\Carbon::parse($record->transferred_at)->format('d/m/Y H:i') : '-';
                            return new \Illuminate\Support\HtmlString("
                                <div class='text-xs text-slate-500 bg-slate-50 p-2.5 rounded-lg border border-slate-200'>
                                    <div><strong>Dialihkan ke:</strong> {$target}</div>
                                    <div class='mt-1 text-[11px]'><strong>Waktu:</strong> {$time} WIB</div>
                                    <div class='mt-1 text-[11px]'><strong>Alasan:</strong> {$reason}</div>
                                </div>
                            ");
                        }),

                    Forms\Components\Placeholder::make('created_at')
                        ->label('Waktu Pelaporan')
                        ->content(fn (?Ticket $record): string => $record ? $record->created_at->format('d M Y, H:i') . ' WIB' : '-'),
                ])->columnSpan(1),
            ])->columns(3);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('ticket_number')
                    ->label('No. Tiket')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->formatStateUsing(fn ($state) => $state ? "#{$state}" : '-'),

                Tables\Columns\TextColumn::make('title')
                    ->label('Judul Pengaduan')
                    ->limit(40)
                    ->searchable()
                    ->tooltip(fn ($state) => $state),

                Tables\Columns\TextColumn::make('reporter_name')
                    ->label('Pelapor')
                    ->searchable()
                    ->formatStateUsing(fn ($state, ?Ticket $record) => $record ? ($record->reporter_salutation ? $record->reporter_salutation . '. ' : '') . ($record->reporter_name ?? $record->owner?->name ?? 'Tamu') : '-')
                    ->description(fn (?Ticket $record) => $record?->reporter_position ?? $record?->unit?->name),

                Tables\Columns\TextColumn::make('unit.name')
                    ->label('Unit / Divisi')
                    ->searchable()
                    ->toggleable(),

                Tables\Columns\TextColumn::make('responsible.name')
                    ->label('Petugas Penangan')
                    ->searchable()
                    ->badge()
                    ->color('info')
                    ->toggleable(),

                Tables\Columns\TextColumn::make('transfer_status')
                    ->label('Status Alih Tugas')
                    ->badge()
                    ->color(fn (?string $state) => match($state) {
                        'pending' => 'warning',
                        'approved' => 'success',
                        'rejected' => 'danger',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (?string $state, ?Ticket $record) => match($state) {
                        'pending' => 'Menunggu (' . ($record?->transferTarget?->name ? explode(' ', $record->transferTarget->name)[0] : 'Petugas') . ')',
                        'approved' => 'Dialihkan',
                        'rejected' => 'Ditolak',
                        default => null,
                    })
                    ->placeholder('-')
                    ->toggleable(),

                Tables\Columns\TextColumn::make('ticketStatus.name')
                    ->label('Status')
                    ->sortable()
                    ->badge()
                    ->color(function (Ticket $ticket) {
                        return $ticket->ticketStatus?->color ? Color::hex($ticket->ticketStatus->color) : 'gray';
                    }),

                Tables\Columns\TextColumn::make('priority.name')
                    ->label('Prioritas')
                    ->badge()
                    ->color(fn (?Ticket $ticket) => match($ticket?->priority_id) {
                        3 => 'danger',
                        2 => 'warning',
                        default => 'success',
                    })
                    ->sortable()
                    ->toggleable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Tanggal Lapor')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\TrashedFilter::make(),

                Tables\Filters\Filter::make('only_my_tickets')
                    ->label('Hanya Tiket Saya')
                    ->toggle()
                    ->query(function (Builder $query, array $data): Builder {
                        return $query->where(function ($q) {
                            $q->where('responsible_id', auth()->id())
                              ->orWhere('owner_id', auth()->id());
                        });
                    }),

                Tables\Filters\SelectFilter::make('responsible_id')
                    ->label('Petugas IT')
                    ->options(function () {
                        return User::where(function ($q) {
                            $q->whereNotNull('identity')
                                ->orWhereHas('roles', fn($r) => $r->whereIn('name', ['Super Admin', 'Global Staff', 'Admin Unit']));
                        })->pluck('name', 'id');
                    }),

                Tables\Filters\SelectFilter::make('status')
                    ->translateLabel()
                    ->relationship('ticketStatus', 'name'),
            ])
            ->actions([
                // Action: Terima Alih Tugas (Approve Transfer)
                Tables\Actions\Action::make('approveTransfer')
                    ->label('Terima Tugas')
                    ->icon('heroicon-m-check-circle')
                    ->color('success')
                    ->size('sm')
                    ->visible(fn (Ticket $record) => $record->transfer_status === 'pending' && ($record->transfer_target_id === auth()->id() || auth()->user()?->hasRole('Super Admin')))
                    ->requiresConfirmation()
                    ->modalHeading('Terima Pengalihan Tugas Tiket')
                    ->modalDescription(fn (Ticket $record) => "Apakah Anda bersedia menerima tanggung jawab pengerjaan tiket #{$record->ticket_number} ({$record->title})?")
                    ->modalSubmitActionLabel('Ya, Terima Tugas')
                    ->action(function (Ticket $record): void {
                        $currentUser = auth()->user();
                        $targetUser = $record->transferTarget ?? $currentUser;
                        $oldOfficer = $record->responsible?->name ?? 'Petugas Sebelumnya';

                        $record->update([
                            'responsible_id' => $targetUser->id,
                            'transfer_status' => 'approved',
                            'transferred_at' => now(),
                        ]);

                        $record->comments()->create([
                            'user_id' => $currentUser->id,
                            'comment' => "<strong>Pengalihan Tugas Disetujui:</strong> {$currentUser->name} telah menerima dan menyetujui penugasan tiket ini (sebelumnya: {$oldOfficer}).",
                        ]);

                        \Filament\Notifications\Notification::make()
                            ->title('Tugas Berhasil Diterima')
                            ->body("Tiket #{$record->ticket_number} kini resmi menjadi tanggung jawab Anda.")
                            ->success()
                            ->send();

                        if ($record->transferRequester) {
                            \Filament\Notifications\Notification::make()
                                ->title('Pengalihan Disetujui')
                                ->body("{$currentUser->name} telah menyetujui penanganan tiket #{$record->ticket_number}.")
                                ->success()
                                ->sendToDatabase($record->transferRequester);
                        }
                    }),

                // Action: Tolak Alih Tugas (Reject Transfer)
                Tables\Actions\Action::make('rejectTransfer')
                    ->label('Tolak Alih')
                    ->icon('heroicon-m-x-circle')
                    ->color('danger')
                    ->size('sm')
                    ->visible(fn (Ticket $record) => $record->transfer_status === 'pending' && ($record->transfer_target_id === auth()->id() || auth()->user()?->hasRole('Super Admin')))
                    ->form([
                        Forms\Components\Textarea::make('reject_reason')
                            ->label('Alasan Penolakan')
                            ->placeholder('Jelaskan mengapa tugas ini belum dapat Anda tangani...')
                            ->required(),
                    ])
                    ->action(function (Ticket $record, array $data): void {
                        $currentUser = auth()->user();
                        $requester = $record->transferRequester;

                        $record->update([
                            'transfer_status' => 'rejected',
                        ]);

                        $record->comments()->create([
                            'user_id' => $currentUser->id,
                            'comment' => "<strong>Pengalihan Tugas Ditolak:</strong> {$currentUser->name} menolak permohonan alih tugas.<br /><strong>Alasan:</strong> " . e($data['reject_reason']),
                        ]);

                        \Filament\Notifications\Notification::make()
                            ->title('Permohonan Alih Tugas Ditolak')
                            ->body("Tiket #{$record->ticket_number} tetap pada penanggung jawab sebelumnya.")
                            ->warning()
                            ->send();

                        if ($requester) {
                            \Filament\Notifications\Notification::make()
                                ->title('Pengalihan Tiket Ditolak')
                                ->body("{$currentUser->name} menolak alih tiket #{$record->ticket_number}. Alasan: {$data['reject_reason']}")
                                ->danger()
                                ->sendToDatabase($requester);
                        }
                    }),

                // Action: Alihkan / Pindahkan Tiket (Transfer Ticket)
                // Super Admin can transfer ANY ticket.
                // Regular Petugas can ONLY transfer their own assigned tickets ($record->responsible_id === auth()->id()).
                Tables\Actions\Action::make('transferTicket')
                    ->label('Alihkan Petugas')
                    ->icon('heroicon-m-arrows-right-left')
                    ->color('warning')
                    ->size('sm')
                    ->tooltip('Alihkan pengerjaan tiket ini ke petugas IT yang lebih tepat atau sedang kosong')
                    ->visible(function (Ticket $record): bool {
                        $user = auth()->user();
                        if (! $user) {
                            return false;
                        }

                        // Super Admin can transfer any ticket
                        if ($user->hasRole('Super Admin')) {
                            return true;
                        }

                        // Petugas can only transfer their own assigned tickets
                        return $record->responsible_id === $user->id;
                    })
                    ->form([
                        Forms\Components\Select::make('target_user_id')
                            ->label('Pilih Petugas IT Tujuan')
                            ->options(function (Ticket $record) {
                                return User::where(function ($q) {
                                    $q->whereNotNull('identity')
                                        ->orWhereHas('roles', fn($r) => $r->whereIn('name', ['Super Admin', 'Global Staff', 'Admin Unit']));
                                })
                                ->where('id', '!=', $record->responsible_id)
                                ->pluck('name', 'id');
                            })
                            ->required(),

                        Forms\Components\Radio::make('transfer_mode')
                            ->label('Metode Pemindahan')
                            ->options(function () {
                                if (auth()->user()?->hasRole('Super Admin')) {
                                    return [
                                        'direct' => 'Langsung Alihkan (Penugasan Langsung oleh Super Admin / Pimpinan)',
                                        'request' => 'Ajukan Permohonan (Petugas Tujuan Perlu Menyetujui / Approve)',
                                    ];
                                }

                                return [
                                    'request' => 'Ajukan Permohonan ke Petugas Tujuan (Perlu Persetujuan Rekan IT)',
                                    'direct' => 'Langsung Alihkan',
                                ];
                            })
                            ->default(fn () => auth()->user()?->hasRole('Super Admin') ? 'direct' : 'request')
                            ->required(),

                        Forms\Components\Textarea::make('reason')
                            ->label('Alasan Pengalihan Tugas')
                            ->placeholder('Contoh: Kategori kendala lebih sesuai dengan bidang desain grafis Mas Andri...')
                            ->required()
                            ->rows(3),
                    ])
                    ->action(function (Ticket $record, array $data): void {
                        $targetUser = User::find($data['target_user_id']);
                        $currentUser = auth()->user();
                        $isDirect = $data['transfer_mode'] === 'direct';
                        $oldOfficer = $record->responsible?->name ?? 'Belum Ditugaskan';

                        if ($isDirect) {
                            $record->update([
                                'responsible_id' => $targetUser->id,
                                'transfer_target_id' => $targetUser->id,
                                'transfer_requested_by' => $currentUser->id,
                                'transfer_status' => 'approved',
                                'transfer_reason' => $data['reason'],
                                'transferred_at' => now(),
                            ]);

                            $record->comments()->create([
                                'user_id' => $currentUser->id,
                                'comment' => "<strong>Pengalihan Tugas (Langsung):</strong> Tiket dialihkan dari {$oldOfficer} ke {$targetUser->name}.<br /><strong>Alasan:</strong> " . e($data['reason']),
                            ]);

                            \Filament\Notifications\Notification::make()
                                ->title('Tugas Berhasil Dialihkan')
                                ->body("Tiket #{$record->ticket_number} kini resmi ditugaskan kepada {$targetUser->name}.")
                                ->success()
                                ->send();

                            \Filament\Notifications\Notification::make()
                                ->title('Penugasan Tiket Baru')
                                ->body("{$currentUser->name} mengalihkan tiket #{$record->ticket_number} ({$record->title}) kepada Anda.")
                                ->info()
                                ->sendToDatabase($targetUser);
                        } else {
                            $record->update([
                                'transfer_target_id' => $targetUser->id,
                                'transfer_requested_by' => $currentUser->id,
                                'transfer_status' => 'pending',
                                'transfer_reason' => $data['reason'],
                            ]);

                            $record->comments()->create([
                                'user_id' => $currentUser->id,
                                'comment' => "<strong>Permohonan Alih Tugas:</strong> Diajukan ke {$targetUser->name}.<br /><strong>Alasan:</strong> " . e($data['reason']),
                            ]);

                            \Filament\Notifications\Notification::make()
                                ->title('Permohonan Terkirim')
                                ->body("Permohonan alih tugas tiket #{$record->ticket_number} telah dikirim ke {$targetUser->name}.")
                                ->info()
                                ->send();

                            \Filament\Notifications\Notification::make()
                                ->title('Permintaan Alih Tugas Tiket')
                                ->body("{$currentUser->name} mengajukan tiket #{$record->ticket_number} ({$record->title}) untuk Anda tangani. Silakan buka dan setujui jika bersedia.")
                                ->warning()
                                ->sendToDatabase($targetUser);
                        }
                    }),

                Tables\Actions\ViewAction::make()
                    ->label('')
                    ->size('sm')
                    ->tooltip(__('filament-actions::view.single.label')),

                Tables\Actions\EditAction::make()
                    ->label('')
                    ->size('sm')
                    ->tooltip(__('filament-actions::edit.single.label')),

                Tables\Actions\DeleteAction::make()
                    ->label('')
                    ->size('sm')
                    ->tooltip(__('filament-actions::delete.single.label')),

                Tables\Actions\RestoreAction::make()
                    ->label('')
                    ->size('sm')
                    ->tooltip(__('filament-actions::restore.single.label')),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
                Tables\Actions\ForceDeleteBulkAction::make(),
                Tables\Actions\RestoreBulkAction::make(),
            ])
            ->defaultSort('updated_at', 'desc');
    }

    public static function getRelations(): array
    {
        return [
            CommentsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListTickets::route('/'),
            'create' => Pages\CreateTicket::route('/create'),
            'view' => Pages\ViewTicket::route('/{record}'),
            'edit' => Pages\EditTicket::route('/{record}/edit'),
        ];
    }

    /**
     * Display tickets based on each role.
     *
     * IT Team (Super Admin / Global Staff / unit_id=1) can see all tickets across all units.
     * Other unit staff see tickets in their unit or assigned to them.
     */
    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->where(function ($query) {
            $user = auth()->user();

            if (! $user) {
                return;
            }

            // IT Department team members see all tickets
            if (
                $user->hasAnyRole(['Super Admin', 'Global Viewer', 'Global Staff'])
                || $user->unit_id == 1
            ) {
                return;
            }

            if ($user->hasAnyRole(['Admin Unit', 'Unit Viewer'])) {
                $query->where(function ($sub) use ($user) {
                    $sub->where('tickets.unit_id', $user->unit_id)
                        ->orWhere('tickets.responsible_id', $user->id)
                        ->orWhere('tickets.transfer_target_id', $user->id)
                        ->orWhere('tickets.owner_id', $user->id);
                });
            } elseif ($user->hasRole('Staff Unit')) {
                $query->where(function ($sub) use ($user) {
                    $sub->where('tickets.responsible_id', $user->id)
                        ->orWhere('tickets.transfer_target_id', $user->id)
                        ->orWhere('tickets.owner_id', $user->id);
                });
            } else {
                $query->where(function ($sub) use ($user) {
                    $sub->where('tickets.owner_id', $user->id)
                        ->orWhere('tickets.responsible_id', $user->id);
                });
            }
        })
            ->withoutGlobalScopes([SoftDeletingScope::class]);
    }
}
