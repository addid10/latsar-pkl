<?php

namespace App\Models\Ta;

use App\Helpers\DateHelper;
use App\Models\Area;
use App\Models\Student;
use App\Models\Ta\Status;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Ta extends Model
{
    use HasFactory;

    protected $appends = [
        'main_supervisor',
        'main_supervisor_id',
        'main_supervisor_user_id',
        'main_supervisor_agreement',
        'secondary_supervisor',
        'secondary_supervisor_id',
        'secondary_supervisor_user_id',
        'secondary_supervisor_agreement',
        'supervisor_count',
        'start_date_convert',
        'life_time',
        'can_submit_seminar',
        'progress_percentage',
    ];

    protected $guarded = ['id', 'created_at', 'updated_at'];

    public function log(): HasOne
    {
        return $this->hasOne(Log::class)->latest();
    }

    public function previousLog(): HasOne
    {
        return $this->hasOne(Log::class)->orderBy('ta_id', 'DESC')->skip(1)->take(1);
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class, 'student_id');
    }

    public function status(): BelongsTo
    {
        return $this->belongsTo(Status::class, 'ta_status_id');
    }

    public function supervisors(): HasMany
    {
        return $this->hasMany(Supervisor::class, 'ta_id');
    }

    public function areas(): BelongsToMany
    {
        return $this->belongsToMany(Area::class, 'area_ta', 'ta_id');
    }

    public function mainSupervisor(): Attribute
    {
        return Attribute::make(get: fn($value) => $this->supervisors()->with('lecturer.user')->where('role', 1)->first()->lecturer->user->full_name);
    }

    public function mainSupervisorId(): Attribute
    {
        return Attribute::make(get: fn($value) => $this->supervisors()->with('lecturer')->where('role', 1)->first()->lecturer->id);
    }

    public function mainSupervisorUserId(): Attribute
    {
        return Attribute::make(get: fn($value) => $this->supervisors()->with('lecturer')->where('role', 1)->first()->lecturer->user_id);
    }

    public function mainSupervisorAgreement(): Attribute
    {
        return Attribute::make(get: fn($value) => $this->supervisors()->where('role', 1)->first()->is_approved);
    }

    /**
     * @return Attribute
     * Convert date
     */
    protected function startDateConvert(): Attribute
    {
        return Attribute::make(get: fn($value) => (new DateHelper)->convertToHumanDateWithoutDayName($this->log->created_at));
    }

    protected function lifeTime(): Attribute
    {
        $created = new Carbon($this->log->created_at);
        $now = Carbon::now();

        return Attribute::make(get: fn($value) => $created->diffInDays($now));
    }

    protected function progressPercentage(): Attribute
    {
        $progressPercentage = ((float)$this->log->progresses->count()/5)*100;
        return Attribute::make(get: fn($value) => $progressPercentage);
    }

    public function secondarySupervisor(): Attribute
    {
        $secondarySupervisorName = '';
        $supervisor = $this->supervisors()->with('lecturer.user')->where('role', 2)->first();
        if ($supervisor) $secondarySupervisorName = $supervisor->lecturer->user->full_name;
        return Attribute::make(get: fn($value) => $secondarySupervisorName);
    }

    public function secondarySupervisorId(): Attribute
    {
        $secondarySupervisorId = '';
        $supervisor = $this->supervisors()->with('lecturer')->where('role', 2)->first();
        if ($supervisor) $secondarySupervisorId = $supervisor->lecturer->id;
        return Attribute::make(get: fn($value) => $secondarySupervisorId);
    }

    public function secondarySupervisorUserId(): Attribute
    {
        $secondarySupervisorUserId = '';
        $supervisor = $this->supervisors()->with('lecturer')->where('role', 2)->first();
        if ($supervisor) $secondarySupervisorUserId = $supervisor->lecturer->user_id;
        return Attribute::make(get: fn($value) => $secondarySupervisorUserId);
    }


    public function secondarySupervisorAgreement(): Attribute
    {
        $secondarySupervisorName = '';
        $supervisor = $this->supervisors()->where('role', 2)->first();
        if ($supervisor) $secondarySupervisorName = $supervisor->is_approved;
        return Attribute::make(get: fn($value) => $secondarySupervisorName);
    }

    public function supervisorCount(): Attribute
    {
        return Attribute::make(get: fn($value) => $this->supervisors()->count());
    }


    public function topics()
    {
        return $this->areas()->pluck('area_id')->toArray();
    }

    public function hasStatus(string $statusName): bool
    {
        if ($this->status->name === $statusName) return true;

        return false;
    }

    public function isPraProposal(): bool
    {
        return $this->hasStatus('Pra Proposal');
    }

    public function isProposal(): bool
    {
        return $this->hasStatus('Proposal');
    }

    public function isFinalProject(): bool
    {
        return $this->hasStatus('Tugas Akhir');
    }


    public function hasSubmittedPraProposal(): bool
    {
        return $this->where('is_failed', 0)->exists();
    }

    public function hasSubmittedSeminar(): bool
    {
        if($this->log->document) return true;

        return false;
    }

    public function hasApprovedSupervisors(): bool
    {
        $supervisors = $this->supervisors()->get();
        foreach($supervisors as $supervisor) if($supervisor->is_approved !== 1) return false;

        return true;
    }

    public function hasApprovedSupervisor(): bool
    {
        $supervisors = $this->supervisors()->get();
        foreach($supervisors as $supervisor) if($supervisor->is_approved == 1) return true;

        return false;
    }

    public function isProgressQualify(): bool
    {
        $progress = $this->log->progresses->count();
        if($progress < 5) return false;

        return true;
    }

    public function canSubmitSeminar(): Attribute
    {
        $progress = $this->log->progresses->count();
        $watcherCount = $this->student->pkl_watch_count;
        if ($this->status->name === "Tugas Akhir") $watcherCount = $this->student->ta_watch_count;

        $isFinishedPkl = $this->student->is_finished_pkl;

        $canSeminar = 0;

        if($progress >= 5 && $watcherCount > 1 && $isFinishedPkl == 1) $canSeminar = 1;

        if($this->log->canSeminar) $canSeminar = 1;

        return Attribute::make(get: fn($value) => $canSeminar);
    }
}
