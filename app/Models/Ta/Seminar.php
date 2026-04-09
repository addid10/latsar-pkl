<?php

namespace App\Models\Ta;

use App\Models\SeminarHour;
use App\Models\SeminarPlace;
use App\Helpers\DateHelper;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\Auth;

class Seminar extends Model
{
    use HasFactory;

    protected $appends = [
        'is_full',
        'start_date_convert',
        'watcher_count',
        'seminar_status_name'
    ];

    protected $table = 'ta_seminars';

    protected $guarded = ['id', 'created_at', 'updated_at'];

    public function log(): BelongsTo
    {
        return $this->belongsTo(Log::class, 'ta_log_id');
    }

    public function seminarHour(): BelongsTo
    {
        return $this->belongsTo(SeminarHour::class);
    }

    public function seminarPlace(): BelongsTo
    {
        return $this->belongsTo(SeminarPlace::class);
    }

    public function seminarStatus(): BelongsTo
    {
        return $this->belongsTo(SeminarStatus::class, 'ta_seminar_status_id');
    }

    public function newsReport(): HasOne
    {
        return $this->hasOne(NewsReport::class, 'ta_seminar_id');
    }

    public function rejectFeedbackSeminars(): HasMany
    {
        return $this->hasMany(RejectFeedbackSeminar::class, 'ta_seminar_id');
    }

    public function watchers(): HasMany
    {
        return $this->hasMany(Watcher::class, 'ta_seminar_id');
    }

    protected function isFull(): Attribute
    {
        return Attribute::make(get: fn($value) => $this->watchers->count() >= $this->watcher_quota ? 1 : 0);
    }

    protected function watcherCount(): Attribute
    {
        return Attribute::make(get: fn($value) => $this->watchers->count());
    }

    protected function seminarStatusName(): Attribute
    {
        $seminarStatus = '';
        if (!empty($this->seminarStatus)) $seminarStatus = $this->seminarStatus->name;
        return Attribute::make(get: fn($value) => $seminarStatus);
    }

    /**
     * @return Attribute
     * Convert date
     */
    protected function startDateConvert(): Attribute
    {
        return Attribute::make(get: fn($value) => (new DateHelper)->convertToHumanDate($this->date));
    }

    // protected function timeConvert(): Attribute
    // {
    //     return Attribute::make(get: fn($value) => (new DateHelper)->convertToSeminarDate($this->time));
    // }

    protected function isRegistered(): bool
    {
        $watchers = $this->watchers->get();
        foreach($watchers as $watcher) if($watcher->student_id === Auth::user()->student->id) return true;

        return false;
    }
}
