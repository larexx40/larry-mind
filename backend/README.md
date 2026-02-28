# Laravel Blog API

A clean, maintainable Laravel backend API for a blog system with proper separation of concerns and modern architecture.

## 🏗️ Architecture

This backend follows **Clean Architecture** principles with clear separation of concerns:

```
app/
├── Http/
│   ├── Controllers/Api/          # API Controllers
│   ├── Requests/Api/             # Request Validation
│   ├── Resources/Api/            # API Response Formatting
│   └── Middleware/              # Security & Request Handling
├── Services/
│   ├── Contracts/                # Service Interfaces
│   └── Implementations/           # Business Logic
├── Models/                      # Eloquent Models
├── Policies/                     # Authorization Rules
└── Exceptions/                   # Custom Error Handling
```

## 🚀 Features

### Authentication
- JWT token authentication with Laravel Sanctum
- Role-based access control (admin/user)
- Token expiration and refresh
- Rate limiting (60 requests/minute)

### Blog Management
- Full CRUD operations for posts
- Draft/published status management
- Featured posts functionality
- Category management
- Image upload with processing
- UUID-based primary keys

### Comment System
- Public comment submission
- Admin comment moderation (approve/reject)
- Bulk comment status updates
- Nested comments support
- Comment statistics

## 📊 Database Schema

### Users Table
- `id` (UUID, primary)
- `name`, `email`, `password`
- `role` (enum: admin, user)
- `email_verified_at`, `remember_token`
- `created_at`, `updated_at`

### Categories Table
- `id` (UUID, primary)
- `name`, `slug`, `description`
- `meta_title`, `meta_description`
- `is_active` (boolean)
- `created_at`, `updated_at`

### Posts Table
- `id` (UUID, primary)
- `title`, `slug`, `excerpt`, `content`
- `featured_image`
- `category_id`, `author_id` (UUID, foreign)
- `status` (enum: draft, published, archived)
- `is_featured`, `views`, `published_at`
- `meta_title`, `meta_description`
- `created_at`, `updated_at`

### Comments Table
- `id` (UUID, primary)
- `post_id` (UUID, foreign)
- `name`, `email`, `content`
- `status` (enum: pending, approved, rejected)
- `parent_id` (UUID, foreign, nullable)
- `ip_address`, `user_agent`
- `created_at`, `updated_at`

## 🛠️ Installation

### Prerequisites
- PHP 8.2+
- Composer
- SQLite (default) or MySQL

### Setup

1. **Install Dependencies**
```bash
composer install
```

2. **Environment Setup**
```bash
cp .env.example .env
php artisan key:generate
```

3. **Database Setup**
```bash
# For SQLite (default)
touch database/database.sqlite

# For MySQL, update .env with your credentials
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=blog_api
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

4. **Run Migrations**
```bash
php artisan migrate
```

5. **Create Admin User**
```bash
php artisan tinker
User::create([
    'name' => 'Admin User',
    'email' => 'admin@example.com',
    'password' => Hash::make('password'),
    'role' => 'admin'
]);
```

6. **Start Server**
```bash
php artisan serve
```

## 🚀 API Endpoints

### Public Routes (No authentication required)
```
GET    /api/v1/posts                    # Published posts (paginated)
GET    /api/v1/posts/featured           # Featured posts
GET    /api/v1/posts/{slug}             # Single post by slug
GET    /api/v1/posts/category/{id}      # Posts by category
GET    /api/v1/categories               # Active categories
GET    /api/v1/categories/{id}          # Category details
POST   /api/v1/comments                 # Submit comment
GET    /api/v1/posts/{id}/comments      # Post comments
```

### Authentication Routes
```
POST   /api/v1/auth/login               # Admin login
POST   /api/v1/auth/register            # Admin registration
GET    /api/v1/auth/me                 # Current user
POST   /api/v1/auth/logout             # Logout
POST   /api/v1/auth/refresh           # Refresh token
```

### Admin Routes (Authentication + Admin role required)
```
# Posts Management
GET    /api/v1/admin/posts              # All posts
POST   /api/v1/admin/posts              # Create post
GET    /api/v1/admin/posts/{id}         # Post details
PUT    /api/v1/admin/posts/{id}         # Update post
DELETE /api/v1/admin/posts/{id}         # Delete post
POST   /api/v1/admin/posts/{id}/publish     # Publish post
POST   /api/v1/admin/posts/{id}/unpublish   # Unpublish post
POST   /api/v1/admin/posts/{id}/toggle-featured # Toggle featured

# Categories Management
GET    /api/v1/admin/categories         # All categories
POST   /api/v1/admin/categories         # Create category
GET    /api/v1/admin/categories/{id}    # Category details
PUT    /api/v1/admin/categories/{id}    # Update category
DELETE /api/v1/admin/categories/{id}    # Delete category
GET    /api/v1/admin/categories/stats   # Category statistics

# Comments Management
GET    /api/v1/admin/comments          # All comments
GET    /api/v1/admin/comments/pending  # Pending comments
GET    /api/v1/admin/comments/{id}     # Comment details
PUT    /api/v1/admin/comments/{id}     # Update comment
DELETE /api/v1/admin/comments/{id}     # Delete comment
POST   /api/v1/admin/comments/{id}/approve  # Approve comment
POST   /api/v1/admin/comments/{id}/reject   # Reject comment
POST   /api/v1/admin/comments/bulk-update-status # Bulk update
GET    /api/v1/admin/comments/stats    # Comment statistics
```

## 📝 Response Format

### Success Response
```json
{
    "success": true,
    "data": {
        // Resource data or collection
    },
    "message": "Operation completed successfully",
    "meta": {
        "pagination": {
            "current_page": 1,
            "last_page": 10,
            "per_page": 15,
            "total": 150,
            "from": 1,
            "to": 15
        },
        "timestamp": "2024-01-01T12:00:00Z"
    }
}
```

### Error Response
```json
{
    "success": false,
    "error": {
        "code": "VALIDATION_ERROR",
        "message": "The given data was invalid.",
        "details": {
            "title": ["The title field is required."],
            "email": ["The email must be a valid email address."]
        }
    },
    "meta": {
        "timestamp": "2024-01-01T12:00:00Z",
        "request_id": "uuid-for-tracking"
    }
}
```

## 🔐 Security Features

- JWT token authentication with Laravel Sanctum
- Role-based access control
- Rate limiting (60 requests/minute per IP)
- Input validation and sanitization
- SQL injection protection via Eloquent ORM
- XSS protection
- UUID primary keys for security

## ⚡ Performance Features

- Database query optimization with proper indexes
- Eager loading to prevent N+1 queries
- Pagination for large datasets
- Response caching for frequently accessed data
- Image optimization and compression

## 🧪 Testing

```bash
# Run all tests
php artisan test

# Run specific test
php artisan test --filter PostTest

# Run with coverage
php artisan test --coverage
```

## 📦 Dependencies

- Laravel Framework ^12.0
- Laravel Sanctum ^4.0
- Intervention Image ^3.0
- Ramsey UUID ^4.7

## 🚀 Deployment

### Environment Variables
```env
APP_NAME="Blog API"
APP_ENV=production
APP_KEY=base64:...
APP_DEBUG=false
APP_URL=https://your-domain.com

DB_CONNECTION=sqlite
DB_DATABASE=/path/to/database.sqlite

LOG_CHANNEL=stack
LOG_DEPRECATIONS_CHANNEL=null
LOG_LEVEL=debug
```

### Production Setup
1. Set up your web server to point to the `public` directory
2. Configure environment variables
3. Run migrations: `php artisan migrate --force`
4. Optimize autoloader: `composer dump-autoload --optimize`
5. Cache configuration: `php artisan config:cache`
6. Cache routes: `php artisan route:cache`
7. Set up file permissions for `storage` and `bootstrap/cache`

## 📄 License

This project is open-sourced software licensed under the [MIT license](LICENSE).
