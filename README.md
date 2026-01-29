# Laravel 11 Admin Dashboard - Product Management System

A production-ready Admin Dashboard built with Laravel 11, Blade templates, and AdminLTE for managing products with a complete RESTful API.

## 🎯 Features

### Admin Dashboard (Blade + AdminLTE)
- ✅ Complete CRUD operations for Products
- ✅ Product filtering by category and enabled status
- ✅ Search functionality
- ✅ Pagination
- ✅ Bulk delete operations
- ✅ Excel export functionality
- ✅ Responsive AdminLTE interface

### RESTful API
- ✅ Admin-only authenticated endpoints
- ✅ Product CRUD operations
- ✅ Filtering and pagination
- ✅ Bulk delete
- ✅ Consistent JSON responses with API Resources
- ✅ Proper HTTP status codes

### Database
- ✅ Category and Product models with relationships
- ✅ Soft deletes for Products
- ✅ Database migrations
- ✅ Seeders for sample data

### Testing
- ✅ PHPUnit feature tests for web routes
- ✅ PHPUnit feature tests for API endpoints
- ✅ Unit tests for models
- ✅ Database transactions for test isolation

## 📋 Requirements

- PHP >= 8.2
- Composer
- MySQL/MariaDB

## 🚀 Installation

### 1. Clone/Download the project

```bash
cd c:\xampp\htdocs\AdminV
```

### 2. Install Dependencies

```bash
composer install
```

### 3. Environment Setup

Copy the `.env.example` file to `.env`:

```bash
copy .env.example .env
```

Generate application key:

```bash
php artisan key:generate
```

Configure your database in `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=adminv
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Run Migrations

```bash
php artisan migrate
```

### 5. Seed Database (Optional)

```bash
php artisan db:seed
```

This will create sample categories.

### 6. Create Admin User

You can use Laravel Tinker to create an admin user:

```bash
php artisan tinker
```

```php
$user = \App\Models\User::create([
    'name' => 'Admin',
    'email' => 'admin@example.com',
    'password' => bcrypt('password'),
    'is_admin' => true,
]);
```

### 7. Start Development Server

```bash
php artisan serve
```

Visit `http://localhost:8000` in your browser.

## 🔌 API Documentation

### Base URL
```
http://localhost:8000/api
```

### Authentication
All API endpoints require authentication via Laravel Sanctum. Include the bearer token in the Authorization header:

```
Authorization: Bearer {your-token}
```

### Endpoints

#### 1. List Products
**GET** `/api/products`

**Query Parameters:**
- `category` (optional): Filter by category ID
- `enabled` (optional): Filter by enabled status (true/false)
- `search` (optional): Search by product name
- `per_page` (optional): Items per page (default: 15)

**Response:**
```json
{
    "data": [
        {
            "id": 1,
            "name": "Product Name",
            "category_id": 1,
            "category_name": "Category Name",
            "description": "Product description",
            "price": 99.99,
            "stock": 100,
            "enabled": true,
            "created_at": "2024-01-01T00:00:00.000000Z",
            "updated_at": "2024-01-01T00:00:00.000000Z",
            "deleted_at": null
        }
    ],
    "meta": {
        "total": 50,
        "per_page": 15,
        "current_page": 1,
        "last_page": 4,
        "from": 1,
        "to": 15
    }
}
```

#### 2. Create Product
**POST** `/api/products`

**Request Body:**
```json
{
    "name": "New Product",
    "category_id": 1,
    "description": "Product description",
    "price": 99.99,
    "stock": 100,
    "enabled": true
}
```

**Response:** `201 Created`
```json
{
    "data": {
        "id": 1,
        "name": "New Product",
        "category_id": 1,
        "category_name": "Category Name",
        "description": "Product description",
        "price": 99.99,
        "stock": 100,
        "enabled": true,
        "created_at": "2024-01-01T00:00:00.000000Z",
        "updated_at": "2024-01-01T00:00:00.000000Z",
        "deleted_at": null
    }
}
```

#### 3. Get Product
**GET** `/api/products/{id}`

**Response:** `200 OK`
```json
{
    "data": {
        "id": 1,
        "name": "Product Name",
        "category_id": 1,
        "category_name": "Category Name",
        "description": "Product description",
        "price": 99.99,
        "stock": 100,
        "enabled": true,
        "created_at": "2024-01-01T00:00:00.000000Z",
        "updated_at": "2024-01-01T00:00:00.000000Z",
        "deleted_at": null
    }
}
```

#### 5. Delete Product (Soft Delete)
**DELETE** `/api/products/{id}`

**Response:** `200 OK`
```json
{
    "message": "Product deleted successfully."
}
```

#### 6. Bulk Delete Products
**DELETE** `/api/products/bulk-delete`

**Request Body:**
```json
{
    "ids": [1, 2, 3]
}
```

**Response:** `200 OK`
```json
{
    "message": "Products deleted successfully.",
    "deleted_count": 3
}
```

### Error Responses

#### Validation Error (422)
```json
{
    "message": "The given data was invalid.",
    "errors": {
        "name": ["The name field is required."],
        "price": ["The price must be a number."]
    }
}
```

#### Unauthorized (401)
```json
{
    "message": "Unauthenticated."
}
```

#### Not Found (404)
```json
{
    "message": "No query results for model [App\\Models\\Product] {id}"
}
```

## 🧪 Running Tests

```bash
# Run all tests
php artisan test

# Run specific test file
php artisan test tests/Feature/ProductTest.php
```

## 📝 Web Routes

### Product Management
- `GET /products` - List all products
- `GET /products/create` - Show create form
- `POST /products` - Store new product
- `GET /products/{id}` - Show product details
- `GET /products/{id}/edit` - Show edit form
- `PUT /products/{id}` - Update product
- `DELETE /products/{id}` - Delete product (soft delete)
- `POST /products/bulk-delete` - Bulk delete products
- `GET /products/export/excel` - Export products to Excel

### Authentication
- `GET /login` - Login page
- `POST /login` - Process login
- `POST /logout` - Logout
- `GET /register` - Registration page (if enabled)
- `POST /register` - Process registration (if enabled)

## 🏗️ Architecture & Design Decisions

### MVC Architecture
- **Models**: Handle data logic and relationships
- **Controllers**: Thin controllers, delegate to services when needed
- **Views**: Blade templates with AdminLTE for UI

### Form Requests
- `ProductStoreRequest`: Validation for creating products
- `ProductUpdateRequest`: Validation for updating products
- `BulkDeleteRequest`: Validation for bulk delete operations

### API Resources
- `ProductResource`: Transforms Product model to JSON
- `ProductCollection`: Handles paginated product collections

### Soft Deletes
- Products use soft deletes to maintain data integrity
- Deleted products can be restored if needed

### Excel Export
- Uses `maatwebsite/excel` package
- Supports filtering based on current list filters
- Includes all product fields with formatted output

## 🔐 Security

- CSRF protection for all web forms
- Authentication required for all routes
- API uses Laravel Sanctum for token-based authentication
- Input validation via Form Requests
- SQL injection prevention via Eloquent ORM

## 📦 Dependencies

### Production
- `laravel/framework`: ^11.0
- `maatwebsite/excel`: ^3.1 (Excel export)

### Development
- `phpunit/phpunit`: ^11.0 (Testing)
- `fakerphp/faker`: ^1.23 (Test data generation)

## 🐛 Troubleshooting

### Database Connection Issues
- Verify database credentials in `.env`
- Ensure MySQL service is running
- Check database exists

### Permission Issues
- Ensure storage and bootstrap/cache directories are writable:
  ```bash
  chmod -R 775 storage bootstrap/cache
  ```

### Composer Issues
- Clear composer cache: `composer clear-cache`
- Update dependencies: `composer update`

