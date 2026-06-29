<?php

namespace App\Models;

use App\Support\Permissions;
use Filament\Models\Contracts\FilamentUser;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Jeffgreco13\FilamentBreezy\Traits\TwoFactorAuthenticatable;

class User extends Authenticatable implements FilamentUser
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, TwoFactorAuthenticatable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'locale',
    ];
    /**
     * Get the articles for the user.
     */
    public function articles()
    {
        return $this->hasMany(Article::class);
    }

    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class, 'user_role')->withTimestamps();
    }
    /**
     * eager loading dinamic prevent N+1 query
     */
    public function hasRole(string $role): bool
    {
        if ($this->role === $role) {
            return true;
        }

        if (!$this->relationLoaded('roles')) {
            $this->loadMissing('roles');
        }

        return $this->roles->contains(fn (Role $assignedRole) => $assignedRole->name === $role);
    }

    public function hasPermission(string $permission): bool
    {
        if ($this->isAdmin()) {
            return true;
        }

        if (!$this->relationLoaded('roles')) {
            $this->loadMissing('roles.permissions');
        }

        if ($this->roles->contains(fn (Role $role) => $role->permissions->contains('name', $permission))) {
            return true;
        }

        // Fallback for legacy single-role authorization until migration is complete.
        return match ($this->role) {
            'editor' => in_array($permission, [
                Permissions::ARTICLE_VIEW_ANY,
                Permissions::ARTICLE_VIEW_OWN,
                Permissions::ARTICLE_CREATE,
                Permissions::ARTICLE_UPDATE_ANY,
                Permissions::ARTICLE_UPDATE_OWN,
                Permissions::ARTICLE_SUBMIT,
                Permissions::ARTICLE_REVIEW,
                Permissions::ARTICLE_APPROVE,
                Permissions::CATEGORY_MANAGE,
                Permissions::TAG_MANAGE,
                Permissions::AD_MANAGE,
                Permissions::AUDIT_VIEW,
                Permissions::WORKFLOW_MANAGE,
            ], true),
            'writer' => in_array($permission, [
                Permissions::ARTICLE_VIEW_OWN,
                Permissions::ARTICLE_CREATE,
                Permissions::ARTICLE_UPDATE_OWN,
                Permissions::ARTICLE_SUBMIT,
            ], true),
            'user' => $permission === Permissions::ARTICLE_VIEW_ANY,
            default => false,
        };
    }

    /**
     * Check if user is admin
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * Check if user is editor
     */
    public function isEditor(): bool
    {
        return $this->role === 'editor';
    }

    /**
     * Check if user is writer
     */
    public function isWriter(): bool
    {
        return $this->role === 'writer';
    }

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'locale' => 'string',
        ];
    }

    /**
     * Determine if the user can access the Filament admin panel.
     */
    public function canAccessPanel(\Filament\Panel $panel): bool
    {
        return $this->hasRole('admin') || $this->hasRole('editor') || $this->hasRole('writer');
    }
}
