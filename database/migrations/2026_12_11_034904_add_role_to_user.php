<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Duplicate of 2026_12_11_033817_add_role_to_user.php; kept as no-op for migration history safety.
        if (!Schema::hasColumn('users', 'role')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('role')->default('user')->after('password');
            });
        }
    }

    public function down(): void
    {
        // No-op: column managed by 2026_12_11_033817_add_role_to_user.php
    }
};
