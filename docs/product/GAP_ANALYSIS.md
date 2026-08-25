# Perfex Forms — Current Repository vs Target Gap Analysis

## Current state summary

Current module header reports `1.0.0`. Repository history is an initial commit plus a code upload. There are no GitHub Releases or issues at planning time. The module contains:
- admin controller,
- public controller,
- single model,
- install/uninstall scripts,
- English language file,
- builder/public CSS/JS,
- form list/create/builder,
- classic/conversational public forms,
- submissions list/detail,
- CSV export,
- basic spam/rate-limit/reCAPTCHA,
- file upload,
- email notifications,
- webhook,
- auto-create Lead,
- contact email matching.

The migrations directory is effectively empty. README is only `# Perfex-Forms`.

## Classification

### KEEP
- Module shell/activation/language registration as reference for Perfex conventions.
- Useful drag/drop interaction patterns from builder.
- Classic/conversational renderer concepts.
- Public form route concept.
- Submission detail idea.
- honeypot/time-check concepts.
- upload directory isolation concept, after security hardening.
- CSV export concept, after permission/streaming/security review.

### IMPROVE
- Admin navigation and permission registration: expand capability matrix and modern information architecture.
- builder UI: retain useful interaction mechanics but move to canonical definition and modern scoped UX.
- public CSS/JS: accessibility/responsive/theme system.
- anti-spam: configurable providers, shared/distributed rate limit, authoritative server validation.
- file upload: stronger MIME/content/storage/auth controls.
- submissions: pagination, versioning, context, request links, status workflow, record viewer.
- webhook: replace simple direct POST with reliable signed delivery queue.

### REFACTOR
- `Perfex_form.php`: thin controllers calling services.
- `Perfex_form_public.php`: split rendering/submission/anti-abuse/notification/workflow concerns.
- `Perfex_form_model.php`: split Forms repositories from native Perfex entity adapters/integration services.
- form settings storage: move broad JSON/columns into canonical versioned definition and normalized operational settings where needed.
- notifications: register native Perfex email templates instead of builder-embedded HTML.
- CRM mapping: stable keys/bindings and native adapters.
- contacts: durable identity mapping/context, not email-only after resolution.

### REPLACE
- `save_fields()` delete-all/reinsert behavior.
- ID-based lead/contact field maps.
- direct insert into `leads`.
- MD5/`uniqid` style public form identity generation.
- one-shot `install.php` schema as long-term migration mechanism.
- database-stored/plain webhook secret columns in Forms-owned ordinary tables.
- process/simple daily IP table approach as sole production rate limiting.
- current “new/read/archived” as complete submission lifecycle.
- hard-coded email notification template.
- direct synchronous webhook as only delivery path.
- current public form hash as the security model for assigned requests.

### REMOVE
- unused empty `libraries/`/`migrations/` placeholders once replaced with actual architecture.
- compatibility code only serving the accidental v1 schema where production has never adopted it.
- misleading module description that frames product only as Google Forms/Typeform in CRM.
- any credential/password ordinary field direction.

### NEW
- canonical definition/version engine,
- Theme/Brand Kit studio,
- template library,
- JSON import/export,
- pages/layout/logic,
- native field/custom-field bindings,
- draft responses,
- Form Requests,
- Client Requests/request types,
- client portal Forms/Requests UX,
- workflow/action engine,
- entity adapter registry,
- manual conversion,
- API Applications/scopes/headless API,
- idempotency,
- events/outbox,
- reliable signed webhooks,
- integration logs/dead-letter/replay,
- native email templates/notifications,
- merge-field registry,
- audit service,
- cron/jobs,
- retention,
- updater/release handler,
- ecosystem adapters.

## Critical technical findings

1. **Unstable field references:** current field save deletes and recreates all rows; any stored field-ID mapping can become invalid.
2. **Direct CRM write:** current lead creation directly inserts the Perfex leads table rather than using an adapter around native model behavior.
3. **Incomplete contact mapping:** settings persist `contact_field_map`, but runtime behavior primarily matches/link by email rather than performing a complete mapped contact create/update workflow.
4. **Hard-coded notification rendering:** builder/controller contains default HTML rather than native Perfex template registration.
5. **No API layer:** public browser routes/webhook are not a scoped versioned REST API.
6. **No client portal/request domain:** `require_login` is not a first-class client Forms/Requests experience.
7. **No migrations/updater:** production upgrade path is not established.
8. **Security secret issue:** webhook/reCAPTCHA secrets are represented as ordinary form columns/settings; target architecture moves integration secrets to secure secret provider/reference patterns.
9. **Scalability:** current admin loads submissions and then entries per submission; target requires paginated efficient querying.
10. **No immutable versions:** edits can alter interpretation/mappings with no version pinning.

## Reuse strategy

Do not rewrite UI mechanics that are genuinely useful merely for novelty. Reuse visual/interaction ideas after decoupling them from current persistence. Treat existing code as a prototype/reference, not a compatibility contract.

## Production-code change rule for planning branch

This planning branch should change documentation/README only. Runtime refactor begins on implementation branch after spec approval.
