<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class BeyondBordersController extends Controller
{
    public function joinQr(Request $request)
    {
        $ref = trim((string) $request->query('ref', ''));
        if ($ref !== '') {
            session(['bb_referral_code' => $ref]);
        }

        return view('beyondborders.join_qr', [
            'referralCode' => $ref ?: session('bb_referral_code', ''),
            'joinUrl' => url('/join' . ($ref ? '?ref=' . urlencode($ref) : '')),
        ]);
    }

    public function corporatePortal()
    {
        return view('beyondborders.corporate_portal');
    }

    public function depositWallet()
    {
        $user = Auth::guard('web')->user();
        $wallet = Schema::hasTable('olympus_mirror_wallets')
            ? DB::table('olympus_mirror_wallets')->where('user_id', $user->id)->first()
            : null;
        $movements = ($wallet && Schema::hasTable('olympus_mirror_wallet_movements'))
            ? DB::table('olympus_mirror_wallet_movements')
                ->where('from_wallet_id', $wallet->id)
                ->orWhere('to_wallet_id', $wallet->id)
                ->orderByDesc('created_at_src')
                ->limit(25)
                ->get()
            : collect();

        return view('beyondborders.user.deposit_wallet', [
            'user' => $user,
            'wallet' => $wallet,
            'movements' => $movements,
            'olympusEnabled' => (bool) config('olympus_pay.enabled', false),
        ]);
    }

    public function rewardsWallet()
    {
        $user = Auth::guard('web')->user();
        return view('beyondborders.user.rewards_wallet', ['user' => $user]);
    }

    public function travelCardWallet()
    {
        $user = Auth::guard('web')->user();
        $wallet = Schema::hasTable('olympus_mirror_wallets')
            ? DB::table('olympus_mirror_wallets')->where('user_id', $user->id)->first()
            : null;
        $mobileProfile = Schema::hasTable('bb_mobile_money_profiles')
            ? DB::table('bb_mobile_money_profiles')->where('user_id', $user->id)->first()
            : null;
        $transfers = Schema::hasTable('bb_mobile_money_transfers')
            ? DB::table('bb_mobile_money_transfers')->where('user_id', $user->id)->orderByDesc('id')->limit(20)->get()
            : collect();

        return view('beyondborders.user.travel_card_wallet', [
            'user' => $user,
            'wallet' => $wallet,
            'mobileProfile' => $mobileProfile,
            'transfers' => $transfers,
            'olympusEnabled' => (bool) config('olympus_pay.enabled', false),
        ]);
    }

    public function saveMobileMoneyProfile(Request $request)
    {
        $user = Auth::guard('web')->user();

        $validated = $request->validate([
            'provider' => ['required', 'in:orange_money,btc_smega,mascom_myzaka'],
            'msisdn' => ['required', 'string', 'max:20', 'regex:/^(\+267|267|0)?7[1-9]\d{6}$/'],
            'account_holder_name' => ['required', 'string', 'min:2', 'max:120'],
        ], [
            'msisdn.regex' => 'Please enter a valid Botswana mobile number (e.g. +26774412898 or 74412898).',
        ]);

        // Normalize Botswana MSISDN to E.164 (+2677XXXXXXX)
        $digits = preg_replace('/\D+/', '', $validated['msisdn']);
        if (str_starts_with($digits, '267')) {
            $normalized = '+' . $digits;
        } elseif (str_starts_with($digits, '0')) {
            $normalized = '+267' . substr($digits, 1);
        } else {
            $normalized = '+267' . $digits;
        }

        DB::table('bb_mobile_money_profiles')->updateOrInsert(
            ['user_id' => $user->id],
            [
                'provider' => $validated['provider'],
                'msisdn' => $normalized,
                'account_holder_name' => trim($validated['account_holder_name']),
                'updated_at' => now(),
                'created_at' => now(),
            ]
        );

        \App\Services\AuditLogger::log('mobile_money.profile_updated', 'user', $user->id, [
            'provider' => $validated['provider'],
            'msisdn_masked' => substr($normalized, 0, 6) . '****' . substr($normalized, -2),
        ]);

        return redirect()->route('user.wallets.travel-card')->with([
            'message' => 'Mobile Money profile saved successfully (' . $normalized . ').',
            'alert-type' => 'success',
        ]);
    }

    public function initiateMobileMoneyTransfer(Request $request)
    {
        $user = Auth::guard('web')->user();

        $validated = $request->validate([
            'provider' => ['required', 'in:orange_money,btc_smega,mascom_myzaka'],
            'msisdn' => ['required', 'string', 'max:20', 'regex:/^(\+267|267|0)?7[1-9]\d{6}$/'],
            'amount' => ['required', 'numeric', 'min:10', 'max:50000'],
        ]);

        if (!config('olympus_pay.enabled', false)) {
            return redirect()->route('user.wallets.travel-card')->with([
                'message' => 'Mobile money disbursements will activate once live wallet settlement is enabled.',
                'alert-type' => 'info',
            ]);
        }

        $digits = preg_replace('/\D+/', '', $validated['msisdn']);
        $normalized = str_starts_with($digits, '267') ? ('+' . $digits) : ('+267' . ltrim($digits, '0'));
        $amountMajor = round((float) $validated['amount'], 2);
        $amountMinor = (int) round($amountMajor * 100);
        $idempotencyKey = (string) \Illuminate\Support\Str::uuid();
        $reference = 'BB-MM-' . now()->format('Ymd') . '-' . strtoupper(substr(md5($idempotencyKey), 0, 6));

        $transferId = DB::table('bb_mobile_money_transfers')->insertGetId([
            'user_id' => $user->id,
            'reference' => $reference,
            'idempotency_key' => $idempotencyKey,
            'provider' => $validated['provider'],
            'msisdn' => $normalized,
            'amount_minor' => $amountMinor,
            'currency' => 'BWP',
            'status' => 'pending',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        try {
            // Olympus Pay API v1 POST /payouts expects MAJOR-unit decimal amounts
            $gateway = app(\App\Services\FinancialGateway\OlympusPayGateway::class);
            $resp = $gateway->createPayout([
                'amount' => $amountMajor,
                'currency' => 'BWP',
                'channel' => 'mobile_money',
                'provider' => $validated['provider'],
                'recipient' => $normalized,
                'reference' => $reference,
            ], $idempotencyKey);

            DB::table('bb_mobile_money_transfers')->where('id', $transferId)->update([
                'olympus_payout_id' => $resp['id'] ?? null,
                'status' => 'processing',
                'updated_at' => now(),
            ]);

            \App\Services\AuditLogger::log('mobile_money.transfer_initiated', 'user', $user->id, [
                'reference' => $reference,
                'provider' => $validated['provider'],
                'amount_minor' => $amountMinor,
                'payout_id' => $resp['id'] ?? null,
            ]);

            return redirect()->route('user.wallets.travel-card')->with([
                'message' => "Mobile money transfer {$reference} submitted and awaiting settlement confirmation.",
                'alert-type' => 'success',
            ]);
        } catch (\Throwable $e) {
            DB::table('bb_mobile_money_transfers')->where('id', $transferId)->update([
                'status' => 'failed',
                'failure_reason' => substr($e->getMessage(), 0, 200),
                'updated_at' => now(),
            ]);

            return redirect()->route('user.wallets.travel-card')->with([
                'message' => "Transfer {$reference} could not be processed right now. Please try again later.",
                'alert-type' => 'error',
            ]);
        }
    }

    public function memberInvoices()
    {
        $user = Auth::guard('web')->user();
        return view('beyondborders.user.invoices', ['user' => $user]);
    }

    public function referAndEarn()
    {
        $user = Auth::guard('web')->user();
        $code = 'BB-' . str_pad((string) $user->id, 4, '0', STR_PAD_LEFT) . '-' . strtoupper(substr(hash_hmac('sha256', (string) $user->email, (string) config('app.key')), 0, 6));
        $joinUrl = url('/join?ref=' . urlencode($code));
        $checkInPayload = json_encode([
            'type' => 'BB_MEMBER_CHECKIN',
            'member_id' => $user->id,
            'ref' => $code,
            'sig' => substr(hash_hmac('sha256', "checkin:{$user->id}:{$code}", (string) config('app.key')), 0, 16),
        ]);

        return view('beyondborders.user.refer_earn', [
            'user' => $user,
            'referralCode' => $code,
            'joinUrl' => $joinUrl,
            'checkInPayload' => $checkInPayload,
        ]);
    }

    public function memberEkyc()
    {
        $user = Auth::guard('web')->user();
        return view('beyondborders.user.ekyc', ['user' => $user]);
    }

    // Merchant Dashboard (Agency) Beyond Borders Extensions
    public function merchantAccessSystem()
    {
        $user = Auth::guard('web')->user();
        return view('beyondborders.agency.access_system', [
            'user' => $user,
            'olympusEnabled' => (bool) config('olympus_pay.enabled', false),
        ]);
    }

    public function merchantInvoices()
    {
        $user = Auth::guard('web')->user();
        return view('beyondborders.agency.invoices', ['user' => $user]);
    }

    public function merchantSettlements()
    {
        $user = Auth::guard('web')->user();
        $settlements = Schema::hasTable('olympus_mirror_settlement_rows')
            ? DB::table('olympus_mirror_settlement_rows')->orderByDesc('settled_on')->limit(30)->get()
            : collect();

        return view('beyondborders.agency.settlements', [
            'user' => $user,
            'settlements' => $settlements,
        ]);
    }

    public function merchantPayouts()
    {
        $user = Auth::guard('web')->user();
        $payouts = Schema::hasTable('olympus_mirror_payouts')
            ? DB::table('olympus_mirror_payouts')->orderByDesc('last_synced_at')->limit(30)->get()
            : collect();

        return view('beyondborders.agency.payouts', [
            'user' => $user,
            'payouts' => $payouts,
            'olympusEnabled' => (bool) config('olympus_pay.enabled', false),
        ]);
    }
}
