# Changelog

## 2.8.0 - 2026-12-17

- Support 17 treasury and address book routes for Wholly Crypto 9.4.5. Use `send()` for a single authorized send, or preview without spending. Track transfers, configure sweeps and manage destinations with independent permissions.
- Direct sends require an explicitly granted key with USD limits. No key receives this permission automatically.
- Add 14 merchant workspace operations for Wholly Crypto 9.4.3, including discovery, reports, payment changes and delivery retries. Project, store and payment asset edits accept a conditional ETag.

## 2.7.0 - 2026-10-06

- Add a separate Marketplace client for merchant 8.0.0: 45 scoped routes for vendors, allocations, protected balances, payout approval, policies and signed events.
- Exact decimal/atomic strings, explicit retry keys and project scope on every request. Existing Merchant and Operator clients keep their contracts.
- Include inert multi-vendor invoice/payout examples and a signed Marketplace webhook receiver with duplicate-handling guidance.
## 2.6.0 - 2026-10-01

- Add a separate OperatorClient for the opt-in Operator API in Wholly Crypto 7.4.0: merchant/user onboarding, invitations, local credits, projects/stores, reporting and scoped credentials.
- Add token-only invitation acceptance, explicit write retry keys, public route fixtures and signed lifecycle webhook examples. Ordinary merchant and invoice callbacks remain compatible.
- Document permissions, tenant boundaries, one-time secrets and uncertain request recovery. Minimum supported runtimes are unchanged.

## 2.5.0 - 2026-09-20

- Document merchant 5.6.0 store-specific checkout/API domains and unchanged signed callback links on retry.
- Support checkout `show_project_name` and `show_store_name` appearance controls; Node includes typed fields.
- Preserve decimal precision, idempotency, signing and supported runtime versions.

## 2.4.0 - 2026-09-16

- Safe actionable invoice exception summaries for scanner, wallet and rate prerequisites.
- Add `getDetails()` and `getPaymentMethodIssues()`; raw remote text stays out of default logs.
- Document merchant 5.5.0 receive readiness. PHP 7.4+ and API/idempotency compatibility retained.


## 2.3.1 - 2026-09-16

- Refresh the merchant 5.4.0 contract: invoice selections ignore inactive/unaccepted choices, use store defaults when nothing matches, and include all active assets for chain-only selections.
- Explain chain-specific readiness diagnostics and private API error access. Preserve exact amounts, idempotency, ambiguity rejection and all notification behavior.

## 2.3.0 - 2026-09-15

- Add chain-scoped `asset_tickers` invoice examples for merchant 5.3.0+. Keep UUID selections for backward compatibility and ambiguous symbols.
- Refresh the public API fixtures and document where to copy a store's chain/ticker selection. Transport and notification behavior is unchanged.

## 2.2.0 - 2026-09-15

- Document per-invoice chain/asset selection for merchant 5.1.0+, including separate Bitcoin Lightning selection.
- Refresh public API request fixtures and verify exact JSON lists and idempotent retries. Omitted selections retain existing behavior.

## 2.1.0 - 2026-09-14

- Support merchant 4.1.0 rich IPN/webhook payload version 2, including signed event identity and project/store scope. Retained legacy events remain supported.
- Add paginated invoice payment-history reads, with exact amounts, rail/asset identifiers and invalidated observations.
- Update receiver examples to compare invoice-state fields when deduplicating a revision, so separate events at the same sequence are accepted. Reject wrong signed project scope and conflicting state.
- Document locked rates versus advisory market snapshots, tolerance, confirmation handling, truncation, privacy and safe fulfilment. Refresh every public API fixture and callback example.

## 2.0.0 - 2026-09-14

- Target merchant 4.0.0: invoice responses use `invoice_id`, matching IPN/webhooks; `public_id` is removed by the server. Update custom response readers before upgrading the merchant.
- Refresh all request/response fixtures, create/list examples and history documentation. PHP 7.4+ support and callback verification are unchanged.

- Explain IPN versus webhook selection and secrets, all invoice statuses and the complete callback body.
- Add callback setup/worker guidance and a verified JSON sample in examples, with links to the live documentation.
- Show string casts for amount variables and explain why floating-point calculations lose precision.
- Harden the optional SQLite receiver example with signed project/invoice/sequence deduplication and conflict detection. See the example's migration note.


## 1.1.0 - 2026-09-14

- Support PHP 7.4+ with Composer or the standalone loader, without third-party runtime dependencies.
- Replace PHP 8-only syntax/helpers and accept both PHP 7 cURL resources and PHP 8 cURL objects.
- Preserve read-only value access through private storage/getters, reject reinitialization and retain public JSON shapes. Native readonly reflection and get_object_vars are not the property interface.
- Keep existing PHP 8 named arguments and SensitiveParameter protection; document safe trace settings on older runtimes.
- Make all examples and tests PHP 7.4-compatible, expand the optional CI matrix and note PHP 7.4's upstream end of security support.
- No API, amount encoding, idempotency or callback-signature changes. Still targets merchant API v1, tested against merchant 3.5.0.

## 1.0.2 - 2026-09-14

- Add a standalone `autoload.php` for manual ZIP/Git installations without Composer or a `vendor/` directory.
- Document manual installation and direct `new \WhollyCrypto\Client(...)` usage without `use` imports.
- Make the runnable invoice and IPN/webhook examples work directly from an extracted SDK ZIP.
- Exclude generated dependencies, local lockfiles and credential files from Composer archives.
- Test standalone loading, namespaced applications and Composer coexistence on PHP 8.1 and 8.3.
- No API, amount encoding, idempotency or callback-signature changes. Still targets merchant API v1, tested against merchant 3.5.0.

## 1.0.1 - 2026-09-13

- Support PHP 8.1+ with a matching Composer requirement and PHP 8.1–8.5 CI template.
- Replace PHP 8.2-only readonly classes with readonly properties while preserving immutable values and rejecting dynamic properties.
- Add compatibility regressions and document safe exception logging on PHP 8.1.
- All 13 test suites and syntax checks pass on PHP 8.1.34 and PHP 8.3.6.
- No API, amount encoding, idempotency or callback-signature changes.

## 1.0.0 - 2026-09-13

- Initial SDK for all 17 public merchant API endpoints, tested against Wholly Crypto 3.5.0.
- Invoice creation with explicit idempotency keys, deterministic JSON and exact decimal strings.
- Search and pagination, asset/token configuration, wallet balances and reconciliation reads.
- IPN/webhook HMAC verification, bounded clock tolerance and a durable receiver example.
- Separate unauthenticated checkout reader, including Lightning-aware response preservation.
- Verified HTTPS, no redirects, bounded response sizes, typed errors, quota headers and opt-in safe retries.
- PHP 8.2+ syntax, tested on PHP 8.3; optional PHP 8.2–8.5 CI template.
- MIT license; no third-party runtime dependencies.
