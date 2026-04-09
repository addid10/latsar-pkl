<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AcademicYear extends Model
{
    use HasFactory;

    protected $guarded = ['id', 'created_at', 'updated_at'];

    public static function getActiveAcademicYear()
    {
        return self::whereStatus('berjalan')->first()->id;
    }

    public static function getActiveAcademicYearName()
    {
        return self::whereStatus('berjalan')->first()->name;
    }
}
