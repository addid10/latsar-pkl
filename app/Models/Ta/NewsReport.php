<?php

namespace App\Models\Ta;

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
        'average_score',
        'score_order',
        'grade',
        'news_report_date',
        'date_convert'
    ];

    protected $table = 'ta_news_reports';

    protected $guarded = ['id', 'created_at', 'updated_at'];

    public function seminar(): BelongsTo
    {
        return $this->belongsTo(Seminar::class, 'ta_seminar_id');
    }

    public function seminarResult(): BelongsTo
    {
        return $this->belongsTo(SeminarResult::class, 'ta_seminar_result_id');
    }

    public function assessments(): HasMany
    {
        return $this->hasMany(Assessment::class, 'ta_news_report_id');
    }

    public function revisions(): HasMany
    {
        return $this->hasMany(Revision::class, 'ta_news_report_id');
    }

    protected function averageScore(): Attribute
    {
        if ($this->assessments->isEmpty()) return Attribute::make(get: fn($value) => '');

        $score = $this->seminar->log->examiners->avg('score');

        if (!empty($this->score)) $score = $this->score;

        return Attribute::make(get: fn($value) => $score);
    }

    protected function scoreOrder(): Attribute
    {
        if ($this->assessments->isEmpty()) return Attribute::make(get: fn($value) => '');

        $score = '';
        foreach($this->seminar->log->examiners as $examiner) {
            $score .= $examiner->score ;
            $score .= $this->seminar->log->examiners->last() == $examiner ? '' : ', ';
        }

        return Attribute::make(get: fn($value) => $score);
    }

    protected function grade(): Attribute
    {
        if (empty($this->score) && $this->assessments->isEmpty()) return Attribute::make(get: fn($value) => 'E');

        $score = $this->seminar->log->examiners->avg('score');

        if (!empty($this->score)) $score = $this->score;

        $grade = 'E';

        if ($score >= 80) {
            $grade = "A";
        } else if ($score >= 77 && $score < 80) {
            $grade = "A-";
        } else if ($score >= 75 && $score < 77) {
            $grade = "B+";
        } else if ($score >= 70 && $score < 75) {
            $grade = "B";
        } else if ($score >= 66 && $score < 70) {
            $grade = "B-";
        } else if ($score >= 61 && $score < 66) {
            $grade = "C+";
        } else if ($score >= 55 && $score < 61) {
            $grade = "C";
        } else if ($score >= 50 && $score < 55) {
            $grade = "D+";
        } else if ($score >= 40 && $score < 50) {
            $grade = "D";
        }

        return Attribute::make(get: fn($value) => $grade);
    }

    protected function dateConvert(): Attribute
    {
        return Attribute::make(get: fn($value) => (new DateHelper)->convertToHumanDateWithoutDayName($this->seminar->date));
    }

    protected function newsReportDate(): Attribute
    {
        return Attribute::make(get: fn($value) => (new DateHelper)->convertToNewsReportDate($this->seminar->date));
    }

}
