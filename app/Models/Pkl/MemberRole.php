<?php

namespace App\Models\Pkl;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MemberRole extends Model
{
    use HasFactory;

    protected $table = 'pkl_member_roles';

    protected $guarded = ['id', 'created_at', 'updated_at'];

    public static function getRoleId($roleName): string
    {
        return self::whereName($roleName)->first()->id;
    }

    public static function getRoleIds($roleNames): array
    {
        return self::whereIn('name', $roleNames)->pluck('id')->toArray();
    }
}
