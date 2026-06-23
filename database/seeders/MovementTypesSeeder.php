<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MovementTypesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tipos = [
            ['code' => 1, 'name' => 'Entrada', 'factor' => 1],
            ['code' => 3, 'name' => 'Salida', 'factor' => -1],
        ];

        foreach ($tipos as $tipo) {
            MovementType::updateOrCreate(['code' => $tipo['code']], $tipo);
        }
    }
}
