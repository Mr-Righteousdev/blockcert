<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('certificates', function (Blueprint $table) {
            $table->timestamp('issued_at')->nullable()->after('revoked_reason');
            $table->string('pdf_path')->nullable()->after('issued_at');
            $table->enum('status', ['pending', 'active', 'flagged', 'revoked'])->default('pending')->change();
        });
    }

    public function down(): void
    {
        Schema::table('certificates', function (Blueprint $table) {
            $table->dropColumn([
                'issued_at',
                'pdf_path',
            ]);
            $table->enum('status', ['active', 'revoked'])->default('active')->change();
        });
    }
};
