<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RankSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        if (DB::table('ranks')->get()->count() == 0) {
            DB::table('ranks')->insert([
                [
                    'name' => 'IIId'
                ],
                [
                    'name' => 'IIIc',
                ],
                [
                    'name' => 'IIIb',
                ]
            ]);
        }
    }
}
