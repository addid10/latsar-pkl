<?php

namespace App\Models\Pkl;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Path extends Model
{
    use HasFactory;

    protected $table = 'pkl_paths';

    public static function getPathId($pathName): string
    {
        return self::whereName($pathName)->first()->id;
    }
}
