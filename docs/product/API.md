# Perfex Forms — API Design Contract

## Principles

- API-first architecture; external API is not the same as internal service contract.
- Version prefix: `/api/forms/v1`.
- JSON only except file transfer endpoints.
- IDs exposed as UUID/public IDs where practical; internal row IDs are not portable configuration identifiers.
- Server-side validation is authoritative.
- Every mutating request returns a request/correlation ID.
- Create/side-effect endpoints support `Idempotency-Key`.
- Secrets/tokens are never accepted in query strings.
- Pagination is cursor or page-based consistently per resource; MVP may use `page/per_page` if matching Perfex conventions.
- Errors use stable machine codes plus human-safe messages.
- Public schema never exposes internal workflow secrets, API credentials, private bindings, staff-only fields, or integration configuration.

## Authentication classes

### Public form access
Published public form identifier/slug plus anti-abuse controls. No API application needed for browser-hosted public forms.

### Headless application
API Application token issued to trusted server-side application. Scopes and allowed forms/origins restrict access.

### Staff API
Authenticated API identity mapped to staff/role or service identity with scopes and native permission evaluation.

### Client/request access
Perfex client session or purpose-scoped signed request token.

## API Application model

Fields:
- application UUID/name,
- owner/created_by,
- status,
- allowed scopes,
- allowed form UUIDs or wildcard policy,
- allowed origins (browser schema/read only where intentional),
- optional IP allowlist,
- credential hash + prefix/fingerprint,
- created/rotated/expires/last-used/revoked timestamps,
- rate-limit policy reference.

Secrets are displayed once at creation/rotation.

## MVP scopes

- `forms:read`
- `forms:schema:read`
- `forms:submit`
- `forms:drafts:create`
- `forms:drafts:write`
- `forms:requests:read`
- `forms:requests:submit`
- `submissions:read`
- `submissions:export`
- `requests:read`
- `requests:write`
- `workflows:read`
- `workflows:execute`
- `templates:read`
- `integrations:manage`
- `api_applications:manage`

Scopes never bypass native staff/client resource authorization.

## Endpoint sketch

### Form/schema

`GET /api/forms/v1/forms/{form_uuid}`  
Authenticated metadata for permitted callers.

`GET /api/forms/v1/forms/{form_uuid}/schema`  
Returns safe published schema. Query may select version only for authorized non-public callers.

`GET /api/forms/v1/forms/by-slug/{slug}/schema`  
Public/headless safe lookup where form policy allows.

Response includes:
- form UUID/slug,
- published version UUID/number,
- title/description,
- render hints,
- pages/fields/validation/public logic,
- public theme tokens where permitted,
- submission capabilities,
- schema ETag/version.

### Submission

`POST /api/forms/v1/forms/{form_uuid}/submissions`

Headers:
- `Authorization: Bearer ...` for headless app if required,
- `Idempotency-Key: <opaque>`,
- `X-Request-ID` optional caller correlation.

Body:
```json
{
  "form_version": "uuid",
  "source": {
    "channel": "airix-website",
    "url": "/contact/project",
    "utm": {"source": "google"}
  },
  "answers": {
    "full_name": "Example Name",
    "email": "person@example.com",
    "budget": "1500000-5000000"
  },
  "context": {
    "project_public_id": null
  },
  "challenge": {
    "provider": "altcha",
    "token": "opaque"
  }
}
```

Forms may accept a verified-edge challenge marker only under an explicitly trusted integration contract; otherwise Forms independently enforces configured anti-abuse policy.

Response:
```json
{
  "data": {
    "submission_id": "uuid",
    "reference": "PF-2026-000104",
    "status": "submitted",
    "workflow_status": "queued"
  },
  "meta": {"request_id": "uuid"}
}
```

Duplicate idempotency key + same payload returns original response. Same key + different payload returns `409 IDEMPOTENCY_CONFLICT`.

### Drafts

`POST /forms/{form_uuid}/drafts`  
`GET /drafts/{draft_uuid}`  
`PATCH /drafts/{draft_uuid}`  
`POST /drafts/{draft_uuid}/submit`

Anonymous draft support is deferred unless form policy explicitly enables it.

### Form Requests

`POST /form-requests` staff/service only  
`GET /form-requests/{uuid}`  
`POST /form-requests/{uuid}/submit`  
`POST /form-requests/{uuid}/request-changes` staff  
`POST /form-requests/{uuid}/reopen` staff

Purpose-token public route:
`GET /request-tokens/{token}/form`
`POST /request-tokens/{token}/submit`

Tokens are high entropy and stored hashed; token route is rate limited and purpose/version constrained.

### Client Requests

`GET /request-types` client-safe, filtered by entitlement/context  
`POST /client-requests`  
`GET /client-requests/{uuid}`  
`POST /client-requests/{uuid}/cancel` when state policy allows  
Staff:
`POST /client-requests/{uuid}/transition`
`POST /client-requests/{uuid}/convert`

Conversion body:
```json
{
  "target": "estimate",
  "mode": "draft",
  "mapping_overrides": {}
}
```

### Admin forms/templates

`GET /forms`  
`POST /forms`  
`PATCH /forms/{uuid}`  
`POST /forms/{uuid}/publish`  
`GET /forms/{uuid}/versions`  
`GET /forms/{uuid}/export`  
`POST /forms/import`  
`POST /forms/import/validate`  
`GET /templates`  
`POST /templates/{uuid}/instantiate`

### Submissions

`GET /submissions?form=&status=&customer=&project=&from=&to=`  
`GET /submissions/{uuid}`  
`POST /submissions/{uuid}/transition`  
`POST /submissions/{uuid}/convert`  
`GET /submissions/{uuid}/export` permission-gated.

### Webhooks

`GET /webhook-endpoints`  
`POST /webhook-endpoints`  
`POST /webhook-endpoints/{uuid}/rotate-secret`  
`GET /webhook-deliveries`  
`POST /webhook-deliveries/{uuid}/replay`

Webhook payload envelope:
```json
{
  "id": "evt_uuid",
  "type": "forms.submission.submitted",
  "created_at": "2026-08-25T00:00:00Z",
  "data": {...},
  "meta": {"correlation_id": "uuid", "schema_version": 1}
}
```

Headers:
- `X-Perfex-Event-ID`
- `X-Perfex-Delivery-ID`
- `X-Perfex-Timestamp`
- `X-Perfex-Signature: v1=<hmac>`

Signature input is documented canonical byte sequence. Consumer must reject stale timestamps/replayed delivery IDs.

## Error contract

```json
{
  "error": {
    "code": "VALIDATION_FAILED",
    "message": "The form contains invalid fields.",
    "fields": {
      "email": [{"code":"INVALID_EMAIL","message":"Enter a valid email."}]
    }
  },
  "meta": {"request_id":"uuid"}
}
```

Core codes:
- `AUTH_REQUIRED`
- `FORBIDDEN`
- `RESOURCE_NOT_FOUND`
- `FORM_NOT_PUBLISHED`
- `FORM_VERSION_MISMATCH`
- `VALIDATION_FAILED`
- `RATE_LIMITED`
- `IDEMPOTENCY_CONFLICT`
- `REQUEST_EXPIRED`
- `REQUEST_STATE_CONFLICT`
- `INTEGRATION_UNAVAILABLE`
- `WORKFLOW_FAILED`
- `APPROVAL_REQUIRED`
- `UNSAFE_URL`
- `FILE_REJECTED`

## Rate limiting

At least:
- public form/IP,
- request token/IP,
- API application,
- sensitive admin actions.

Return `429` plus retry metadata. Distributed deployment must use a shared limiter rather than process memory.

## Filtering/pagination

All list APIs:
- enforce max page size,
- deterministic order,
- filter allowlist,
- no arbitrary SQL/order field injection.

## Idempotency persistence

Store application/actor + route/action + key + request hash + response reference + expiration.
Financial conversion keys should live long enough to prevent accidental duplicate object creation.

## API audit

Audit:
- application/actor,
- scope,
- resource,
- method/action,
- result/status,
- request/correlation ID,
- IP/user agent where appropriate,
- no bearer token or sensitive answer dumps.

## Future OpenAPI

This document is the design contract. Generate/publish OpenAPI after endpoint implementation stabilizes, preserving these semantics.
