<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('contact_replies', function (Blueprint $table) {
            // Make created_at NOT NULL with current timestamp default
            $table->timestamp('created_at')->useCurrent()->nullable(false)->change();

            // Add composite index for fast thread queries
            $table->index(['contact_submission_id', 'created_at'], 'contact_replies_submission_created_idx');
        });
    }

    public function down(): void
    {
        Schema::table('contact_replies', function (Blueprint $table) {
            $table->dropIndex('contact_replies_submission_created_idx');
            $table->timestamp('created_at')->nullable()->change();
        });
    }
};
