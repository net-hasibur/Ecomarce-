# Luma Storefront

A small Laravel + Vue 3 + Inertia.js e-commerce platform with product management, coupon rules, COD/Stripe checkout, order fulfilment, and printable invoices.

## Contents

- [Storefront](#luma-storefront)
  - [Contents](#contents)
  - [Requirements](#requirements)
  - [Local setup](#local-setup)
  - [Admin access](#admin-access)
  - [Stripe test setup](#stripe-test-setup)
    - [1. Get Stripe test keys](#1-get-stripe-test-keys)
    - [2. Forward webhook events locally](#2-forward-webhook-events-locally)
    - [3. Test payment](#3-test-payment)
  - [Assignment features](#assignment-features)
    - [Storefront UI](#storefront-ui)
    - [Admin UI](#admin-ui)
    - [Coupon schema and rules](#coupon-schema-and-rules)
    - [Additional features](#additional-features)

## Local setup:

Clone/install dependencies and create a local environment file:

```bash
composer setup
php artisan migrate --seed
php artisan storage:link
composer dev
```

Open `http://127.0.0.1:8000/`.

## Admin access

Admin routes are not shown in the public navigation. Open

```text
http://127.0.0.1:8000//admin/login
```

Seeded local admin account:

```text
Email: admin@luma.test
Password: password
```

Change this password before deployment.git commit -m "Add new features"

## Stripe test setup

Stripe is optional for the assignment, but this project supports Stripe Checkout for international cards.

### 1. Get Stripe test keys

In Stripe Dashboard, enable **Test mode**, then copy the publishable key and secret key. Add them to `.env`:

```env
STRIPE_KEY=pk_test_...
STRIPE_SECRET=sk_test_...
STRIPE_WEBHOOK_SECRET=
```

### 2. Forward webhook events locally

Install and log in to the Stripe CLI, then run this while `php artisan serve` is running:

```bash
stripe listen --forward-to http://127.0.0.1:8000//payments/stripe/webhook
```

Stripe CLI prints a signing secret beginning with `whsec_`. Copy it into `.env`:

```env
STRIPE_WEBHOOK_SECRET=whsec_...
```

Clear configuration after changing `.env`:

```bash
php artisan optimize:clear
```

### 3. Test payment

1. Add a product to Bag and go to Checkout.
2. Select **Stripe**.
3. Use this test card:

```text
Card number: 4242 4242 4242 4242
Expiry: any future date
CVC: any 3 digits
ZIP/postal code: any value
```

4. Complete the hosted Stripe Checkout page.
5. Confirm that Stripe CLI reports `checkout.session.completed`, then verify the buyer invoice shows payment confirmation.

Do not use real cards with test keys.

## Assignment features

### Storefront UI

- Responsive hero, catalog, product details, Bag, checkout, and invoice.
- Mobile navigation and clear buyer-only public navigation.
- Product-photo upload support with clean missing-image states.
- Coupon/VAT summary and browser **Download / save as PDF** invoice option.

### Admin UI

- Protected admin login and operations dashboard.
- Product CRUD with image upload, price, stock, category, and visibility controls.
- Coupon CRUD with required-order amount, expiry, usage limits, and active/inactive state.
- Order queue, buyer delivery details, packing items, payment state, and fulfilment updates.
- Low-stock alerts and operational shortcuts.

### Coupon schema and rules

| Field | Purpose |
| --- | --- |
| `code` | Unique buyer-entered coupon. |
| `type`, `value` | Percentage or flat discount. |
| `minimum_order` | Required subtotal before a coupon applies. |
| `usage_limit`, `used_count` | Redemption cap and usage tracking. |
| `expires_at` | Optional coupon expiry. |
| `is_active` | Enable/disable control. |

At Bag/checkout, coupons are validated for active status, expiry, usage limit, and required order amount. Discounts and VAT totals are persisted with the order and shown in the invoice.

### Additional features

- COD and Stripe Checkout payment choices.
- Stripe webhook confirmation structure.
- Stock checks and inventory decrement.
- Public-token buyer invoice URLs instead of exposed sequential IDs.
- Rate limiting for coupon and checkout requests.

