<?php

namespace App\Models;

use App\Models\Role;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $appends = [
        'image_profile'
    ];

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $guarded = ['id', 'created_at', 'updated_at'];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class);
    }

    public function selectedRoles(): array
    {
        return $this->roles()->pluck('role_id')->toArray();
    }

    public function student(): HasOne
    {
        return $this->hasOne(Student::class);
    }

    public function lecturer(): HasOne
    {
        return $this->hasOne(Lecturer::class);
    }

    public function hasRole(string $roleName): bool
    {
        foreach ($this->roles as $role) if ($role->name === $roleName) return true;

        return false;
    }

    public function isLecturer(): bool
    {
        return $this->hasRole('Dosen');
    }

    public function isAdmin(): bool
    {
        return $this->hasRole('Admin');
    }

    public function isStudent(): bool
    {
        return $this->hasRole('Mahasiswa');
    }

    public function isCoordinatorTA(): bool
    {
        return $this->hasRole('Koordinator TA');
    }

    public function isCoordinatorPKL(): bool
    {
        return $this->hasRole('Koordinator PKL');
    }

    public function getCoordinatorTa(): Model|Builder|User
    {
        return $this->whereHas('roles', fn(Builder $query) => $query->whereName('Koordinator TA'))->firstOrFail();
    }

    protected function imageProfile(): Attribute
    {
        return Attribute::make(get: fn($value) => $this->image === null ? asset('img/avatars/blank.png')
            : asset('storage/' . $this->image));
    }

    public function notifications(): HasMany
    {
        return $this->hasMany(NotificationUser::class);
    }

    public function notificationLists()
    {
        return $this->notifications()->with(['user', 'notification'])->orderBy('created_at', 'DESC')->limit(3)->get();
    }

    public function notificationCount()
    {
        return $this->notifications()->where('is_read', 0)->count();
    }

    public static function getAdmin(): array
    {
        return self::whereHas('roles', fn(Builder $query) => $query->whereIn('role_id', Role::getRoleIds(['Admin'])))->pluck('id')->toArray();
    }

    public static function getAdminTA(): array
    {
        return self::whereHas('roles', fn(Builder $query) => $query->whereIn('role_id', Role::getRoleIds(['Admin', 'Koordinator TA'])))->pluck('id')->toArray();
    }

    public static function getAdminPkl(): array
    {
        return self::whereHas('roles', fn(Builder $query) => $query->whereIn('role_id', Role::getRoleIds(['Admin', 'Koordinator PKL'])))->pluck('id')->toArray();
    }

    public static function getDepartmentCoordinator()
    {
        return self::with('lecturer')->whereHas('roles', fn(Builder $query) => $query->where('role_id', Role::getRoleId(['Koordinator Program Studi'])))->first();
    }
}
