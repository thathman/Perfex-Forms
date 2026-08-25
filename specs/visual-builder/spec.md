# Feature Spec — Visual Builder, Rendering, Themes and JSON

## Purpose
Deliver a form authoring and respondent experience that is modern, intentional, accessible, and not constrained by Perfex’s generic legacy styling.

## Builder layout
- left: Elements
- center: live Canvas
- right: Properties/Data/Logic/Design
- top: Structure, Logic, Design, Preview, Integrations, Publish

Do not dump all configuration into one giant settings modal.

## MVP field groups
Basic, Choice, Date/Number, Files/Consent, Layout/Content, Perfex Fields.

Perfex Fields are true bindings to native/core custom fields, not generic inputs plus fragile numeric mappings.

## Responsive design
Desktop/tablet/mobile preview. Builder canvas and renderer must remain usable down to 320px client viewport.

## Theme/Brand Kit
Tokens:
- typography,
- colors,
- width,
- spacing,
- field geometry,
- labels/help/error/focus,
- buttons,
- progress,
- background/surface,
- light/dark variants.

Scoped CSS prevents leakage into/out of Perfex and embeds.
A brand kit can reproduce a bespoke system such as Airix Atlas without hardcoding Airix into the module.

## Render modes
MVP: Standard, Multi-step, Portal, Embedded, Headless.
Existing Classic/Conversational concepts can be retained as additional renderer providers once converted to canonical schema.

## Accessibility
WCAG 2.2 AA target:
- semantic labels/fieldset/legend,
- keyboard operation,
- focus management,
- error summary and per-field errors,
- no color-only errors,
- reduced motion,
- sufficient contrast,
- accessible progress and conditional changes.

## JSON workflow
Create menu:
- Blank Form
- From Template
- Import JSON

Import:
1. parse/schema validate,
2. list fields/pages/logic/actions,
3. resolve environment references,
4. warnings/errors,
5. preview,
6. create draft.

Export strips secrets/environment-only sensitive values.

## Tasks
1. canonical builder state adapter.
2. field registry UI.
3. canvas/reorder/pages/columns.
4. properties + validation.
5. simple logic editor.
6. theme tokens/editor.
7. renderer providers.
8. responsive preview.
9. JSON import resolver/export.
10. template chooser/save.
11. accessibility/visual/mobile testing.

## Acceptance
- no field identity changes from reorder/save;
- a non-generic brand theme can be authored without custom code;
- keyboard user can complete hosted form;
- JSON-created form and visual-created form are semantically equivalent;
- embed styles do not break host page;
- portal rendering feels native to client shell without exposing admin UI.
