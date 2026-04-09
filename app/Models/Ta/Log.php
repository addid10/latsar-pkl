<?php

namespace App\Models\Ta;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Log extends Model
{
    use HasFactory;

    protected $appends = [
        'document_file'
    ];

    protected $table = 'ta_logs';

    protected $guarded = ['id', 'created_at', 'updated_at'];

    public function status(): BelongsTo
    {
        return $this->belongsTo(Status::class, 'ta_status_id');
    }

    public function ta(): BelongsTo
    {
        return $this->belongsTo(Ta::class, 'ta_id');
    }

    public function canSeminar(): HasOne
    {
        return $this->hasOne(CanSeminar::class, 'ta_log_id');
    }

    public function seminar(): HasOne
    {
        return $this->hasOne(Seminar::class, 'ta_log_id')->whereIn('is_finished', [0, 1])->latest();
    }

    public function document(): HasOne
    {
        return $this->hasOne(Document::class, 'ta_log_id');
    }

    public function progresses(): HasMany
    {
        return $this->hasMany(Progress::class, 'ta_log_id');
    }

    public function examiners(): HasMany
    {
        return $this->hasMany(Examiner::class, 'ta_log_id')
        ->orderByRaw('FIELD(role, "Penguji 1", "Penguji 2", "Penguji 3", "Penguji 4", "Penguji 5")');
    }

    protected function documentFile(): Attribute
    {
        $documentName = $this->document === null ? null : asset('storage/' . $this->document->name);
        return Attribute::make(get: fn($value) => $documentName);
    }

}
