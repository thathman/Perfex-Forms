# Perfex Forms — Architecture

## 1. Component model

### Presentation
- Admin UI: dashboard, builder, forms, submissions, requests, templates, themes, workflows, integrations.
- Client UI: assigned Forms, Requests, status/timeline, contextual actions.
- Public renderer: hosted/embed routes.
- Headless API: schema/draft/submit resources.

### Application services
- `FormDefinitionService`
- `FormPublicationService`
- `FormRenderService`
- `SubmissionService`
- `SubmissionValidationService`
- `FormRequestService`
- `ClientRequestService`
- `RequestConversionService`
- `WorkflowService`
- `ActionExecutor`
- `MergeFieldService`
- `TemplateService`
- `ThemeService`
- `ApiApplicationService`
- `WebhookDeliveryService`
- `FileService`
- `AuditService`
- `EventService`
- `IntegrationRegistry`

Controllers stay thin and call services.

### Repositories/models
Repositories isolate persistence for Forms-owned tables. Native Perfex entities are accessed through entity adapters wrapping approved Perfex models/services.

### Registries/adapters
- field-type registry,
- renderer registry,
- CRM/entity adapter registry,
- action registry,
- integration registry,
- merge-field provider registry.

Optional modules register providers through hooks/contracts; Forms does not query their tables directly.

## 2. Dependency direction

`Controllers/UI/API -> Application Services -> Domain/Policies -> Repositories & Adapters -> Perfex/External Providers`

Domain services must not depend on controller/session globals when avoidable. Actor/context is passed explicitly.

Optional modules depend on published Forms contracts or vice versa through events/adapters, not circular hard install dependencies.

## 3. Canonical definition

A form has a mutable draft definition and immutable published versions.

Definition envelope:
- `schema_version`
- `form_uuid`
- metadata
- settings/modes
- pages/layout
- fields with UUID + stable `key`
- validation
- logic
- calculations
- bindings
- presentation/theme references
- workflow references or embedded portable action config where defined.

Environment-specific IDs are resolved by symbolic references where possible (e.g. custom-field slug/key, staff email only as import resolver hint, lead source stable lookup) and never silently rebound.

## 4. Persistence approach

Prefer normalized top-level domain tables plus canonical JSON snapshots for form definitions and submission values. Do not recreate rows on each builder save.

Published definitions are immutable JSON snapshots. Query-critical metadata is normalized/indexed.

Submission answers can be stored as canonical JSON keyed by field key plus optional indexed extracted values for operational search. Historical field labels/types are read from version snapshot, preventing broken display after edits.

## 5. Events and reliable delivery

Domain transaction writes state plus event/outbox record where delivery matters.
Worker/cron dispatches:
- internal event consumers,
- external webhooks,
- optional integration jobs.

Retry states:
`pending -> processing -> succeeded`
or
`pending -> retry_wait -> dead_letter`

Use exponential backoff with jitter and bounded attempts.

## 6. Workflow execution

A workflow run is pinned to workflow definition/version/config snapshot.
Each action run stores:
- action UUID/type,
- input mapping snapshot,
- resolved non-secret inputs where safe,
- status/attempt,
- output references,
- safe error,
- correlation/idempotency key,
- timestamps.

Action adapters classify errors as retryable/terminal.
External/native side effects are not globally rolled back. Compensating action support is explicit per adapter.

## 7. Identity

Forms relations use durable IDs:
- customer ID,
- contact ID,
- project/etc. ID,
- external identity mapping ID where shared platform mapping exists.

Email may be used for discovery only, never as the sole durable identity once mapping exists.

Headless anonymous submissions remain anonymous unless workflow explicitly resolves identity under a configured policy.

## 8. Security boundaries

### Admin
Staff capability checks at controller and service.

### Client portal
Contact is constrained to customers/entities they are allowed to access. Request tokens cannot expand access.

### Public
Public form only exposes published safe schema. Internal bindings/action config/secrets are not serialized.

### API
API Application + scopes + form/resource authorization + rate limit + idempotency.

### Integration secrets
OpenBao/shared secure secret provider. Database contains secret references/metadata, not values.

### Client credentials
Vault owns values. Forms receives only safe Vault record/request IDs/status.

## 9. Jobs / cron

Cron responsibilities:
- due/reminder Form Requests,
- webhook dispatch/retry,
- workflow retry,
- stale idempotency cleanup,
- expired signed token cleanup,
- retention/anonymization jobs,
- optional analytics aggregation,
- integration health/reconciliation.

Jobs must be bounded/paginated and lock-safe.

## 10. Release architecture

Module version is semantic.
Release bundle contains only module runtime files.
Preflight validates:
- archive structure,
- expected module root,
- version metadata,
- checksum,
- supported Perfex/PHP requirements,
- writable/backup conditions.

Updater creates backup, stages extraction, validates, applies migration chain, and reports recovery path. Published tags/releases are immutable.

## 11. Directory direction

Target structure may evolve, but prefer:
- `controllers/` thin admin/public/api controllers
- `models/` repositories/native compatibility where Perfex expects models
- `services/` application services
- `domain/` value/policy objects where practical
- `libraries/` registries/adapters
- `migrations/` contiguous migrations
- `views/admin`, `views/client`, `views/public`
- `assets/`
- `config/`
- `language/`
- `includes/jobs` or equivalent
- `release_handler.php`
- `docs/`

Do not perform a wholesale framework rewrite incompatible with Perfex/CodeIgniter; modern boundaries are implemented within Perfex module conventions.
