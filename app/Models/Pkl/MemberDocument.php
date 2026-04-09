<?php

namespace App\Models\Pkl;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MemberDocument extends Model
{
    use HasFactory;

    protected $table = 'pkl_member_documents';

    protected $guarded = ['id', 'created_at', 'updated_at'];
}
