<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Applies Beyond Borders Travel Agency branding & contact details
 * and purges all vendor demo accounts & leaked third-party keys.
 */
class BeyondBordersBrandingSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Update global_settings with Beyond Borders branding & clear vendor keys
        if (Schema::hasTable('global_settings')) {
            $branding = [
                'app_name' => 'Beyond Borders Travel Agency',
                'logo' => 'uploads/brand/logo-agency-white.png',
                'secondary_logo' => 'uploads/brand/logo-agency-color.png',
                'secondary_navmenu_logo' => 'uploads/brand/logo-color.png',
                'footer_logo' => 'uploads/brand/logo-agency-white.png',
                'secondary_footer_logo' => 'uploads/brand/logo-agency-white.png',
                'home3_logo' => 'uploads/brand/logo-agency-color.png',
                'home3_footer_logo' => 'uploads/brand/logo-agency-white.png',
                'favicon' => 'uploads/brand/favicon.png',
                'contact_message_mail' => 'reservations@beyondbordersite.com',
                'timezone' => 'Africa/Gaborone',
                // Clear vendor demo third-party keys
                'recaptcha_status' => '0',
                'recaptcha_site_key' => '',
                'recaptcha_secret_key' => '',
                'tawk_status' => '0',
                'tawk_chat_link' => '',
                'google_analytic_status' => '0',
                'google_analytic_id' => '',
                'pixel_status' => '0',
                'pixel_app_id' => '',
                'is_facebook' => '0',
                'facebook_client_id' => '',
                'facebook_secret_id' => '',
                'is_gmail' => '0',
                'gmail_client_id' => '',
                'gmail_secret_id' => '',
            ];

            foreach ($branding as $key => $value) {
                DB::table('global_settings')->updateOrInsert(
                    ['key' => $key],
                    ['value' => $value, 'updated_at' => now()]
                );
            }
        }

        // 2. Clear vendor sandbox/leaked payment gateway keys
        if (Schema::hasTable('payment_gateways')) {
            DB::table('payment_gateways')
                ->where('key', 'like', '%_key')
                ->orWhere('key', 'like', '%_secret%')
                ->orWhere('key', 'like', '%_client_id')
                ->update(['value' => '', 'updated_at' => now()]);

            DB::table('payment_gateways')
                ->where('key', 'like', '%_status')
                ->update(['value' => '0', 'updated_at' => now()]);
        }

        // 3. Remove vendor demo users (including student@gmail.com with leaked Zoom tokens)
        if (Schema::hasTable('users')) {
            DB::table('users')
                ->whereIn('email', ['user@gmail.com', 'student@gmail.com'])
                ->delete();
        }

        // 4. Update footer contact details & social links (matching actual table columns)
        if (Schema::hasTable('footers')) {
            $footerCols = Schema::getColumnListing('footers');
            $footerData = array_intersect_key([
                'about_us' => 'Travel with Beyond Borders Travel Agency. Pay with Confidence. One connected platform for travel, escrow-backed digital wallets, and rewards.',
                'address' => 'Itowers, CBD, Lot 54368, Inno Spaces Offices, Gaborone, Botswana',
                'phone' => '+26774412898',
                'email' => 'reservations@beyondbordersite.com',
                'facebook' => 'https://www.facebook.com/share/18uoijHYX6/',
                'instagram' => 'https://www.instagram.com/beyondborderstravela/',
                'twitter' => '',
                'linkedin' => '',
                'youtube' => '',
                'pinterest' => '',
                'copyright' => '© 2026 Beyond Borders Travel Agency PTY LTD. All Rights Reserved. Designed by Mymall AI',
                'updated_at' => now(),
            ], array_flip($footerCols));

            if (!empty($footerData)) {
                DB::table('footers')->update($footerData);
            }
        }

        if (Schema::hasTable('footer_translations')) {
            $ftCols = Schema::getColumnListing('footer_translations');
            $ftData = array_intersect_key([
                'about_us' => 'Travel with Beyond Borders Travel Agency. Pay with Confidence. One connected platform for travel, escrow-backed digital wallets, and rewards.',
                'address' => 'Itowers, CBD, Lot 54368, Inno Spaces Offices, Gaborone, Botswana',
                'copyright' => '© 2026 Beyond Borders Travel Agency PTY LTD. All Rights Reserved. Designed by Mymall AI',
                'updated_at' => now(),
            ], array_flip($ftCols));

            if (!empty($ftData)) {
                DB::table('footer_translations')->update($ftData);
            }
        }

        // 5. Configure regional & cross-border currencies (BWP default + ZAR, USD, AED, EUR)
        if (Schema::hasTable('currencies')) {
            DB::table('currencies')->whereIn('currency_code', ['INR', 'NGN', 'BDT'])->delete();

            $currencies = [
                [
                    'currency_name' => 'Botswana Pula',
                    'country_code' => 'BW',
                    'currency_code' => 'BWP',
                    'currency_icon' => 'P',
                    'is_default' => 'yes',
                    'currency_rate' => '1.00',
                    'currency_position' => 'before_price_with_space',
                    'status' => 'active',
                ],
                [
                    'currency_name' => 'South African Rand',
                    'country_code' => 'ZA',
                    'currency_code' => 'ZAR',
                    'currency_icon' => 'R',
                    'is_default' => 'no',
                    'currency_rate' => '1.34',
                    'currency_position' => 'before_price_with_space',
                    'status' => 'active',
                ],
                [
                    'currency_name' => 'US Dollar',
                    'country_code' => 'US',
                    'currency_code' => 'USD',
                    'currency_icon' => '$',
                    'is_default' => 'no',
                    'currency_rate' => '0.073',
                    'currency_position' => 'before_price',
                    'status' => 'active',
                ],
                [
                    'currency_name' => 'UAE Dirham',
                    'country_code' => 'AE',
                    'currency_code' => 'AED',
                    'currency_icon' => 'AED',
                    'is_default' => 'no',
                    'currency_rate' => '0.27',
                    'currency_position' => 'before_price_with_space',
                    'status' => 'active',
                ],
                [
                    'currency_name' => 'Euro',
                    'country_code' => 'EU',
                    'currency_code' => 'EUR',
                    'currency_icon' => '€',
                    'is_default' => 'no',
                    'currency_rate' => '0.068',
                    'currency_position' => 'before_price',
                    'status' => 'active',
                ],
            ];

            $currCols = Schema::getColumnListing('currencies');
            DB::table('currencies')->update(['is_default' => 'no']);

            foreach ($currencies as $curr) {
                $payload = array_intersect_key(array_merge($curr, [
                    'created_at' => now(),
                    'updated_at' => now(),
                ]), array_flip($currCols));

                DB::table('currencies')->updateOrInsert(
                    ['currency_code' => $curr['currency_code']],
                    $payload
                );
            }
        }
    }
}
