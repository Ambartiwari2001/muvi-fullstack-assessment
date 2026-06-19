# Muvi Full Stack Technical Assessment

A full-stack **OTT (Over-The-Top) content management system** with a Laravel REST API backend and a Vue.js admin dashboard frontend. Manage movies, series, and other streaming content with categories, status tracking, search, and analytics — all protected by **Laravel Sanctum** token authentication.

---

## Table of Contents

- [Features](#features)
- [Tech Stack](#tech-stack)
- [Project Structure](#project-structure)
- [Prerequisites](#prerequisites)
- [Installation & Setup](#installation--setup)
- [Authentication (Laravel Sanctum)](#authentication-laravel-sanctum)
- [API Endpoints](#api-endpoints)
- [Database Schema](#database-schema)
- [Default Login Credentials](#default-login-credentials)
- [Running the Application](#running-the-application)
- [Upload to GitHub](#upload-to-github)
- [License](#license)

---

## Features

### Admin Dashboard
- Overview stats: total, active, and inactive content counts
- Category-wise content breakdown with visual cards
- Progress indicator for active content ratio

### Content Management (CRUD)
- List all contents with pagination (10 per page)
- Search contents by title
- Create, edit, and delete content
- Fields: title, description, category, release year, duration, status, thumbnail URL
- Thumbnail live preview on create/edit forms
- Soft delete support on content records

### Authentication
- Admin login / logout via API tokens (Sanctum)
- Protected routes on both backend (`auth:sanctum`) and frontend (route guards)
- Automatic redirect to login on expired or invalid token (401)

### Validation
- All form validation is handled on the **backend** (Laravel)
- Frontend does not enforce HTML5 `required` rules — errors come from the API

---

## Tech Stack

| Layer | Technology | Version |
|-------|-----------|---------|
| **Backend Framework** | Laravel | 12.x |
| **Authentication** | Laravel Sanctum | 4.x |
| **Backend Language** | PHP | ^8.2 |
| **Database** | SQLite (default) / MySQL | — |
| **Frontend Framework** | Vue.js | 3.5.x |
| **Build Tool** | Vite | 8.x |
| **Routing** | Vue Router | 5.x |
| **HTTP Client** | Axios | 1.x |
| **Styling** | Custom CSS (Design tokens + scoped styles) | — |
| **Font** | Plus Jakarta Sans (Google Fonts) | — |

---

## Project Structure

```
muvi-ott/
├── README.md                 # Project documentation (this file)
├── .gitignore                # Root gitignore for both apps
│
├── muvi-backend/             # Laravel REST API
│   ├── app/
│   │   ├── Http/Controllers/Api/
│   │   │   ├── AuthController.php       # Login & logout
│   │   │   ├── ContentController.php    # Content CRUD + search
│   │   │   ├── CategoryController.php   # List categories
│   │   │   └── DashboardController.php  # Dashboard stats
│   │   └── Models/
│   │       ├── User.php                 # Admin user (HasApiTokens)
│   │       ├── Content.php              # OTT content model
│   │       └── Category.php             # Content categories
│   ├── config/
│   │   └── sanctum.php                  # Sanctum configuration
│   ├── database/
│   │   ├── migrations/                  # Users, categories, contents, tokens
│   │   └── seeders/                     # Admin user, categories, sample content
│   ├── routes/
│   │   └── api.php                      # All API routes
│   └── .env.example                     # Environment template
│
└── muvi-frontend/            # Vue.js Admin SPA
    ├── public/
    │   └── favicon.svg                  # Muvi play-icon favicon
    ├── src/
    │   ├── api/
    │   │   └── axios.js                 # Axios instance + Bearer token interceptor
    │   ├── components/
    │   │   └── AdminShell.vue           # Sidebar layout wrapper
    │   ├── composables/
    │   │   └── useAuth.js               # Login, logout, token management
    │   ├── router/
    │   │   └── index.js                 # Routes + auth guards + page titles
    │   ├── styles/
    │   │   └── admin.css                # Shared design system (CSS variables)
    │   └── views/
    │       ├── LoginView.vue
    │       ├── DashboardView.vue
    │       └── contents/
    │           ├── ContentList.vue
    │           ├── ContentCreate.vue
    │           └── ContentEdit.vue
    └── package.json
```

---

## Prerequisites

Make sure the following are installed on your machine:

| Tool | Minimum Version |
|------|----------------|
| PHP | 8.2+ |
| Composer | 2.x |
| Node.js | 22.18+ or 24.12+ |
| npm | 10+ |

**Recommended local environment:** [Laragon](https://laragon.org/) (Windows) or Laravel Valet / Sail (Mac/Linux)

**PHP extensions required:** `openssl`, `pdo`, `mbstring`, `tokenizer`, `xml`, `ctype`, `json`, `bcmath`

---

## Installation & Setup

### 1. Clone the repository

```bash
git clone https://github.com/YOUR_USERNAME/muvi-ott.git
cd muvi-ott
```

### 2. Backend setup (`muvi-backend`)

```bash
cd muvi-backend

# Install PHP dependencies
composer install

# Copy environment file
copy .env.example .env        # Windows
# cp .env.example .env        # Mac / Linux

# Generate application key
php artisan key:generate

# Create SQLite database file (if using SQLite)
type nul > database\database.sqlite    # Windows
# touch database/database.sqlite       # Mac / Linux

# Run migrations and seed sample data
php artisan migrate --seed

# Start Laravel development server
php artisan serve
```

Backend will run at: **http://localhost:8000**

#### Using MySQL instead of SQLite

Open `muvi-backend/.env` and update:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=muvi_ott
DB_USERNAME=root
DB_PASSWORD=your_password
```

Create the database first, then run:

```bash
php artisan migrate --seed
```

### 3. Frontend setup (`muvi-frontend`)

Open a **new terminal**:

```bash
cd muvi-frontend

# Install Node dependencies
npm install

# Start Vite dev server
npm run dev
```

Frontend will run at: **http://localhost:5173**

#### Connect frontend to backend API

The API base URL is configured in `muvi-frontend/src/api/axios.js`:

```js
baseURL: 'http://localhost:8000/api'
```

If your backend runs on a different host or port, update this value accordingly.

---

## Authentication (Laravel Sanctum)

This project uses **Laravel Sanctum** for API token-based authentication between the Vue SPA and Laravel API.

### How it works

```
┌─────────────┐         POST /api/login          ┌─────────────┐
│   Vue SPA   │  ──────────────────────────────► │   Laravel   │
│  (Frontend) │  ◄── { token, user } ─────────── │   (Backend) │
└─────────────┘                                  └─────────────┘
       │
       │  Stores token in localStorage
       │
       ▼
┌─────────────┐   Authorization: Bearer {token}  ┌─────────────┐
│   Axios     │  ──────────────────────────────► │ auth:sanctum│
│ Interceptor │  ◄── Protected API response ──── │  Middleware │
└─────────────┘                                  └─────────────┘
```

### Backend setup (already configured)

1. **Package installed:** `laravel/sanctum` in `composer.json`

2. **User model** uses `HasApiTokens` trait:

```php
// app/Models/User.php
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasApiTokens;
}
```

3. **Migration:** `personal_access_tokens` table stores issued tokens

4. **Protected routes** use `auth:sanctum` middleware in `routes/api.php`:

```php
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/dashboard', [DashboardController::class, 'index']);
    // ... other protected routes
});
```

5. **Login flow** (`AuthController`):
   - Validates email & password
   - Uses `Auth::attempt()` to verify credentials
   - Creates a Sanctum token via `$user->createToken('auth_token')`
   - Returns `{ token, user }` as JSON

6. **Logout flow:**
   - Deletes the current access token: `$request->user()->currentAccessToken()->delete()`

### Frontend setup (already configured)

1. **Login** — `useAuth.js` stores token and user in `localStorage`, then redirects to `/dashboard`

2. **Axios interceptor** — attaches `Authorization: Bearer {token}` header on every request

3. **401 handler** — clears token and redirects to `/login` if token is invalid or expired

4. **Route guard** — `router/index.js` checks `localStorage.token` before accessing protected pages

### Sanctum config

Sanctum settings are in `muvi-backend/config/sanctum.php`. For local SPA development, the default stateful domains include `localhost` and `127.0.0.1`. No extra Sanctum setup is needed for Bearer token auth.

---

## API Endpoints

Base URL: `http://localhost:8000/api`

### Public

| Method | Endpoint | Description |
|--------|----------|-------------|
| `POST` | `/login` | Admin login — returns token & user |

**Login request body:**
```json
{
  "email": "admin@muvi.com",
  "password": "123456"
}
```

**Login response:**
```json
{
  "token": "1|xxxxxxxxxxxx",
  "user": {
    "id": 1,
    "name": "Admin",
    "email": "admin@muvi.com"
  }
}
```

### Protected (requires `Authorization: Bearer {token}` header)

| Method | Endpoint | Description |
|--------|----------|-------------|
| `POST` | `/logout` | Revoke current token |
| `GET` | `/dashboard` | Dashboard statistics |
| `GET` | `/categories` | List all categories |
| `GET` | `/contents` | List contents (paginated, supports `?q=` search) |
| `POST` | `/contents` | Create new content |
| `GET` | `/contents/{id}` | Get single content |
| `PUT` | `/contents/{id}` | Update content |
| `DELETE` | `/contents/{id}` | Delete content (soft delete) |
| `GET` | `/contents/search` | Search contents by title (`?q=`) |

### Validation rules (Content)

| Field | Rules |
|-------|-------|
| `title` | required, string, min:3, max:255 |
| `description` | required, string, min:10 |
| `category_id` | required, must exist in categories |
| `release_year` | required, numeric, 1900–2099 |
| `duration` | required, numeric, min:1 (minutes) |
| `status` | required, `active` or `inactive` |
| `thumbnail_url` | required, valid URL |

---

## Database Schema

### `users`
| Column | Type | Description |
|--------|------|-------------|
| id | bigint | Primary key |
| name | string | Admin name |
| email | string | Login email (unique) |
| password | string | Hashed password |

### `categories`
| Column | Type | Description |
|--------|------|-------------|
| id | bigint | Primary key |
| name | string | Category name (Movies, Series, etc.) |

### `contents`
| Column | Type | Description |
|--------|------|-------------|
| id | bigint | Primary key |
| title | string | Content title |
| description | text | Content description |
| category_id | bigint | FK → categories |
| release_year | year | Release year |
| duration | integer | Duration in minutes |
| status | enum | `active` / `inactive` |
| thumbnail_url | string | Thumbnail image URL |
| deleted_at | timestamp | Soft delete timestamp |

### `personal_access_tokens` (Sanctum)
Stores API bearer tokens linked to users.

---

## Default Login Credentials

After running `php artisan migrate --seed`:

| Field | Value |
|-------|-------|
| **Email** | `admin@muvi.com` |
| **Password** | `123456` |

> Change these credentials in production. Update `database/seeders/UserSeeder.php` or create a new admin via Tinker.

### Sample seed data

- **5 categories:** Movies, Series, Documentaries, Kids, Sports
- **20 sample contents** with thumbnails (via picsum.photos)

---

## Running the Application

You need **two terminals** running simultaneously:

**Terminal 1 — Backend:**
```bash
cd muvi-backend
php artisan serve
```

**Terminal 2 — Frontend:**
```bash
cd muvi-frontend
npm run dev
```

Open **http://localhost:5173** in your browser and log in with the default credentials.

### Production build (frontend)

```bash
cd muvi-frontend
npm run build
```

Built files are output to `muvi-frontend/dist/`.

---

## Upload to GitHub

### First-time upload

```bash
# From the muvi-ott root folder
cd muvi-ott

git init
git add .
git commit -m "Initial commit: Muvi OTT admin panel"

# Create a new repo on GitHub, then:
git branch -M main
git remote add origin https://github.com/YOUR_USERNAME/muvi-ott.git
git push -u origin main
```

### What gets ignored (`.gitignore`)

| Ignored | Reason |
|---------|--------|
| `muvi-backend/vendor/` | Composer dependencies (run `composer install`) |
| `muvi-backend/.env` | Secrets & local config |
| `muvi-backend/database/*.sqlite` | Local database file |
| `muvi-frontend/node_modules/` | npm dependencies (run `npm install`) |
| `muvi-frontend/dist/` | Build output (run `npm run build`) |
| IDE & OS files | `.idea/`, `.vscode/`, `.DS_Store`, etc. |

> Never commit `.env` files or real passwords to GitHub.

---

## License

This project is open-source and available under the [MIT License](https://opensource.org/licenses/MIT).
