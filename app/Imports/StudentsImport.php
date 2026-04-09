<?php

namespace App\Imports;

use App\Models\Role;
use App\Models\User;
use App\Models\Student;
use Exception;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Throwable;

class StudentsImport implements ToCollection, WithHeadingRow
{
    /**
    * @param Collection $collection
    */
    public function collection(Collection $collection)
    {
        DB::beginTransaction();
        try {
            foreach ($collection as $row) {
                $user = User::firstOrCreate(['name' => $row['nim']],
                    [
                        'full_name' => $row['nama'],
                        'email' => $row['nim'] . "@mhs.ulm.ac.id",
                        'password' => Hash::make($row['nim']),
                        'is_activated' => $row['status_mahasiswa'] == "A" ? 1 : 0
                    ]
                );

                $user->roles()->sync([Role::getRoleId('Mahasiswa')]);

                Student::firstOrCreate(['nim' => $row['nim']],
                    [
                        'ipk' => $row['ipk'],
                        'sks' => $row['sks_total'],
                        'user_id' => $user->id,
                    ]);

                DB::commit();
            }

        } catch (Exception $e) {
            DB::rollBack();
            return redirect()->back()->with(['message' => "{$e->getMessage()}", 'status' => 'failed']);
        }
    }
}
