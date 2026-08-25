# Perfex Forms — Build Phases

## Phase 0 — Foundation / greenfield reset

### Objective
Replace accidental v1 architecture with the production domain foundation without preserving unnecessary compatibility.

### Work
- Freeze current `1.0.0` as reference only.
- Establish namespace/module constants/version strategy.
- Define supported Perfex baseline.
- Create migration chain baseline and install/upgrade contract.
- Implement domain services, repositories, DTO/value validation, adapter registry, event dispatcher/outbox, audit writer, job/retry primitives.
- Canonical JSON definition schema and stable UUID/key generation.
- Form/form-version tables.
- Remove direct-table lead creation from target path.
- Create security helpers for tokens, hashing, correlation IDs.
- Register capability groups.

### Database
Forms, form versions, definition drafts/versions, audit/events/job foundations, settings metadata.

### APIs
Internal service contracts only; public API skeleton/version/error envelope.

### Tests
Clean activation, migration ordering, definition serialization, UUID/key uniqueness, permissions, event/audit helpers.

### Exit
A form draft can be persisted/published/versioned without current field-row replacement architecture.

---

## Phase 1 — Form engine, builder, rendering, templates/JSON

### Objective
Deliver one canonical definition across visual builder, rendering, JSON, and templates.

### Features
- modern builder,
- core field registry,
- layout/pages,
- validation,
- basic conditional logic,
- theme tokens/Brand Kits,
- standard/multistep/portal/embed/headless render modes,
- import/export,
- templates,
- preview/publish validation.

### Database
Themes, templates if stored separately; version metadata indexes.

### APIs
Schema serializer/internal renderer contract.

### UI
Forms dashboard/list, builder workspace, template chooser, JSON import resolver, theme editor.

### Tests
Round-trip JSON, visual edits, render snapshots/DOM behavior, accessibility, mobile, publish conflicts.

### Exit
A production-quality form can be built, branded, versioned, published, exported, and re-imported.

---

## Phase 2 — Submissions and native Perfex context

### Objective
Make responses durable, secure, version-bound, and useful inside Perfex.

### Features
- submission/draft model,
- secure files,
- respondent identity,
- customer/contact/project context,
- native custom field binding,
- formatted record viewer,
- filters/search/export,
- review statuses,
- merge-tag service,
- native email templates and notifications.

### Database
Submissions, values or JSON snapshot with indexed extracted metadata, files, relations, review timeline.

### APIs
Internal submit/validate/read services.

### UI
Submission list/detail, contextual customer/contact/project tabs.

### Tests
Historical version readability, file security, tenant boundaries, merge tags, exports, XSS.

### Exit
Submissions are safe, contextual, auditable records without dead-end data.

---

## Phase 3 — Client portal, Form Requests, Client Requests

### Objective
Turn Forms into the structured communication layer for staff/client workflows.

### Features
- Form Request assignment/due/reminders/save-resume/reopen,
- Client Request types and lifecycle,
- `+ New Request`,
- contextual project/request actions,
- request queue/detail/timeline,
- Request Estimate baseline,
- support intake baseline,
- status notifications.

### Database
Form requests, client requests, request statuses/types, request timelines/relations/tokens.

### APIs
Portal service endpoints, signed-token completion endpoints.

### Integrations
Onboarding contract, Magic Login-safe links where appropriate (Magic Login owns auth mechanics), Notifications Inbox adapter if installed.

### Tests
Contact ownership, token expiration/replay, inactive contacts, reminders, responsive client UX.

### Exit
A client can both answer staff requests and initiate business requests without email/manual re-entry.

---

## Phase 4 — Workflow engine, conversions, API, webhooks

### Objective
Move data into native Perfex and external consumers safely.

### Features
- workflow trigger/conditions/action graph,
- adapter registry,
- Lead/Customer/Contact/Project/Task/Estimate/Proposal/Invoice-draft/Note/Tag adapters,
- manual Create From Request,
- prior-action outputs,
- idempotency,
- action history,
- public/admin API,
- API Applications/scopes,
- signed webhooks,
- retry/backoff/dead-letter/replay.

### Database
Workflows, workflow versions if needed, runs, action runs, idempotency records, API applications/tokens, webhook endpoints/deliveries.

### Integrations
Airix headless pattern, Chatwoot adapter, Vault adapter contract, optional module adapters.

### Tests
Side effects, duplicate retries, partial failure, financial permissions, scope/CORS/rate limits, webhook replay.

### Exit
Headless clients and native workflows operate safely with observable lineage.

---

## Phase 5 — Ecosystem automation and reusable platform contracts

### Objective
Integrate cleanly with the wider Perfex product without circular dependencies.

### Features
- Onboarding action/completion/event integration,
- Vault credential requirement/request adapter,
- Chatwoot support handoff/context,
- Hosting/Domain, Handoff, Property, Appointment adapters,
- Approval Workflow gates for configured high-impact actions,
- Notifications Inbox adapter,
- Documenso action,
- external identity mapping hooks,
- integration registry/health UI.

### AI/MCP
Expose permission-aware Forms resources/actions to common MCP/Ara layer:
- list/read forms,
- inspect schema,
- create draft definition from validated JSON,
- create/request form,
- read non-sensitive submission metadata,
- execute allowed conversion actions subject to same permissions/approval.
No direct LLM calls in Forms.

### Exit
Optional modules can register/consume Forms capabilities through contracts/events.

---

## Phase 6 — Advanced product capabilities

- advanced field types,
- formulas/calculations,
- repeaters/matrix/signature,
- rich analytics/drop-off,
- advanced theme studio,
- anonymous continue-later,
- workflow branching/compensation UI,
- multilingual definition authoring,
- JS SDK/OpenAPI publication,
- template packs.

### Exit
Selected roadmap features meet separate feature specs and performance/accessibility gates.

---

## Phase 7 — Hardening and release

### Objective
Production release with hardened updater/release process.

### Work
- performance profiling,
- security review,
- migration rehearsal,
- staging E2E,
- browser/mobile/accessibility pass,
- backup/upgrade/rollback tests,
- release ZIP generation,
- SHA-256,
- archive/version validation,
- release-handler/native updater validation,
- docs/install/upgrade/operations,
- semantic version check against existing tags/releases,
- GitHub Release only after validated candidate.

### Rule
Never rewrite a published tag/release. If version is occupied, increment safely.

### Exit
All launch blockers closed and release preflight evidence recorded.
