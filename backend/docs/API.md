# Laravel Blog API Documentation

## Overview
This is a RESTful API for a blog application built with Laravel 12. The API provides endpoints for managing users, categories, posts, and comments.

## Base URL
```
http://localhost:8000/api
```

## Authentication
The API uses Laravel Sanctum for authentication. Include the token in the Authorization header:

```
Authorization: Bearer {token}
```

## Response Format
All responses follow a consistent format:

### Success Response
```json
{
    "success": true,
    "data": {},
    "message": "Operation successful",
    "meta": {
        "timestamp": "2026-02-22T06:00:00.000000Z"
    }
}
```

### Error Response
```json
{
    "success": false,
    "error": {
        "code": "ERROR_CODE",
        "message": "Error description"
    },
    "meta": {
        "timestamp": "2026-02-22T06:00:00.000000Z"
    }
}
```

## Endpoints

### Authentication

#### Login
```http
POST /api/auth/login
Content-Type: application/json

{
    "email": "admin@blog.com",
    "password": "password"
}
```

**Response:**
```json
{
    "success": true,
    "data": {
        "user": {
            "id": "uuid",
            "name": "Admin User",
            "email": "admin@blog.com",
            "role": "admin",
            "created_at": "2026-02-22T06:00:00.000000Z"
        },
        "token": "sanctum_token_here",
        "token_type": "Bearer"
    },
    "message": "Login successful"
}
```

#### Register
```http
POST /api/auth/register
Content-Type: application/json

{
    "name": "John Doe",
    "email": "john@example.com",
    "password": "password123",
    "password_confirmation": "password123"
}
```

#### Logout
```http
POST /api/auth/logout
Authorization: Bearer {token}
```

#### Refresh Token
```http
POST /api/auth/refresh
Authorization: Bearer {token}
```

#### Get Current User
```http
GET /api/auth/me
Authorization: Bearer {token}
```

### Categories

#### Get All Categories
```http
GET /api/categories
```

**Response:**
```json
{
    "success": true,
    "data": [
        {
            "id": "uuid",
            "name": "Technology",
            "slug": "technology",
            "description": "Technology related posts",
            "is_active": true,
            "created_at": "2026-02-22T06:00:00.000000Z"
        }
    ]
}
```

#### Get Category by ID
```http
GET /api/categories/{id}
```

#### Create Category (Admin only)
```http
POST /api/categories
Authorization: Bearer {admin_token}
Content-Type: application/json

{
    "name": "New Category",
    "description": "Category description"
}
```

#### Update Category (Admin only)
```http
PUT /api/categories/{id}
Authorization: Bearer {admin_token}
Content-Type: application/json

{
    "name": "Updated Category",
    "description": "Updated description"
}
```

#### Delete Category (Admin only)
```http
DELETE /api/categories/{id}
Authorization: Bearer {admin_token}
```

### Posts

#### Get All Posts
```http
GET /api/posts
```

**Query Parameters:**
- `page`: Page number (default: 1)
- `limit`: Items per page (default: 10)
- `category`: Filter by category slug
- `status`: Filter by status (published, draft, archived)
- `search`: Search in title and content

**Response:**
```json
{
    "success": true,
    "data": {
        "data": [
            {
                "id": "uuid",
                "title": "Post Title",
                "slug": "post-slug",
                "content": "Post content...",
                "excerpt": "Post excerpt",
                "status": "published",
                "views": 100,
                "category": {
                    "id": "uuid",
                    "name": "Technology",
                    "slug": "technology"
                },
                "author": {
                    "id": "uuid",
                    "name": "Author Name"
                },
                "created_at": "2026-02-22T06:00:00.000000Z"
            }
        ],
        "links": {
            "first": "http://localhost:8000/api/posts?page=1",
            "last": "http://localhost:8000/api/posts?page=1",
            "prev": null,
            "next": null
        },
        "meta": {
            "current_page": 1,
            "from": 1,
            "last_page": 1,
            "per_page": 10,
            "to": 5,
            "total": 5
        }
    }
}
```

#### Get Post by ID
```http
GET /api/posts/{id}
```

#### Get Post by Slug
```http
GET /api/posts/slug/{slug}
```

#### Create Post (Admin only)
```http
POST /api/posts
Authorization: Bearer {admin_token}
Content-Type: application/json

{
    "title": "New Post",
    "content": "Post content...",
    "excerpt": "Post excerpt",
    "category_id": "uuid",
    "status": "published"
}
```

#### Update Post (Admin only)
```http
PUT /api/posts/{id}
Authorization: Bearer {admin_token}
Content-Type: application/json

{
    "title": "Updated Post",
    "content": "Updated content..."
}
```

#### Delete Post (Admin only)
```http
DELETE /api/posts/{id}
Authorization: Bearer {admin_token}
```

### Comments

#### Get Comments for Post
```http
GET /api/posts/{post_id}/comments
```

**Query Parameters:**
- `page`: Page number (default: 1)
- `limit`: Items per page (default: 10)
- `status`: Filter by status (approved, pending, rejected)

**Response:**
```json
{
    "success": true,
    "data": {
        "data": [
            {
                "id": "uuid",
                "name": "John Doe",
                "email": "john@example.com",
                "content": "Great post!",
                "status": "approved",
                "post_id": "uuid",
                "parent_id": null,
                "replies": [],
                "created_at": "2026-02-22T06:00:00.000000Z"
            }
        ]
    }
}
```

#### Create Comment
```http
POST /api/comments
Content-Type: application/json

{
    "post_id": "uuid",
    "name": "John Doe",
    "email": "john@example.com",
    "content": "Great post!",
    "parent_id": null
}
```

#### Moderate Comment (Admin only)
```http
PUT /api/comments/{id}/moderate
Authorization: Bearer {admin_token}
Content-Type: application/json

{
    "status": "approved"
}
```

#### Delete Comment (Admin only)
```http
DELETE /api/comments/{id}
Authorization: Bearer {admin_token}
```

### Users (Admin only)

#### Get All Users
```http
GET /api/users
Authorization: Bearer {admin_token}
```

#### Get User by ID
```http
GET /api/users/{id}
Authorization: Bearer {admin_token}
```

#### Update User (Admin only)
```http
PUT /api/users/{id}
Authorization: Bearer {admin_token}
Content-Type: application/json

{
    "name": "Updated Name",
    "role": "user"
}
```

#### Delete User (Admin only)
```http
DELETE /api/users/{id}
Authorization: Bearer {admin_token}
```

## Error Codes

| Code | Description |
|------|-------------|
| `UNAUTHORIZED` | Authentication required |
| `FORBIDDEN` | Insufficient permissions |
| `NOT_FOUND` | Resource not found |
| `VALIDATION_ERROR` | Invalid input data |
| `SERVER_ERROR` | Internal server error |

## Rate Limiting
API endpoints are rate-limited to prevent abuse:
- Authentication endpoints: 5 requests per minute
- General endpoints: 60 requests per minute
- Admin endpoints: 30 requests per minute

## Testing

### Example cURL Commands

#### Login
```bash
curl -X POST http://localhost:8000/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "admin@blog.com",
    "password": "password"
  }'
```

#### Get Posts
```bash
curl -X GET http://localhost:8000/api/posts \
  -H "Accept: application/json"
```

#### Create Post
```bash
curl -X POST http://localhost:8000/api/posts \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -d '{
    "title": "New Post",
    "content": "Post content...",
    "category_id": "uuid",
    "status": "published"
  }'
```

## Postman Collection

You can import the following collection into Postman:

```json
{
  "info": {
    "name": "Laravel Blog API",
    "description": "API collection for Laravel Blog Application"
  },
  "variable": [
    {
      "key": "baseUrl",
      "value": "http://localhost:8000/api"
    },
    {
      "key": "token",
      "value": ""
    }
  ],
  "item": [
    {
      "name": "Auth",
      "item": [
        {
          "name": "Login",
          "request": {
            "method": "POST",
            "header": [
              {
                "key": "Content-Type",
                "value": "application/json"
              }
            ],
            "body": {
              "mode": "raw",
              "raw": "{\n  \"email\": \"admin@blog.com\",\n  \"password\": \"password\"\n}"
            },
            "url": {
              "raw": "{{baseUrl}}/auth/login",
              "host": ["{{baseUrl}}"],
              "path": ["auth", "login"]
            }
          }
        }
      ]
    }
  ]
}
```

## Development

### Running Tests
```bash
php artisan test
```

### API Documentation
This documentation is generated from the API controllers and resources. For the most up-to-date information, check the source code in:
- `app/Http/Controllers/Api/`
- `app/Http/Resources/Api/`
