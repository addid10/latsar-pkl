<?php

namespace App\Models\Pkl;

use App\Models\AcademicYear;
use App\Helpers\DateHelper;
use App\Models\Pkl\Document;
use App\Models\Pkl\MemberRole;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pkl extends Model
{
    use HasFactory;

    protected $appends = [
        'start_date_convert',
        'student_leader',
        'life_time',
        'member_not_approve_count',
        'path_id',
        'can_submit_seminar',
    ];

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $guarded = ['id', 'created_at', 'updated_at'];

    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(AcademicYear::class);
    }

    public function members(): HasMany
    {
        return $this->hasMany(Member::class, 'pkl_id');
    }

    public function document(): HasOne
    {
        return $this->hasOne(MemberDocument::class, 'pkl_id')
        ->where('pkl_document_id', Document::getDocumentId('Surat Balasan PKL'));
    }

    public function pklDocument(): HasOne
    {
        return $this->hasOne(MemberDocument::class, 'pkl_id')
        ->where('pkl_document_id', Document::getDocumentId('Dokumen PKL'));
    }

    public function place(): HasOne
    {
        return $this->hasOne(Place::class, 'pkl_id');
    }

    public function supervisor(): HasOne
    {
        return $this->hasOne(Supervisor::class, 'pkl_id');
    }

    public function examiners(): HasMany
    {
        return $this->hasMany(Examiner::class, 'pkl_id')
        ->orderByRaw('FIELD(role, "Ketua", "Ketua Penguji", "Pembimbing", "Penguji 1")');
    }

    public function progresses(): HasMany
    {
        return $this->hasMany(Progress::class, 'pkl_id');
    }

    public function seminar(): HasOne
    {
        return $this->hasOne(Seminar::class)->whereIn('is_finished', [0, 1])->latest();
    }

    public function canSeminar(): HasOne
    {
        return $this->hasOne(CanSeminar::class);
    }

    public function isApproved(): bool
    {
        if($this->is_coordinator_approved === 1) return true;

        return false;
    }

    protected function memberNotApproveCount(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => $this->members->where('is_accepted', 0)->count()
        );
    }

    public function haveMemberNotApprove(): bool
    {
        if(! $this->members->where('is_accepted', 0)->isEmpty()) return true;

        return false;
    }

    protected function studentLeader(): Attribute
    {
        return Attribute::make(get: fn($value) => $this->members->where('pkl_member_role_id', MemberRole::getRoleId('Ketua'))->first());
    }

    protected function pathId(): Attribute
    {
        return Attribute::make(get: fn($value) => $this->members->where('pkl_member_role_id', MemberRole::getRoleId('Ketua'))->first()->pkl_path_id);
    }

    protected function startDateConvert(): Attribute
    {
        return Attribute::make(get: fn($value) => (new DateHelper)->convertToHumanDateWithoutDayName($this->start_date));
    }

    protected function lifeTime(): Attribute
    {
        $created = new Carbon($this->created_at);
        $now = Carbon::now();

        return Attribute::make(get: fn($value) => $created->diffInDays($now));
    }

    public function hasSubmittedSeminar(): bool
    {
        if($this->pklDocument) return true;
        return false;
    }

    public function isProgressQualify(): bool
    {
        $progress = $this->progresses->count();
        if($progress < 10) return false;

        return true;
    }

    public function canSubmitSeminar(): Attribute
    {
        $progress = $this->progresses->count();

        $canSeminar = 0;
        if($progress >= 10) $canSeminar = 1;
        if($this->canSeminar) $canSeminar = 1;

        return Attribute::make(get: fn($value) => $canSeminar);
    }
}
