<?php

namespace App\Models\Pkl;

use App\Models\Student;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Watcher extends Model
{
    use HasFactory;

    protected $table = 'pkl_watchers';

    protected $guarded = ['id', 'created_at', 'updated_at'];

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function seminar(): BelongsTo
    {
        return $this->belongsTo(Seminar::class, 'pkl_seminar_id');
    }
}
