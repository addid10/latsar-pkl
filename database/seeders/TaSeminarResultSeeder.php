<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TaSeminarResultSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        if (DB::table('ta_seminar_results')->get()->count() == 0) {
            DB::table('ta_seminar_results')->insert([
                [
                    'name' => 'Dilanjutkan tanpa perbaikan (disetujui)',
                    'ta_status_id' => 2,
                ],
                [
                    'name' => 'Dilanjutkan dengan perbaikan kecil',
                    'ta_status_id' => 2,
                ],
                [
                    'name' => 'Dilanjutkan dengan perbaikan besar',
                    'ta_status_id' => 2,
                ],
                [
                    'name' => 'Seminar ulang',
                    'ta_status_id' => 2,
                ],
                [
                    'name' => 'Lulus',
                    'ta_status_id' => 4,
                ],
                [
                    'name' => 'Lulus dengan perbaikan',
                    'ta_status_id' => 4,
                ],
                [
                    'name' => 'Sidang ulang',
                    'ta_status_id' => 4,
                ],
            ]);
        }
    }
}
