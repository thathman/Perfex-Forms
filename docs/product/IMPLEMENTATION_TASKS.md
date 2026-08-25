# Perfex Forms — Implementation Tasks (Phases 0–2)

These tasks are dependency ordered, testable, and mapped to requirements in `PRODUCT_SPEC.md`.

## Phase 0 — Foundation

### FND-001 Freeze prototype baseline
**Maps:** ADR-004, GAP analysis  
**Work:** record prototype table/file inventory and declare it non-production compatibility baseline.  
**Done when:** implementation branch docs clearly state reset/upgrade choice and no production data is assumed.

### FND-002 Set supported Perfex/PHP baseline
**Maps:** NFR, release  
**Work:** inspect staging Perfex version, module APIs, native models/hooks, PHP/database constraints.  
**Done when:** compatibility matrix is documented and automated/local checks target it.

### FND-003 Establish contiguous migrations
**Maps:** FR-003, Data Model  
**Depends:** FND-002  
**Work:** create migration framework and baseline migrations for forms/versions. Define dev-schema reset path.  
**Done when:** clean install and repeat migration tests pass; numbering is contiguous.

### FND-004 Implement UUID/key utilities
**Maps:** FR-001  
**Done when:** forms/fields/actions can generate stable IDs; duplicate field keys are rejected deterministically.

### FND-005 Implement canonical definition schema v1
**Maps:** FR-001, ADR-002  
**Depends:** FND-004  
**Work:** schema/normalizer/validator/hash; safe portable reference format.  
**Done when:** valid fixture round-trips; malformed or secret-bearing prohibited definitions fail.

### FND-006 Form/version repositories
**Maps:** FR-002, FR-003  
**Depends:** FND-003, FND-005  
**Done when:** draft create/save and immutable publish work transactionally.

### FND-007 Optimistic draft revision
**Maps:** builder concurrency  
**Depends:** FND-006  
**Done when:** stale save returns conflict without overwriting newer draft.

### FND-008 Event/audit primitives
**Maps:** FR-015, FR-018  
**Done when:** create/update/publish events and audits carry actor/resource/correlation ID with redaction.

### FND-009 Adapter registries
**Maps:** FR-004, ADR-023  
**Work:** field, renderer, entity, action, merge-field and integration provider contracts.  
**Done when:** provider can register without direct table coupling.

### FND-010 Security primitives
**Maps:** FR-013/014  
**Work:** token hashing, correlation IDs, safe URL validator, secret-reference abstraction, redaction helper.  
**Done when:** unit security tests pass.

### FND-011 Background job/retry primitive
**Maps:** integration runtime  
**Work:** bounded queue/status/attempt/backoff/dead-letter contract using Perfex cron.  
**Done when:** synthetic retryable job reaches success/dead-letter predictably and does not double-run concurrently.

### FND-012 Capability registration
**Maps:** PERMISSIONS  
**Done when:** all MVP staff capabilities register and denied service calls fail even if controller is bypassed.

### FND-013 Remove target-path direct Lead SQL
**Maps:** ADR-005  
**Depends:** FND-009  
**Work:** build initial native Lead adapter.  
**Done when:** lead creation uses native model/service and expected hooks execute in integration test.

## Phase 1 — Form engine / builder

### BLDR-001 Core field providers
**Maps:** visual-builder spec  
**Depends:** FND-005, FND-009  
**Done when:** all MVP core fields serialize, validate and render.

### BLDR-002 Layout/page model
**Done when:** pages/sections/1–2 columns persist in canonical definition and render responsively.

### BLDR-003 Builder shell
**Done when:** Elements/Canvas/Properties top navigation works in Perfex shell with scoped CSS.

### BLDR-004 Builder state adapter
**Depends:** FND-007  
**Done when:** reorder/edit/duplicate/delete operates by stable field UUID/key, not DB row recreation.

### BLDR-005 Validation editor
**Done when:** required/min/max/pattern/file rules are authored and server/client validation agree.

### BLDR-006 Conditional logic editor v1
**Done when:** AND/OR show/hide rules reference stable keys; dangling refs block publish.

### BLDR-007 Theme/Brand Kit tokens
**Done when:** typography/color/spacing/control/focus/error/button/progress/light-dark tokens can create reusable theme.

### BLDR-008 Renderers
**Done when:** Standard, Multi-step, Portal, Embedded and Headless schema outputs pass fixtures; Classic/Conversational retained only if moved to canonical provider.

### BLDR-009 Responsive preview
**Done when:** desktop/tablet/mobile previews share actual renderer and 320px viewport has no functional overflow.

### BLDR-010 Accessibility hardening
**Done when:** keyboard/focus/error summary/fieldset/contrast/reduced-motion checks pass WCAG target suite.

### BLDR-011 JSON export
**Done when:** export is deterministic, portable and contains no secrets/environment-only credentials.

### BLDR-012 JSON import/resolve
**Done when:** validate -> report -> resolve -> preview -> draft flow handles missing custom field/staff/source references without silent substitution.

### BLDR-013 Templates
**Done when:** form can save as template and instantiate with new UUIDs while preserving stable internal semantic keys appropriately.

### BLDR-014 Publish UI
**Done when:** publish validation reports blocking errors/warnings and creates immutable version.

## Phase 2 — Submissions / Perfex context

### SUB-001 Submission migrations/repository
**Maps:** DATA_MODEL, FR-003  
**Done when:** version-bound response with status/context/reference is persisted and paginated.

### SUB-002 Server validation service
**Depends:** BLDR-001/005  
**Done when:** browser/headless values pass identical authoritative rules and field error codes are stable.

### SUB-003 Draft response service
**Done when:** authenticated contact can save/resume draft pinned to version.

### SUB-004 Secure file service
**Done when:** MIME/size/name/storage/auth checks pass and direct unauthorized URL access fails.

### SUB-005 CRM context relation service
**Done when:** customer/contact/project relation uses durable IDs and ownership checks.

### SUB-006 Native custom-field binding provider
**Done when:** permitted native fields can prefill and mapped updates use native Perfex APIs; import resolver uses stable reference.

### SUB-007 Merge field service
**Done when:** form/request/submission/answer/context/action namespaces resolve safely and secret namespace is impossible.

### SUB-008 Submission list/query
**Done when:** filters/search/pagination avoid N+1 entry loading and perform acceptably on staging volume.

### SUB-009 Submission record viewer
**Done when:** versioned labels/sections render historical answers with context, timeline and linked entities.

### SUB-010 Review state transitions
**Done when:** allowed transitions are policy-enforced and audited.

### SUB-011 Native email templates
**Done when:** submission/request templates are registered in Perfex and no primary business notification depends on hard-coded HTML.

### SUB-012 Native/inbox notifications
**Done when:** staff/client notification events produce native notifications and optional Notifications Inbox adapter can consume them.

### SUB-013 Export
**Done when:** permission-gated streaming export is audited and respects sensitive/retention policy.

### SUB-014 Retention primitives
**Done when:** archive/anonymize/purge service can operate in bounded batches without deleting referenced published versions.

## Phase 0–2 release gate
- all local tests for migrations, definition, permissions and submissions pass;
- no direct core-table writes remain in implemented adapter paths;
- no secret storage/logging violation;
- builder JSON round-trip and version history E2E passes;
- client/resource isolation tests pass.
