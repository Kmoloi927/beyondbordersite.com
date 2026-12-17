<?php

namespace App\Services;

use App\Mail\BeyondBordersTransactionalMail;
use App\Models\EmailAuditLog;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class ComplianceMailService
{
    /**
     * Dispatch a white-labeled, idempotent compliance email with hidden BCC routing
     * and immutable recording in bb_email_audit_logs.
     */
    public function dispatch(array $params): ?EmailAuditLog
    {
        $idempotencyKey = (string) $params['idempotency_key'];

        // Strictly prevent duplicate receipts on webhook retries
        if (EmailAuditLog::where('idempotency_key', $idempotencyKey)->exists()) {
            return null;
        }

        $fromEmail = (string) ($params['from'] ?? config('beyond_borders_mail.mailboxes.operations'));
        $fromName = (string) ($params['from_name'] ?? 'Beyond Borders Travel Agency');
        $toEmail = (string) $params['to'];
        $bccEmails = array_values(array_unique(array_filter((array) ($params['bcc'] ?? []), fn ($e) => $e && strtolower($e) !== strtolower($toEmail))));
        $replyTo = $params['reply_to'] ?? config('beyond_borders_mail.mailboxes.support');
        $subject = (string) $params['subject'];

        $audit = EmailAuditLog::create([
            'idempotency_key' => $idempotencyKey,
            'event_type' => (string) ($params['event_type'] ?? 'transactional'),
            'mailable' => BeyondBordersTransactionalMail::class,
            'user_id' => $params['user_id'] ?? null,
            'booking_ref' => $params['booking_ref'] ?? null,
            'olympus_event_id' => $params['olympus_event_id'] ?? null,
            'olympus_tx_ref' => $params['olympus_tx_ref'] ?? null,
            'from_email' => $fromEmail,
            'to_email' => $toEmail,
            'bcc_emails' => $bccEmails,
            'reply_to' => $replyTo,
            'subject' => $subject,
            'status' => 'queued',
            'created_at' => now(),
        ]);

        $mailable = new BeyondBordersTransactionalMail(
            subjectLine: $subject,
            fromAddressEmail: $fromEmail,
            fromNameLabel: $fromName,
            replyToEmail: $replyTo,
            viewDataPayload: (array) ($params['view_data'] ?? [])
        );

        try {
            $pending = Mail::to($toEmail);
            if (!empty($bccEmails)) {
                $pending->bcc($bccEmails);
            }

            if (config('beyond_borders_mail.queue_enabled')) {
                $pending->queue($mailable);
            } else {
                $pending->send($mailable);
                $audit->update([
                    'status' => 'sent',
                    'sent_at' => now(),
                ]);
            }
        } catch (\Throwable $e) {
            $audit->update([
                'status' => 'failed',
                'error_message' => substr($e->getMessage(), 0, 500),
            ]);

            Log::error('Beyond Borders compliance email dispatch failed', [
                'idempotency_key' => $idempotencyKey,
                'event_type' => $params['event_type'] ?? null,
                'to' => $toEmail,
                'error' => $e->getMessage(),
            ]);
        }

        return $audit;
    }

    public function sendWelcomeMember(User $user, ?string $referralCode = null): ?EmailAuditLog
    {
        $isMerchant = (int) $user->is_seller === 1;
        $roleLabel = $isMerchant ? 'Verified Travel Partner (Merchant)' : 'Permanent Member Profile';

        $rows = [
            'Account Holder' => $user->name,
            'Account Type' => $roleLabel,
            'Registered Email' => $user->email,
            'Registered At' => now()->timezone(config('beyond_borders_mail.company.timezone'))->format('d M Y, H:i') . ' CAT',
        ];
        if ($referralCode) {
            $rows['Linked Referral Code'] = $referralCode;
        }

        return $this->dispatch([
            'idempotency_key' => 'welcome:user:' . $user->id,
            'event_type' => 'member_welcome',
            'user_id' => $user->id,
            'from' => config('beyond_borders_mail.mailboxes.info'),
            'to' => $user->email,
            'bcc' => [$isMerchant ? config('beyond_borders_mail.mailboxes.sales') : config('beyond_borders_mail.mailboxes.info')],
            'reply_to' => config('beyond_borders_mail.mailboxes.support'),
            'subject' => 'Welcome to Beyond Borders Travel Agency — Your Digital Profile is Ready',
            'view_data' => [
                'statusLabel' => 'Profile Created',
                'statusColor' => '#4CAEE3',
                'headline' => 'Welcome to Beyond Borders Travel Agency',
                'recipientName' => $user->name,
                'intro' => 'Your permanent digital profile has been created. Manage your travel bookings, wallets, QR check-in codes, and referral rewards from one secure portal.',
                'receiptRows' => $rows,
                'ctaText' => $isMerchant ? 'Open Merchant Dashboard' : 'Open Member Dashboard',
                'ctaUrl' => rtrim(config('app.url'), '/') . ($isMerchant ? '/agency/dashboard' : '/user/dashboard'),
                'ctaColor' => '#2D2677',
                'footerNote' => 'By using Beyond Borders Travel Agency, you agree to our Terms & Conditions, Privacy Policy, and Digital Wallet & Escrow Safeguarding Policy.',
            ],
        ]);
    }

    public function sendDepositConfirmed(User $user, array $txData): ?EmailAuditLog
    {
        $txRef = (string) ($txData['tx_ref'] ?? ('BB-DEP-' . strtoupper(substr(md5(uniqid('', true)), 0, 8))));
        $currency = strtoupper((string) ($txData['currency'] ?? 'BWP'));
        $amountFormatted = $currency . ' ' . number_format((float) ($txData['amount_major'] ?? 0), 2);
        $walletMask = (string) ($txData['wallet_mask'] ?? 'Deposit Wallet');

        return $this->dispatch([
            'idempotency_key' => 'deposit_confirmed:' . ($txData['event_id'] ?? $txRef),
            'event_type' => 'deposit_confirmed',
            'user_id' => $user->id,
            'olympus_event_id' => $txData['event_id'] ?? null,
            'olympus_tx_ref' => $txRef,
            'from' => config('beyond_borders_mail.mailboxes.operations'),
            'to' => $user->email,
            'bcc' => [config('beyond_borders_mail.mailboxes.operations')],
            'reply_to' => config('beyond_borders_mail.mailboxes.support'),
            'subject' => "Deposit Confirmed ({$amountFormatted}) — Ref {$txRef}",
            'view_data' => [
                'statusLabel' => 'Funds Credited',
                'statusColor' => '#2D2677',
                'headline' => 'Your Deposit Wallet Has Been Credited',
                'recipientName' => $user->name,
                'intro' => 'We have verified and recorded your wallet deposit. Your updated balance is ready for travel bookings across Beyond Borders.',
                'receiptRows' => [
                    'Transaction Reference' => $txRef,
                    'Wallet' => $walletMask,
                    'Amount Credited' => $amountFormatted,
                    'Status' => 'Confirmed & Verified',
                    'Timestamp' => now()->timezone(config('beyond_borders_mail.company.timezone'))->format('d M Y, H:i') . ' CAT',
                ],
                'ctaText' => 'View Deposit Wallet',
                'ctaUrl' => rtrim(config('app.url'), '/') . '/user/wallets/deposit',
                'ctaColor' => '#2D2677',
                'footerNote' => 'Retain this receipt for your records. Wallet funds are safeguarded in accordance with our Digital Wallet & Escrow Safeguarding Policy.',
            ],
        ]);
    }

    public function sendBookingConfirmed(User $member, ?User $merchant, array $bookingData): ?EmailAuditLog
    {
        $bookingRef = (string) ($bookingData['booking_ref'] ?? ('BB-' . now()->format('Y') . '-0001'));
        $currency = strtoupper((string) ($bookingData['currency'] ?? 'BWP'));
        $amountFormatted = $currency . ' ' . number_format((float) ($bookingData['amount_major'] ?? 0), 2);
        $serviceName = (string) ($bookingData['service_name'] ?? 'Curated Travel Service');

        $rows = [
            'Booking Reference' => $bookingRef,
            'Service / Property' => $serviceName,
            'Total Paid' => $amountFormatted,
            'Payment Method' => (string) ($bookingData['payment_method'] ?? 'Deposit Wallet (Escrow Protected)'),
            'Booking Status' => 'Confirmed — Check-In QR Ready',
            'Confirmed At' => now()->timezone(config('beyond_borders_mail.company.timezone'))->format('d M Y, H:i') . ' CAT',
        ];

        $audit = $this->dispatch([
            'idempotency_key' => 'booking_confirmed:member:' . ($bookingData['event_id'] ?? $bookingRef),
            'event_type' => 'booking_confirmed',
            'user_id' => $member->id,
            'booking_ref' => $bookingRef,
            'olympus_event_id' => $bookingData['event_id'] ?? null,
            'olympus_tx_ref' => $bookingData['tx_ref'] ?? null,
            'from' => config('beyond_borders_mail.mailboxes.operations'),
            'to' => $member->email,
            'bcc' => [
                config('beyond_borders_mail.mailboxes.sales'),
                config('beyond_borders_mail.mailboxes.operations'),
            ],
            'reply_to' => config('beyond_borders_mail.mailboxes.support'),
            'subject' => "Booking Confirmed ({$bookingRef}) — {$serviceName}",
            'view_data' => [
                'statusLabel' => 'Booking Confirmed',
                'statusColor' => '#2D2677',
                'headline' => 'Your Travel Booking Is Confirmed',
                'recipientName' => $member->name,
                'intro' => 'Your payment has been verified and your reservation is confirmed. Present your Check-In QR code from My Bookings upon arrival.',
                'receiptRows' => $rows,
                'ctaText' => 'View Booking & Check-In QR',
                'ctaUrl' => rtrim(config('app.url'), '/') . '/user/dashboard',
                'ctaColor' => '#F58220',
                'footerNote' => 'Need to change dates or cancel? Visit Member Dashboard -> Support or email support@beyondbordersite.com quoting your Booking Reference.',
            ],
        ]);

        if ($merchant && $merchant->email) {
            $this->dispatch([
                'idempotency_key' => 'booking_confirmed:merchant:' . ($bookingData['event_id'] ?? $bookingRef),
                'event_type' => 'merchant_new_booking',
                'user_id' => $merchant->id,
                'booking_ref' => $bookingRef,
                'olympus_event_id' => $bookingData['event_id'] ?? null,
                'from' => config('beyond_borders_mail.mailboxes.sales'),
                'to' => $merchant->email,
                'bcc' => [config('beyond_borders_mail.mailboxes.sales')],
                'reply_to' => config('beyond_borders_mail.mailboxes.operations'),
                'subject' => "New Confirmed Partner Booking ({$bookingRef}) — {$serviceName}",
                'view_data' => [
                    'statusLabel' => 'New Partner Booking',
                    'statusColor' => '#4CAEE3',
                    'headline' => 'New Verified Booking Received',
                    'recipientName' => $merchant->name,
                    'intro' => 'A Beyond Borders member has completed a paid booking for your service. Please scan the guest Check-In QR via your Merchant Access System upon arrival and upload the final VAT invoice.',
                    'receiptRows' => $rows,
                    'ctaText' => 'Open Merchant Bookings',
                    'ctaUrl' => rtrim(config('app.url'), '/') . '/agency/dashboard',
                    'ctaColor' => '#2D2677',
                ],
            ]);
        }

        return $audit;
    }

    public function sendMerchantPayoutSettled(User $merchant, array $payoutData): ?EmailAuditLog
    {
        $payoutRef = (string) ($payoutData['payout_ref'] ?? 'BB-SET');
        $currency = strtoupper((string) ($payoutData['currency'] ?? 'BWP'));
        $amountFormatted = $currency . ' ' . number_format((float) ($payoutData['amount_major'] ?? 0), 2);

        return $this->dispatch([
            'idempotency_key' => 'payout_settled:' . ($payoutData['event_id'] ?? $payoutRef),
            'event_type' => 'payout_settled',
            'user_id' => $merchant->id,
            'olympus_event_id' => $payoutData['event_id'] ?? null,
            'olympus_tx_ref' => $payoutRef,
            'from' => config('beyond_borders_mail.mailboxes.operations'),
            'to' => $merchant->email,
            'bcc' => [config('beyond_borders_mail.mailboxes.operations')],
            'reply_to' => config('beyond_borders_mail.mailboxes.operations'),
            'subject' => "Partner Settlement Completed ({$amountFormatted}) — Ref {$payoutRef}",
            'view_data' => [
                'statusLabel' => 'Settlement Paid',
                'statusColor' => '#2D2677',
                'headline' => 'Your Merchant Settlement Has Been Completed',
                'recipientName' => $merchant->name,
                'intro' => 'Your verified booking settlement has been released and confirmed.',
                'receiptRows' => [
                    'Settlement Reference' => $payoutRef,
                    'Net Payout Amount' => $amountFormatted,
                    'Status' => 'Settled',
                    'Timestamp' => now()->timezone(config('beyond_borders_mail.company.timezone'))->format('d M Y, H:i') . ' CAT',
                ],
                'ctaText' => 'View Payout History',
                'ctaUrl' => rtrim(config('app.url'), '/') . '/agency/payouts',
                'ctaColor' => '#2D2677',
            ],
        ]);
    }

    public function sendRefundProcessed(User $member, array $refundData): ?EmailAuditLog
    {
        $refundRef = (string) ($refundData['refund_ref'] ?? 'BB-REF');
        $currency = strtoupper((string) ($refundData['currency'] ?? 'BWP'));
        $amountFormatted = $currency . ' ' . number_format((float) ($refundData['amount_major'] ?? 0), 2);

        return $this->dispatch([
            'idempotency_key' => 'refund_processed:' . ($refundData['event_id'] ?? $refundRef),
            'event_type' => 'refund_processed',
            'user_id' => $member->id,
            'booking_ref' => $refundData['booking_ref'] ?? null,
            'olympus_event_id' => $refundData['event_id'] ?? null,
            'olympus_tx_ref' => $refundRef,
            'from' => config('beyond_borders_mail.mailboxes.operations'),
            'to' => $member->email,
            'bcc' => [
                config('beyond_borders_mail.mailboxes.operations'),
                config('beyond_borders_mail.mailboxes.sales'),
            ],
            'reply_to' => config('beyond_borders_mail.mailboxes.support'),
            'subject' => "Refund Completed ({$amountFormatted}) — Ref {$refundRef}",
            'view_data' => [
                'statusLabel' => 'Refund Processed',
                'statusColor' => '#D62884',
                'headline' => 'Your Refund Has Been Confirmed',
                'recipientName' => $member->name,
                'intro' => 'Your approved refund has been finalized and reflected on your account in accordance with our Cancellation, Return & Refund Policy.',
                'receiptRows' => [
                    'Refund Reference' => $refundRef,
                    'Refund Amount' => $amountFormatted,
                    'Status' => !empty($refundData['fully_refunded']) ? 'Fully Refunded' : 'Partially Refunded',
                    'Timestamp' => now()->timezone(config('beyond_borders_mail.company.timezone'))->format('d M Y, H:i') . ' CAT',
                ],
                'ctaText' => 'View My Wallet & Bookings',
                'ctaUrl' => rtrim(config('app.url'), '/') . '/user/dashboard',
                'ctaColor' => '#D62884',
                'footerNote' => 'Note: In accordance with our Referral & Rewards Program Rules, any referral or loyalty credits accrued from a cancelled/refunded booking are automatically adjusted.',
            ],
        ]);
    }

    public function sendComplianceAlert(string $eventKey, string $subject, string $summary, array $details = []): ?EmailAuditLog
    {
        return $this->dispatch([
            'idempotency_key' => 'compliance_alert:' . $eventKey,
            'event_type' => 'compliance_alert',
            'olympus_event_id' => $eventKey,
            'from' => config('beyond_borders_mail.mailboxes.admin'),
            'to' => config('beyond_borders_mail.mailboxes.admin'),
            'bcc' => [config('beyond_borders_mail.mailboxes.operations')],
            'reply_to' => config('beyond_borders_mail.mailboxes.admin'),
            'subject' => '[Compliance Alert] ' . $subject,
            'view_data' => [
                'statusLabel' => 'Action Required',
                'statusColor' => '#D62884',
                'headline' => $subject,
                'intro' => $summary,
                'receiptRows' => $details,
                'ctaText' => 'Open Admin Control Panel',
                'ctaUrl' => rtrim(config('app.url'), '/') . '/admin/dashboard',
                'ctaColor' => '#D62884',
            ],
        ]);
    }

    /**
     * Contact Form Compliance Pipeline:
     * 1. Smart-routes inquiry to Support, Sales, or Info desk based on topic.
     * 2. Sends branded auto-acknowledgement (with Ticket Ref & 24h SLA) to the sender.
     * 3. Sends branded internal alert (with 1-click Reply-To sender + hidden BCC) to the assigned desk.
     */
    public function sendContactInquiryPipeline(object $contactMessage): array
    {
        $ticketRef = 'BB-INQ-' . now()->format('Y') . '-' . str_pad((string) $contactMessage->id, 5, '0', STR_PAD_LEFT);
        $haystack = strtolower(($contactMessage->subject ?? '') . ' ' . ($contactMessage->message ?? ''));

        if (preg_match('/refund|cancel|dispute|wallet|ekyc|kyc|complaint|date change|support|fraud|locked/', $haystack)) {
            $deskLabel = 'Customer Support & Disputes Desk';
            $deskEmail = config('beyond_borders_mail.mailboxes.support');
            $deskBcc = [config('beyond_borders_mail.mailboxes.operations')];
        } elseif (preg_match('/corporate|company|partner|hotel|lodge|booking|quote|group|sports|investment|safari|flight|car/', $haystack)) {
            $deskLabel = 'Reservations, Corporate & Sales Desk';
            $deskEmail = config('beyond_borders_mail.mailboxes.sales');
            $deskBcc = [config('beyond_borders_mail.mailboxes.info')];
        } else {
            $deskLabel = 'General Inquiries Desk';
            $deskEmail = config('beyond_borders_mail.mailboxes.info');
            $deskBcc = [config('beyond_borders_mail.mailboxes.support')];
        }

        $timestamp = now()->timezone(config('beyond_borders_mail.company.timezone'))->format('d M Y, H:i') . ' CAT';

        // 1. Auto-Acknowledgement to Sender
        $userAck = $this->dispatch([
            'idempotency_key' => 'contact_ack:' . $contactMessage->id,
            'event_type' => 'contact_auto_ack',
            'booking_ref' => $ticketRef,
            'from' => config('beyond_borders_mail.mailboxes.info'),
            'to' => (string) $contactMessage->email,
            'bcc' => [],
            'reply_to' => config('beyond_borders_mail.mailboxes.support'),
            'subject' => "We Received Your Inquiry ({$ticketRef}) — Beyond Borders Travel Agency",
            'view_data' => [
                'statusLabel' => 'Inquiry Received',
                'statusColor' => '#4CAEE3',
                'headline' => 'Thank You for Contacting Beyond Borders',
                'recipientName' => (string) $contactMessage->name,
                'intro' => "We have logged your message under reference {$ticketRef} and routed it to our {$deskLabel}. Under our Complaints & Support SLA, a specialist will respond within 24 hours.",
                'receiptRows' => [
                    'Ticket Reference' => $ticketRef,
                    'Assigned Desk' => $deskLabel,
                    'Subject' => (string) $contactMessage->subject,
                    'Received At' => $timestamp,
                    'Message Preview' => \Illuminate\Support\Str::limit(strip_tags((string) $contactMessage->message), 140),
                ],
                'ctaText' => 'Visit Frequently Asked Questions',
                'ctaUrl' => rtrim(config('app.url'), '/') . '/faq',
                'ctaColor' => '#2D2677',
                'footerNote' => 'For urgent travel assistance, call +267 7441 2898 or reply directly to support@beyondbordersite.com quoting your Ticket Reference.',
            ],
        ]);

        // 2. Internal Desk Notification (1-click Reply-To customer + hidden BCC)
        $deskAlert = $this->dispatch([
            'idempotency_key' => 'contact_desk:' . $contactMessage->id,
            'event_type' => 'contact_desk_alert',
            'booking_ref' => $ticketRef,
            'from' => config('beyond_borders_mail.mailboxes.info'),
            'to' => $deskEmail,
            'bcc' => $deskBcc,
            'reply_to' => (string) $contactMessage->email,
            'subject' => "[{$ticketRef}] New Website Inquiry: " . $contactMessage->subject,
            'view_data' => [
                'statusLabel' => $deskLabel,
                'statusColor' => '#F58220',
                'headline' => 'New Customer Inquiry Received',
                'intro' => 'A new message was submitted through the Beyond Borders Contact Us page. Reply directly to this email to respond to the customer.',
                'receiptRows' => [
                    'Ticket Reference' => $ticketRef,
                    'Sender Name' => (string) $contactMessage->name,
                    'Sender Email' => (string) $contactMessage->email,
                    'Sender Phone' => (string) ($contactMessage->phone ?: 'Not provided'),
                    'Subject' => (string) $contactMessage->subject,
                    'Submitted At' => $timestamp,
                    'Message' => strip_tags((string) $contactMessage->message),
                ],
                'ctaText' => 'View in Admin Contact Messages',
                'ctaUrl' => rtrim(config('app.url'), '/') . '/admin/contact-message',
                'ctaColor' => '#2D2677',
            ],
        ]);

        return [
            'ticket_ref' => $ticketRef,
            'desk' => $deskEmail,
            'user_ack' => $userAck,
            'desk_alert' => $deskAlert,
        ];
    }
}
