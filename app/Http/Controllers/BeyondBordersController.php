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

    public function dashboardPreview()
    {
        return view('beyondborders.dashboard_preview');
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
        return view('beyondborders.user.travel_card_wallet', [
            'user' => $user,
            'olympusEnabled' => (bool) config('olympus_pay.enabled', false),
        ]);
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
