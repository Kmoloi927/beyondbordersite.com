<?php

namespace App\Console\Commands;

use App\Services\FinancialGateway\OlympusPayGateway;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class SyncOlympusMirror extends Command
{
    protected $signature = 'olympus:sync-mirror';

    protected $description = 'Sync Olympus Pay balances, ledger entries, and wallets into mirror tables and verify consistency';

    public function handle(OlympusPayGateway $gateway): int
    {
        if (!config('olympus_pay.enabled')) {
            $this->warn('Olympus Pay integration is disabled (OLYMPUS_PAY_ENABLED=false). Skipping mirror sync.');
            return self::SUCCESS;
        }

        $this->info('1/3 Syncing balances...');
        $balancesResp = $gateway->getBalances();
        $asOf = $balancesResp['as_of'] ?? now()->toIso8601String();
        $walletTotalsByCurrency = [];
        foreach (($balancesResp['wallets'] ?? []) as $w) {
            $walletTotalsByCurrency[strtoupper((string) $w['currency'])] = (int) ($w['total_balance'] ?? 0);
        }

        foreach (($balancesResp['data'] ?? []) as $bal) {
            $currency = strtoupper((string) $bal['currency']);
            DB::table('olympus_mirror_balances')->updateOrInsert(
                ['currency' => $currency],
                [
                    'posted_minor' => (int) ($bal['posted'] ?? 0),
                    'pending_minor' => (int) ($bal['pending'] ?? 0),
                    'available_minor' => (int) ($bal['available'] ?? 0),
                    'held_minor' => (int) ($bal['held_for_wallets'] ?? 0),
                    'fundable_minor' => (int) ($bal['fundable'] ?? 0),
                    'wallets_minor' => $walletTotalsByCurrency[$currency] ?? 0,
                    'as_of' => date('Y-m-d H:i:s', strtotime($asOf)),
                ]
            );
        }

        $this->info('2/3 Syncing ledger entries...');
        $syncState = DB::table('olympus_ledger_sync_state')->where('name', 'ledger_entries')->first();
        $params = ['limit' => 200, 'order' => 'asc'];
        if ($syncState && $syncState->swept_at) {
            // 5-minute overlap per OLP/2026/1450 mirror spec
            $params['from'] = date('c', strtotime($syncState->swept_at) - 300);
        }

        $entriesResp = $gateway->getLedgerEntries($params);
        $lastId = $syncState->cursor ?? null;
        foreach (($entriesResp['data'] ?? []) as $entry) {
            DB::table('olympus_mirror_ledger_entries')->updateOrInsert(
                ['id' => $entry['id']],
                [
                    'transaction_id' => $entry['transaction_id'],
                    'account' => $entry['account'],
                    'direction' => $entry['direction'],
                    'amount_minor' => (int) $entry['amount'],
                    'currency' => strtoupper((string) $entry['currency']),
                    'balance_effect' => (int) $entry['balance_effect'],
                    'status' => $entry['status'],
                    'description' => $entry['description'] ?? null,
                    'payment_id' => $entry['payment_id'] ?? null,
                    'settlement_id' => $entry['settlement_id'] ?? null,
                    'effective_at' => $entry['effective_at'] ?? null,
                    'created_at_src' => $entry['created_at'] ?? null,
                    'last_synced_at' => now(),
                ]
            );
            $lastId = $entry['id'];
        }

        DB::table('olympus_ledger_sync_state')->updateOrInsert(
            ['name' => 'ledger_entries'],
            ['cursor' => $lastId, 'swept_at' => now()]
        );

        $this->info('3/3 Verifying ledger vs balance consistency...');
        $sums = DB::table('olympus_mirror_ledger_entries')
            ->select('currency', 'account', DB::raw('SUM(balance_effect) as total_minor'))
            ->where('status', 'posted')
            ->groupBy('currency', 'account')
            ->get();

        foreach ($sums as $row) {
            $bal = DB::table('olympus_mirror_balances')->where('currency', $row->currency)->first();
            if (!$bal) {
                continue;
            }
            $expected = $row->account === 'merchant_payable' ? (int) $bal->posted_minor : (int) $bal->wallets_minor;
            if ((int) $row->total_minor !== $expected) {
                $this->error("Reconciliation mismatch for {$row->currency} ({$row->account}): ledger={$row->total_minor}, balance={$expected}");
                return self::FAILURE;
            }
        }

        $this->info('Olympus Pay mirror sync and consistency check passed.');
        return self::SUCCESS;
    }
}
