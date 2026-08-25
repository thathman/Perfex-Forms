# Perfex Forms — Proposed Data Model

> Names use `pf_` conceptually and must be prefixed with Perfex `db_prefix()`. Final migration names may use a clearer module prefix to avoid collision. The module is greenfield/unused, so the current development tables may be replaced before production.

## Core forms

### `pf_forms`
- `id` BIGINT PK
- `uuid` CHAR(36) unique
- `slug` VARCHAR(190) unique
- `title` VARCHAR(255)
- `description` TEXT nullable
- `status` VARCHAR(32): draft/active/archived
- `current_draft_version_id` BIGINT nullable
- `current_published_version_id` BIGINT nullable
- `default_theme_id` BIGINT nullable
- `visibility` VARCHAR(32): public/client/internal/headless/mixed
- `created_by` INT
- `created_at`, `updated_at`, `archived_at`
Indexes: slug, status, created_by, updated_at.

### `pf_form_versions`
- `id` BIGINT PK
- `uuid` CHAR(36) unique
- `form_id` BIGINT
- `version_number` INT
- `schema_version` INT
- `state` VARCHAR(16): draft/published/retired
- `definition_json` LONGTEXT/JSON
- `definition_hash` CHAR(64)
- `change_summary` VARCHAR(500) nullable
- `created_by`, `created_at`
- `published_by`, `published_at`
Unique `(form_id, version_number)`.
Published rows immutable.

Draft implementation may be either one draft row with controlled mutation or dedicated draft table; never mutate published rows.

## Themes/templates

### `pf_themes`
uuid, name, type/brand-kit flag, tokens_json, light/dark config, status, owner/created_by, timestamps.

### `pf_templates`
uuid, name, category, description, definition_json or source_version_id, portable workflow/theme bundle JSON, visibility, created_by, timestamps.

## Submissions

### `pf_submissions`
- id, uuid unique
- reference VARCHAR unique
- form_id
- form_version_id
- respondent_type: anonymous/contact/staff/api
- contact_id nullable
- customer_id nullable
- staff_id nullable
- api_application_id nullable
- status
- review_state
- source_channel/source_url
- ip_hash or IP according to privacy policy; full IP only where operationally justified
- user_agent summary
- answers_json LONGTEXT/JSON
- started_at/submitted_at/reviewed_at/completed_at
- archived_at
- correlation_id
Indexes: form/version/status/customer/contact/submitted_at/reference.

### `pf_submission_drafts`
uuid, form/version, actor/contact, answers_json, progress_json, expires_at, created/updated. Authenticated-client MVP.

### `pf_submission_files`
uuid, submission/draft ID, field_key, storage_driver, storage_key, original_name, safe_mime, size_bytes, sha256, scan_status, created_at. File content not directly web-addressable.

### `pf_submission_relations`
submission_id, relation_type, relation_id/public_id, relation_role, created_at.
Supports multiple related CRM records without schema columns for every entity.

## Requests

### `pf_form_requests`
- id, uuid/reference
- form_id/form_version_id
- customer_id/contact_id
- assigned_by
- related_type/related_id
- status
- due_at
- sent_at/started_at/submitted_at/completed_at
- current_submission_id nullable
- reminder_policy_json
- reopen_count
- archived_at
- timestamps

### `pf_request_tokens`
form_request_id, token_hash unique, purpose, expires_at, used_at/revoked_at, created_at. No plaintext token storage.

### `pf_client_request_types`
uuid/key unique, name, description, icon, source_form_id/source_version policy, enabled, entitlement_policy_json, default_assignment, priority rules, status model JSON, allowed_conversion_types JSON, mapping/workflow reference, presentation config, timestamps.

### `pf_client_requests`
uuid/reference, request_type_id, customer/contact, related_type/id, submission_id, status, priority, assigned_staff_id, resolution, created/submitted/updated/completed/cancelled timestamps, archived_at.

### `pf_request_timeline`
request kind/id, event_type, actor_type/id, safe_message/metadata_json, created_at.

### `pf_request_relations`
request kind/id, relation_type, relation_id, relation_role (`created_from`, `result`, `context`), created_at.
Unique guards prevent duplicate result relation for one idempotent conversion.

## Workflows

### `pf_workflows`
uuid/key, name, status, trigger_type, source scope, current_version, timestamps.

### `pf_workflow_versions`
workflow_id, version, definition_json, hash, state, published_at/by.

### `pf_workflow_runs`
uuid, workflow/version, trigger event/resource, status, correlation_id, idempotency_key/hash, started/completed timestamps, safe error.

### `pf_action_runs`
uuid, workflow_run_id, action_uuid/type, sequence, status, attempt_count, input_snapshot_json (redacted), output_refs_json, idempotency key, error_code/message safe, started/completed/next_retry timestamps.

## API/integration

### `pf_api_applications`
uuid, name, status, allowed_scopes_json, allowed_forms_json, origins_json, ip_policy_json, created_by, created/updated/revoked.

### `pf_api_credentials`
application_id, credential_prefix/fingerprint, secret_hash, expires_at, last_used_at, created/rotated/revoked timestamps.

### `pf_idempotency_keys`
scope_type/scope_id, route_action, key_hash, request_hash, response_resource_type/id, response_status, expires_at, created_at.
Unique `(scope_type, scope_id, route_action, key_hash)`.

### `pf_webhook_endpoints`
uuid, name, target_url, secret_reference or secure secret metadata, event_filters_json, status, created_by, timestamps.

### `pf_webhook_deliveries`
uuid, endpoint_id, event_id, delivery_id unique, attempt, status, http_status, response_excerpt_redacted, error_code, next_attempt_at, delivered_at, created_at.

## Events/audit

### `pf_events`
uuid/event_id, type, aggregate_type/id, payload_json (safe), correlation_id, created_at, dispatch_status/attempt metadata. If shared platform event runtime exists by implementation time, use it instead of duplicating this table.

### `pf_audit_log`
uuid, actor_type/id, action, resource_type/id, before_json redacted, after_json redacted, ip metadata, user-agent summary, correlation_id, created_at.
If shared audit platform is available, emit there and keep only Forms-specific references.

## Settings/reference

### `pf_entity_bindings`
Optional normalized cache/config for field bindings: form/version/field_key, provider/entity/field stable key, mode read/write/readwrite, config_json.

### `pf_merge_field_registry`
Prefer runtime registry rather than persistence; table only if custom user-defined safe aliases are required.

## Foreign keys and Perfex compatibility

Use foreign keys only where Perfex/module deployment conventions safely support them. At minimum enforce logical relationships and indexed columns.
Do not cascade-delete business/audit history blindly. Archive/soft-delete forms/requests; retention job manages response data.

## Retention

- Forms/templates/definitions: archive by default.
- Published versions referenced by submissions cannot be hard-deleted until dependent records are removed under retention policy.
- Submission PII may be anonymized/purged after policy interval while preserving reference/status/audit metadata.
- Integration delivery bodies are minimized and expire.
- Idempotency rows expire after action-appropriate windows.
- Audit records follow business compliance policy; never contain secrets.

## Migration baseline

Current `install.php` one-shot table creation is replaced by a proper contiguous migration chain.
Suggested:
- `001_foundation_forms_versions`
- `002_submissions_files_relations`
- `003_requests`
- `004_workflows_actions`
- `005_api_webhooks`
- `006_templates_themes`
- `007_indexes_retention_hardening`

Exact Perfex migration class naming must follow the supported core version. If a slot must be reserved, add a deliberate no-op migration.
