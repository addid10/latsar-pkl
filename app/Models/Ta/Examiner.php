<?php

namespace App\Models\Ta;

use App\Models\Lecturer;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Examiner extends Model
{
    use HasFactory;

    protected $appends = [
        'score',
        'grade',
        'signature_file'
    ];

    protected $table = 'ta_examiners';

    protected $guarded = ['id', 'created_at', 'updated_at'];

    public function lecturer(): BelongsTo
    {
        return $this->belongsTo(Lecturer::class);
    }

    public function log(): BelongsTo
    {
        return $this->belongsTo(Log::class, 'ta_log_id');
    }

    public function assessment(): HasOne
    {
        return $this->hasOne(Assessment::class, 'ta_examiner_id');
    }

    public function signature(): HasOne
    {
        return $this->hasOne(NewsReportExaminerSignature::class, 'ta_examiner_id');
    }

    public function revision(): HasOne
    {
        return $this->hasOne(Revision::class, 'ta_examiner_id');
    }

    protected function score(): Attribute
    {
        if (empty($this->assessment)) return Attribute::make(get: fn($value) => 0);
        $score = $this->assessment->presentation + $this->assessment->answer_accuracy + $this->assessment->answer_technique + $this->assessment->literature;

        return Attribute::make(get: fn($value) => $score);
    }

    protected function grade(): Attribute
    {
        if (empty($this->assessment)) return Attribute::make(get: fn($value) => 0);
        $score = $this->assessment->presentation + $this->assessment->answer_accuracy + $this->assessment->answer_technique + $this->assessment->literature;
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

    protected function signatureFile(): Attribute
    {
        if (empty($this->signature)) return Attribute::make(get: fn($value) => null);

        return Attribute::make(get: fn($value) => asset('storage/' . $this->signature->signature_file));
    }
}
