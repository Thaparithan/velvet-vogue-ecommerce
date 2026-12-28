# Velvet Vogue — Fashion E-Commerce Platform

A full-stack luxury fashion e-commerce web application built with **PHP (PDO)**, **MySQL**, **HTML5**, **CSS3**, and **JavaScript**, featuring a complete customer shopping experience, order tracking, wishlist, and a full administrative management dashboard.

> **Author:** Thangavel Thaparithan · **ZYNOR CREATION**
> *Note: This repository showcases the flagship edition of the Velvet Vogue platform. Several alternate UI themes and storefront designs were also developed for different layout preferences.*

---

## Features

### Customer Storefront
- Responsive luxury fashion homepage, category browsing, and product detail pages (`index.php`, `shop.php`, `product.php`)
- Persistent shopping cart and checkout workflow (`cart.php`, `cart_action.php`, `checkout.php`)
- User authentication & password recovery (`register.php`, `login.php`, `forgot-password.php`, `logout.php`)
- Personal user dashboard, wishlist management, and live order tracking (`user/dashboard.php`, `user/wishlist.php`, `user/order-tracking.php`)
- Contact & brand story pages (`contact.php`, `about.php`)

### Admin Portal (`admin/`)
- Admin authentication and KPI dashboard (`admin/index.php`, `admin/dashboard.php`)
- Full CRUD management for **Products**, **Categories**, **Orders**, **Users**, and **Customer Inquiries**

### Automated Testing & Audit Suite
- Automated Python end-to-end test scripts for user flows, admin workflows, and edge cases (`run_user_tests.py`, `run_admin_tests.py`, `run_advanced_tests.py`)
- Built-in performance, accessibility, and security audit report viewers (`test_reports/`)

---

## Tech Stack
- **Backend:** PHP 8+ (PDO with prepared statements)
- **Database:** MySQL / MariaDB (`database/velvet_vogue.sql`)
- **Frontend:** HTML5, CSS3, Bootstrap 5, Vanilla JavaScript
- **Testing:** Python automated test scripts

---

## Quick Setup (XAMPP / WAMP / LAMP)

1. Copy this repository into your web server root (e.g., `htdocs/velvet-vogue-ecommerce`).
2. Import [`database/velvet_vogue.sql`](database/velvet_vogue.sql) into MySQL (creates the `velvet_vogue` database and tables).
3. Configure database credentials via environment variables (see `.env.example`) or edit `includes/db_connection.php`:
   ```env
   DB_HOST=localhost
   DB_NAME=velvet_vogue
   DB_USER=root
   DB_PASS=
   ```
4. Start Apache & MySQL and open `http://localhost/velvet-vogue-ecommerce/` in your browser.
