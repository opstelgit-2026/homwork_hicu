<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DaySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        for ($i = 1; $i <= 19; $i++) {

            DB::table('speaking_modules')->insert([
                'name' => str_pad($i, 2, '0', STR_PAD_LEFT) . ' : Speaking',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
