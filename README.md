# Marketplace API

![Laravel](https://img.shields.io/badge/Laravel-API-red?style=flat-square\&logo=laravel)
![PHP](https://img.shields.io/badge/PHP-Backend-blue?style=flat-square\&logo=php)
![REST API](https://img.shields.io/badge/API-REST-green?style=flat-square)
![Swagger](https://img.shields.io/badge/Swagger-OpenAPI-orange?style=flat-square\&logo=swagger)
![Docker](https://img.shields.io/badge/Docker-Ready-blue?style=flat-square\&logo=docker)

**Marketplace API** is a RESTful backend application for an e-commerce marketplace platform, built with **Laravel**.

The project provides core marketplace functionality including authentication and authorization, product and category management, shopping cart, orders, and transaction management.

The API is designed with a focus on clean backend architecture, maintainability, validation, and REST API best practices.

---

## 🚀 Live Demo

### API Documentation

Explore and test the API through Swagger UI:

**https://marketplace-api.sibisadigital.com/api/documentation**

### Repository

**https://github.com/ighfar-collab/marketplace-api**

---

## ✨ Features

### Authentication & Authorization

* User authentication
* Protected API endpoints
* Authorization for protected resources
* Token-based API access

### Product Management

* Create product
* View products
* View product details
* Update product
* Delete product
* Product management through REST API

### Category Management

* Create category
* View categories
* Update category
* Delete category
* Category-product relationship

### Shopping Cart

* Add products to cart
* View cart
* Update cart items
* Remove cart items
* Cart and product relationship

### Order Management

* Create orders
* View orders
* View order details
* Manage order items
* Order status management

### Transaction Management

* Transaction management
* Order and transaction relationship
* Transaction status handling

---

## 🏗️ Application Architecture

The application follows a layered REST API architecture:

```text
Client
   │
   ▼
API Route
   │
   ▼
Controller
   │
   ▼
Request Validation
   │
   ▼
Business Logic
   │
   ▼
Eloquent Model
   │
   ▼
Database
```

The architecture separates HTTP handling, validation, business logic, and data persistence to keep the application maintainable.

---

## 🛠️ Tech Stack

| Technology        | Usage                        |
| ----------------- | ---------------------------- |
| PHP               | Backend programming language |
| Laravel           | REST API framework           |
| Laravel Sanctum   | API authentication           |
| Eloquent ORM      | Database interaction         |
| MySQL             | Relational database          |
| Swagger / OpenAPI | API documentation            |
| Docker            | Containerized development    |
| PHPUnit           | Automated testing            |
| Git               | Version control              |
| GitHub            | Source code management       |

---

## 📦 Main Modules

```text
Authentication
    │
    ├── Users
    └── Authorization
          │
          ▼
Categories
    │
    ▼
Products
    │
    ├── Shopping Cart
    │
    ▼
Orders
    │
    ├── Order Items
    │
    ▼
Transactions
```

---

## 🔐 Authentication

Protected endpoints require an authentication token.

Example:

```http
Authorization: Bearer YOUR_ACCESS_TOKEN
Accept: application/json
```

Authentication is used to protect resources that require an authenticated user.

---

## 📡 API

The API follows RESTful conventions.

Example resource structure:

```text
/api
├── auth
├── categories
├── products
├── cart
├── orders
└── transactions
```

The complete endpoint list, request parameters, authentication requirements, and response schemas are available through the Swagger documentation.

### Swagger UI

https://marketplace-api.ighfarhost.com/api/documentation

---

## 🔄 E-Commerce Flow

A typical marketplace flow:

```text
Register / Login
       │
       ▼
Browse Categories
       │
       ▼
Browse Products
       │
       ▼
Add Product to Cart
       │
       ▼
Review Cart
       │
       ▼
Create Order
       │
       ▼
Create Transaction
       │
       ▼
Transaction Processing
```

---

## 🗃️ Database Concept

The main business entities include:

```text
Users
 │
 ├── Cart
 │     └── Cart Items
 │
 └── Orders
       └── Order Items
             │
             ▼
        Transactions

Categories
 │
 └── Products
```

Relationships are implemented using Laravel Eloquent ORM.

---

## 🧪 Testing

The project includes a testing structure using Laravel's testing framework.

Run tests with:

```bash
php artisan test
```

For a specific test:

```bash
php artisan test --filter=TestName
```

---

## 🐳 Docker

The repository includes Docker configuration for containerized development.

Start the application:

```bash
docker compose up -d
```

Check running containers:

```bash
docker compose ps
```

Stop containers:

```bash
docker compose down
```

---

## ⚙️ Installation

### 1. Clone Repository

```bash
git clone https://github.com/ighfar-collab/marketplace-api.git
```

```bash
cd marketplace-api
```

### 2. Install PHP Dependencies

```bash
composer install
```

### 3. Environment Configuration

Copy the environment file:

```bash
cp .env.example .env
```

Generate application key:

```bash
php artisan key:generate
```

### 4. Configure Database

Update `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=marketplace
DB_USERNAME=root
DB_PASSWORD=
```

### 5. Run Migration

```bash
php artisan migrate
```

If seeders are available:

```bash
php artisan migrate --seed
```

### 6. Start Laravel

```bash
php artisan serve
```

The API will be available at:

```text
http://127.0.0.1:8000
```

---

## 📖 API Documentation

Interactive API documentation is available through Swagger/OpenAPI.

**Live Swagger:**

https://marketplace-api.ighfarhost.com/api/documentation

Swagger allows developers to:

* Explore available endpoints
* View request parameters
* View response schemas
* Test API requests
* Understand authentication requirements

---

## 🔒 Security

Security considerations implemented in the API include:

* Authentication for protected endpoints
* Authorization
* Request validation
* Password hashing
* Environment-based configuration
* Protected API resources

Sensitive credentials should be stored in environment variables and must not be committed to Git.

---

## 💡 Engineering Practices

This project demonstrates practical backend development concepts:

* RESTful API design
* MVC architecture
* Authentication & authorization
* Database relationship design
* Eloquent ORM
* Request validation
* API resource handling
* Error handling
* API documentation
* Automated testing
* Docker-based development
* Git/GitHub workflow

---

## 📂 Project Structure

```text
marketplace-api/
│
├── app/
│   ├── Http/
│   ├── Models/
│   └── Providers/
│
├── bootstrap/
├── config/
├── database/
│   ├── factories/
│   ├── migrations/
│   └── seeders/
│
├── public/
├── resources/
├── routes/
│   └── api.php
│
├── storage/
├── tests/
│
├── compose.yaml
├── composer.json
├── phpunit.xml
└── README.md
```

---

## 🎯 Portfolio Purpose

This project was developed as a backend engineering portfolio project to demonstrate the ability to build and deploy a practical Laravel REST API.

It demonstrates experience with:

```text
Laravel
PHP
REST API
Authentication
Authorization
Database Design
Eloquent ORM
E-Commerce Business Logic
Swagger / OpenAPI
Docker
Testing
API Deployment
```

---

## 🌐 Project Links

| Resource              | Link                                                     |
| --------------------- | -------------------------------------------------------- |
| GitHub Repository     | https://github.com/ighfar-collab/marketplace-api         |
| Live API              | https://marketplace-api.ighfarhost.com                   |
| Swagger Documentation | https://marketplace-api.ighfarhost.com/api/documentation |

---

## 👨‍💻 Author

**IGHFAR ILAINA, S.KOM**

Backend Developer
Laravel • Node.js • Golang • REST API

GitHub:
https://github.com/ighfar-collab

Portfolio:
https://ighfarhost.com

LinkedIn:
https://www.linkedin.com/in/ighfar-ilaina-81364b408/

---

## ⭐ If You Find This Project Useful

Feel free to explore the repository, test the API through Swagger, and provide feedback.

**Built with Laravel for backend engineering portfolio purposes.**
