<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SeminarHourSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        if (DB::table('seminar_hours')->get()->count() == 0) {
            DB::table('seminar_hours')->insert([
                [
                    'name' => '08:00 - 09:00',
                    'type' => 'seminar'
                ],
                [
                    'name' => '09:00 - 10:00',
                    'type' => 'seminar'
                ],
                [
                    'name' => '10:00 - 11:00',
                    'type' => 'seminar'
                ],
                [
                    'name' => '11:00 - 12:00',
                    'type' => 'seminar'
                ],
                [
                    'name' => '12:00 - 13:00',
                    'type' => 'seminar'
                ],
                [
                    'name' => '13:00 - 14:00',
                    'type' => 'seminar'
                ],
                [
                    'name' => '14:00 - 15:00',
                    'type' => 'seminar'
                ],
                [
                    'name' => '15:00 - 16:00',
                    'type' => 'seminar'
                ],
                [
                    'name' => '08:00 - 10:00',
                    'type' => 'sidang'
                ],
                [
                    'name' => '10:00 - 12:00',
                    'type' => 'sidang'
                ],
                [
                    'name' => '12:00 - 14:00',
                    'type' => 'sidang'
                ],
                [
                    'name' => '14:00 - 16:00',
                    'type' => 'sidang'
                ],
            ]);
        }
    }
}
