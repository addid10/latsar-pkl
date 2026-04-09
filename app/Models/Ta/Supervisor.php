<?php

namespace App\Models\Ta;

use App\Models\Lecturer;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Supervisor extends Model
{
    use HasFactory;

    protected $table = 'ta_supervisors';

    protected $guarded = ['id', 'created_at', 'updated_at'];

    public function ta(): BelongsTo
    {
        return $this->belongsTo(Ta::class);
    }

    public function lecturer(): BelongsTo
    {
        return $this->belongsTo(Lecturer::class);
    }

    public function activeTa(): BelongsTo
    {
        return $this->ta()->whereIn('status', ['Proposal', 'Tugas Akhir']);
    }
}
