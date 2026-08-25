# Perfex Forms — Permissions

## Staff capability groups

| Capability | Meaning |
|---|---|
| `forms_view` | view forms metadata/list |
| `forms_create` | create form drafts/templates from permitted sources |
| `forms_edit` | edit draft definitions |
| `forms_publish` | publish/retire versions |
| `forms_delete` | archive/delete eligible forms |
| `submissions_view` | view permitted submissions |
| `submissions_review` | change review state/request changes |
| `submissions_export` | export response data |
| `requests_view` | view Form/Client Requests |
| `requests_create` | create Form Requests |
| `requests_manage` | assign/transition/reopen/cancel where allowed |
| `requests_convert` | create native entities from request/submission |
| `financial_create` | create estimate/proposal/invoice drafts via Forms |
| `financial_send` | send financial documents via Forms action |
| `workflows_view` | inspect workflows/history |
| `workflows_manage` | create/edit/publish workflows |
| `workflows_retry` | retry/replay actions |
| `templates_manage` | manage templates |
| `themes_manage` | manage themes/brand kits |
| `integrations_view` | view integration health/logs |
| `integrations_manage` | configure webhooks/integrations |
| `api_manage` | create/rotate/revoke API applications |
| `forms_configure` | global module settings/retention/security |
| `audit_view` | view Forms audit trail |
| `sensitive_metadata_view` | see fields classified as sensitive metadata where policy permits; never grants Vault secret reveal |

Native Perfex permissions are additionally enforced by entity adapters. `requests_convert` cannot create an invoice if actor lacks required invoice permission.

## Staff ownership/context

Optionally restrict designers/operators to:
- forms they own/team owns,
- submissions tied to customers/projects they can access,
- assigned requests.
Administrators with global capabilities may see all.

## Client permissions

Client permissions are contact-level and customer-bound:
- `forms_view_assigned`
- `forms_complete_assigned`
- `requests_view_own`
- `requests_create`
- `requests_cancel_own` when type/state allows
- contextual request type entitlements.

A client contact can only access:
- requests addressed to that contact or explicitly shared within customer policy,
- customer/project/invoice context already accessible under Perfex client permissions,
- public resources.

No client permission permits workflow configuration, exports of other contacts, API credential management, or secret reveal.

## Signed request token boundary

A token grants only:
- one purpose,
- one request/form version,
- allowed operations,
- until expiry/revocation.

It does not grant general client portal access or access to related CRM records.

## API authorization

Authorization = valid API credential + scope + application resource policy + form/request policy + native entity authorization for side effects.

API scopes cannot grant more authority than underlying service identity.

## Approval policy

When Approval Workflow is installed/configured, actions can require approval. Without it, Forms may still require explicit staff confirmation and permission for high-impact operations. Do not silently downgrade a configured approval requirement.

## Audit requirements

Audit successful and denied high-risk actions:
- publish/retire,
- export,
- API credential create/rotate/revoke,
- integration secret reference changes,
- webhook replay,
- conversion,
- financial send,
- workflow retry,
- permission/config changes,
- signed-token revoke,
- retention purge/anonymize.

Do not audit secret values or full sensitive response bodies.
