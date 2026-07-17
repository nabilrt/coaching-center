<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'role', 'role_id', 'phone', 'locale', 'is_active',
    'designation', 'qualification', 'joining_date', 'address', 'photo'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
            'joining_date' => 'date',
        ];
    }

    /**
     * The `role` string column (slug) shadows a same-named relation as a
     * property, so the Role relationship is exposed as `roleModel`.
     */
    public function roleModel(): BelongsTo
    {
        return $this->belongsTo(Role::class, 'role_id');
    }

    public function hasPermission(string $permission): bool
    {
        return (bool) $this->roleModel?->hasPermission($permission);
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin' || $this->hasPermission('*');
    }

    public function isTeacher(): bool
    {
        return $this->role === 'teacher';
    }

    public function subjects(): HasMany
    {
        return $this->hasMany(Subject::class, 'teacher_id');
    }

    public function batches(): HasMany
    {
        return $this->hasMany(Batch::class, 'teacher_id');
    }
}
