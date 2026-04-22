<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CertificateBatch extends Model
{
    use HasFactory;

    public const STATUS_PENDING = 'pending';

    public const STATUS_PENDING_REVIEW = 'pending_review';

    public const STATUS_APPROVED = 'approved';

    public const STATUS_REJECTED = 'rejected';

    protected $fillable = [
        'institution_id',
        'created_by',
        'label',
        'batch_number',
        'file_path',
        'total_count',
        'processed_count',
        'status',
        'required_approvals',
        'approvals_count',
        'issued_at',
        'required_signatures',
        'current_signatures',
        'signature_required',
    ];

    protected function casts(): array
    {
        return [
            'issued_at' => 'datetime',
        ];
    }

    public function institution(): BelongsTo
    {
        return $this->belongsTo(Institution::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function approvals(): HasMany
    {
        return $this->hasMany(BatchApproval::class, 'batch_id');
    }

    public function certificates(): HasMany
    {
        return $this->hasMany(Certificate::class, 'batch_id');
    }

    public function signatures(): HasMany
    {
        return $this->hasMany(BatchSignature::class, 'batch_id');
    }

    public function signers(): HasMany
    {
        return $this->hasManyThrough(User::class, BatchSignature::class, 'batch_id', 'id', 'id', 'signer_id');
    }

    public function isPending(): bool
    {
        return $this->status === self::STATUS_PENDING;
    }

    public function isPendingReview(): bool
    {
        return $this->status === self::STATUS_PENDING_REVIEW;
    }

    public function isApproved(): bool
    {
        return $this->status === self::STATUS_APPROVED;
    }

    public function isRejected(): bool
    {
        return $this->status === self::STATUS_REJECTED;
    }

    public function isPendingSignatures(): bool
    {
        return $this->signature_required && ! $this->hasQuorum();
    }

    public function hasQuorum(): bool
    {
        return $this->current_signatures >= $this->required_signatures;
    }

    public function hasSignatureFrom(User $user): bool
    {
        return $this->signatures()->where('signer_id', $user->id)->exists();
    }

    public function getSignerProgressAttribute(): string
    {
        return "{$this->current_signatures} of {$this->required_signatures} approved";
    }

    public function requireSignatures(int $required = 1): self
    {
        $this->update([
            'signature_required' => true,
            'required_signatures' => $required,
            'status' => self::STATUS_PENDING_REVIEW,
        ]);

        return $this;
    }

    public function addSignature(User $signer): void
    {
        if ($this->hasSignatureFrom($signer)) {
            return;
        }

        $this->signatures()->create([
            'signer_id' => $signer->id,
            'signed_at' => now(),
        ]);

        $this->increment('current_signatures');

        if ($this->hasQuorum()) {
            $this->approve();
        }
    }

    public function approve(): void
    {
        $this->certificates()->update([
            'status' => 'active',
            'issued_at' => now(),
        ]);

        $this->update([
            'status' => self::STATUS_APPROVED,
            'issued_at' => now(),
        ]);
    }

    public function reject(): void
    {
        $this->update([
            'status' => self::STATUS_REJECTED,
        ]);
    }

    public function isFullyApproved(): bool
    {
        return $this->approvals_count >= $this->required_approvals;
    }
}
