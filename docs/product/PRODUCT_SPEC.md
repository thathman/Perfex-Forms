# Perfex Forms — Product Specification

**Status:** Implementation-ready planning baseline  
**Target:** Next production line after the current greenfield `1.0.0` code drop  
**Product role:** Structured intake, form delivery, client requests, CRM data movement, and workflow-input platform for Perfex CRM  
**System of record:** Perfex CRM for business/customer/project records; Perfex Forms for form definitions, requests, submissions, and form-workflow execution records

## 1. Product vision

Perfex Forms is not a generic form plugin and is not “Google Forms inside Perfex.” It is the structured communication and workflow-intake layer between public websites, clients, staff, Perfex CRM, and the wider Perfex module ecosystem.

The module provides one canonical form-definition engine that can be consumed by:
- a first-class visual form builder,
- hosted/public forms,
- native client-portal forms,
- assigned Form Requests from staff to clients,
- Client Requests from clients to staff,
- headless front ends such as AirixMedia.com,
- internal staff forms,
- API clients,
- automation/workflow actions,
- future permission-aware AI/MCP tools.

The same canonical definition must drive visual editing, JSON import/export, API schema delivery, rendering, version history, templates, validation, logic, and submissions.

## 2. Problem statement

Perfex has many business objects but no coherent, reusable input layer that can:
1. collect structured information beautifully,
2. preserve CRM context,
3. route responses into native Perfex objects,
4. support both anonymous/public and authenticated client workflows,
5. expose a safe headless API,
6. support reusable templates and machine-readable definitions,
7. preserve auditability and workflow lineage,
8. participate cleanly in the wider module ecosystem.

The current repository provides a useful standalone builder and response database, but integration is shallow. Its current lead creation writes directly to the leads table, contact mapping is incomplete, field saving destroys and recreates field IDs, notification bodies are hard-coded, client-area integration is absent, and there is no production API, migration chain, event runtime, or hardened updater.

## 3. Users / personas

### Staff administrators
Configure module settings, API applications, themes, templates, request types, workflows, retention, and integrations.

### Staff form designers
Create forms visually or by JSON/template, configure fields, logic, layout, themes, publishing, mappings, and notifications.

### Staff operators
Review submissions and requests; ask for more information; manually create or convert CRM records; retry failed workflow actions; export allowed data.

### Client contacts
Receive forms, complete assigned Form Requests, create Client Requests, save drafts, review statuses/history, and act from the native Perfex client portal.

### Public respondents
Complete public/embedded forms without a Perfex account, subject to form-specific security and anti-spam policy.

### External applications
Submit or retrieve form schemas through scoped API applications without receiving unnecessary Perfex access.

### Platform modules
Consume Forms through service contracts/events instead of direct table coupling.

### Native AI / Ara
Eventually consumes permission-aware resources and actions through the common Perfex MCP/AI layer. Forms does not embed an independent AI engine.

## 4. Goals

1. Create a durable canonical form-definition and versioning architecture.
2. Make form design and rendering visually excellent, responsive, accessible, and independent of Perfex’s legacy styling limitations.
3. Provide hosted, portal, embedded, and headless delivery modes.
4. Make submissions actionable: create/update/move data across meaningful Perfex entities.
5. Support both staff-to-client Form Requests and client-to-staff Client Requests.
6. Integrate natively with customers, contacts, projects, estimates, proposals, invoices, tasks, contracts, tickets/support context, custom fields, notifications, email templates, permissions, logs, cron, and API/events.
7. Keep Chatwoot as the source of truth for new support conversations while allowing Forms to collect structured support intake and create/sync business context.
8. Keep credentials out of ordinary form storage; route client-facing credentials to Vault and machine/service secrets to OpenBao.
9. Expose API, events, idempotency, retry, observability, and webhook signing from the beginning.
10. Provide a safe release/update path consistent with the hardened Magic Login updater model.

## 5. Non-goals

- Rebuilding Chatwoot as a ticket/chat/conversation engine.
- Becoming a standalone marketing automation suite.
- Becoming a payment processor.
- Becoming a credential manager.
- Becoming an onboarding orchestrator.
- Creating a separate AI assistant inside Forms.
- Directly reaching into other module tables when a service/event contract can be used.
- Storing secret values in merge tags, logs, submissions, or workflow histories.
- Preserving the current database model merely for compatibility; the module is greenfield/unused and may reset schema before production use.
- Making the MVP “basic CRUD.” The MVP must establish the target architecture.

## 6. Design principles

### One definition, many surfaces
Visual builder, JSON, API, templates, renderers, and version history all operate on one canonical definition schema.

### Stable machine identity
Every form, field, page, action, and rule has a stable UUID/key. Database row IDs are not used as portable configuration references.

### Perfex-native business behavior
CRM object creation/update must flow through Perfex services/models/hooks where supported, not raw table inserts.

### Beautiful by design
The module may use its own scoped design system. It should feel first-party but must not inherit poor legacy UI patterns.

### Context before duplication
Known client/contact/project information should be prefilled or selected from native Perfex data rather than re-entered.

### Explicit workflow lineage
A submission or request must show which CRM records and external actions it produced.

### Platform boundaries
Forms owns structured collection and form/request workflow. Other modules retain their own domains.

### Safe automation
Side-effecting actions support dry-run/validation, idempotency, ordered execution, audit trails, and visible failure/retry states.

## 7. Terminology

**Form** — logical reusable form identity.  
**Form Version** — immutable published snapshot of a form definition.  
**Draft Definition** — mutable working definition before publication.  
**Field Key** — stable human-readable machine key, e.g. `company_name`.  
**Template** — reusable form/version/workflow/theme seed.  
**Theme / Brand Kit** — reusable presentation tokens and component styling.  
**Submission** — captured response against a specific form version.  
**Draft Response** — resumable in-progress response.  
**Form Request** — staff requests structured information from a client/contact.  
**Client Request** — a client asks the business to do something, using a form-backed request type.  
**Request Type** — configured client-request behavior: form, statuses, allowed conversions, mappings, permissions, notification policy.  
**Workflow** — ordered rule/action graph triggered by domain events.  
**Action Run** — one execution attempt of a workflow action.  
**CRM Context** — typed relation such as customer/contact/project/estimate/invoice.  
**Conversion** — manual or automated creation/update of native Perfex objects from a request/submission.  
**API Application** — scoped external integration identity.  
**Headless Form** — external UI consumes schema/submission APIs while Forms remains the backend/workflow engine.

## 8. Major capabilities

### 8.1 Canonical definition engine
- Draft and immutable published versions.
- Stable UUIDs and field keys.
- JSON schema version.
- Validation rules.
- Pages/sections/layout.
- Conditional logic.
- Calculations.
- native Perfex field bindings.
- metadata and presentation configuration.
- publish/restore/compare.

### 8.2 Visual builder
Four primary work areas:
- Elements
- Canvas
- Properties / Data / Logic / Design
- top toolbar for Structure, Logic, Design, Preview, Integrations, Publish

Required builder behavior:
- drag/drop and reorder,
- responsive desktop/tablet/mobile preview,
- multi-page forms,
- fields, content blocks, sections, grids,
- native Perfex/custom-field bindings,
- conditional logic,
- calculations,
- action configuration,
- live validation,
- autosave draft definition,
- accessibility checks,
- unsaved-change protection,
- publish validation.

### 8.3 Field library
MVP architecture must support extension registration. Product target includes:
- short/long text,
- email, phone, number, currency, percentage, URL,
- date, time, datetime, date range,
- select, multiselect, radio, checkbox, toggle,
- choice cards/image choices,
- rating/NPS/Likert/slider/matrix,
- address/country/state/language,
- files/images/multiple files,
- signature,
- consent/terms,
- hidden/calculated/formula,
- repeater/table rows,
- lookup/autocomplete,
- rich-text answer,
- quantity/product/service selector,
- headings, paragraphs/notices, images/video/dividers/spacers.

Password/credential collection is not an ordinary field type. Credential requirements route to Vault.

### 8.4 Presentation modes
- Standard
- Conversational
- Multi-step
- Compact
- Portal
- Embedded
- Headless

Theme Studio includes typography, spacing, width, backgrounds, borders, radius, field states, labels, descriptions, buttons, progress, choice controls, success screen, and light/dark variants.

Brand Kits allow saved themes such as Airix Atlas without coupling the module to Airix-specific design values.

### 8.5 Templates
Template library with categories such as Sales, Client Onboarding, Projects, Support Intake, Feedback, Finance, Publishing, Hosting, Legal/Consent.
Templates may include definition, logic, theme, workflow/action configuration, notifications, and mapping references, but exclude secrets.

### 8.6 JSON import/export
- Import from paste/upload.
- JSON schema validation.
- resolve environment-specific references.
- preview before creation.
- export canonical definition.
- diff-friendly stable keys.
- version control friendly.
- schema migrations when JSON format evolves.

### 8.7 Submission lifecycle
Default:
`draft -> submitted -> in_review -> accepted|needs_changes -> completed`
Optional simplified lifecycle for forms that do not require review.
Archived is orthogonal, not a business workflow status.

Submissions keep:
- form/version identity,
- respondent identity/context,
- source,
- UTM/referrer where allowed,
- values snapshot,
- file references,
- workflow/conversion links,
- audit and timestamps.

### 8.8 Form Requests
Staff requests information from one or more client contacts.
Features:
- due date,
- assigned recipient,
- secure signed token or authenticated portal access,
- reminders,
- save/resume,
- request-more-information/reopen,
- status and timeline,
- CRM context,
- client portal entry,
- completion checks for Onboarding.

### 8.9 Client Requests
Client portal exposes `+ New Request`.
Configurable request types may include Request Estimate, New Project, Project Change, Hosting/Domain action, Consultation, Billing Question, Support Intake, General Request.

A Client Request:
- is a business entity separate from the raw submission,
- is contextual to customer/contact and optionally project/contract/invoice/property/etc.,
- supports request statuses,
- has staff assignment/priority,
- provides conversion actions,
- records resulting native Perfex entities.

Default lifecycle:
`submitted -> under_review -> more_information_needed -> approved -> in_progress -> completed`
Alternative exits:
`declined`, `cancelled`.

### 8.10 Manual and automated conversion
A request/submission can be used to:
- create/update Lead,
- create/update Customer/Contact,
- create Project,
- create Task,
- create Estimate,
- create Proposal,
- create Invoice,
- create Contract,
- create/update safe custom fields,
- add Note/Tag,
- invoke support/Chatwoot adapter,
- trigger another Form Request,
- send email/notification,
- emit webhook/event.

Manual “Create From Request” uses the same mapping/action adapters as automation and records lineage.

### 8.11 Invoice/estimate/proposal actions
Financial actions require explicit configuration and permissions.
Mappings may source values from:
- constants,
- form answers,
- CRM context,
- calculations,
- safe merge tags,
- prior action outputs.

“Create and Send” is distinct from “Create Draft” and must be permission-gated.

### 8.12 Merge tags
Scopes:
- form,
- form request/client request,
- submission,
- answers via stable field keys,
- CRM context,
- safe native Perfex merge fields,
- action outputs.

Allowed surfaces:
- field default values,
- hidden metadata,
- headings/descriptions,
- thank-you content,
- redirect URLs (safe allowlist),
- emails,
- webhooks,
- task/ticket descriptions,
- estimate/proposal/invoice mapped fields,
- notification text.

Secrets are never merge-tag accessible.

### 8.13 Analytics/reporting
Product target:
- views,
- starts,
- submissions,
- completion/abandonment,
- average completion time,
- page/field drop-off,
- source/UTM,
- client request turnaround,
- overdue requests,
- conversion to lead/estimate/project/etc.

MVP only needs operational metrics and request/submission counts; advanced behavioral analytics may follow.

## 9. Functional requirements

### FR-001 Canonical schema
All editable/published form behavior must be serializable to a versioned canonical JSON definition with stable keys.

### FR-002 Immutable published versions
Published versions cannot be silently mutated. Changes create a new version.

### FR-003 Stable submission interpretation
Every submission references the exact published version it used.

### FR-004 Native entity adapters
CRM actions use an adapter/service layer and native Perfex models/hooks.

### FR-005 Request directionality
Form Requests and Client Requests are separate entities/use cases sharing the form engine.

### FR-006 Native client portal
Clients can view assigned forms, drafts, completed forms, and requests without seeing admin tables.

### FR-007 Headless API
External front ends can retrieve safe form schema and submit without using Perfex-rendered HTML.

### FR-008 API applications
External integrations use scoped applications/tokens; no all-powerful form token by default.

### FR-009 Idempotency
Submission and side-effecting action APIs accept idempotency keys and reject/replay duplicates deterministically.

### FR-010 Workflow lineage
Each workflow/action attempt is stored and visible with status, correlation ID, output references, and safe error details.

### FR-011 JSON import/export
Definitions import/export without reliance on environment-specific numeric row IDs.

### FR-012 Native email templates
Module notifications use Perfex email templates and merge fields; no embedded default notification HTML as the primary mechanism.

### FR-013 Form security
Public forms enforce server-side validation, anti-spam policy, rate limits, secure file handling, CSRF where browser session semantics apply, and signed URLs/tokens where needed.

### FR-014 Secrets
Credentials are routed to Vault; infrastructure integration secrets reference OpenBao/shared secure settings and are never exposed in responses/logs.

### FR-015 Events
Meaningful domain events are emitted for forms, versions, submissions, requests, workflows, and integrations.

### FR-016 Onboarding contract
Forms exposes assign-form/deep-link/completion-check/event contracts to Onboarding but does not orchestrate onboarding itself.

### FR-017 Support boundary
Structured support intake may be collected in Forms; Chatwoot remains communication/support source of truth for new support operations.

### FR-018 Auditability
Create/update/delete/publish/submit/review/convert/retry/configure/export/API-token actions are auditable.

### FR-019 Accessibility
Hosted/portal forms target WCAG 2.2 AA behavior: labels, errors, keyboard use, focus management, contrast, reduced motion, responsive 320px minimum.

### FR-020 Retention
Retention policy can archive/anonymize/purge eligible submission data while preserving required business/audit references.

## 10. Admin experience

Primary navigation:
- Dashboard
- Forms
- Requests
  - Client Requests
  - Form Requests
- Submissions
- Templates
- Workflows
- Themes
- API & Integrations
- Settings

Contextual tabs/entry points where meaningful:
- Customer: Forms / Requests
- Contact: Forms / Requests
- Project: Forms / Requests
- Lead: related submissions
- Estimate/Proposal/Invoice/Contract: related requests where relevant
- Property: only through optional Property integration
- Hosting/Domain records: through optional module integration

Submission detail uses a record viewer, not a raw table:
- formatted answers in main pane,
- respondent/context/status/timeline in side pane,
- linked native records,
- workflow history,
- manual conversion actions,
- request-more-information.

## 11. Client experience

Client portal provides:
- `Forms` / Action Required area for assigned Form Requests,
- `Requests` area for Client Requests,
- `+ New Request` entry point,
- contextual request actions from projects/invoices/etc. when configured,
- status/progress/history,
- save/resume,
- request-more-information flow,
- native notifications,
- mobile-first responsive behavior.

Known identity/context is not redundantly requested. Customer/contact fields may be hidden/read-only/prefilled based on form policy.

## 12. Non-functional requirements

- PHP/Perfex compatibility defined by supported Perfex baseline at implementation start.
- Database operations transactional where business consistency requires it.
- No N+1 response loading on list views.
- Pagination required for submissions/requests/API lists.
- Background delivery/retry for webhooks and non-blocking integrations.
- Structured logs with correlation IDs.
- P95 form schema API and normal submission endpoint targets must be measured in staging before release.
- Large form definitions and long submissions must not require loading all historical responses.
- Files stored through hardened storage abstraction with allowlist, size policy, randomized names, and authorization checks.
- No caching of sensitive response payloads in public caches.
- API and renderer behavior must remain compatible with form-version contracts.

## 13. Cross-module ownership summary

| Capability | Owner | Forms role |
|---|---|---|
| Business/customer/project truth | Perfex core | Consume/contextualize/update via native service |
| Structured forms/submissions/requests | Forms | Own |
| Client credentials | Vault | Request/associate only; never store secret |
| Machine/service secrets | OpenBao | Reference only |
| Onboarding orchestration | Onboarding | Expose form steps/completion/events |
| New support conversations | Chatwoot | Structured intake/context and optional handoff |
| AI assistant/tools | Perfex MCP/Ara | Expose safe resources/actions |
| Notifications inbox | Notifications Inbox/core | Emit notification events/use adapter |
| Approval policy | Approval Workflow | Invoke/consume approval contracts for guarded actions |
| Domain/hosting truth | Domain & Hosting Manager | Collect/request data, invoke adapters |
| Handoff package/delivery | Handoff | Supply structured acceptance/info forms |
| Property monitoring truth | Property Monitor | Forms can collect request/update data only |
| Appointment scheduling | Appointment | Link/request booking, not duplicate scheduling |
| Payments/verified receipts | Bachs/Verified Receipts/core | May trigger/relate; not process money |
| Signing | Documenso integration | Trigger document/signing action; do not recreate signing |
| Uptime | Uptime Kuma integration | May reference incidents/properties |
| OJS/WP/WooCommerce | respective integrations | Intake/mapping/API consumers/providers |

## 14. Notification model

Important events may produce configured channels:
- in-app,
- Perfex email template,
- client notification,
- staff notification,
- webhook,
- Chatwoot message where integration exists,
- future push/mobile.

Default events:
- form request assigned,
- form request reminder/due/overdue,
- submission received,
- request created,
- request status changed,
- more information requested,
- workflow action failed,
- conversion completed,
- API credential rotated/revoked,
- integration delivery dead-lettered.

No hard-coded business email bodies.

## 15. Event model

Representative domain events:
- `forms.form.created`
- `forms.form.updated`
- `forms.form.published`
- `forms.form.archived`
- `forms.submission.started`
- `forms.submission.submitted`
- `forms.submission.reviewed`
- `forms.submission.completed`
- `forms.form_request.created`
- `forms.form_request.overdue`
- `forms.form_request.completed`
- `forms.client_request.created`
- `forms.client_request.status_changed`
- `forms.client_request.completed`
- `forms.workflow.started`
- `forms.workflow.completed`
- `forms.workflow.failed`
- `forms.action.completed`
- `forms.action.failed`
- `forms.webhook.delivery_failed`
- `forms.api_application.revoked`

Events carry IDs and safe metadata, not secret values.

## 16. Security requirements

- Staff capability checks at controller and service boundaries.
- Client ownership checks at service boundaries; never trust route IDs alone.
- Signed request links use high-entropy random tokens, hashed at rest, expiration, purpose binding, and replay policy.
- API secrets shown once, stored hashed where verification model permits; integration secrets sourced through secure shared secret facilities/OpenBao.
- CSRF for session-authenticated browser mutations.
- CORS only for configured public/headless origins where browser access is intentionally enabled.
- Server-side validation is authoritative.
- Output encoding against XSS.
- Parameterized DB access/Query Builder.
- File extension/MIME/content checks, size policy, randomized storage, authenticated download.
- SSRF defense for webhook/redirect configuration: URL validation, scheme allowlist, block local/link-local/private targets unless explicitly approved by platform policy.
- Webhook HMAC signatures, timestamp, delivery ID, replay window.
- Rate limiting by application/token/form/IP as appropriate.
- Audit logs omit answers marked sensitive and all secrets.
- Exports require explicit permission and are audited.
- Financial send actions require higher permission/approval policy than draft creation.

## 17. Observability

Operational UI/logging must provide:
- submission correlation ID,
- API request ID,
- workflow/action run IDs,
- webhook delivery IDs,
- status and attempt counts,
- next retry,
- last safe error,
- dead-letter state,
- manual replay/retry with permission,
- integration health summary.

## 18. Edge cases

- Form is unpublished while a draft response exists.
- New version published while an assigned Form Request is in progress: request stays pinned to assigned version unless staff intentionally upgrades/reissues.
- Field removed/renamed: historical submissions remain readable.
- Duplicate external submit retry: idempotency returns original result.
- Client contact becomes inactive during request: access denied except explicit staff reassignment.
- Customer merged: relationship reconciliation job/service updates canonical mapping.
- Workflow action 3 fails after actions 1–2 succeed: do not blindly roll back external/native side effects; record partial success and provide retry/compensation policy per action.
- Invoice already created from request: duplicate conversion is blocked or requires explicit override with audit.
- Webhook target down: queue retry with exponential backoff then dead-letter.
- Vault unavailable during credential requirement: do not accept plaintext fallback; show safe unavailable/retry state.
- Chatwoot unavailable: structured request remains stored; handoff is marked pending/failed, not silently lost.
- JSON import references missing staff/source/status/custom field: block publish until resolution or allow safe unresolved draft with warnings.

## 19. Acceptance criteria for full product direction

The architecture is considered valid when:
1. a form created visually can be exported and re-imported as canonical JSON without losing meaning;
2. a headless Airix-style frontend can fetch schema and submit without Perfex HTML;
3. a submission is pinned to an immutable form version;
4. a client can create a Request Estimate and staff can convert it to a prefilled native estimate without retyping;
5. a staff Form Request is visible and resumable in the client portal;
6. workflows create native objects through adapters and show lineage/failure history;
7. Vault handles credentials with no secret value stored in Forms;
8. Chatwoot can receive structured support context without Forms becoming a conversation engine;
9. API mutations are scoped, auditable, rate-limited, and idempotent;
10. updater/release artifacts follow the hardened release process.
