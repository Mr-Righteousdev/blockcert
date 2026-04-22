<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable implements HasMedia
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    use HasRoles;
    use InteractsWithMedia;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'institution_id',
        'role',
        'theme_preference',
    ];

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
        ];
    }

    /**
     * Get the user's initials
     */
    public function initials(): string
    {
        return Str::of($this->name)
            ->explode(' ')
            ->map(fn (string $name) => Str::of($name)->substr(0, 1))
            ->implode('');
    }

    public function redirectTo(): string
    {
        return match (true) {
            $this->isSuperAdmin() || $this->hasRole('admin') => '/admin/',
            $this->isInstitutionAdmin() => '/institution/dashboard',
            $this->isSigner() => '/institution/pending-approvals',
            default => '/',
        };
    }

    public function institution(): BelongsTo
    {
        return $this->belongsTo(Institution::class);
    }

    public function createdBatches(): HasMany
    {
        return $this->hasMany(CertificateBatch::class, 'created_by');
    }

    public function batchApprovals(): HasMany
    {
        return $this->hasMany(BatchApproval::class, 'signer_id');
    }

    public function isSuperAdmin(): bool
    {
        return $this->role === 'super_admin';
    }

    public function isInstitutionAdmin(): bool
    {
        return $this->role === 'institution_admin';
    }

    public function isSigner(): bool
    {
        return $this->role === 'signer';
    }

    public function canApproveBatches(): bool
    {
        return $this->isInstitutionAdmin() || $this->isSigner();
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('profile_photo')
            ->singleFile()
            ->useDisk('public')
            ->acceptsMimeTypes(['image/jpeg', 'image/png', 'image/jpg', 'image/webp']);
    }

    public function registerMediaConversions(?Media $media = null): void
    {
        $this->addMediaConversion('thumb')
            ->width(100)
            ->height(100)
            ->sharpen(10)
            ->nonOptimized()
            ->performOnCollections('profile_photo');

        $this->addMediaConversion('medium')
            ->width(300)
            ->height(300)
            ->sharpen(5)
            ->nonOptimized()
            ->performOnCollections('profile_photo');
    }

    /**
     * Get user's profile photo URL
     */
    public function getProfilePhotoUrlAttribute(): ?string
    {
        return $this->getFirstMediaUrl('profile_photo');
    }

    /**
     * Get user's profile photo thumbnail URL
     */
    public function getProfilePhotoThumbUrlAttribute(): ?string
    {
        return $this->getFirstMediaUrl('profile_photo', 'thumb') ?: asset('images/default-avatar-thumb.png');
    }

    /**
     * Check if user has profile photo
     */
    public function hasProfilePhoto(): bool
    {
        return $this->getFirstMedia('profile_photo') !== null;
    }
}
