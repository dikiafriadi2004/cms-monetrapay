<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contact_replies', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('contact_submission_id');
            $table->foreign('contact_submission_id')
                  ->references('id')->on('contact_submissions')
                  ->onDelete('cascade');
            $table->enum('direction', ['inbound', 'outbound']);
            $table->text('message');
            $table->string('sender_name');
            $table->string('sender_email')->nullable();
            $table->unsignedBigInteger('sent_by_user_id')->nullable();
            $table->foreign('sent_by_user_id')
                  ->references('id')->on('users')
                  ->onDelete('set null');
            $table->timestamp('created_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contact_replies');
    }
};
