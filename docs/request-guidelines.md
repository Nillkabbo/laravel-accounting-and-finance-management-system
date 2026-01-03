# Request naming & controller conventions

This project follows the Phase 1 rules from the master plan: each feature endpoint lives behind a `StoreXxxRequest`/`UpdateXxxRequest` pair, and controllers delegate to service classes so they remain thin.

## Naming pattern

- Always name `FormRequest` classes after the action plus the resource:
  - `StoreIncomeCategoryRequest`, `UpdateExpenseRequest`, `StorePayrollRequest`.
  - Keep the action verb as `Store`/`Update`; reserve `Delete`/`Retrieve` only for controllers or services.
  - Group requests by module within `app/Http/Requests/{Module}` subfolders when there are many related resources.

- Documentation style:
  - Annotate the request with a short `@see` pointing to the matching controller/service.
  - Include a `/doc` note when a request reuses the same rules (e.g., extra roles).

## Controller guidelines

- Controllers should:
  - Accept only validated data (rely on the `FormRequest`).
  - Call the service/repository layer to do work; no direct query builder calls or business logic.
  - Return standardized JSON (`App\Http\Controllers\Api\ApiController` methods) or let exceptions bubble up to the handler.
  - Dispatch events/loggings via services or dedicated helpers.

- If a controller needs multiple endpoints (index/show/store/update/delete), group them in a single class per resource so the shared request names make sense (`StoreXxxRequest` for `store`, `UpdateXxxRequest` for `update`, etc.).

## Validation tips

- Prefer `->authorize()` to gate access, but keep `UserPolicy` for fine-grained RBAC.
- Use reusable rules via `Rule::in()` or `array_merge()` with constants defined in services/models.

Document additions here whenever a pattern becomes standard so teammates can follow the same structure later in Phase 2 and beyond.
