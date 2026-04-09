<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AcademicYearSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        if (DB::table('academic_years')->get()->count() == 0) {
            DB::table('academic_years')->insert([
                [
                    'name' => 'Genap 2022/2023',
                    'status' => 'berjalan'
                ],
            ]);
        }
    }
}
