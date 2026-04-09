<?php

namespace App\Models\Certification;

use App\Helpers\DateHelper;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Schedule extends Model
{
    use HasFactory;

    protected $appends = [
        'is_full',
        'start_date_convert',
        'end_date_convert',
        'start_time_convert',
        'end_time_convert',
        'registrant_count'
    ];

    protected $table = 'certification_schedules';

    protected $guarded = ['id', 'created_at', 'updated_at'];

    public function certification(): BelongsTo
    {
        return $this->belongsTo(Certification::class, 'certification_id');
    }

    public function certificationStudents(): HasMany
    {
        return $this->hasMany(CertificationStudent::class, 'certification_schedule_id');
    }

    protected function startDateConvert(): Attribute
    {
        return Attribute::make(get: fn($value) => (new DateHelper)->convertToHumanDateWithoutDayName($this->start_date));
    }

    protected function endDateConvert(): Attribute
    {
        return Attribute::make(get: fn($value) => (new DateHelper)->convertToHumanDateWithoutDayName($this->end_date));
    }

    protected function isFull(): Attribute
    {
        return Attribute::make(get: fn($value) => $this->certificationStudents->where('is_approved', 1)->count() >= $this->quota ? 1 : 0);
    }

    protected function registrantCount(): Attribute
    {
        return Attribute::make(get: fn($value) => $this->certificationStudents->where('is_approved', 1)->count());
    }

    protected function startTimeConvert(): Attribute
    {
        return Attribute::make(get: fn($value) => (new DateHelper)->convertToMinute($this->start_time));
    }

    protected function endTimeConvert(): Attribute
    {
        return Attribute::make(get: fn($value) => (new DateHelper)->convertToMinute($this->end_time));
    }
}
