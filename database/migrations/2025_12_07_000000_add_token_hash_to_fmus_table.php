<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('fmus', function (Blueprint $table) {
            $table->string('token_hash', 255)->nullable()->index();
            $table->timestamp('token_expires_at')->nullable();
        });

        // SQLite: drop unique index first, then drop column
        \DB::statement('DROP INDEX IF EXISTS fmus_token_unique');
        Schema::table('fmus', function (Blueprint $table) {
            $table->dropColumn('token');
        });
    }

    public function down(): void
    {
        Schema::table('fmus', function (Blueprint $table) {
            $table->string('token', 255)->unique()->nullable();
        });
        \DB::statement('DROP INDEX IF EXISTS fmus_token_hash_index');
        Schema::table('fmus', function (Blueprint $table) {
            $table->dropColumn(['token_hash', 'token_expires_at']);
        });
    }
};