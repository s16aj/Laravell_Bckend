<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GradesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Remove existing grades and insert grades 1..12 with matching IDs
        DB::table('grades')->truncate();

        $rows = [];
        for ($i = 1; $i <= 12; $i++) {
            $rows[] = [
                'id' => $i,
                'Gname' => 'Grade ' . $i,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        DB::table('grades')->insert($rows);

        // Ensure AUTO_INCREMENT is set to next value (13)
        $driver = DB::getDriverName();
        if ($driver === 'mysql') {
            DB::statement('ALTER TABLE grades AUTO_INCREMENT = 13');
        }
    }
}
