<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable([
    'name', 'email', 'password', 'role_id', 'branch_id', 'phone', 'avatar',
    'position', 'department', 'bio', 'is_active', 'last_login_at',
])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'last_login_at' => 'datetime',
            'is_active' => 'boolean',
            'password' => 'hashed',
        ];
    }

    // ---------------- Relationships ----------------

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function client(): HasOne
    {
        return $this->hasOne(Client::class);
    }

    public function attorney(): HasOne
    {
        return $this->hasOne(Attorney::class);
    }

    public function matters(): BelongsToMany
    {
        return $this->belongsToMany(Matter::class)->withPivot('role_on_matter');
    }

    public function ledMatters(): HasMany
    {
        return $this->hasMany(Matter::class, 'lead_lawyer_id');
    }

    public function assignedTasks(): HasMany
    {
        return $this->hasMany(Task::class, 'assigned_to');
    }

    public function notifications_feed(): HasMany
    {
        return $this->hasMany(NotificationFeed::class)->latest();
    }

    // ---------------- RBAC helpers ----------------

    public function hasRole(string|array $names): bool
    {
        $role = optional($this->role)->name;
        return in_array($role, (array) $names, true);
    }

    public function isSuperAdmin(): bool
    {
        return $this->hasRole('super-admin');
    }

    public function isAdmin(): bool
    {
        return $this->hasRole(['super-admin', 'admin']);
    }

    public function isStaffMember(): bool
    {
        return $this->hasRole(['super-admin', 'admin', 'lawyer', 'staff']);
    }

    public function isClient(): bool
    {
        return $this->hasRole('client');
    }

    public function hasPermission(string $permission): bool
    {
        if ($this->isSuperAdmin()) {
            return true;
        }
        $role = $this->role;
        if (! $role) {
            return false;
        }
        return $role->permissions()->where('name', $permission)->exists();
    }
}
