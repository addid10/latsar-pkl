<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class StudentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        if (DB::table('students')->get()->count() == 0) {
            DB::table('students')->insert([
                [
                    'user_id' => 10,
                    'nim' => '1610817210066',
                    'ipk' => '3.82',
                    'is_finished_pkl' => 1
                ],
            ]);
        }
    }
}
