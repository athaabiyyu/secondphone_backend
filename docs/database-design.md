=================================================================================
# Users Table
=================================================================================
| Column            | Type          Nullable | Description                      |
|---------          |------        |-----    |-------------                     |
| id                | bigint       | ❌      |Primary key                       |
| name              | string       | ❌      | User full name                   |
| email             | string       | ❌      |Unique email address              |
| password          | string       | ❌      | Hashed password                  |
| phone_number      | string       | ✅      | Contact number                   |
| avatar            | string       | ✅      | Relative path to profile image   |
| email_verified_at | timestamp    | ✅      | Email verification timestamp     |
| created_at        | timestamp    | ❌      | Record creation time             |
| updated_at        | timestamp    | ❌      | Record last update               |
=================================================================================
## Removed Columns
| Column | Reason |
|---------|--------|
| remember_token | Authentication uses JWT + Refresh Token |
=================================================================================

==================================================================
# Refresh Tokens Table
==================================================================
| Column       | Type         | Nullable| Description            |
|---------     |------        |---------|-------------           |
| id           | bigint       | ❌      | Primary key            |
| user_id      | bigint       | ❌      | Reference to users.id  |
| token        | string       | ❌      | Hashed refresh token   |
| device_name  | string       | ✅      | Device Name            |
| device_type  | string       | ✅      | Android/IOS/Web        |
| last_used_at | timestamp    | ✅      | Last Activity          |
| expires_at   | timestamp    | ❌      | Token expiration time  |
| created_at   | timestamp    | ❌      | Record creation time   |
| updated_at   | timestamp    | ❌      | Record last update     |
==================================================================
## Relationship
users (1)
    │
    ├── refresh_tokens (N)
==================================================================