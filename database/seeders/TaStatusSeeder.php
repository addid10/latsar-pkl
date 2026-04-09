<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TaStatusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        if (DB::table('ta_statuses')->get()->count() == 0) {
            DB::table('ta_statuses')->insert([
                [
                    'name' => 'Pra Proposal',
                ],
                [
                    'name' => 'Proposal',
                ],
                [
                    'name' => 'Revisi Proposal',
                ],
                [
                    'name' => 'Tugas Akhir',
                ],
                [
                    'name' => 'Revisi Tugas Akhir',
                ],
                [
                    'name' => 'Selesai',
                ],
            ]);
        }
    }
}
