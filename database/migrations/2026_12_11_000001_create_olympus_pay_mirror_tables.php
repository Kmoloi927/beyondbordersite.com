<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Owned operational link table (Beyond Borders -> Olympus Pay payment links)
        Schema::create('olympus_links', function (Blueprint $table) {
            $table->uuid('payment_link_id')->primary();
            $table->string('booking_id', 128)->index();
            $table->unsignedBigInteger('user_id')->nullable()->index();
            $table->text('pay_url');
            $table->bigInteger('amount_minor');
            $table->char('currency', 3);
            $table->string('reference', 128)->nullable()->index();
            $table->uuid('confirmed_payment_id')->nullable()->unique();
            $table->timestamps();
        });

        // 2. Webhook receipts & deduplication log
        Schema::create('olympus_webhook_events', function (Blueprint $table) {
            $table->string('event_key', 191)->primary();
            $table->string('type', 100)->index();
            $table->json('payload');
            $table->timestamp('received_at');
            $table->timestamp('processed_at')->nullable()->index();
        });

        // 3. Mirrored payments (solely written by Olympus sync/webhook processor)
        Schema::create('olympus_mirror_payments', function (Blueprint $table) {
            $table->uuid('source_id')->primary();
            $table->uuid('link_id')->nullable()->index();
            $table->string('status', 40)->index();
            $table->bigInteger('amount_minor');
            $table->char('currency', 3);
            $table->bigInteger('fee_minor')->default(0);
            $table->bigInteger('net_minor')->default(0);
            $table->bigInteger('refunded_minor')->default(0);
            $table->timestamp('source_created_at')->nullable();
            $table->json('raw');
            $table->timestamp('last_synced_at');
        });

        // 4. Mirrored refunds
        Schema::create('olympus_mirror_refunds', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('payment_id')->index();
            $table->bigInteger('amount_minor');
            $table->char('currency', 3);
            $table->string('status', 40)->index();
            $table->boolean('fully_refunded')->default(false);
            $table->string('created_at_src', 64)->nullable();
            $table->string('completed_at_src', 64)->nullable();
            $table->timestamp('last_synced_at');
        });

        // 5. Mirrored settlements
        Schema::create('olympus_mirror_settlement_rows', function (Blueprint $table) {
            $table->uuid('source_id')->primary();
            $table->date('settled_on')->index();
            $table->bigInteger('amount_minor');
            $table->bigInteger('fee_minor')->default(0);
            $table->bigInteger('net_minor')->default(0);
            $table->bigInteger('refunded_minor')->default(0);
            $table->bigInteger('net_settled_minor')->default(0);
            $table->char('currency', 3);
            $table->json('raw');
            $table->timestamp('last_synced_at');
        });

        // 6. Mirrored payouts
        Schema::create('olympus_mirror_payouts', function (Blueprint $table) {
            $table->uuid('source_id')->primary();
            $table->string('status', 40)->index();
            $table->bigInteger('amount_minor');
            $table->char('currency', 3);
            $table->string('failure_reason')->nullable();
            $table->json('raw');
            $table->timestamp('last_synced_at');
        });

        // 7. Mirrored merchant account & KYC status
        Schema::create('olympus_mirror_account', function (Blueprint $table) {
            $table->uuid('source_id')->primary();
            $table->string('kyc_status', 64)->nullable();
            $table->json('raw');
            $table->timestamp('last_synced_at');
        });

        // 8. Mirrored authoritative ledger entries
        Schema::create('olympus_mirror_ledger_entries', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('transaction_id')->index();
            $table->string('account', 64)->index(); // merchant_payable | wallet_liability
            $table->string('direction', 16);        // credit | debit
            $table->bigInteger('amount_minor');
            $table->char('currency', 3)->index();
            $table->bigInteger('balance_effect');   // signed minor units
            $table->string('status', 32)->index();  // pending | posted | archived
            $table->string('description')->nullable();
            $table->uuid('payment_id')->nullable()->index();
            $table->uuid('settlement_id')->nullable()->index();
            $table->string('effective_at', 64)->nullable();
            $table->string('created_at_src', 64)->nullable();
            $table->timestamp('last_synced_at');
        });

        // 9. Mirrored balance snapshots (with recorded as_of timestamp)
        Schema::create('olympus_mirror_balances', function (Blueprint $table) {
            $table->char('currency', 3)->primary();
            $table->bigInteger('posted_minor')->default(0);
            $table->bigInteger('pending_minor')->default(0);
            $table->bigInteger('available_minor')->default(0);
            $table->bigInteger('held_minor')->default(0);
            $table->bigInteger('fundable_minor')->default(0);
            $table->bigInteger('wallets_minor')->default(0);
            $table->timestamp('as_of');
        });

        // 10. Ledger & mirror sync cursor state
        Schema::create('olympus_ledger_sync_state', function (Blueprint $table) {
            $table->string('name', 64)->primary();
            $table->string('cursor', 191)->nullable();
            $table->timestamp('swept_at')->nullable();
        });

        // 11. Mirrored customer/merchant/corporate wallets
        Schema::create('olympus_mirror_wallets', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('external_reference', 128)->index();
            $table->unsignedBigInteger('user_id')->nullable()->index();
            $table->string('holder_type', 32); // individual | business
            $table->char('currency', 3);
            $table->string('status', 40)->index(); // pending_approval | active | frozen | closed
            $table->string('status_reason')->nullable(); // INTERNAL ONLY - never expose to customers
            $table->bigInteger('balance_minor')->default(0);
            $table->bigInteger('per_transaction_limit')->nullable();
            $table->bigInteger('max_balance')->nullable();
            $table->timestamp('last_synced_at');
        });

        // 12. Mirrored wallet movements (fund, withdraw, transfer)
        Schema::create('olympus_mirror_wallet_movements', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('kind', 32)->index();
            $table->bigInteger('amount_minor');
            $table->char('currency', 3);
            $table->uuid('from_wallet_id')->nullable()->index();
            $table->uuid('to_wallet_id')->nullable()->index();
            $table->string('reference', 128)->nullable()->index();
            $table->string('created_at_src', 64)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('olympus_mirror_wallet_movements');
        Schema::dropIfExists('olympus_mirror_wallets');
        Schema::dropIfExists('olympus_ledger_sync_state');
        Schema::dropIfExists('olympus_mirror_balances');
        Schema::dropIfExists('olympus_mirror_ledger_entries');
        Schema::dropIfExists('olympus_mirror_account');
        Schema::dropIfExists('olympus_mirror_payouts');
        Schema::dropIfExists('olympus_mirror_settlement_rows');
        Schema::dropIfExists('olympus_mirror_refunds');
        Schema::dropIfExists('olympus_mirror_payments');
        Schema::dropIfExists('olympus_webhook_events');
        Schema::dropIfExists('olympus_links');
    }
};
