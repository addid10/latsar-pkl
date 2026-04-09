<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PklPathSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        if (DB::table('pkl_paths')->get()->count() == 0) {
            DB::table('pkl_paths')->insert([
                [
                    'name' => 'Reguler'
                ],
                [
                    'name' => 'MBKM'
                ],
            ]);
        }
    }
}
