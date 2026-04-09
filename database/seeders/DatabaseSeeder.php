<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        $this->call(RoleSeeder::class);
        $this->call(UserSeeder::class);
        $this->call(StudentSeeder::class);
        $this->call(PositionSeeder::class);
        $this->call(RankSeeder::class);
        $this->call(LecturerSeeder::class);
        $this->call(AcademicYearSeeder::class);
        $this->call(TaStatusSeeder::class);
        $this->call(ScheduleSeeder::class);
        $this->call(AreaSeeder::class);
        $this->call(TaSeminarStatusSeeder::class);
        $this->call(SeminarHourSeeder::class);
        $this->call(SeminarPlaceSeeder::class);
        $this->call(TaSeminarResultSeeder::class);
        $this->call(PklMemberRoleSeeder::class);
        $this->call(PklPathSeeder::class);
        $this->call(PklDocumentSeeder::class);
        $this->call(CertificationTypeSeeder::class);
        $this->call(PklSeminarResultSeeder::class);
    }
}
