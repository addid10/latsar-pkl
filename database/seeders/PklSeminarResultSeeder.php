<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PklSeminarResultSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        if (DB::table('pkl_seminar_results')->get()->count() == 0) {
            DB::table('pkl_seminar_results')->insert([
                [
                    'name' => 'Diterima tanpa perbaikan',
                ],
                [
                    'name' => 'Diterima dengan perbaikan (Catatan Revisi terlampir)',
                ],
                [
                    'name' => 'Ditolak ',
                ],
            ]);
        }
    }
}
