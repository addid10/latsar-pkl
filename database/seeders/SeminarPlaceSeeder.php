<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SeminarPlaceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        if (DB::table('seminar_places')->get()->count() == 0) {
            DB::table('seminar_places')->insert([
                [
                    'name' => 'A16',
                ],
                [
                    'name' => 'A14',
                ],
                [
                    'name' => 'Ruang Sidang',
                ],
            ]);
        }
    }
}
