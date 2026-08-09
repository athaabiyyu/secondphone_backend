# Authentication API Contract

=====================================
## Authentication Base URL : /api/v1
=====================================
| Method  | Endpoint          |
|---------|-------------------|
| POST    | /auth/register    |
| POST    | /auth/login       |
| POST    | /auth/refresh     |
| POST    | /auth/logout      |
| GET     | /me               |
=====================================
## Success Response
```json
{
  "success": true,
  "message": "Success",
  "data": {}
}
```
## Error Response

```json
{
  "success": false,
  "message": "Validation failed",
  "errors": {}
}
```
=====================================
## HTTP Status Code
=====================================
| Code | Meaning |
|------|---------|
| 200 | Success |
| 201 | Resource Created |
| 400 | Bad Request |
| 401 | Unauthorized |
| 403 | Forbidden |
| 404 | Not Found |
| 422 | Validation Error |
| 500 | Internal Server Error |
=====================================