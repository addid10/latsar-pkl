<?php

namespace App\Models\Pkl;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CanSeminar extends Model
{
    use HasFactory;

    protected $table = 'pkl_can_seminars';

    protected $guarded = ['id', 'created_at', 'updated_at'];
}
