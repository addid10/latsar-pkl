<?php

namespace App\Models\Pkl;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Revision extends Model
{
    use HasFactory;

    protected $table = 'pkl_revisions';

    protected $guarded = ['id', 'created_at', 'updated_at'];

    public function examiner(): BelongsTo
    {
        return $this->belongsTo(Examiner::class, 'pkl_examiner_id');
    }
}
