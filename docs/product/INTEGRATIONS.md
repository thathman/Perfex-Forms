# Perfex Forms — Integrations and Dependency Map

## Dependency classes

**Hard dependency:** Perfex CRM only.  
**Optional integration:** feature enabled when provider module/service exists.  
**Provider:** system whose data/capability Forms consumes.  
**Consumer:** system consuming Forms events/resources/actions.

No optional integration may create a circular install dependency.

## Core Perfex

| Relationship | Owner | Direction | Contract | Events | Permission | Failure/UI |
|---|---|---|---|---|---|---|
| Customers/Contacts | Perfex | sync | Entity adapter | submission/request events | Forms + native entity permission | mapping warning; no raw table fallback |
| Projects | Perfex | sync | Entity adapter/context picker | request/submission linked | project access | relation unavailable if project inaccessible |
| Leads | Perfex | sync | Create/update adapter | conversion events | lead create/edit | action fails visibly |
| Tasks | Perfex | sync | Create adapter | conversion events | task create | retry only if safe/idempotent |
| Estimates/Proposals | Perfex | sync | Create/update adapter | conversion events | respective create/edit/send | send separately gated |
| Invoices | Perfex | sync | Draft/create/send adapter | conversion events | invoice create/send | duplicate guard; financial audit |
| Contracts | Perfex | sync | Create/link adapter | conversion events | contract permission | no Documenso duplication |
| Tickets legacy context | Perfex | limited | adapter where historical/native behavior needed | support intake | ticket permission | do not make Forms conversation system |
| Custom fields | Perfex | sync | field-binding provider | N/A | entity permissions | unresolved import blocks publish |
| Email templates | Perfex | sync | native template registration | event -> template | config permission | no hard-coded primary body |
| Notifications | Perfex | async/sync | notification adapter | domain events | actor/context | queued/failure visible |
| Cron | Perfex | async | module cron hooks | scheduled | configure | lock/batch/retry |

## Chatwoot

- **Owner:** Chatwoot owns new support conversations and human handoff.
- **Forms consumes:** conversation/contact mapping and handoff action when integration exists.
- **Chatwoot consumes:** structured support intake summary, customer/project identifiers, safe submission link.
- **Mode:** asynchronous preferred for conversation creation/message; synchronous discovery may be used.
- **API contract:** integration adapter, never direct database.
- **Events emitted:** `forms.client_request.created`, `forms.submission.submitted`.
- **Events consumed:** optional conversation/contact mapping updates.
- **Permissions:** support/request view + integration action.
- **Failure:** structured request remains valid; handoff marked pending/failed with retry/dead-letter.
- **Audit:** conversation ID, delivery ID, actor; no credentials.
- **UI:** request detail “Open in Chatwoot”; customer/project contextual support view.

## Vault

- **Owner:** Vault owns client-facing credentials/access data.
- **Forms role:** present a `Credential Requirement`/secure request component that creates/links a Vault Request; store only safe ID/status.
- **Mode:** synchronous create/link, event-driven status update.
- **Events:** Forms may emit request context; consumes Vault request fulfilled/expired events.
- **Permissions:** Forms request permission plus Vault request metadata access; secret reveal permission is never inherited.
- **Failure:** fail closed; no ordinary text/password fallback.
- **Audit:** Vault owns secret audit; Forms logs only request reference/status.
- **UI:** “Credential received in Vault” status card.

## OpenBao

- **Owner:** infrastructure/service secrets.
- **Forms:** secret references for external API/webhook credentials where shared integration runtime requires them.
- **Failure:** integration disabled/failed safely, never substitute plaintext module setting.
- **Audit:** secret path/reference metadata only.

## Onboarding

- **Owner:** onboarding orchestration.
- **Forms provides:** `assign_form_request`, deep-link, completion check, status resource, form/request completed events.
- **Mode:** sync command + async events.
- **Failure:** onboarding step stays incomplete with actionable error.
- **UI:** onboarding uses Forms portal surface, not a duplicate form engine.

## Magic Login

- **Owner:** passwordless authentication/signed login mechanics.
- **Forms:** may request a Magic Login URL through its service where the business flow wants authenticated client access. Forms’ own request-token links remain purpose-scoped and must not reimplement general authentication.
- **Failure:** standard portal/login route remains available per policy.

## Handoff

- **Owner:** deliverable/handoff packages and acceptance.
- **Forms:** collect handoff feedback/acceptance questionnaires or missing metadata; Handoff can create a Form Request.
- **Events:** Handoff consumes form-request completion; Forms can consume handoff context.
- **No duplication:** Forms does not own final delivery package lifecycle.

## Domain & Hosting Manager

- **Owner:** domain/hosting/service records and lifecycle.
- **Forms:** structured registration/renewal/change requests; context provider and actions registered by module.
- **Vault:** credentials still go to Vault.
- **UI:** contextual “Request domain/hosting action”.

## Appointment

- **Owner:** appointment slots/bookings.
- **Forms:** link to or trigger booking request/action; may collect pre-appointment questionnaire.
- **No duplication:** no calendar/scheduling engine in Forms.

## Property Monitor / Property extensions

- **Owner:** property/site inventory and monitoring truth.
- **Forms:** property lookup field/context; change/support/request forms; structured data collection only.
- **Events:** property adapter can consume relevant request completion.

## Notifications Inbox

- **Owner:** consolidated notification UX.
- **Forms:** emits notification-ready domain events; uses adapter if installed.
- **Fallback:** native Perfex notifications/email remain.

## Approval Workflow

- **Owner:** configurable approvals.
- **Forms:** high-impact actions (e.g. send invoice, destructive update) may invoke approval gate.
- **Failure:** action stays `awaiting_approval`, not failed.
- **Audit:** approval ID and decision reference.

## Organisation Self-Service

- **Owner:** organisation-level delegated administration/self-service policy.
- **Forms:** consumes contact entitlement/capability; may expose request types based on organisation role.

## Verified Receipts / Bachs / payments

- **Owner:** payment/receipt truth.
- **Forms:** may collect a payment enquiry or trigger/link a verified receipt workflow; no payment processing or receipt verification duplication.

## Documenso

- **Owner:** signing process.
- **Forms:** workflow action may create/send signing request using safe mapped document/context fields.
- **Failure:** action visible/retryable according to adapter.

## Uptime Kuma

- **Owner:** monitoring status.
- **Forms:** support/emergency request may include monitored property context/incident reference; no monitoring engine.

## OJS integrations

- **Owner:** OJS-specific operational data/actions.
- **Forms:** OJS discovery/onboarding/support templates, property/context lookups, structured request input.

## WordPress/WooCommerce

- **Owner:** external site/store data in their integration modules.
- **Forms:** can ingest website forms headlessly and route order/site support context through registered adapters.

## MCP / Ara

- **Owner:** common permission-aware AI/MCP layer.
- **Forms provides structured tools/resources:** forms, versions, templates, requests, safe submissions, create request, draft JSON definition, conversion actions.
- **No direct AI dependency.**
- **Human handoff:** through Chatwoot integration.
- **Audit:** AI actor/tool invocation correlation must be preserved.

## External headless sites: AirixMedia.com pattern

- Airix front end retains its bespoke React UI.
- Server-side route calls Forms API; secrets never ship to browser.
- Forms becomes workflow/backend instead of Brevo email delivery being the business record.
- Public schema may optionally become the source of field/options truth.
- ALTCHA or external challenge can remain at edge; Forms still performs its own authoritative anti-abuse policy.
- Project/publishing submissions normally map to lead/intake workflow.
- Support/emergency submissions map to structured support request + Chatwoot handoff where configured.

## Cross-module review answers

- Another module owns support conversation? **Yes: Chatwoot. Forms only owns structured intake.**
- Duplicate Vault? **No. Secret values never enter normal forms.**
- Duplicate Onboarding? **No. Forms exposes steps/checks.**
- Reusable platform capability? **Yes: canonical input/request/action layer is intentionally reusable.**
- Events vs tight coupling? **Events/adapters by default.**
- AI/MCP access? **Through common permission-aware service contract.**
- API needed? **Yes, first-class and versioned.**
- Client portal? **Yes, Forms + Requests are first-class.**
- Core entity surfaces? **Customers, Contacts, Projects and request-related financial/support entities where meaningful.**
- Merge fields? **Yes, safe scoped merge service.**
- Notifications/email? **Yes, native templates + notification matrix.**
- Cron/jobs? **Yes: reminders, retries, retention, cleanup.**
- Webhooks? **Yes: shared reliable delivery model.**
- Audit? **Yes: all important actions and integration attempts.**
