<?php

namespace App\Models\Pkl;

use App\Helpers\DateHelper;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class NewsReport extends Model
{
    use HasFactory;

    protected $appends = [
        'news_report_date',
        'date_convert',
        'group_score'
    ];

    protected $table = 'pkl_news_reports';

    protected $guarded = ['id', 'created_at', 'updated_at'];

    public function seminar(): BelongsTo
    {
        return $this->belongsTo(Seminar::class, 'pkl_seminar_id');
    }

    public function seminarResult(): BelongsTo
    {
        return $this->belongsTo(SeminarResult::class, 'pkl_seminar_result_id');
    }

    public function assessments(): HasMany
    {
        return $this->hasMany(Assessment::class, 'pkl_news_report_id');
    }

    public function revisions(): HasMany
    {
        return $this->hasMany(Revision::class, 'pkl_news_report_id');
    }

    protected function dateConvert(): Attribute
    {
        return Attribute::make(get: fn($value) => (new DateHelper)->convertToHumanDateWithoutDayName($this->seminar->date));
    }

    protected function newsReportDate(): Attribute
    {
        return Attribute::make(get: fn($value) => (new DateHelper)->convertToNewsReportDate($this->seminar->date));
    }

    protected function groupScore(): Attribute
    {
        if ($this->assessments->isEmpty()) return Attribute::make(get: fn($value) => 0);

        $groupScore = $this->assessments->avg('total_score');

        return Attribute::make(get: fn($value) => $groupScore);
    }
}
