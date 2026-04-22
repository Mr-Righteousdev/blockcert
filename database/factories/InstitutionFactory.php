<?php

namespace Database\Factories;

use App\Models\Institution;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Institution>
 */
class InstitutionFactory extends Factory
{
    protected $model = Institution::class;

    public function definition(): array
    {
        return [
            'name' => fake()->company(),
            'email' => fake()->companyEmail(),
            'country' => fake()->country(),
            'contact_name' => fake()->name(),
            'contact_email' => fake()->safeEmail(),
            'contact_phone' => fake()->phoneNumber(),
            'website' => fake()->url(),
            'address' => fake()->address(),
            'registration_number' => fake()->numerify('REG-####-UNI'),
            'verification_token' => null,
            'status' => Institution::STATUS_PENDING,
            'email_verified_at' => now(),
            'approved_at' => now(),
        ];
    }

    public function pendingVerification(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => Institution::STATUS_PENDING_VERIFICATION,
            'email_verified_at' => null,
        ]);
    }

    public function pending(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => Institution::STATUS_PENDING,
            'email_verified_at' => now(),
            'approved_at' => null,
        ]);
    }

    public function approved(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => Institution::STATUS_APPROVED,
            'email_verified_at' => now(),
            'approved_at' => now(),
        ]);
    }

    public function rejected(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => Institution::STATUS_REJECTED,
            'email_verified_at' => now(),
            'rejected_at' => now(),
            'rejection_reason' => fake()->sentence(),
        ]);
    }

    public function suspended(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => Institution::STATUS_SUSPENDED,
            'email_verified_at' => now(),
            'approved_at' => now(),
        ]);
    }
}
