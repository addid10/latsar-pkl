<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PklMemberRoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        if (DB::table('pkl_member_roles')->get()->count() == 0) {
            DB::table('pkl_member_roles')->insert([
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
