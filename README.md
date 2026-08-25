# Perfex Forms

Perfex Forms is being redesigned as the structured intake, form delivery, client request, and workflow-input platform for Perfex CRM.

## Current repository status

The current `main` branch contains an early `1.0.0` prototype with:
- a drag-and-drop form builder,
- classic and conversational public rendering,
- submission storage,
- files,
- basic anti-spam controls,
- email notification,
- simple webhook delivery,
- basic lead creation and contact matching.

This code is **not yet the target production architecture**. The module is greenfield/unused, so the planning baseline intentionally allows replacement of prototype persistence/integration patterns rather than creating unnecessary legacy compatibility.

## Planned architecture

The implementation plan establishes:
- one canonical, versioned form-definition schema,
- stable field UUIDs/keys,
- modern visual builder and branded renderers,
- templates and JSON import/export,
- public, portal, embedded and headless modes,
- Form Requests (staff -> client),
- Client Requests (client -> staff),
- native Perfex entity mappings/conversions,
- workflow/action engine,
- scoped REST API applications,
- idempotency,
- signed/retryable webhooks,
- native email templates and notifications,
- client portal integration,
- events/audit/cron,
- optional ecosystem adapters for Vault, Onboarding, Chatwoot, Handoff, Domain & Hosting Manager, MCP/Ara, and other Perfex modules,
- hardened updater/release flow.

## Source of truth and module boundaries

Perfex remains the source of truth for customers, contacts, projects, financial records and other core business entities.

Perfex Forms owns form definitions, versions, submissions, Form Requests, Client Requests and Forms workflow execution records.

It does not replace:
- Chatwoot for new support conversations,
- Perfex Vault for client credentials,
- OpenBao for machine/service secrets,
- Perfex Onboarding for onboarding orchestration,
- the common Perfex MCP/Ara layer for AI.

## Documentation

Start here:
- [`docs/product/PRODUCT_SPEC.md`](docs/product/PRODUCT_SPEC.md)
- [`docs/product/MVP.md`](docs/product/MVP.md)
- [`docs/product/BUILD_PHASES.md`](docs/product/BUILD_PHASES.md)
- [`docs/product/ARCHITECTURE.md`](docs/product/ARCHITECTURE.md)
- [`docs/product/DATA_MODEL.md`](docs/product/DATA_MODEL.md)
- [`docs/product/API.md`](docs/product/API.md)
- [`docs/product/INTEGRATIONS.md`](docs/product/INTEGRATIONS.md)
- [`docs/product/PERMISSIONS.md`](docs/product/PERMISSIONS.md)
- [`docs/product/TEST_PLAN.md`](docs/product/TEST_PLAN.md)
- [`docs/product/IMPLEMENTATION_TASKS.md`](docs/product/IMPLEMENTATION_TASKS.md)
- [`docs/product/NOTIFICATIONS.md`](docs/product/NOTIFICATIONS.md)
- [`docs/product/GAP_ANALYSIS.md`](docs/product/GAP_ANALYSIS.md)
- [`docs/product/DECISIONS.md`](docs/product/DECISIONS.md)
- [`docs/product/ROADMAP.md`](docs/product/ROADMAP.md)

Feature contracts:
- [`specs/canonical-form-engine/spec.md`](specs/canonical-form-engine/spec.md)
- [`specs/visual-builder/spec.md`](specs/visual-builder/spec.md)
- [`specs/requests/spec.md`](specs/requests/spec.md)
- [`specs/workflow-actions/spec.md`](specs/workflow-actions/spec.md)
- [`specs/headless-api/spec.md`](specs/headless-api/spec.md)

## Development status

**Implemented today:** prototype v1.0 code described above.  
**Planned:** product specification and build phases in this planning branch.  
**Future:** items explicitly listed in `ROADMAP.md`.

Do not assume a planned feature is available in the runtime until the corresponding implementation phase is merged and released.

## Perfex requirements

The existing prototype declares Perfex `2.3.*` minimum compatibility, but the production redesign will set and test a supported Perfex/PHP baseline during Phase 0. The prototype header must not be treated as the final compatibility promise.

## Installation

The current prototype can be placed in the Perfex modules directory as `perfex_form`, but it should not be treated as production-ready.

Production installation/update instructions will be finalized with the hardened release handler, semantic version, GitHub Release ZIP, checksum, migrations, backup and rollback process.

## Development and testing

Routine testing is local/staging first. The project does not rely on GitHub Actions for normal CI execution. Release candidates are validated locally and on the Perfex staging environment before publication.

## Release policy

Published tags and GitHub Releases are immutable. If a version is already published, the next validated candidate receives a new semantic version. Do not force-retarget published tags.
