<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CertificationTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        if (DB::table('certification_types')->get()->count() == 0) {
            DB::table('certification_types')->insert([
                [
                    'name' => 'BNSP',
                    'description' => 'Badan Nasional Sertifikasi Profesi'
                ],
            ]);
        }
    }
}
