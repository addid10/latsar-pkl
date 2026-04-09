<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PklGroupRoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        if (DB::table('pkl_group_roles')->get()->count() == 0) {
            DB::table('pkl_group_roles')->insert([
                [
                    'name' => 'Ketua'
                ],
                [
                    'name' => 'Anggota'
                ],
            ]);
        }
    }
}
