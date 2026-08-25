# Feature Spec — Workflow and Conversion Engine

## Purpose
Turn form/request data into safe, observable native Perfex actions and external integration actions.

## Trigger model
MVP triggers:
- submission submitted/completed,
- Form Request submitted/completed,
- Client Request created/status changed,
- manual run/convert by authorized staff.

## Conditions
AND/OR groups over:
- answers,
- request metadata,
- CRM context,
- safe calculated values.
No arbitrary PHP/code expressions.

## Mappings
Value sources:
- constant,
- answer `field_key`,
- context property,
- safe merge expression,
- calculation,
- prior action output.

## Action adapters
Each adapter declares:
- type/key,
- required capability/native permission,
- configuration schema,
- input validation,
- idempotency strategy,
- execute method,
- retry classification,
- output reference schema,
- optional compensation support,
- safe audit serializer.

MVP adapters:
- create/update Lead,
- update Customer/Contact,
- create Project,
- create Task,
- create Estimate,
- create Proposal,
- create Invoice Draft,
- add Note/Tag,
- send native email/notification,
- create Form Request,
- emit webhook,
- Chatwoot handoff optional.

`invoice.send` and similar high-impact actions are separate actions/capabilities from draft creation.

## Execution
- workflow definition/version pinned at run start;
- actions execute in deterministic order;
- successful action outputs available to later actions;
- each action has stable idempotency key derived from run/action + resource intent;
- retry only failed retryable action unless workflow policy says otherwise;
- partial success visible;
- no blanket transaction pretending external/native side effects can roll back.

## Approval
Action may enter `awaiting_approval` through Approval Workflow adapter. Without provider, configured required approval blocks rather than bypasses.

## Tasks
1. workflow/action tables + schema.
2. condition/mapping evaluator.
3. adapter registry/contracts.
4. native Perfex adapters.
5. run/action executor with idempotency.
6. retry/dead-letter worker.
7. execution history UI.
8. manual conversion UI using action adapters.
9. approval hook.
10. duplicate/partial-failure/security tests.

## Acceptance
- Request Estimate can create one estimate draft once even after retry;
- action output can populate a later task/email;
- failure in action 3 preserves actions 1–2 and lets authorized staff retry 3;
- actor without invoice permission cannot create invoice through Forms;
- no action directly inserts core entity tables where native adapter exists.
