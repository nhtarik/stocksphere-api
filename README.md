# StockSphere API

StockSphere API is a production-ready Laravel 12 RESTful API designed for scalable inventory management systems.  
It supports high-volume datasets, hierarchical categories, secure authentication, caching, and asynchronous processing.

---

## Features

-   Laravel 12 RESTful API
-   Sanctum Authentication (Token & Session ready)
-   Hierarchical Categories (Multi-level)
-   Product Management (Millions of records ready)
-   Redis Caching & Rate Limiting
-   Queue & Async Jobs (Laravel Horizon)
-   Cursor Pagination for large datasets
-   Policy-based Authorization
-   API Versioning (`/api/v1`)
-   Swagger / OpenAPI Documentation
-   Clean Architecture (Service + Repository pattern)
-   Production-ready error handling & validation

---

## Tech Stack

-   Laravel 12
-   PHP 8.3
-   MySQL
-   Redis
-   Laravel Sanctum
-   Laravel Horizon

---

## 📁 Project Structure

```text
app/
 ├── Http/
 │   ├── Controllers/Api/V1
 │   ├── Requests
 │   ├── Resources
 ├── Models
 ├── Policies
 ├── Services
 ├── Repositories
 ├── Jobs
 └── Exceptions
```

🔐 Authentication

This API uses Laravel Sanctum for token-based authentication.
It supports SPA, mobile apps, and API clients like Postman.