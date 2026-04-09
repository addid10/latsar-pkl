<?php

namespace App\Models;

use App\Models\Certification\CertificationStudent;
use App\Models\Pkl\Member;
use App\Models\Pkl\Watcher as PklWatcher;
use App\Models\Ta\Ta;
use App\Models\Ta\Watcher;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Student extends Model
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
        'ta_watch_count',
        'pkl_watch_count',
        'is_certified'
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function ta(): HasOne
    {
        return $this->hasOne(Ta::class)->where('is_failed', 0)->latest();
    }

    public function pklWatchers(): HasMany
    {
        return $this->hasMany(PklWatcher::class);
    }

    public function taWatchers(): HasMany
    {
        return $this->hasMany(Watcher::class);
    }

    public function member(): HasOne
    {
        return $this->hasOne(Member::class)->latest();
    }

    public function certifications(): HasMany
    {
        return $this->hasMany(CertificationStudent::class);
    }

    protected function isActivated(): Attribute
    {
        return Attribute::make(get: fn($value) => $this->user->is_activated);
    }

    protected function pklWatchCount(): Attribute
    {
        return Attribute::make(get: fn($value) => $this->pklWatchers->where('is_valid', 1)->count());
    }

    protected function taWatchCount(): Attribute
    {
        return Attribute::make(get: fn($value) => $this->taWatchers->where('is_valid', 1)->count());
    }

    protected function isCertified(): Attribute
    {
        return Attribute::make(get: fn($value) => $this->certifications->where('is_approved', 1)->count() >= 1 ? 1 : 0);
    }
}
