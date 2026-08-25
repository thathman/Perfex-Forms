# Feature Spec — Canonical Form Engine

## Purpose
Provide the single durable source of truth for form structure, validation, presentation hints, logic, bindings, and versions.

## Requirements
- Form UUID and stable slug.
- Field UUID plus stable unique field key within form.
- Mutable draft, immutable published versions.
- Schema version separate from form version.
- deterministic serialization/hash.
- pages/sections/layout/fields/validation/logic/presentation/bindings represented canonically.
- environment-specific references represented symbolically and resolved during import/publish.
- submissions pin published version.
- restore creates a new draft based on prior version; it does not mutate history.

## Definition contract
Top-level:
```json
{
  "schema_version": 1,
  "form_uuid": "uuid",
  "metadata": {"title":"Project Enquiry","slug":"project-enquiry"},
  "delivery": {"modes":["hosted","headless"]},
  "pages": [],
  "fields": [],
  "logic": [],
  "presentation": {},
  "bindings": []
}
```

Field:
```json
{
  "uuid":"uuid",
  "key":"budget",
  "type":"select",
  "label":"Indicative budget",
  "required":true,
  "options":[{"value":"1","label":"Under ..."}],
  "validation":{},
  "binding":null
}
```

## Publish validation
Block publish on:
- duplicate/invalid keys,
- missing field-type provider,
- invalid logic references/cycles where unsupported,
- unresolved required native bindings,
- invalid template/action references,
- invalid redirect/webhook URL policy,
- inaccessible theme,
- secret-looking values embedded in portable definition fields where policy forbids.

## Concurrency
MVP uses optimistic version/draft revision. Save includes expected revision; stale writer gets conflict response and UI warning.

## Import/export
Import stages as unresolved draft. Resolver maps symbolic references. Export never contains API secrets, webhook secrets, Vault values, or environment-only token values.

## Tasks
1. Define JSON schema v1 and PHP validator.
2. Add UUID/key utilities and deterministic normalizer/hash.
3. Add form/version migrations and repositories.
4. Add draft save with revision conflict.
5. Add publish/retire/restore services.
6. Add import/export validator/resolver framework.
7. Add field/renderer/binding registries.
8. Add audit/events.
9. Unit/integration tests for round-trip/history/conflicts.

## Acceptance
- v1/v2 published definitions coexist.
- old submission can render from v1 after v2 publish.
- JSON round-trip produces same semantic hash.
- a builder save never changes field identity.
- unresolved import cannot silently publish.
