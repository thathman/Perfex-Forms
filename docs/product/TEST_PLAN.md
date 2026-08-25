# Perfex Forms — Test Plan

## Test environments

All automated and release tests run locally/staging under the project’s local-first development policy. Do not rely on GitHub Actions for routine CI due to project constraints. GitHub remains release/public source after local validation.

Use:
- clean Perfex staging install,
- upgrade staging from current development `1.0.0` database if encountered,
- optional integration combinations,
- browser matrix,
- realistic database volume fixtures.

## Unit

- canonical definition schema parsing/normalization,
- stable key/UUID generation,
- validation rules,
- conditional logic,
- merge field allow/deny,
- URL/SSRF validation,
- token hashing/expiry,
- idempotency request hashing,
- workflow condition evaluation,
- retry classification/backoff,
- permission policies,
- request state transitions.

## Integration

- form draft -> publish -> v2 history,
- submission pinned to version,
- native Perfex model adapters/hook behavior,
- custom field read/write bindings,
- email template registration/send,
- notification events,
- cron reminder/retry,
- file storage/download authorization,
- audit/event outbox.

## Migration

- fresh activation,
- every migration in order,
- re-running migrations safely,
- migration failure recovery,
- current dev schema reset/upgrade path as chosen,
- no missing numbering,
- deliberate no-op slots if required,
- large table/index timing in staging.

## API

- auth missing/invalid/expired/revoked,
- scope combinations,
- application form allowlist,
- rate limits,
- CORS,
- schema privacy,
- validation error shape,
- pagination/filter injection,
- idempotent duplicate same payload,
- idempotency conflict different payload,
- request token expiry/replay,
- upload size/type failures.

## Permissions

Matrix tests across:
- admin,
- form designer,
- operator,
- finance permission/no finance,
- support,
- client contact A vs contact B,
- customer A vs B,
- API application with minimal scopes.

Prove resource isolation at service level, not only hidden UI.

## Security

- CSRF on browser mutations,
- stored/reflected XSS in labels/descriptions/answers/imports,
- SQL injection attempts,
- malicious JSON/import payload,
- SSRF webhook/redirect targets,
- local/private/link-local URL rejection,
- path traversal/extension spoof/MIME spoof,
- oversized/decompression-bomb style upload policy,
- unauthorized direct file URL,
- signed webhook tamper/replay/stale timestamp,
- API token leakage in logs,
- secret merge-tag attempts,
- Vault-unavailable credential request,
- audit redaction.

## Client portal

- mobile 320px+,
- keyboard/focus/error summary,
- assigned form lifecycle,
- draft resume,
- more-information/reopen,
- new client request,
- project contextual request,
- inactive contact,
- removed project access,
- accessible status/timeline.

## Admin UI

- builder drag/reorder,
- autosave/concurrency warning,
- responsive preview,
- publish validation,
- JSON import resolution,
- template instantiate,
- submission viewer,
- bulk filters/actions,
- workflow history/retry,
- empty/error/loading states.

## Visual/accessibility

- WCAG 2.2 AA target,
- screen-reader labels,
- focus order,
- reduced motion,
- dark/light theme contrast,
- field errors not color-only,
- no layout overflow at 320px,
- portal/native Perfex shell compatibility,
- embedded isolation/no CSS leakage.

## Workflows / native conversions

For each adapter:
- happy path,
- missing required native data,
- native model validation failure,
- duplicate conversion,
- actor lacks permission,
- action already succeeded then retry,
- downstream action failure,
- output merge to later action,
- financial draft vs send separation.

## External integrations

### Webhooks
- signature correctness,
- remote 2xx/4xx/5xx/timeouts,
- exponential retry,
- dead-letter,
- replay,
- duplicate delivery tolerance.

### Chatwoot
- unavailable,
- contact mapping missing,
- conversation creation success,
- retry without duplicate conversation via idempotency.

### Vault
- request success,
- already-linked request,
- unavailable,
- fulfilled event updates safe status,
- no secret value reaches Forms.

### Onboarding
- assign form,
- deep link,
- completion check,
- completion event.

## Regression

Preserve validated useful behavior where retained:
- public form display,
- choice fields,
- files,
- classic/conversational if carried forward,
- CSV export behavior replaced with secure equivalent,
- anti-spam baseline.

## Performance

Fixtures:
- 500 forms,
- 50 versions/form worst-case sampled,
- 1M submissions aggregate target test dataset where feasible,
- large request queues,
- webhook backlog.

Measure:
- paginated list queries,
- submission detail,
- public schema,
- normal submit,
- cron batch,
- event delivery.

No list endpoint loads all submissions/entries into memory.

## Updater/release

- release ZIP root/module structure,
- checksum match/mismatch,
- version metadata match/mismatch,
- corrupted/traversal archive rejection,
- backup creation,
- migration success/failure,
- rollback/recovery,
- occupied version/tag preflight,
- install on clean staging,
- upgrade on staging,
- no GitHub Action dependency for validation.

## E2E release scenarios

1. Headless project enquiry -> Forms submission -> lead workflow -> acknowledgement.
2. Support form -> Client Request -> Chatwoot handoff -> visible context.
3. Staff Form Request -> client draft -> submit -> onboarding completion event.
4. Client Request Estimate -> staff conversion -> estimate draft -> relationship visible.
5. Workflow partial failure -> retry only failed retryable action -> no duplicate prior objects.
6. JSON export staging -> import production-like environment -> resolve references -> publish.
