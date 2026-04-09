<?php

namespace App\Models\Ta;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CanSeminar extends Model
{
    use HasFactory;

    protected $table = 'ta_can_seminars';

    protected $guarded = ['id', 'created_at', 'updated_at'];
}
