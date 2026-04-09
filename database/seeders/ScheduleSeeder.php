<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ScheduleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        if (DB::table('schedules')->get()->count() == 0) {
            DB::table('schedules')->insert([
                [
                    'name' => 'Persetujuan Koordinator TA',
                    'role_id' => 3,
                    'start_date' => 1,
                    'end_date' => 10,
                    'start_time' => '08:00',
                    'end_time' => '17:00'
                ],
                [
                    'name' => 'Persetujuan Dosen Pembimbing',
                    'role_id' => 4,
                    'start_date' => 1,
                    'end_date' => 10,
                    'start_time' => '08:00',
                    'end_time' => '17:00'
                ],
                [
                    'name' => 'Pendaftaran Seminar',
                    'role_id' => 5,
                    'start_date' => 10,
                    'end_date' => 20,
                    'start_time' => '08:00',
                    'end_time' => '17:00'
                ],
            ]);
        }
    }
}
