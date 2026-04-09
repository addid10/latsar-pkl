<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LecturerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        if (DB::table('lecturers')->get()->count() == 0) {
            DB::table('lecturers')->insert([
                [
                    'nip' => '197608052003121004',
                    'nidn' => '2005087603',
                    'user_id' => 1,
                    'position_id' => 1,
                    'rank_id' => 1
                ],
                [
                    'nip' => '198205082008011010',
                    'nidn' => '0008058205',
                    'user_id' => 2,
                    'position_id' => 3,
                    'rank_id' => 2
                ],
                [
                    'nip' => '198411202015042002',
                    'nidn' => '0020118403',
                    'user_id' => 3,
                    'position_id' => 2,
                    'rank_id' => 2
                ],
                [
                    'nip' => '198606132015041001',
                    'nidn' => '0013068601',
                    'user_id' => 4,
                    'position_id' => 2,
                    'rank_id' => 2
                ],
                [
                    'nip' => '198810272019032013',
                    'nidn' => '1127108801',
                    'user_id' => 5,
                    'position_id' => 3,
                    'rank_id' => 3
                ],
                [
                    'nip' => '199007272019031018',
                    'nidn' => '0027079005',
                    'user_id' => 6,
                    'position_id' => 3,
                    'rank_id' => 3
                ],
                [
                    'nip' => '199110252019032018',
                    'nidn' => '0025109102',
                    'user_id' => 7,
                    'position_id' => 3,
                    'rank_id' => 3
                ],
                [
                    'nip' => '199307032019031011',
                    'nidn' => '0003079303',
                    'user_id' => 8,
                    'position_id' => 3,
                    'rank_id' => 3
                ]
            ]);
        }
    }
}
