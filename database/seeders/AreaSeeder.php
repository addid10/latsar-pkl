<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AreaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        if (DB::table('areas')->get()->count() == 0) {
            DB::table('areas')->insert([
                [
                    'name' => 'Machine Learning',
                ],
                [
                    'name' => 'UI/UX Design',
                ],
                [
                    'name' => 'IT Governance',
                ],
                [
                    'name' => 'Computational Intelligence',
                ],
                [
                    'name' => 'Data Science',
                ],
                [
                    'name' => 'Software Engineering',
                ],
                [
                    'name' => 'Embedded Systems',
                ],
                [
                    'name' => 'Web Development',
                ],
                [
                    'name' => 'Mobile Development',
                ],
                [
                    'name' => 'Networking',
                ],
                [
                    'name' => 'Cyber Security',
                ],
                [
                    'name' => 'Natural Language Processing',
                ],
                [
                    'name' => 'Digital Image Processing',
                ],
            ]);
        }
    }
}
