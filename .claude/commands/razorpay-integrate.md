# Razorpay Integration

Integrate Razorpay payment processing for the Ananda Yoga app.

## Instructions

Integration scope: $ARGUMENTS

Reference pricing from `/home/tarun-chauhan/Desktop/Apps/unnatdigital/project-research/ananda-yoga-requirements.md` (F2: Membership & Pricing).

### Payment types to support:
1. **One-time payments** — drop-in classes, workshops, retreats
2. **Recurring subscriptions** — monthly/annual memberships (Razorpay Subscriptions API)
3. **Installment plans** — teacher training programs

### Implementation:
1. **Config** — Razorpay key/secret in `.env`, config file
2. **Service class** — `RazorpayService` for all payment operations
3. **Webhook handler** — verify signatures, handle payment.captured, subscription.charged, payment.failed
4. **Payment model** — polymorphic (booking, membership, retreat, workshop)
5. **Invoice generation** — GST compliant for Indian billing
6. **Currency support** — INR primary, USD/EUR/GBP for international
7. **Error handling** — failed payments, retries (3 attempts over 7 days), grace period

### Security:
- Never log full card details
- Verify webhook signatures
- Use server-side amount verification
- HTTPS only for payment pages
