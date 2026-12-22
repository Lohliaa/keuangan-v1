
<?php

namespace Database\Seeders;

use App\Models\Budget;
use App\Models\Unit;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $units = [
            ['MA Permata', 'MA'],
            ['SMPIT Permata', 'SMP'],
            ['SDIT Permata', 'SD'],
            ['MI Permata', 'MI'],
            ['TKIT Permata', 'TKIT'],
            ['TKIP Permata', 'TKIP'],
            ['PGIT Permata', 'PG'],
            ['Daycare', 'DAY'],
            ['Bidang SDM', 'SDM'],
            ['Bidang Bendahara', 'BEN'],
        ];

        foreach ($units as [$name, $code]) {
            $unit = Unit::firstOrCreate(
                ['code' => $code],
                [
                    'name' => $name,
                    'type' => 'unit',
                ]
            );

            Budget::firstOrCreate(
                [
                    'unit_id' => $unit->id,
                    'fiscal_year' => 2026,
                    'category' => 'Operasional',
                ],
                [
                    'ceiling' => 100000000,
                    'realization' => 0,
                ]
            );
        }
    }
}
