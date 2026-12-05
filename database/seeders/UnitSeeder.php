<?php

namespace Database\Seeders;

use App\Models\Unit;
use Illuminate\Database\Seeder;

class UnitSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $units = [
            ['id' => 1, 'name' => 'IT & Infrastructure'],
            ['id' => 2, 'name' => 'Operations'],
            ['id' => 3, 'name' => 'Finance & Accounting'],
            ['id' => 4, 'name' => 'Human Resources'],
            ['id' => 5, 'name' => 'Administration'],
            ['id' => 6, 'name' => 'General Affairs'],
            ['id' => 7, 'name' => 'Facilities'],
            ['id' => 8, 'name' => 'Maintenance'],
            ['id' => 9, 'name' => 'Security'],
        ];

        foreach ($units as $unit) {
            Unit::updateOrCreate(
                ['id' => $unit['id']],
                ['code' => null, 'name' => $unit['name']]
            );
        }
    }
}
