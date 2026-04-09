<?php

namespace App\Models\Ta;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Status extends Model
{
    use HasFactory;
    protected $table = 'ta_statuses';

    public static function getStatusId($statusName): string
    {
        return self::whereName($statusName)->first()->id;
    }

    public static function getStatusIds($statusNames): array
    {
        return self::whereIn('name', $statusNames)->pluck('id')->toArray();
    }
}
