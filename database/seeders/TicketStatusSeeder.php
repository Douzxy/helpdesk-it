<?php

namespace Database\Seeders;

use App\Models\TicketStatus;
use Illuminate\Database\Seeder;

class TicketStatusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        TicketStatus::updateOrCreate(['id' => 1], ['name' => 'Baru (New)', 'color' => '#3b82f6']);
        TicketStatus::updateOrCreate(['id' => 2], ['name' => 'Terbuka (Open)', 'color' => '#06b6d4']);
        TicketStatus::updateOrCreate(['id' => 3], ['name' => 'Diproses (In Progress)', 'color' => '#f59e0b']);
        TicketStatus::updateOrCreate(['id' => 4], ['name' => 'Menunggu (Pending)', 'color' => '#8b5cf6']);
        TicketStatus::updateOrCreate(['id' => 5], ['name' => 'Selesai (Resolved)', 'color' => '#10b981']);
        TicketStatus::updateOrCreate(['id' => 6], ['name' => 'Ditutup (Closed)', 'color' => '#64748b']);
    }
}
