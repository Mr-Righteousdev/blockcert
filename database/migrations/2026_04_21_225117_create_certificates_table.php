<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('certificates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('batch_id')->nullable()->constrained('certificate_batches')->cascadeOnDelete();
            $table->foreignId('institution_id')->constrained()->cascadeOnDelete();
            $table->string('student_name');
            $table->string('student_id_number');
            $table->string('programme');
            $table->string('award');
            $table->string('grade');
            $table->year('graduation_year');
            $table->string('certificate_hash')->unique();
            $table->string('qr_code_path')->nullable();
            $table->enum('status', ['active', 'revoked'])->default('active');
            $table->timestamp('revoked_at')->nullable();
            $table->text('revoked_reason')->nullable();
            $table->timestamps();

            $table->index('certificate_hash');
            $table->index('student_id_number');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('certificates');
    }
};
