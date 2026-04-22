<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Institution extends Model implements HasMedia
{
    use HasFactory, InteractsWithMedia;

    public const STATUS_PENDING_VERIFICATION = 'pending_verification';

    public const STATUS_PENDING = 'pending';

    public const STATUS_APPROVED = 'approved';

    public const STATUS_REJECTED = 'rejected';

    public const STATUS_SUSPENDED = 'suspended';

    protected $fillable = [
        'name',
        'email',
        'country',
        'contact_name',
        'contact_email',
        'contact_phone',
        'website',
        'address',
        'registration_number',
        'verification_token',
        'status',
        'email_verified_at',
        'approved_at',
        'rejected_at',
        'rejection_reason',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'approved_at' => 'datetime',
            'rejected_at' => 'datetime',
        ];
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function contactUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'email', 'contact_email');
    }

    public function getContactUser(): ?User
    {
        return User::where('email', $this->contact_email)->first();
    }

    public function certificateBatches(): HasMany
    {
        return $this->hasMany(CertificateBatch::class);
    }

    public function certificates(): HasMany
    {
        return $this->hasMany(Certificate::class);
    }

    public function signers()
    {
        return $this->users()->where('role', 'signer');
    }

    public function isVerifiedEmail(): bool
    {
        return $this->email_verified_at !== null;
    }

    public function isPendingVerification(): bool
    {
        return $this->status === self::STATUS_PENDING_VERIFICATION;
    }

    public function isPending(): bool
    {
        return $this->status === self::STATUS_PENDING;
    }

    public function isApproved(): bool
    {
        return $this->status === self::STATUS_APPROVED;
    }

    public function isRejected(): bool
    {
        return $this->status === self::STATUS_REJECTED;
    }

    public function isSuspended(): bool
    {
        return $this->status === self::STATUS_SUSPENDED;
    }

    public function isAwaitingApproval(): bool
    {
        return $this->isPendingVerification() || $this->isPending();
    }

    public function canIssueCertificates(): bool
    {
        return $this->isApproved();
    }

    public function markAsVerified(): void
    {
        $this->update([
            'status' => self::STATUS_PENDING,
            'email_verified_at' => now(),
        ]);
    }

    public function approve(): void
    {
        $this->update([
            'status' => self::STATUS_APPROVED,
            'approved_at' => now(),
        ]);
    }

    public function reject(string $reason): void
    {
        $this->update([
            'status' => self::STATUS_REJECTED,
            'rejected_at' => now(),
            'rejection_reason' => $reason,
        ]);
    }

    public function suspend(): void
    {
        $this->update([
            'status' => self::STATUS_SUSPENDED,
        ]);
    }

    public function reactivate(): void
    {
        $this->update([
            'status' => self::STATUS_APPROVED,
        ]);
    }

    public function generateVerificationToken(): string
    {
        $token = Str::random(16);

        $this->update(['verification_token' => $token]);

        return $token;
    }

    public function clearVerificationToken(): void
    {
        $this->update(['verification_token' => null]);
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('logo')
            ->singleFile()
            ->acceptsMimeTypes(['image/jpeg', 'image/png', 'image/svg+xml']);
    }

    public function getDetailsHashAttribute(): string
    {
        return $this->verification_token ?? Str::random(16);
    }

    public function scopePending($query)
    {
        return $query->where('status', self::STATUS_PENDING);
    }

    public function scopePendingVerification($query)
    {
        return $query->where('status', self::STATUS_PENDING_VERIFICATION);
    }

    public function scopeApproved($query)
    {
        return $query->where('status', self::STATUS_APPROVED);
    }

    public function scopeAwaitingApproval($query)
    {
        return $query->whereIn('status', [self::STATUS_PENDING_VERIFICATION, self::STATUS_PENDING]);
    }
}
