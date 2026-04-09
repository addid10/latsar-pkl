<?php

namespace App\Models\Ta;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\DB;

class Revision extends Model
{
    use HasFactory;

    protected $table = 'ta_revisions';

    protected $guarded = ['id', 'created_at', 'updated_at'];

    public function examiner(): BelongsTo
    {
        return $this->belongsTo(Examiner::class, 'ta_examiner_id');
    }
}
