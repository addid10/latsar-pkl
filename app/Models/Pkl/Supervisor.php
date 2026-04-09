<?php

namespace App\Models\Pkl;

use App\Models\Lecturer;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Supervisor extends Model
{
    use HasFactory;

    protected $table = 'pkl_supervisors';

    protected $guarded = ['id', 'created_at', 'updated_at'];

    public function lecturer(): BelongsTo
    {
        return $this->belongsTo(Lecturer::class);
    }

    public function pkl(): BelongsTo
    {
        return $this->belongsTo(Pkl::class);
    }

}
