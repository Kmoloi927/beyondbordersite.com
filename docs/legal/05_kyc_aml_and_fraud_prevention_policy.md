# KYC, AML & Fraud Prevention Policy

**Effective Date:** 16 December 2026  
**Entity:** Beyond Borders Travel Agency PTY LTD (Reg: `BW000660606`)  
**Compliance & Security Contact:** `admin@beyondbordersite.com` | Operations: `operations@beyondbordersite.com`

---

## 1. Regulatory Commitment
Beyond Borders Travel Agency PTY LTD is committed to preventing money laundering, terrorist financing, identity theft, payment fraud, and referral abuse in accordance with the **Botswana Financial Intelligence Act (FIA)** and applicable **Bank of Botswana (BoB)** guidelines.

## 2. Electronic Know Your Customer (eKYC) Verification
1. **Individual Members:** Before enabling full Deposit Wallet, Travel Card Wallet, or withdrawal capabilities, Members must complete eKYC identity verification through our regulated financial settlement partner's secure onboarding workflow (including government-issued ID / Omang / Passport verification and liveness/sanctions screening as required).
2. **Corporate Accounts & Travel Partners (Merchants):** Companies and Merchants must submit valid business registration documents (CIPA certificate, tax/VAT registration, authorized signatory identification, and settlement bank/mobile-money details) prior to marketplace activation or Corporate Wallet funding.
3. **Verification Status:** Accounts with incomplete, expired, or unverified eKYC remain restricted to browsing or lower statutory transaction tiers until verification is completed.

## 3. Anti-Fraud & Account Security Controls
Beyond Borders enforces strict technical and operational safeguards across the PWA:
- **Strong Authentication:** Minimum 12-character complex passwords (mixed case, numbers, symbols), login rate limiting (`throttle:5,1`), encrypted sessions, and immediate session rotation on login.
- **Idempotency & Replay Protection:** Every financial instruction uses a unique idempotency key; all settlement notifications require cryptographic signature verification and timestamp replay checks.
- **File Upload Sanitization:** All uploaded merchant invoices and support attachments undergo strict MIME-type allowlisting and random UUID renaming outside executable directories.
- **Append-Only Audit Logging:** All authentication events, role escalations, check-in verifications, and settlement actions are recorded in immutable audit logs (`bb_audit_logs`).

## 4. Prohibited Transactions & Abuse
The following activities are strictly prohibited and result in immediate account restriction:
- Structuring deposits or bookings to evade statutory KYC/AML thresholds.
- Operating fictitious, duplicate, or third-party "mule" accounts.
- Self-referrals, circular bookings, or synthetic deposits designed to game the Referral or Rewards program.
- Using stolen payment instruments or unauthorized corporate credentials.

## 5. Suspicious Activity Escalation & Account Freezing
Where unusual, fraudulent, or suspicious activity is detected, Beyond Borders and/or our regulated financial settlement partner may place a temporary hold on pending transactions or freeze wallet operations pending investigation, and report suspicious transactions to the **Financial Intelligence Agency (FIA)** of Botswana as required by law without prior notice ("no tipping-off" obligation).
