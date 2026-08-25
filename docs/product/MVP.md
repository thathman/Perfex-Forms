# Perfex Forms — MVP

## MVP definition

The MVP is the smallest production-capable release that establishes the final architecture. It is not a CRUD-only form builder.

The MVP must prove five end-to-end paths:
1. staff creates and publishes a versioned form;
2. a public or headless client submits safely;
3. an authenticated client receives/completes a Form Request;
4. an authenticated client creates a Client Request such as Request Estimate;
5. staff converts or automates that request into a native Perfex object through the adapter layer.

## Included

### Foundation
- Greenfield schema reset strategy documented and implemented before first production deployment.
- Contiguous migration chain beginning at the new architecture baseline.
- Domain/service/repository/controller boundaries.
- Canonical form-definition schema with schema version and stable UUIDs/field keys.
- Immutable published versions and mutable draft definition.
- Audit/event outbox foundation.
- background jobs/retry queue foundation for webhooks/integration work.

### Builder and forms
- Modern visual builder using scoped module UI.
- Fields: text, textarea, email, phone, number, currency, URL, date, time, select, multiselect, radio, checkbox, toggle, file, consent, hidden, heading, paragraph, divider, page break.
- Pages/sections and 1–2 column responsive layout.
- required/min/max/pattern/file validation.
- simple AND/OR conditional show/hide rules.
- standard, multi-step, portal, embedded, and headless modes.
- classic/conversational current renderers may be reused only after moving onto canonical schema.
- draft autosave and publish validation.
- reusable Theme/Brand Kit tokens sufficient to create a non-generic branded form.
- template save/create-from-template.
- JSON import/export with validation and environment reference resolution.

### Submissions
- immutable version binding,
- server-side validation,
- drafts/save-resume for authenticated client requests,
- files through hardened storage,
- operational status/review,
- formatted submission record viewer,
- pagination/search/filter,
- CSV export behind permission,
- CRM context relations,
- audit trail.

### Form Requests
- assign to customer/contact,
- context relation,
- due date,
- native email template + in-app/client notification,
- secure token and client-portal access,
- save/resume,
- submitted/completed status,
- reminder job,
- request-more-information/reopen.

### Client Requests
- request-type configuration,
- `+ New Request` in client area,
- at minimum Request Estimate, Project/General Request, Structured Support Intake templates,
- customer/contact context automatic,
- optional related project,
- status/timeline,
- staff queue and detail view,
- manual Create From Request for Estimate, Proposal, Project, Task, Lead, Invoice-draft, and Chatwoot/support handoff adapter when available.

### Workflow/action engine
- ordered triggers/actions,
- conditions,
- mapping values from constants, answers, context, calculations, prior outputs,
- native adapters for Lead, Customer/Contact update, Project, Task, Estimate, Proposal, Invoice draft, Note/Tag,
- explicit permissions for financial actions,
- idempotent action runs,
- retryable vs terminal failure classification,
- execution history and correlation IDs.

### API/headless
- `/api/forms/v1` design implemented for public schema, submit, authenticated drafts/requests, and admin integration endpoints needed by MVP.
- API Applications with scopes, hashed/rotatable credentials, last-used metadata.
- CORS/origin policy.
- idempotency keys.
- pagination/filtering/error contract.
- webhook delivery with HMAC signature, retry/backoff, dead-letter, replay.
- AirixMedia.com supported as a headless integration pattern; migration of its existing Brevo delivery is outside this repository unless separately requested.

### Perfex native integration
- customers/contacts/projects/custom fields,
- estimates/proposals/invoices/tasks/leads,
- native email templates and merge fields,
- in-app notifications,
- activity/audit logging,
- cron/jobs,
- client portal tabs/entry points,
- roles/capabilities.

### Ecosystem extension points
- Vault credential-request field/action contract (adapter optional at MVP if Vault contract is not yet available; no plaintext fallback).
- Onboarding assign/check/events contract.
- Chatwoot structured support handoff contract.
- MCP/Ara read/action service descriptors are documented and permission-aware; direct AI integration deferred.
- generic module adapter registry for Hosting, Handoff, Property, Appointment, Approval, Notifications Inbox, Documenso, etc.

### Release
- semantic version,
- native Perfex update integration/release handler direction,
- GitHub Release ZIP,
- SHA-256,
- archive/version validation,
- pre-upgrade backup,
- migrations,
- rollback/recovery documentation and tests.

## Deferred after MVP

- advanced calculations/formulas,
- matrix/Likert/NPS/image choices/signature/repeaters,
- behavioral drop-off analytics,
- advanced theme animation studio,
- collaborative editing,
- sophisticated workflow branching/compensation designer,
- full approval-workflow UI integration,
- reusable public JS SDK/package,
- OpenAPI generation UI,
- AI-assisted form creation,
- marketplace/template sharing,
- multi-language definition authoring UI beyond Perfex language integration,
- anonymous “continue later” email drafts,
- complex product catalogs/line item builders beyond safe mapped estimate/invoice draft creation.

## MVP dependencies

### Hard
- supported Perfex CRM version with module hooks, client portal, custom fields, email templates, cron, and target native models.
- database supported by Perfex.
- filesystem/storage configuration capable of protected uploads.

### Optional, no circular install dependency
- Vault,
- Chatwoot integration,
- Onboarding,
- Notifications Inbox,
- Approval Workflow,
- Domain & Hosting Manager,
- Handoff,
- MCP/Ara.

If optional modules are absent, Forms remains operational and hides/disables their specific adapters with clear diagnostics.

## Launch blockers

- any workflow path writing directly to core Perfex tables instead of approved adapter/model path where a native service exists;
- unstable field IDs used in portable mappings;
- published definition mutation;
- secret values stored/logged/merge-tagged;
- API credentials stored plaintext;
- no idempotency for submission/action create endpoints;
- unverified/replayable webhooks;
- public file download without authorization;
- hard-coded email bodies for core notifications;
- migration chain not validated from clean install and prior development baseline;
- client boundary bypass;
- financial “send” action not separately permission-gated;
- missing updater checksum/archive/version validation;
- unresolved high-severity security test.

## MVP acceptance criteria

1. A form can be created visually, published as v1, edited into v2, while a v1 submission remains readable.
2. JSON export/import round-trips stable field keys and logic.
3. A scoped headless API client can retrieve schema and submit with idempotency.
4. A client sees an assigned Form Request in the native portal, saves a draft, completes it, and staff sees context/timeline.
5. A client creates Request Estimate and staff creates a prefilled native estimate from it.
6. A workflow automatically creates at least one native CRM object and exposes action history.
7. A failed webhook retries, dead-letters, and can be replayed by authorized staff.
8. Native Perfex email template/notification paths work.
9. Permission tests prove staff/client/API separation.
10. Vault-unavailable credential collection fails closed.
11. The release ZIP/checksum/version/updater preflight passes locally/staging.
