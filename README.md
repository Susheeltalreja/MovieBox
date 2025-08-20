# MovieBox 🎬
**An Online Movie Ticket Booking System**

MovieBox is a web-based **movie ticket booking platform** developed using the **Laravel Framework** with **MySQL (fully normalized database)**. It enables users to browse movies, watch trailers, read reviews, and book tickets with ease. Cinema administrators can efficiently manage movies, shows, customers, and reviews via an **Admin Dashboard**.

---

## ✨ Features

### 👤 User Features
- User Registration & Login (Authentication)
- Browse Movies & Details
- Real-time Show & Seat Availability
- Book Tickets (with multi-class pricing & discounts)
- Submit & Read Reviews

### 🛠️ Admin Features
- Add / Edit / Delete Movies
- Manage Shows (timings, pricing, seat allocation)
- View and Manage Customer Records
- Approve / Moderate Reviews
- Dashboard for monitoring bookings and data

---

## 🏗️ System Design
- **Architecture:** MVC (Laravel 12)
- **Database:** MySQL (Fully Normalized, with Eloquent ORM)
- **Frontend:** Blade Templates + Bootstrap 5 (Responsive UI)
- **Backend:** Laravel Framework
- **Security:** Built-in Laravel Authentication & Validation

---

## 📊 Database Overview
- `users` → stores user accounts (role-based: user/admin)
- `movies` → movie details (title, description, genre, duration, release date)
- `shows` → linked to movies, with date, time, and seat categories
- `bookings` → stores user bookings with seat type, quantity, and total price
- `reviews` → user-submitted reviews for movies

> ✅ The database schema is fully normalized to eliminate redundancy, ensure data integrity, and optimize performance.

---

## 🔄 System Flow

**User Flow:**  
Browse movies → View details → Select show → Choose seats → Book tickets → Get confirmation

**Admin Flow:**  
Login → Manage movies/shows → View customers/reviews → Monitor bookings

---

## 🚀 Future Enhancements
- Payment Gateway Integration (Stripe, JazzCash, etc.)
- Interactive Seat Map (visual selection)
- Email Ticket Confirmation with QR Code
- Multi-City & Theatre Support (Google Maps Integration)
- Mobile App / Progressive Web App (PWA)
- Loyalty & Rewards System
- Push Notifications (new releases, offers, updates)
- Analytics & Reports for Admin

---

## 🧱 Tech Stack
- **Backend:** Laravel (MVC)
- **Frontend:** Blade templates, Bootstrap 5, Vanilla JS
- **Database:** MySQL + Eloquent ORM (**fully normalized schema**)
- **Tooling:** Composer, NPM/Vite

---

## 🧪 Requirements
- PHP ≥ 8.2 with required PHP extensions (OpenSSL, PDO, Mbstring, Tokenizer, XML, Ctype, JSON, BCMath, Fileinfo)
- Composer ≥ 2.x
- MySQL ≥ 8.x (or MariaDB equivalent)
- Node.js ≥ 18.x and NPM ≥ 9.x
- Git

---

## 🚀 Getting Started (Local Setup)

### 1) Clone & install
```bash
git clone (https://github.com/Susheeltalreja/MovieBox.git) movie-box
cd movie-box
composer install
npm install
```

### 2) Environment & key
```bash
cp .env.example .env
php artisan key:generate
```

Update **.env** with your DB credentials:
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=movie_box
DB_USERNAME=root
DB_PASSWORD=secret
```

### 3) Database
```bash
php artisan migrate
# Optional, if seeders exist
php artisan db:seed
```

### 4) Storage (for images/uploads)
```bash
php artisan storage:link
```

### 5) Run the app
In one terminal:
```bash
php artisan serve
```
In another terminal (for assets):
```bash
npm run dev    # or: npm run build
```

Visit: http://127.0.0.1:8000

---

## 🧩 Environment Variables (common)
- `APP_NAME`, `APP_ENV`, `APP_KEY`, `APP_DEBUG`, `APP_URL`
- `DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`
- (Optional) `MAIL_*` if enabling email notifications
- (Optional) `FILESYSTEM_DISK` for storage

---
