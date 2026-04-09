<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PklDocumentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        if (DB::table('pkl_documents')->get()->count() == 0) {
            DB::table('pkl_documents')->insert([
                [
                    'name' => 'Surat Balasan PKL'
                ],
                [
                    'name' => 'Dokumen PKL'
                ],
                [
                    'name' => 'Dokumen Akhir PKL'
                ],
            ]);
        }
    }
}
