<?php

namespace App\Models\Pkl;

use App\Models\Lecturer;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Examiner extends Model
{
    use HasFactory;

    protected $appends = [
        'signature_file',
        'has_scored'
    ];

    protected $table = 'pkl_examiners';

    protected $guarded = ['id', 'created_at', 'updated_at'];

    public function lecturer(): BelongsTo
    {
        return $this->belongsTo(Lecturer::class);
    }

    public function pkl(): BelongsTo
    {
        return $this->belongsTo(Pkl::class);
    }

    public function assessment(): HasOne
    {
        return $this->hasOne(Assessment::class, 'pkl_examiner_id');
    }

    public function memberAssessments(): HasMany
    {
        return $this->hasMany(MemberAssessment::class, 'pkl_examiner_id');
    }

    public function signature(): HasOne
    {
        return $this->hasOne(NewsReportExaminerSignature::class, 'pkl_examiner_id');
    }

    public function revision(): HasOne
    {
        return $this->hasOne(Revision::class, 'pkl_examiner_id');
    }

    protected function hasScored(): Attribute
    {
        if (empty($this->assessment) && $this->memberAssessments->isEmpty()) return Attribute::make(get: fn($value) => 0);
        return Attribute::make(get: fn($value) => 1);
    }

    protected function signatureFile(): Attribute
    {
        if (empty($this->signature)) return Attribute::make(get: fn($value) => null);

        return Attribute::make(get: fn($value) => asset('storage/' . $this->signature->signature_file));
    }

}
