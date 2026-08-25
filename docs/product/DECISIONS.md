# Perfex Forms — Architectural Decision Log

## ADR-001 Product definition
**Decision:** Forms is the structured intake/request/workflow-input platform, not merely a response database or “Google Forms inside Perfex.”  
**Rejected:** simple standalone form clone.  
**Consequence:** requests, API, adapters, versioning, and workflow lineage are core architecture.

## ADR-002 One canonical definition
**Decision:** visual builder, JSON, API schema, templates, rendering, and version history share one definition schema.  
**Rejected:** separate UI/JSON schemas.  
**Consequence:** schema versioning/migrations become platform contracts.

## ADR-003 Stable field identity
**Decision:** stable UUID + field key.  
**Rejected:** database field IDs in mappings.  
**Reason:** current `save_fields()` deletes/recreates fields, invalidating mappings.  
**Consequence:** portable forms and reliable historical submissions.

## ADR-004 Greenfield reset
**Decision:** no artificial backward compatibility for current module data because it is unused/greenfield.  
**Consequence:** current tables/code may be replaced before production; migration path only needs to safely handle accidental dev activation if required.

## ADR-005 Native Perfex adapters
**Decision:** create/update Perfex entities through native service/model adapters.  
**Rejected:** direct SQL inserts such as current lead creation.  
**Consequence:** hooks, custom fields, permissions, and native behavior remain intact.

## ADR-006 Two request directions
**Decision:** Form Request = staff asks client for information; Client Request = client asks business for action/service. They are separate business entities sharing Forms.  
**Rejected:** treating all as submission statuses.

## ADR-007 Manual + automatic conversion
**Decision:** submissions/requests can create native records automatically through workflows or manually through `Create From Request`.  
**Consequence:** no retyping and automation is optional.

## ADR-008 Headless is first-class
**Decision:** external sites may retain bespoke UI and use Forms as backend/workflow engine.  
**Airix:** keep its React/Airix Atlas experience; replace email-only delivery with server-side Forms API integration.  
**Rejected:** mandatory iframe/Perfex-rendered form.

## ADR-009 Visual quality not limited by Perfex
**Decision:** module uses scoped modern design system while fitting Perfex shell/context.  
**Rejected:** generic Bootstrap/legacy Perfex-looking builder as quality ceiling.

## ADR-010 JSON import/export
**Decision:** canonical JSON supports paste/upload validation, environment reference resolution, preview, import/export, and Git-friendly storage.

## ADR-011 Version immutability
**Decision:** published form versions are immutable and submissions pin exact version.

## ADR-012 Chatwoot boundary
**Decision:** Chatwoot is source of truth for new support conversations; Forms collects structured support intake and hands off/contextualizes.  
**Rejected:** new Forms-owned support chat/ticket engine.

## ADR-013 Vault/OpenBao boundary
**Decision:** client credentials in Vault, service/infrastructure secrets in OpenBao/shared secret runtime.  
**Rejected:** password fields/plaintext API secrets.  
**Consequence:** Vault failure has no plaintext fallback.

## ADR-014 Onboarding boundary
**Decision:** Onboarding owns orchestration; Forms exposes assign/check/events/deep links.  
**Rejected:** Forms onboarding engine.

## ADR-015 AI/MCP boundary
**Decision:** common MCP/Ara layer consumes permission-aware Forms resources/actions.  
**Rejected:** direct AI calls embedded in Forms.

## ADR-016 Native notifications
**Decision:** Perfex email templates/merge fields and notification events.  
**Rejected:** hard-coded email HTML currently embedded in form builder/controller.

## ADR-017 Safe merge tags
**Decision:** scoped merge service includes form/submission/request/context/action outputs. Secrets excluded.

## ADR-018 Workflow reliability
**Decision:** idempotent action runs, retries/backoff/dead-letter/replay, execution lineage.  
**Rejected:** fire-and-forget bespoke webhooks.

## ADR-019 API security
**Decision:** scoped API Applications, token rotation/revocation, rate limiting, validation, versioning, idempotency, audit, signed webhooks.

## ADR-020 Financial actions
**Decision:** estimate/proposal/invoice creation is supported; draft creation and send are distinct permissions/actions. Duplicate guards required.

## ADR-021 Release/updater
**Decision:** hardened Magic Login direction: semantic version, GitHub Release ZIP + SHA-256, archive/version validation, backup, migrations, rollback considerations, local/staging validation.  
**Rule:** never rewrite a published tag/release; increment safely.

## ADR-022 Local-first testing
**Decision:** routine build/test/release validation is local/staging; do not depend on GitHub Actions for CI due to project usage constraints.

## ADR-023 Optional module coupling
**Decision:** Perfex is hard dependency; other modules integrate via adapters/events/contracts with feature detection, avoiding circular installs.

## ADR-024 Identity
**Decision:** durable canonical IDs/mappings once known.  
**Rejected:** permanent email-only identity matching.
