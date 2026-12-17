<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bb_email_audit_logs', function (Blueprint $table) {
            $table->id();
            $table->string('idempotency_key', 120)->unique();
            $table->string('event_type', 64)->index();
            $table->string('mailable', 120);
            $table->unsignedBigInteger('user_id')->nullable()->index();
            $table->string('booking_ref', 64)->nullable()->index();
            $table->string('olympus_event_id', 100)->nullable()->index();
            $table->string('olympus_tx_ref', 100)->nullable()->index();
            $table->string('from_email', 160);
            $table->string('to_email', 160)->index();
            $table->json('bcc_emails')->nullable();
            $table->string('reply_to', 160)->nullable();
            $table->string('subject', 255);
            $table->string('status', 24)->default('queued')->index(); // queued, sent, failed
            $table->text('error_message')->nullable();
            $table->timestamp('sent_at')->nullable();
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bb_email_audit_logs');
    }
};
