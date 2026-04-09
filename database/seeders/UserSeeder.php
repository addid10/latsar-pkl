<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        if (DB::table('users')->get()->count() == 0) {
            DB::table('users')->insert([
                [
                    'full_name' => 'Prof. Juhriyansyah Dalle, S.Pd., S.Si., M.Kom., Ph.D.',
                    'name' => '197608052003121004',
                    'email' => 'j.dalle@gmail.com',
                    'password' => Hash::make('123456')
                ],
                [
                    'full_name' => 'Eka Setya Wijaya ST, M.Kom',
                    'name' => '198205082008011010',
                    'email' => 'eka_setya_wijaya@gmail.com',
                    'password' => Hash::make('123456')
                ],
                [
                    'full_name' => 'Dr. Ir. Yuslena Sari, S.Kom., M.Kom.',
                    'name' => '198411202015042002',
                    'email' => 'yuslena_sari@gmail.com',
                    'password' => Hash::make('123456')
                ],
                [
                    'full_name' => 'Ir. Muhammad Alkaff S.Kom., M.Kom.',
                    'name' => '198606132015041001',
                    'email' => 'muhammad_alkaff@gmail.com',
                    'password' => Hash::make('123456')
                ],
                [
                    'full_name' => "Muti'a Maulida S.Kom., M.T.I.",
                    'name' => '198810272019032013',
                    'email' => 'mutia_maulida@gmail.com',
                    'password' => Hash::make('123456')
                ],
                [
                    'full_name' => "Andry Fajar Zulkarnain S.T., M.T.",
                    'name' => '199007272019031018',
                    'email' => 'andry_fajar_zulkarnain@gmail.com',
                    'password' => Hash::make('123456')
                ],
                [
                    'full_name' => "Nurul Fathanah Mustamin S.T., M.T.",
                    'name' => '199110252019032018',
                    'email' => 'nurul_fathanah_mustamin@gmail.com',
                    'password' => Hash::make('123456')
                ],
                [
                    'full_name' => "Andreyan Rizky Baskara S.Kom., M.Kom",
                    'name' => '199307032019031011',
                    'email' => 'andreyan_rizky_baskara@gmail.com',
                    'password' => Hash::make('123456')
                ],
                [
                    'full_name' => "Super Admin",
                    'name' => 'super_admin',
                    'email' => 'super_admin@gmail.com',
                    'password' => Hash::make('123456')
                ],
                [
                    'full_name' => "Mahasiswa",
                    'name' => 'mahasiswa',
                    'email' => 'mahasiswa@gmail.com',
                    'password' => Hash::make('123456')
                ],
            ]);
        }

        $users = User::get();

        // Only lecturer
        foreach ($users as $user) {
            $user->roles()->sync([4]);
        }

        // Student
        User::whereName('mahasiswa')->first()->roles()->sync([5]);

        // Coordinator
        User::whereName('199307032019031011')->first()->roles()->attach(2);
        User::whereName('198205082008011010')->first()->roles()->attach(1);

        // Departement Coordinator
        User::whereName('198411202015042002')->first()->roles()->attach(6);

        // Superadmin
        User::whereName('super_admin')->first()->roles()->sync([1, 2, 3]);
    }
}
