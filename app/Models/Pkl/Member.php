<?php

namespace App\Models\Pkl;

use App\Models\Student;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Member extends Model
{
    use HasFactory;

    protected $appends = [
        'full_name',
        'role',
        'user_id',
        'individual_score',
    ];

    protected $table = 'pkl_members';

    protected $guarded = ['id', 'created_at', 'updated_at'];

    public function pkl(): BelongsTo
    {
        return $this->belongsTo(Pkl::class);
    }

    public function path(): BelongsTo
    {
        return $this->belongsTo(Path::class, 'pkl_path_id');
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class, 'student_id');
    }

    public function memberRole(): BelongsTo
    {
        return $this->belongsTo(MemberRole::class, 'pkl_member_role_id');
    }

    public function memberAssessments(): HasMany
    {
        return $this->hasMany(MemberAssessment::class, 'pkl_member_id');
    }

    public function fullName(): Attribute
    {
        return Attribute::make(get: fn($value) => $this->student->user->full_name);
    }

    public function role(): Attribute
    {
        return Attribute::make(get: fn($value) => $this->memberRole->name);
    }

    public function userId(): Attribute
    {
        return Attribute::make(get: fn($value) => $this->student->user_id);
    }

    protected function individualScore(): Attribute
    {
        if ($this->memberAssessments->isEmpty()) return Attribute::make(get: fn($value) => 0);
        $individualScore = $this->memberAssessments->avg('total_score');

        return Attribute::make(get: fn($value) => $individualScore);
    }

    protected function finalScore(): Attribute
    {
        if ($this->memberAssessments->isEmpty() || empty($this->pkl->seminar->newsReport->group_score)) return Attribute::make(get: fn($value) => 0);
        $individualScore = $this->individual_score;
        $groupScore = $this->pkl->seminar->newsReport->group_score;

        $finalScore = ($individualScore * 0.5) + ($groupScore * 0.5);

        return Attribute::make(get: fn($value) => $finalScore);
    }

    protected function grade(): Attribute
    {
        if (empty($this->final_score)) return Attribute::make(get: fn($value) => 0);

        $finalScore = $this->final_score;
        $grade = 'E';

        if ($finalScore >= 80) {
            $grade = "A";
        } else if ($finalScore >= 77 && $finalScore < 80) {
            $grade = "A-";
        } else if ($finalScore >= 75 && $finalScore < 77) {
            $grade = "B+";
        } else if ($finalScore >= 70 && $finalScore < 75) {
            $grade = "B";
        } else if ($finalScore >= 66 && $finalScore < 70) {
            $grade = "B-";
        } else if ($finalScore >= 61 && $finalScore < 66) {
            $grade = "C+";
        } else if ($finalScore >= 55 && $finalScore < 61) {
            $grade = "C";
        } else if ($finalScore >= 50 && $finalScore < 55) {
            $grade = "D+";
        } else if ($finalScore >= 40 && $finalScore < 50) {
            $grade = "D";
        }

        return Attribute::make(get: fn($value) => $grade);
    }
}
