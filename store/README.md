# Seven&co Creative Hub — Selling Platform

> A complete Lynk.id-style storefront with TriPay payment gateway, SQLite database, and a full admin dashboard.

## 📁 File Structure

```
sevenco-store/
├── index.php                 ← Storefront (public, like Lynk.id)
├── checkout.php              ← Checkout & payment selection
├── success.php               ← Payment status & confirmation page
├── config.php                ← Shared config (credentials, DB, helpers)
├── dashboard/
│   ├── index.php             ← Admin dashboard (stats, products, orders)
│   ├── login.php             ← Admin login
│   └── logout.php            ← Session destroy + redirect
├── api/
│   ├── create_payment.php    ← Create TriPay transaction → return payment URL
│   ├── tripay_callback.php   ← TriPay webhook (signature verified)
│   ├── check_payment.php     ← Poll payment status (called every 5s on success.php)
│   ├── products.php          ← CRUD products API (GET=public, POST=admin)
│   └── orders.php            ← Orders API + CSV export (admin only)
├── assets/
│   ├── style.css             ← Storefront styles (light/dark mode)
│   └── dashboard.css         ← Dashboard styles
└── db/
    └── init.sql              ← SQLite schema + 4 seed products
```

## 🚀 Deployment (Apache/Nginx on sevenco.pro)

### Requirements
- PHP 8.0+ with `pdo_sqlite`, `curl`, `json` extensions
- SQLite3
- Write permission on `db/` directory

### Apache (`.htaccess`)

Create `sevenco-store/.htaccess`:
```apache
Options -Indexes
RewriteEngine On
RewriteCond %{REQUEST_FILENAME} !-f
RewriteCond %{REQUEST_FILENAME} !-d
RewriteRule ^ index.php [L]
```

### Nginx

```nginx
server {
    listen 80;
    server_name sevenco.pro;
    root /var/www/sevenco-store;
    index index.php;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
        include fastcgi_params;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
    }

    location ~* \.(db|sql)$ { deny all; }
}
```

### Folder Permissions
```bash
chmod 755 db/
chmod 644 db/init.sql
# After first run, db/store.db is auto-created with 644
```

## 🔑 Admin Credentials

| Field    | Value        |
|----------|-------------|
| URL      | `/dashboard/login.php` |
| Username | `admin`      |
| Password | `sevenco2024` |

> Change these in `config.php` → `ADMIN_USER` and `ADMIN_PASS`.

## 💳 TriPay Configuration

All credentials are set in `config.php`:

```php
TRIPAY_MERCHANT_CODE = 'T52852'
TRIPAY_API_KEY       = 'KayeiBV5Z88P7xiJ5WsBCskmyRHY1qe3xqwl5uTn'
TRIPAY_PRIVATE_KEY   = 'Mnc1C-NLGML-inn2G-NDCHJ-XN08A'
TRIPAY_API_URL       = 'https://tripay.co.id/api'
SITE_URL             = 'https://sevenco.pro'
```

### TriPay Callback URL
Register this in your TriPay merchant dashboard:
```
https://sevenco.pro/api/tripay_callback.php
```

### Payment Methods Supported
| Code       | Name                  |
|------------|-----------------------|
| QRISC      | QRIS                  |
| BRIVA      | BRI Virtual Account   |
| MANDIRIVA  | Mandiri Virtual Account |
| BCAVA      | BCA Virtual Account   |
| BNIVA      | BNI Virtual Account   |

## 🗃️ Database

SQLite file is auto-created at `db/store.db` on first PHP request.  
Schema lives in `db/init.sql` and is applied automatically.

### Tables
- **products** — `id, name, description, price, category, stock, image_url, status, created_at`
- **orders**   — `id, merchant_ref, tripay_ref, product_id, product_name, product_price, customer_name, customer_email, customer_phone, notes, payment_method, amount, status, paid_at, created_at`

## 🎨 Design System

| Token          | Value                    |
|----------------|--------------------------|
| Font (heading) | Plus Jakarta Sans        |
| Font (body)    | Inter                    |
| Background     | `#F5F5F7`                |
| Surface        | `#FFFFFF`                |
| Accent         | `#6366F1` (Indigo)       |
| Accent 2       | `#EC4899` (Pink)         |
| Border         | `#E5E7EB`                |
| Muted          | `#6B7280`                |
| Success        | `#10B981`                |
| Card radius    | `16px`                   |
| Button radius  | `12px`                   |

## ✨ Features

### Storefront (`index.php`)
- Profile hero with avatar, tagline, social pills
- Product grid with category filter tabs (All / Digital / Service / Physical)
- Product detail modal (no page reload)
- Dark mode toggle (persisted in `localStorage`)
- Floating WhatsApp button with pulse animation
- Toast notifications
- Mobile-first responsive layout

### Checkout (`checkout.php`)
- 2-column layout (order summary + customer form)
- Quantity selector
- Real-time price & fee calculation
- Payment method card selection (QRIS, VA, etc.)
- Loading state on submit

### Success Page (`success.php`)
- Animated confetti on PAID status
- Auto-polls `/api/check_payment.php` every 5 seconds if PENDING
- One-click copy order reference
- WhatsApp contact button with pre-filled message

### Admin Dashboard (`dashboard/index.php`)
- **Overview**: Revenue stats, order counts, 7-day revenue chart
- **Products**: Add/Edit/Delete via modal, stock management, status toggle
- **Orders**: Full table with status filter, order detail modal, "Mark as Paid" button, CSV export
- Collapsible sidebar on mobile

## 🔄 User Flow

```
Visitor → index.php (storefront)
  → clicks product → detail modal
  → "Beli Sekarang" → checkout.php?product=ID
  → fills form + selects payment → clicks "Bayar"
  → POST /api/create_payment.php
  → redirected to TriPay payment page
  → pays → TriPay POSTs to /api/tripay_callback.php
  → success.php?ref=SCXXXXXXXX (confetti 🎉)
```

## 🔧 Local Development

```bash
# If PHP is installed:
cd sevenco-store
php -S localhost:8080

# Then visit:
# http://localhost:8080          → Storefront
# http://localhost:8080/dashboard/login.php  → Admin
```

> **Note**: TriPay integration falls back gracefully in local mode — orders are still created in the DB and you're redirected to `success.php` with a DEMO reference.
