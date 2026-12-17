# Cookie & PWA Local Storage Policy

**Effective Date:** 16 December 2026  
**Entity:** Beyond Borders Travel Agency PTY LTD (Reg: `BW000660606`)  
**Contact:** `info@beyondbordersite.com` | Support: `support@beyondbordersite.com`

---

## 1. What Are Cookies & PWA Storage?
When you use the Beyond Borders Progressive Web Application (PWA) on mobile or desktop, small text files (**cookies**) and browser storage (**Service Worker static cache**) are used to keep your session secure, protect against cross-site forgery, and enable fast app-like loading.

## 2. Strict Security Rules for Financial & Mobile-Money Data
To protect your wallet and account security:
- **Zero Financial Caching:** Our PWA Service Worker (`sw.js`) **never caches** authentication endpoints, wallet balances, transaction histories, eKYC statuses, or `/api/*` responses.
- **No-Store Security Headers:** All authenticated Member (`/user/*`), Merchant (`/agency/*`), Admin (`/admin/*`), and API (`/api/*`) routes enforce `Cache-Control: no-store, no-cache, must-revalidate` so sensitive data is never persisted on shared devices.
- **Encrypted Session Cookies:** All session cookies are encrypted server-side, marked `HttpOnly`, `SameSite=Lax`, and `Secure` over HTTPS/TLS in production.

## 3. Categories of Cookies We Use
| Category | Purpose | Required? |
| :--- | :--- | :--- |
| **Strictly Necessary Security Cookies** | Maintains your encrypted login session, CSRF token (`XSRF-TOKEN`), and role-based dashboard routing. | Yes — cannot be disabled without breaking login & bookings. |
| **Functional & Preference Cookies** | Remembers selected currency (`BWP`), language, and booking search filters. | Optional — enhances booking convenience. |
| **PWA Static Asset Cache** | Caches static app icons, logos, and offline shell assets so the PWA launches quickly on mobile networks. | Automatic — contains zero personal or financial data. |

## 4. Managing Cookies & Clearing PWA Data
You can clear or restrict cookies and site storage at any time through your browser settings. Please note that disabling strictly necessary cookies will prevent you from signing in, managing wallets, or completing bookings on Beyond Borders.

For privacy or cookie inquiries, contact **`info@beyondbordersite.com`** or **`support@beyondbordersite.com`**.
