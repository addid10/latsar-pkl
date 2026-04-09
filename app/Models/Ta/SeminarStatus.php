<?php

namespace App\Models\Ta;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SeminarStatus extends Model
{
    use HasFactory;

    protected $table = 'ta_seminar_statuses';

    public static function getStatusId($statusName): string
    {
        return self::whereName($statusName)->first()->id;
    }
}
