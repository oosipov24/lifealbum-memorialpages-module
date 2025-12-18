Auth: web session (cookie-based), admin role required

## MemorialPages Admin List (request -> response)

Route:
GET /{locale}/admin/memorial-pages
Middleware: auth, admin

Controller:
MemorialPagesController::list()

Service:
MemorialPageService::getMemorialPagesWithDetails()

Response fields:
mp_id, keeper_id, status, reports_count, storage_used, qr_code, users_assigned_to_mp

Examples:
See request_example.md and response_example.json
 
