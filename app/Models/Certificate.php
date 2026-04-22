<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Certificate extends Model implements HasMedia
{
    use HasFactory, InteractsWithMedia;

    protected $fillable = [
        'batch_id',
        'institution_id',
        'student_name',
        'student_id_number',
        'programme',
        'award',
        'grade',
        'graduation_year',
        'certificate_hash',
        'qr_code_path',
        'status',
        'revoked_at',
        'revoked_reason',
    ];

    protected $casts = [
        'graduation_year' => 'integer',
        'revoked_at' => 'datetime',
    ];

    public function batch(): BelongsTo
    {
        return $this->belongsTo(CertificateBatch::class, 'batch_id');
    }

    public function institution(): BelongsTo
    {
        return $this->belongsTo(Institution::class);
    }

    public function verificationLogs(): HasMany
    {
        return $this->hasMany(VerificationLog::class);
    }

    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    public function isRevoked(): bool
    {
        return $this->status === 'revoked';
    }

    public function revoke(string $reason): void
    {
        $this->update([
            'status' => 'revoked',
            'revoked_at' => now(),
            'revoked_reason' => $reason,
        ]);
    }

    public static function generateHash(array $data): string
    {
        $stringToHash = implode('|', [
            $data['student_name'],
            $data['student_id_number'],
            $data['programme'],
            $data['award'],
            $data['grade'],
            $data['graduation_year'],
            $data['institution_id'],
            Str::random(16), // Add salt for additional security
        ]);

        return hash('sha256', $stringToHash);
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('qr_code')
            ->singleFile()
            ->acceptsMimeTypes(['image/png', 'image/svg+xml']);
    }

    public function getVerificationUrl(): string
    {
        return route('verify', ['hash' => $this->certificate_hash]);
    }
}
