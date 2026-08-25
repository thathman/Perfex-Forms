# Perfex Forms — Roadmap

## Committed direction

### MVP
Architecture-complete baseline described in `MVP.md`: canonical versioned forms, excellent builder/rendering, submissions, Form Requests, Client Requests, native conversions, API applications/headless submission, workflows, signed webhooks, native notifications/email templates, optional ecosystem adapters, hardened release path.

### v1
The first production family completes MVP stabilization and adds:
- broader entity adapter coverage,
- richer request type templates,
- improved theme/Brand Kit tooling,
- operational analytics,
- more core field types,
- stronger bulk/saved views,
- polished import-resolution tooling,
- public embed package.

### v1.x
Incremental production additions:
- formulas/calculations,
- repeaters/table fields,
- signature,
- NPS/Likert/matrix/image choice,
- anonymous continue-later,
- richer webhook/automation debugging,
- workflow branching and approval gates,
- more ecosystem adapters,
- advanced client request reporting.

### v2 / advanced vision
- sophisticated behavioral analytics/drop-off,
- collaborative editing,
- reusable JS/React rendering SDK,
- OpenAPI/schema distribution tooling,
- multilingual definition authoring,
- template marketplace/internal catalog,
- visual workflow designer with compensation patterns,
- AI-assisted drafting via common MCP/Ara layer,
- cross-module request orchestration where ownership remains explicit.

## Exploratory, not committed until separately approved
- public third-party template marketplace,
- low-code external connector marketplace,
- full payment/product checkout forms,
- cross-tenant hosted form SaaS behavior,
- arbitrary code execution/custom script fields.

## Explicitly rejected / superseded
- “Google Forms/Typeform inside Perfex” as the product definition.
- storing portable mappings by database field row ID.
- raw SQL inserts into core Perfex records when native service/model behavior exists.
- email-only form delivery as the primary Airix integration.
- making all external sites embed Perfex-rendered HTML.
- Forms-owned chat/ticket conversation system.
- passwords/secrets as ordinary fields.
- independent Forms onboarding engine.
- independent Forms AI assistant.
- hard-coded notification email bodies.
