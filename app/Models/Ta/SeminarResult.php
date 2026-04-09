<?php

namespace App\Models\Ta;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SeminarResult extends Model
{
    use HasFactory;

    protected $table = 'ta_seminar_results';

    protected $guarded = ['id', 'created_at', 'updated_at'];
}
