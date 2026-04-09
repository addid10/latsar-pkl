<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PositionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        if (DB::table('positions')->get()->count() == 0) {
            DB::table('positions')->insert([
                [
                    'id' => 1,
                    'name' => 'Guru Besar'
                ],
                [
                    'id' => 2,
                    'name' => 'Lektor'
                ],
                [
                    'id' => 3,
                    'name' => 'Asisten Ahli'
                ]
            ]);
        }
    }
}
