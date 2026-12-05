<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Deleting a user must not fail when the user owns blogs, media, or ads.
 * Drops the restrictive FK on blogs/media/ads, makes user_id nullable,
 * and recreates the FK with ON DELETE SET NULL.
 */
return new class extends Migration
{
    public function up(): void
    {
        foreach (['blogs', 'media', 'ads'] as $table) {
            Schema::table($table, function (Blueprint $schema) {
                $schema->dropForeign(['user_id']);
            });
            Schema::table($table, function (Blueprint $schema) {
                $schema->unsignedBigInteger('user_id')->nullable()->change();
                $schema->foreign('user_id')->references('id')->on('users')->nullOnDelete();
            });
        }
    }

    public function down(): void
    {
        foreach (['blogs', 'media', 'ads'] as $table) {
            Schema::table($table, function (Blueprint $schema) {
                $schema->dropForeign(['user_id']);
            });
            Schema::table($table, function (Blueprint $schema) {
                $schema->unsignedBigInteger('user_id')->nullable(false)->change();
                $schema->foreign('user_id')->references('id')->on('users')->restrictOnDelete();
            });
        }
    }
};
