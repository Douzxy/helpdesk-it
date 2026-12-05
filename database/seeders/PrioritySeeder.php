<?php

namespace Database\Seeders;

use App\Models\Priority;
use Illuminate\Database\Seeder;

class PrioritySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Priority::updateOrCreate(['id' => 1], ['name' => 'Rendah (Low)', 'sla' => 2880]);
        Priority::updateOrCreate(['id' => 2], ['name' => 'Sedang (Medium)', 'sla' => 1440]);
        Priority::updateOrCreate(['id' => 3], ['name' => 'Tinggi (High)', 'sla' => 480]);
    }
}
