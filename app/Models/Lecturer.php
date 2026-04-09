<?php

namespace App\Models;

use App\Models\Pkl\Supervisor as PklSupervisor;
use App\Models\Ta\Status;
use App\Models\Ta\Supervisor;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Lecturer extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $guarded = ['id', 'created_at', 'updated_at'];

    protected $appends = [
        'is_activated',
        'number_of_main_supervised_students',
        'number_of_secondary_supervised_students',
        'number_of_pkl_supervised_students',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function rank(): BelongsTo
    {
        return $this->belongsTo(Rank::class);
    }

    public function position(): BelongsTo
    {
        return $this->belongsTo(Position::class);
    }

    public function areas(): BelongsToMany
    {
        return $this->belongsToMany(Area::class);
    }

    public function supervisors(): HasMany
    {
        return $this->hasMany(Supervisor::class, 'lecturer_id');
    }

    protected function isActivated(): Attribute
    {
        return Attribute::make(get: fn($value) => $this->user->is_activated);
    }
    public function mainSupervisors(): HasMany
    {
        return $this->supervisors()->whereHas('ta', function($query){
            $query->whereIn('ta_status_id', Status::getStatusIds(['Proposal', 'Tugas Akhir']));
        })->where('role', 1);
    }

    public function secondarySupervisors(): HasMany
    {
        return $this->supervisors()->whereHas('ta', function($query){
            $query->whereIn('ta_status_id', Status::getStatusIds(['Proposal', 'Tugas Akhir']));
        })->where('role', 2);
    }

    public function areaOfInterests()
    {
        return $this->areas()->pluck('area_id')->toArray();
    }

    public function numberOfMainSupervisedStudents(): Attribute
    {
        return Attribute::make(get: fn($value) => $this->mainSupervisors()->count());
    }

    public function numberOfSecondarySupervisedStudents(): Attribute
    {
        return Attribute::make(get: fn($value) => $this->secondarySupervisors()->count());
    }

    // PKL
    public function pklSupervisors(): HasMany
    {
        return $this->hasMany(PklSupervisor::class, 'lecturer_id');
    }

    public function numberOfPklSupervisedStudents(): Attribute
    {
        return Attribute::make(get: fn($value) => $this->pklSupervisors()->count());
    }
}
