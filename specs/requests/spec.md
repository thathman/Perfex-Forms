# Feature Spec — Form Requests and Client Requests

## Purpose
Support both directions of structured client communication without conflating business requests with raw submissions.

## Form Request
Staff asks a client/contact to complete a form.

### State
`draft -> sent -> viewed -> in_progress -> submitted -> completed`
Additional: `needs_changes`, `expired`, `cancelled`.

### Required data
form/version, customer/contact, related entity, due date, sender, reminder policy, current submission, token references.

### UX
Admin: create from global Forms, customer/contact/project context, or Onboarding adapter.  
Client: Action Required / Forms view, progress, due date, save/resume, submit.  
Staff: request detail/timeline, request more information, reopen, complete/cancel.

## Client Request
Client asks the business to perform an action/service.

### State
`submitted -> under_review -> more_information_needed -> approved -> in_progress -> completed`
Alternative: `declined`, `cancelled`.

### Request type
Defines form, entitlement, allowed contexts, default assignment/priority, conversions, notification policy, optional workflow.

### MVP request types
- Request Estimate
- General/Project Request
- Structured Support Intake

Support Intake does not become a conversation engine; it hands structured context to Chatwoot adapter if installed.

## Conversion
`Create From Request` uses the same action adapters as workflow automation.
MVP targets: Lead, Estimate, Proposal, Invoice Draft, Project, Task, Chatwoot handoff.

Duplicate conversion to same semantic target is blocked by idempotency/relation guard unless privileged override.

## Signed links
Purpose-scoped token, random >=128-bit entropy, hashed at rest, expiry, revoke, rate limit. Authenticated portal preferred when available.

## Reminders
Cron finds due/overdue requests in bounded batches and emits notification command/events. Reminder delivery is idempotent per policy slot.

## Onboarding
Onboarding may create a Form Request and check completion. Forms does not decide onboarding sequence.

## Tasks
1. Migrations/repositories for request types, requests, tokens, timeline/relations.
2. State machines/policies.
3. Admin create/detail/queue.
4. Client portal Forms/Requests and `+ New Request`.
5. secure token routes and ownership checks.
6. draft response linkage/save-resume.
7. reminder job/email templates/notifications.
8. conversion UI/service.
9. Onboarding/Chatwoot hooks.
10. permission/security/E2E tests.

## Acceptance
- staff assigns due form to contact; contact resumes/submits;
- request remains pinned to assigned form version;
- client creates Request Estimate without re-entering known identity;
- staff creates prefilled estimate draft and relation/timeline records it;
- client B cannot access client A request;
- expired/revoked token cannot submit;
- Chatwoot outage does not lose the structured request.
