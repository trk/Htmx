# Aegean Voyages — Htmx Real-World Starter Pack

Production-ready HTMX v4 stateless `Ui`, stateful `Component`, and ProcessWire template integration for **Aegean Voyages** (`aegeanvoyages.example`).

## Files

| File | What It Demonstrates |
| --- | --- |
| `YachtCardUi.php` | Stateless `Totoglu\Htmx\Ui` element with `$shapeParams`, `$slotParams`, `$zones`, `$defaultZones`, `$valueGateKeys`, `hasValue()`, `resolveShape()`, and `compileTemplate()` cached by `HtmxCache`. |
| `CharterFilterComponent.php` | Stateful `Totoglu\Htmx\Component` with `mount()`, `hydrate()`, `authorize()`, `authorizeAction()`, read-only `queryFilter()`, CSRF-protected `toggleShortlist()`, `renderStatePayload()`, and `<hx-partial>` secondary swaps. |
| `fleet-page.php` | Loading bundled HTMX v4 extensions (`$htmx->use(['hx-preload', 'hx-pending'])`) and rendering components in `site/templates/fleet.php`. |
