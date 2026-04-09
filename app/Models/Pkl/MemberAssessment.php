<?php

namespace App\Models\Pkl;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MemberAssessment extends Model
{
    use HasFactory;

    protected $appends = [
        'total_score',
        'examiner_role_level',
        'examiner_total_score'
    ];

    protected $table = 'pkl_member_assessments';

    protected $guarded = ['id', 'created_at', 'updated_at'];

    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class, 'pkl_member_id');
    }

    public function newsReport(): BelongsTo
    {
        return $this->belongsTo(NewsReport::class, 'pkl_news_report_id');
    }

    public function examiner(): BelongsTo
    {
        return $this->belongsTo(Examiner::class, 'pkl_examiner_id');
    }

    protected function examinerRoleLevel(): Attribute
    {
        $role = $this->examiner->role;
        if ($role === "Ketua" || $role === "Ketua Penguji") {
            $level = 1;
        } elseif ($role === "Pembimbing") {
            $level = 2;
        } else {
            $level = 3;
        }
        return Attribute::make(get: fn($value) => $level);
    }

    protected function totalScore(): Attribute
    {
        if (empty($this->role_score) || empty($this->task_score)) return Attribute::make(get: fn($value) => 0);
        $totalScore = $this->task_score + $this->role_score;

        return Attribute::make(get: fn($value) => $totalScore);
    }

    protected function examinerTotalScore(): Attribute
    {
        if (empty($this->role_score) || empty($this->task_score)) return Attribute::make(get: fn($value) => 0);
        $individualScore = $this->task_score + $this->role_score;
        $groupScore = $this->newsReport->group_score;

        $averageScore = ($individualScore * 0.5) + ($groupScore * 0.5);

        return Attribute::make(get: fn($value) => $averageScore);
    }
}
