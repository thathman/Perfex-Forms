# Perfex Forms — Notification Matrix

All email uses native Perfex email templates and safe merge fields. Channel enablement is configurable by event/request type. Chatwoot messages occur only when that integration is configured.

| Event | Staff in-app | Staff email | Client in-app | Client email | Webhook | Chatwoot | Notes |
|---|---:|---:|---:|---:|---:|---:|---|
| Form Request assigned | optional | yes | yes | yes | optional | no | include due date/deep link |
| Form Request reminder | optional | optional | yes | yes | optional | no | idempotent reminder slot |
| Form Request due soon | optional | optional | yes | yes | optional | no | policy driven |
| Form Request overdue | yes | optional | yes | yes | optional | no | escalation configurable |
| Form Request submitted | yes | yes optional | yes | yes confirmation | yes | no | staff recipient configurable |
| More information requested | optional | optional | yes | yes | optional | optional | client action required |
| Client Request created | yes | optional | yes | yes confirmation | yes | optional | support type may hand off |
| Client Request assigned | yes target | optional | optional | optional | optional | optional | internal ownership |
| Client Request status changed | optional | optional | yes | optional | yes | optional | hide internal-only states |
| Client Request completed | optional | optional | yes | yes optional | yes | optional | link resulting records if client-visible |
| Submission received | yes optional | optional | no/public | confirmation optional | yes | optional | public acknowledgement by form policy |
| Workflow failed | yes | optional | no | no | optional ops | no | safe error only |
| Action awaiting approval | yes approver | optional | no | no | optional | no | Approval Workflow provider |
| Conversion completed | optional | optional | optional | no default | yes | optional | native record relation |
| Webhook dead-lettered | yes admins | optional | no | no | no | no | integration health |
| API credential rotated | yes admin | optional | no | no | audit only | no | never email new secret |
| API credential revoked | yes admin | optional | no | no | audit only | no | include fingerprint only |

## Core templates

- Forms — Form Request Assigned
- Forms — Form Request Reminder
- Forms — Form Request Due Soon
- Forms — Form Request Overdue
- Forms — Form Request Submitted (Staff)
- Forms — Form Request Confirmation (Client)
- Forms — More Information Requested
- Forms — Client Request Received
- Forms — Client Request Status Changed
- Forms — Client Request Completed
- Forms — Public Submission Confirmation
- Forms — Workflow/Integration Failure (Staff)

## Merge fields

Common safe fields:
`{form_name}`, `{form_url}`, `{form_due_date}`, `{form_status}`, `{submission_reference}`, `{request_reference}`, `{request_status}`, `{related_project_name}`, `{responses_html}` (sanitized), plus approved native Perfex customer/contact/project tags.

No secret values, Vault credentials, API tokens or OpenBao material may resolve through merge fields.
