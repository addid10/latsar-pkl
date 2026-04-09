<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TaSeminarStatusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        if (DB::table('ta_seminar_statuses')->get()->count() == 0) {
            DB::table('ta_seminar_statuses')->insert([
                [
                    'name' => 'Menunggu Persetujuan',
                ],
                [
                    'name' => 'Meminta Penjadwalan Ulang',
                ],
                [
                    'name' => 'Terjadwal',
                ],
            ]);
        }
    }
}
