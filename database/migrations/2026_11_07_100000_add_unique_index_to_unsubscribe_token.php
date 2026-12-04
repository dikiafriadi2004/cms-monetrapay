<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Backfill missing permanent unsubscribe tokens before enforcing uniqueness
        \DB::table('newsletter_subscribers')
            ->whereNull('unsubscribe_token')
            ->orderBy('id')
            ->each(function ($row) {
                \DB::table('newsletter_subscribers')
                    ->where('id', $row->id)
                    ->whereNull('unsubscribe_token')
                    ->update(['unsubscribe_token' => \Illuminate\Support\Str::random(64)]);
            });

        Schema::table('newsletter_subscribers', function (Blueprint $table) {
            $table->unique('unsubscribe_token');
        });
    }

    public function down(): void
    {
        Schema::table('newsletter_subscribers', function (Blueprint $table) {
            $table->dropUnique(['unsubscribe_token']);
        });
    }
};
