## Endpoint
GET /{locale}/admin/memorial-pages

Example:
GET /en/admin/memorial-pages

## Auth
This endpoint is protected by middleware: auth + admin.
Call it from a browser session where you are logged in as an admin user.

## Expected response
Content-Type: application/json
Body: JSON array of memorial pages summary objects.
