<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class LegalPolicyController extends Controller
{
    /**
     * Authoritative policy registry mapped directly to docs/legal/*.md (Single Source of Truth).
     */
    public static function policies(): array
    {
        return [
            'terms-and-conditions' => [
                'title' => 'Terms & Conditions (Terms of Use)',
                'short' => 'Terms & Conditions',
                'file' => '01_terms_and_conditions.md',
                'category' => 'Core Platform Agreement',
                'accent' => 'blue',
                'icon' => 'fa-file-contract',
                'summary' => 'Governs access to the Beyond Borders PWA, permanent member profiles, travel bookings, partner obligations, and Botswana jurisdiction.',
            ],
            'privacy-policy' => [
                'title' => 'Privacy Policy & Data Protection Notice',
                'short' => 'Privacy Policy',
                'file' => '02_privacy_and_data_protection_policy.md',
                'category' => 'Botswana Data Protection Act',
                'accent' => 'sky',
                'icon' => 'fa-user-shield',
                'summary' => 'Details data minimization, eKYC separation, GCP africa-south1 encryption, retention schedules, and member data rights.',
            ],
            'cancellation-and-refund-policy' => [
                'title' => 'Cancellation, Return & Refund Policy',
                'short' => 'Cancellation & Refunds',
                'file' => '03_cancellation_return_and_refund_policy.md',
                'category' => 'Travel & Commerce',
                'accent' => 'orange',
                'icon' => 'fa-rotate-left',
                'summary' => 'Partner cancellation windows, escrow refund procedures, Safari Shop returns, and automatic referral/reward clawbacks.',
            ],
            'wallet-and-escrow-policy' => [
                'title' => 'Digital Wallet & Escrow Safeguarding Policy',
                'short' => 'Wallet & Escrow Policy',
                'file' => '04_wallet_and_escrow_safeguarding_policy.md',
                'category' => 'Mobile Money & Safeguarding',
                'accent' => 'purple',
                'icon' => 'fa-wallet',
                'summary' => 'Explains Deposit, Rewards, Travel Card & Corporate wallets, regulated third-party custody, funding holds, and daily reconciliation.',
            ],
            'kyc-aml-policy' => [
                'title' => 'KYC, AML & Fraud Prevention Policy',
                'short' => 'KYC / AML & Anti-Fraud',
                'file' => '05_kyc_aml_and_fraud_prevention_policy.md',
                'category' => 'Financial Intelligence Act (FIA)',
                'accent' => 'blue',
                'icon' => 'fa-shield-halved',
                'summary' => 'Identity verification tiers, corporate/partner onboarding, strong authentication, idempotency, and suspicious activity escalation.',
            ],
            'referral-and-rewards-policy' => [
                'title' => 'Referral & Rewards Program Rules',
                'short' => 'Referral & Rewards Rules',
                'file' => '06_referral_and_rewards_program_rules.md',
                'category' => 'Loyalty & Growth',
                'accent' => 'orange',
                'icon' => 'fa-gift',
                'summary' => 'Referral agent registration, QR sharing, qualifying booking rule (deposits alone do not earn rewards), fair use, and clawbacks.',
            ],
            'complaints-and-disputes' => [
                'title' => 'Complaints & Dispute Resolution Procedure',
                'short' => 'Complaints & Disputes',
                'file' => '07_complaints_and_dispute_resolution_procedure.md',
                'category' => 'Consumer Protection',
                'accent' => 'purple',
                'icon' => 'fa-scale-balanced',
                'summary' => 'Three-tier escalation workflow (Support -> Operations -> Admin/Compliance), response SLAs, and statutory Botswana redress.',
            ],
            'cookie-policy' => [
                'title' => 'Cookie & PWA Local Storage Policy',
                'short' => 'Cookie & PWA Storage',
                'file' => '08_cookie_and_pwa_storage_policy.md',
                'category' => 'Web & PWA Security',
                'accent' => 'sky',
                'icon' => 'fa-cookie-bite',
                'summary' => 'Encrypted session cookies, CSRF protection, and strict zero-caching policy for all wallet, auth, and API routes.',
            ],
        ];
    }

    public function index()
    {
        $policies = self::policies();
        return view('beyondborders.legal.index', compact('policies'));
    }

    public function show(string $slug)
    {
        $policies = self::policies();
        if (!isset($policies[$slug])) {
            abort(404);
        }

        $policy = $policies[$slug];
        $path = base_path('docs/legal/' . $policy['file']);
        if (!File::exists($path)) {
            abort(404);
        }

        $markdown = File::get($path);
        $html = Str::markdown($markdown, [
            'html_input' => 'strip',
            'allow_unsafe_links' => false,
        ]);

        return view('beyondborders.legal.show', compact('policies', 'policy', 'slug', 'html'));
    }
}
