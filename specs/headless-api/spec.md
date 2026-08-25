# Feature Spec — Headless API and Webhook Runtime

## Purpose
Allow bespoke front ends such as AirixMedia.com to use Perfex Forms as the authoritative intake/workflow backend without inheriting Perfex-rendered UI.

## Airix reference flow
Browser React form -> Airix server function -> Forms API -> submission/workflow -> Perfex/Chatwoot/etc.
API credential remains server-side.
Airix may retain ALTCHA edge verification, but Forms retains authoritative server policy and validation.

## Public schema
Return only published render/validation data. Internal CRM bindings, workflows, staff IDs, secrets, private defaults, and hidden internal metadata are excluded unless explicitly safe.

## API Applications
- scopes,
- form allowlist,
- optional origin/IP policy,
- credential shown once,
- hashed storage,
- rotation/revocation/expiry,
- last-used/audit,
- rate limits.

## Idempotency
Mandatory/recommended for create endpoints. Same key+same request returns original result; same key+different request returns 409.

## Webhooks
Reliable queue, HMAC SHA-256 signature with timestamp/delivery ID, retry with exponential backoff+jitter, dead-letter, replay UI, duplicate-safe event ID.

## SSRF/CORS
Webhook/redirect URLs validated against platform URL policy. Browser CORS only for configured origins; trusted server-to-server use does not need permissive CORS.

## Error/version contract
Stable error codes and `/v1`; definition schema version advertised separately.

## Tasks
1. API router/controllers/error envelope.
2. API app/credential model and scopes.
3. schema serializer.
4. submit/draft/request endpoints.
5. idempotency store.
6. distributed-capable rate limiter abstraction.
7. webhook endpoint/delivery runtime.
8. HMAC/replay docs and tests.
9. audit/integration log UI.
10. Airix contract fixture/E2E test payload.

## Acceptance
- scoped Airix-style server client can submit;
- browser cannot retrieve private workflow config;
- revoked token fails immediately;
- retries do not duplicate submission/native conversion;
- webhook 500 retries then dead-letters;
- replay generates new delivery attempt linked to original event.
