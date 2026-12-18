<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bb_mobile_money_profiles', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->unique();
            $table->string('provider', 32); // orange_money, btc_smega, mascom_myzaka
            $table->string('msisdn', 20);   // Normalized +2677XXXXXXX
            $table->string('account_holder_name', 120);
            $table->boolean('is_verified')->default(false);
            $table->timestamp('verified_at')->nullable();
            $table->timestamps();
        });

        Schema::create('bb_mobile_money_transfers', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->index();
            $table->string('reference', 40)->unique();
            $table->string('idempotency_key', 100)->unique();
            $table->string('provider', 32);
            $table->string('msisdn', 20);
            $table->bigInteger('amount_minor');
            $table->string('currency', 8)->default('BWP');
            $table->string('olympus_payout_id', 100)->nullable()->index();
            $table->string('status', 24)->default('pending')->index(); // pending, processing, completed, failed
            $table->string('failure_reason', 255)->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bb_mobile_money_transfers');
        Schema::dropIfExists('bb_mobile_money_profiles');
    }
};
