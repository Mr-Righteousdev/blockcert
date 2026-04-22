<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('institutions', function (Blueprint $table) {
            $table->string('contact_name')->after('name');
            $table->string('contact_email')->after('contact_name');
            $table->string('contact_phone')->after('contact_email');
            $table->string('website')->nullable()->after('country');
            $table->text('address')->nullable()->after('website');
            $table->string('registration_number')->nullable()->after('address');
            $table->string('verification_token', 16)->unique()->nullable()->after('registration_number');
            $table->timestamp('email_verified_at')->nullable()->after('verification_token');
            $table->timestamp('rejected_at')->nullable()->after('email_verified_at');
            $table->text('rejection_reason')->nullable()->after('rejected_at');

            $table->dropColumn('logo_path');
        });
    }

    public function down(): void
    {
        Schema::table('institutions', function (Blueprint $table) {
            $table->string('logo_path')->nullable()->after('country');

            $table->dropColumn([
                'contact_name',
                'contact_email',
                'contact_phone',
                'website',
                'address',
                'registration_number',
                'verification_token',
                'email_verified_at',
                'rejected_at',
                'rejection_reason',
            ]);
        });
    }
};
