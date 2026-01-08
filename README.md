# 🛍️ Vendora - Multi-Vendor E-Commerce Platform

A powerful, modern, and scalable multi-vendor e-commerce platform built with Laravel 11, Livewire, and Tailwind CSS.

## ✨ Features

### 🏪 Vendor Management
- Vendor registration and approval system
- Vendor dashboard with analytics
- Product management with categories
- Order tracking and fulfillment
- Vendor-specific inventory management

### 👥 Admin Panel
- Complete admin dashboard with analytics
- Vendor approval/rejection workflow
- Product moderation system
- Order management across all vendors
- Category and inventory management
- User management and role-based access

### 🛒 Customer Experience
- Intuitive product browsing and search
- Shopping cart with real-time updates using Livewire
- Wishlist functionality
- Product reviews and ratings
- Secure checkout process
- Order history and tracking

### 🔐 Security Features
- Role-Based Access Control (RBAC)
- Multi-guard authentication (Admin, Vendor, Customer)
- Session isolation between user roles
- Cache prevention on sensitive pages
- Secure password hashing with bcrypt
- CSRF protection on all forms

### 📱 Technology Stack
- **Backend:** Laravel 11 (latest PHP framework)
- **Frontend:** Livewire 3.7 (real-time component updates)
- **Styling:** Tailwind CSS (utility-first CSS framework)
- **Database:** MySQL/PostgreSQL
- **Build Tool:** Vite (next-gen frontend tooling)

## 📊 Database Structure

### Entity-Relationship Diagram

```
┌─────────────────────────────────────────────────────────────────┐
│                         USERS TABLE                              │
│  ┌─────────────────────────────────────────────────────────┐   │
│  │ id (PK) | name | email | password | email_verified_at │   │
│  │ created_at | updated_at                                │   │
│  └─────────────────────────────────────────────────────────┘   │
└──────┬──────────────────────────────────────────────────────────┘
       │
       ├──────────────────────┬─────────────────────┬───────────────┐
       │                      │                     │               │
       ▼                      ▼                     ▼               ▼
┌─────────────────┐  ┌──────────────────┐  ┌──────────────────┐  ┌──────────────┐
│  ADMINS TABLE   │  │ VENDORS TABLE    │  │ PRODUCTS TABLE   │  │ ORDERS TABLE │
│ ┌─────────────┐ │  │ ┌──────────────┐ │  │ ┌──────────────┐ │  │ ┌──────────┐ │
│ │ id (PK)     │ │  │ │ id (PK)      │ │  │ │ id (PK)      │ │  │ │ id (PK)  │ │
│ │ name        │ │  │ │ user_id (FK) │ │  │ │ vendor_id(FK)│ │  │ │ user_id  │ │
│ │ email       │ │  │ │ business_name│ │  │ │ category_id  │ │  │ │ status   │ │
│ │ password    │ │  │ │ description  │ │  │ │ name         │ │  │ │ total    │ │
│ │ created_at  │ │  │ │ status       │ │  │ │ description  │ │  │ │ created  │ │
│ │ updated_at  │ │  │ │ location     │ │  │ │ price        │ │  │ │ _at      │ │
│ └─────────────┘ │  │ │ created_at   │ │  │ │ stock        │ │  │ └──────────┘ │
└─────────────────┘  │ │ updated_at   │ │  │ │ is_approved  │ │  └──────────────┘
                     │ └──────────────┘ │  │ │ created_at   │ │
                     └──────────────────┘  │ │ updated_at   │ │
                                           │ └──────────────┘ │
                                           └──────────────────┘
                                                  │
                                                  ▼
                                        ┌──────────────────────┐
                                        │ ORDER_ITEMS TABLE    │
                                        │ ┌──────────────────┐ │
                                        │ │ id (PK)          │ │
                                        │ │ order_id (FK)    │ │
                                        │ │ product_id (FK)  │ │
                                        │ │ quantity         │ │
                                        │ │ unit_price       │ │
                                        │ │ subtotal         │ │
                                        │ └──────────────────┘ │
                                        └──────────────────────┘

┌──────────────────────┐         ┌──────────────────────┐
│ CATEGORIES TABLE     │         │ PRODUCT_REVIEWS      │
│ ┌────────────────┐   │         │ ┌──────────────────┐ │
│ │ id (PK)        │   │         │ │ id (PK)          │ │
│ │ name           │   │         │ │ product_id (FK)  │ │
│ │ slug           │   │         │ │ user_id (FK)     │ │
│ │ description    │   │         │ │ rating           │ │
│ │ created_at     │   │         │ │ review_text      │ │
│ │ updated_at     │   │         │ │ created_at       │ │
│ └────────────────┘   │         │ └──────────────────┘ │
└──────────────────────┘         └──────────────────────┘

┌──────────────────────┐         ┌──────────────────────┐
│ WISHLISTS TABLE      │         │ CART_ITEMS TABLE     │
│ ┌────────────────┐   │         │ ┌──────────────────┐ │
│ │ id (PK)        │   │         │ │ id (PK)          │ │
│ │ user_id (FK)   │   │         │ │ user_id (FK)     │ │
│ │ product_id(FK) │   │         │ │ product_id (FK)  │ │
│ │ created_at     │   │         │ │ quantity         │ │
│ │ updated_at     │   │         │ │ created_at       │ │
│ └────────────────┘   │         │ └──────────────────┘ │
└──────────────────────┘         └──────────────────────┘
```

## 🏗️ Architecture Overview

```
┌─────────────────────────────────────────────────────────────┐
│                    CLIENT LAYER (Frontend)                   │
│  ┌──────────────┐  ┌──────────────┐  ┌──────────────┐      │
│  │ Admin Panel  │  │ Vendor Panel │  │   Shop UI    │      │
│  │  (Livewire)  │  │  (Livewire)  │  │  (Livewire)  │      │
│  └──────────────┘  └──────────────┘  └──────────────┘      │
└────────────────────────┬─────────────────────────────────────┘
                         │
                    HTTP Requests
                         │
┌────────────────────────▼─────────────────────────────────────┐
│                  ROUTING LAYER (Laravel)                      │
│  ┌──────────────┐  ┌──────────────┐  ┌──────────────┐      │
│  │ Admin Routes │  │ Vendor Routes│  │ Shop Routes  │      │
│  └──────────────┘  └──────────────┘  └──────────────┘      │
└────────────────────────┬─────────────────────────────────────┘
                         │
┌────────────────────────▼─────────────────────────────────────┐
│               MIDDLEWARE LAYER (Security)                     │
│  ┌──────────────────────────────────────────────────────┐   │
│  │ EnsureUserRole | RedirectIfAuthenticated | CSRF      │   │
│  │ DisableBrowserCache | Authentication Guards         │   │
│  └──────────────────────────────────────────────────────┘   │
└────────────────────────┬─────────────────────────────────────┘
                         │
┌────────────────────────▼─────────────────────────────────────┐
│              CONTROLLER LAYER (Business Logic)                │
│  ┌──────────────┐  ┌──────────────┐  ┌──────────────┐      │
│  │AdminController│  │VendorController│ │ShopController│     │
│  └──────────────┘  └──────────────┘  └──────────────┘      │
└────────────────────────┬─────────────────────────────────────┘
                         │
┌────────────────────────▼─────────────────────────────────────┐
│              MODEL LAYER (Data Access)                        │
│  ┌──────────────┐  ┌──────────────┐  ┌──────────────┐      │
│  │ Admin Model  │  │ Vendor Model │  │ Product Model│      │
│  │ User Model   │  │ Order Model  │  │ Review Model │      │
│  └──────────────┘  └──────────────┘  └──────────────┘      │
└────────────────────────┬─────────────────────────────────────┘
                         │
┌────────────────────────▼─────────────────────────────────────┐
│              DATABASE LAYER (Persistence)                     │
│              ┌─────────────────────────┐                      │
│              │   MySQL/PostgreSQL DB  │                      │
│              └─────────────────────────┘                      │
└─────────────────────────────────────────────────────────────┘
```

## 🚀 Quick Start

### Prerequisites
- PHP >= 8.2
- Composer
- Node.js & npm
- MySQL or PostgreSQL

### Installation

1. **Clone the repository**
```bash
git clone https://github.com/yourusername/vendora.git
cd vendora
```

2. **Install dependencies**
```bash
composer install
npm install
```

3. **Environment setup**
```bash
cp .env.example .env
php artisan key:generate
```

4. **Configure database**
```bash
# Edit .env with your database credentials
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=vendora
DB_USERNAME=root
DB_PASSWORD=
```

5. **Run migrations**
```bash
php artisan migrate
php artisan db:seed
```

6. **Build frontend assets**
```bash
npm run build
# or for development with hot reload
npm run dev
```

7. **Start the application**
```bash
php artisan serve
```

The application will be available at `http://localhost:8000` (local development only).

For production deployment, configure your web server (Apache/Nginx) and point it to the `public/` directory.

## 📝 Default Credentials

### Admin Account
- **Email:** admin@vendora.com
- **Password:** password

### Vendor Account
- **Email:** vendor@vendora.com
- **Password:** password

### Customer Account
- **Email:** customer@vendora.com
- **Password:** password

## 🔐 Authentication & Authorization

Vendora uses a multi-guard authentication system with role-based access control:

### Guards
- **admin** - Administrative users with full platform control
- **vendor** - Sellers who manage products and orders
- **web** - Regular customers shopping on the platform

### Key Security Features
- ✅ Session isolation between different user roles
- ✅ Automatic logout when accessing unauthorized areas
- ✅ Cache prevention on sensitive pages
- ✅ RBAC middleware for strict access control
- ✅ CSRF protection on all forms
- ✅ Secure password hashing with bcrypt

## 📁 Project Structure

```
vendora/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Backend/          (Admin controllers)
│   │   │   ├── Vendor/           (Vendor controllers)
│   │   │   ├── Frontend/         (Customer controllers)
│   │   │   └── Auth/             (Authentication)
│   │   └── Middleware/           (Custom middleware)
│   ├── Livewire/                 (Livewire components)
│   ├── Models/                   (Database models)
│   └── Providers/
├── database/
│   ├── migrations/               (Database migrations)
│   ├── seeders/                  (Database seeders)
│   └── factories/                (Model factories)
├── resources/
│   ├── views/
│   │   ├── admin/                (Admin panel views)
│   │   ├── vendor/               (Vendor panel views)
│   │   ├── frontend/             (Customer views)
│   │   ├── auth/                 (Authentication views)
│   │   ├── components/           (Reusable components)
│   │   └── layouts/              (Layout templates)
│   ├── css/                      (Tailwind CSS)
│   └── js/                       (JavaScript files)
├── routes/
│   ├── web.php                   (Web routes)
│   ├── api.php                   (API routes)
│   └── console.php               (Console commands)
├── config/                       (Configuration files)
├── bootstrap/                    (Bootstrap files)
└── public/                       (Public assets)
```

## 🛠️ Usage

### For Admins
1. Login at `/admin/login`
2. Access dashboard with vendor/product/order management
3. Approve or reject vendor registrations
4. Moderate product listings
5. Track all orders across vendors

### For Vendors
1. Register business account
2. Login at `/vendor/login`
3. Manage product catalog
4. Track customer orders
5. View sales analytics

### For Customers
1. Register customer account or login at `/login`
2. Browse products by category
3. Add items to cart and wishlist
4. Checkout securely
5. Track order history

## 🧪 Testing

Run tests with:
```bash
php artisan test
```

## 📧 Contact & Support

For support or inquiries, feel free to reach out:

- **Email:** [abdelrahman.ragheb01@gmail.com](mailto:abdelrahman.ragheb01@gmail.com)
- **GitHub:** [github.com/AbdelrahmanRagheb](https://github.com/AbdelrahmanRagheb)
- **LinkedIn:** [linkedin.com/in/abdelrahman-fathy-ragheb](https://www.linkedin.com/in/abdelrahman-fathy-ragheb/)

## 🙏 Acknowledgments

- Built with [Laravel](https://laravel.com)
- UI powered by [Tailwind CSS](https://tailwindcss.com)
- Real-time components with [Livewire](https://livewire.laravel.com)
- Build tool [Vite](https://vitejs.dev)

---

**Made with ❤️ by Abdelrahman Ragheb**