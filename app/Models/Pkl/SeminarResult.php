<?php

namespace App\Models\Pkl;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SeminarResult extends Model
{
    use HasFactory;

    protected $table = 'pkl_seminar_results';

    protected $guarded = ['id', 'created_at', 'updated_at'];
}
