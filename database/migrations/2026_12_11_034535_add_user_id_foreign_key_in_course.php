<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('courses', 'user_id')) {
            Schema::table('courses', function (Blueprint $table) {
                $table->foreignId('user_id')->nullable()->after('id')->constrained()->cascadeOnDelete();
            });

            // Safely backfill existing courses to the first available user (prefer admin, else first user).
            $adminId = DB::table('users')->where('role', 'admin')->value('id');
            $fallbackId = $adminId ?: DB::table('users')->orderBy('id')->value('id');
            if ($fallbackId) {
                DB::table('courses')->whereNull('user_id')->update(['user_id' => $fallbackId]);
            }
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('courses', 'user_id')) {
            Schema::table('courses', function (Blueprint $table) {
                $table->dropForeign(['user_id']);
                $table->dropColumn('user_id');
            });
        }
    }
};
