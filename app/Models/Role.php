<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    use HasFactory;

    public static function getRoleId($statusName): string
    {
        return self::whereName($statusName)->first()->id;
    }

    public static function getRoleIds($statusNames): array
    {
        return self::whereIn('name', $statusNames)->pluck('id')->toArray();
    }
}
