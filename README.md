# PostHub — Laravel Post Management System

<div align="center">
  <img src="https://img.shields.io/badge/ITI-Information_Technology_Institute-blue?style=for-the-badge" alt="ITI Badge">
  <img src="https://img.shields.io/badge/Track-Open_Source-2ea44f?style=for-the-badge" alt="Open Source Track">
  <img src="https://img.shields.io/badge/Laravel-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" alt="Laravel Badge">
  <img src="https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP Badge">
</div>

> A full-featured blog and post management web application built with Laravel 11, featuring authentication, CRUD operations, soft-deletes, polymorphic comments & likes, a REST API, and a handcrafted editorial UI design. **Developed as part of the Information Technology Institute (ITI) Open Source Track.**

---

## 📸 Screenshots

### Dashboard — Overview

![Dashboard](docs/screenshots/dashboard.png)

---

### All Posts

![Posts Index](docs/screenshots/posts_index.png)

---

### New Post

![Create Post](docs/screenshots/posts_create.png)

---

### Reading a Post

![Post Detail](docs/screenshots/posts_show.png)

---

### Edit Post

![Edit Post](docs/screenshots/posts_edit.png)

---

### Trash — Soft Deleted Posts

![Trashed Posts](docs/screenshots/posts_trashed.png)

---

### Sign In

![Login](docs/screenshots/login.png)

---

### Create Account

![Register](docs/screenshots/register.png)

---

## 🔧 Tech Stack

| Layer | Technology |
|-------|-----------|
| Framework | Laravel 11 |
| Auth scaffolding | Laravel Breeze |
| Database | MySQL / SQLite |
| API Auth | Laravel Sanctum |
| Slug generation | cviebrock/eloquent-sluggable |
| Frontend build | Vite |
| CSS framework | Tailwind CSS v3 |
| Typography | Newsreader (serif) + DM Sans (UI) |

---

## ✅ Features

### 🔐 Authentication
- User registration and login via **Laravel Breeze**
- Password confirmation, forgot password, email verification
- Session-based auth for web + **token-based auth** (Sanctum) for API
- Protected routes via `auth` middleware
- "Keep me signed in" remember-me functionality

### 📝 Post Management (Full CRUD)
- **Create** posts with title, content, author selection, and optional cover image upload
- **Read** — paginated post listing (10 per page) with author avatars and slugs shown
- **Update** — edit any post with live preview of existing and new cover image
- **Delete** — soft delete (moves to Trash), not hard delete
- **Restore** — recover a trashed post back to active
- **Force Delete** — permanently removes a post from the database
- Auto-generated URL **slugs** from post titles using the Sluggable package

### 🗑️ Soft Deletes & Trash
- Posts use Laravel's `SoftDeletes` trait — deletion moves them to trash, not erased
- Dedicated `/posts/trashed` view shows all soft-deleted posts
- Strikethrough title styling + deletion date badge in the trash view
- One-click **Restore** and **Delete Forever** per post

### 💬 Comments
- Polymorphic comment system — any model can have comments
- Users can leave comments on any post
- Comments display author name, avatar initial, and relative timestamp
- Real-time comment count shown on the post detail page

### 👍 Likes (Polymorphic)
- Polymorphic like system — any model can be liked
- Users can like/unlike individual comments
- Like count displayed inline on each comment
- Toggle behavior — clicking again removes the like

### 🖼️ Image Uploads
- Cover images stored in `storage/app/public/posts/` via Laravel's Storage facade
- Images served through the public storage symlink
- **Live JS preview** before uploading — image shown instantly when file is selected
- Existing image displayed on edit page; replaced only if a new file is chosen
- Accepted formats: JPG, PNG, GIF, WebP

### 🔌 REST API (Laravel Sanctum)
Full JSON API at `/api/*`:

| Method | Endpoint | Description |
|--------|----------|-------------|
| `POST` | `/api/register` | Register a new user |
| `POST` | `/api/login` | Login, returns token |
| `POST` | `/api/logout` | Invalidate token |
| `GET` | `/api/posts` | List all posts |
| `POST` | `/api/posts` | Create a new post |
| `GET` | `/api/posts/{id}` | Get single post |
| `PUT` | `/api/posts/{id}` | Update a post |
| `DELETE` | `/api/posts/{id}` | Delete a post |

All protected routes require `Authorization: Bearer {token}` header.

### 🎨 UI Design System
- **Color palette:** Slate Gray `#708090` + Warm Cream `#FAF3E0` — consistent across every page
- **Fonts:** `Newsreader` (editorial serif for headings/logo) + `DM Sans` (clean UI font)
- Reusable CSS component classes: `.btn`, `.card`, `.form-input`, `.badge`, `.avatar`, `.comment-card`, etc.
- Dynamic greeting on the dashboard (*"Good morning / afternoon / evening, Name"*)
- Hover effects on table rows, link lists, and buttons
- Responsive mobile navigation with hamburger menu
- Flash message system (success / error) across all pages

---

## 🗂️ Project Structure

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── Api/                    ← REST API controllers (namespaced)
│   │   │   ├── AuthController.php  ← register, login, logout
│   │   │   └── PostController.php  ← full CRUD via apiResource
│   │   ├── PostController.php      ← Web CRUD + soft-delete, restore, force-delete
│   │   ├── CommentController.php   ← store comments on posts
│   │   ├── LikeController.php      ← toggle likes on comments
│   │   └── ProfileController.php   ← user profile update
│   ├── Requests/
│   │   └── StorePostRequest.php    ← form validation rules for posts
│   └── Resources/
│       ├── PostResource.php        ← JSON API response formatting
│       └── UserResource.php        ← User data for API responses

app/Models/
├── User.php        ← HasMany posts, comments, likes
├── Post.php        ← SoftDeletes, Sluggable, BelongsTo author
├── Comment.php     ← MorphMany likes, BelongsTo user & post
└── Like.php        ← Polymorphic — can belong to any model

database/migrations/
├── create_users_table.php
├── create_posts_table.php
├── add_author_id_to_posts_table.php
├── add_slug_to_posts_table.php
├── add_deleted_at_to_posts_table.php  ← SoftDeletes column
├── add_image_to_posts_table.php
├── create_comments_table.php
├── create_likes_table.php             ← Polymorphic: likeable_type + likeable_id
└── create_personal_access_tokens_table.php  ← Sanctum API tokens

resources/views/
├── layouts/
│   ├── app.blade.php           ← Main authenticated layout
│   ├── guest.blade.php         ← Auth pages layout (login/register)
│   └── navigation.blade.php    ← Sticky navbar with user dropdown
├── auth/
│   ├── login.blade.php
│   └── register.blade.php
├── posts/
│   ├── index.blade.php         ← Paginated list with slugs
│   ├── create.blade.php        ← Create form with image preview
│   ├── edit.blade.php          ← Edit form with existing image display
│   ├── show.blade.php          ← Full post reading view + comments
│   └── trashed.blade.php       ← Trash with restore/force-delete
└── dashboard.blade.php         ← Overview stats, recent posts, quick links
```

---

## 🧠 What I Learned

### Laravel Core
- **MVC pattern** — clean separation of Models, Views, and Controllers
- **Resource Controllers** — `php artisan make:controller --resource` and `Route::resource()`
- **Form Requests** — validation in a dedicated class with `authorize()` and `rules()`
- **Blade templating** — layouts with `@extends`, `@section`, slots, components (`x-slot`)
- **Eloquent ORM** — relationships (`hasMany`, `belongsTo`, `morphMany`), accessors, scopes
- **Route model binding** — automatic model injection from route parameters
- **Middleware** — protecting routes with `auth`, custom group middleware
- **Flash messages** — using `session('success')` to display one-time feedback
- **Pagination** — `->paginate(10)` and `$posts->links()` for automatic pagination UI

### Database & Migrations
- Writing and running **migrations** with `php artisan migrate`
- Using `$table->softDeletes()` to enable trash/restore behavior
- **Polymorphic relationships** — `morphTo` / `morphMany` for likes and comments that work on any model
- Adding columns to existing tables with incremental migration files
- **Factories & Seeders** — generating realistic fake data for testing

### Authentication
- Setting up **Laravel Breeze** for session-based web authentication
- **Laravel Sanctum** for stateless API token authentication
- Understanding the difference between web guards and API guards in `auth.php`
- Protecting routes with middleware and returning proper API responses

### API Development
- Building a **RESTful API** with standard HTTP verbs (GET, POST, PUT, DELETE)
- Using **API Resources** (`PostResource`, `UserResource`) to format JSON responses consistently
- Namespacing API controllers in `App\Http\Controllers\Api` for clean code separation
- Using `Route::apiResource()` to register all 5 RESTful routes in one line
- Returning proper HTTP status codes (200, 201, 404, 422, etc.)

### Laravel Best Practices
- Separating API and Web controllers into different namespaces
- Using `Route::apiResource()` instead of individual route declarations
- Storing uploaded images in `storage/app/public` and serving via `storage:link`
- Writing clean Blade templates without business logic
- Using `old('field')` to re-populate forms after validation failure

---

## 🚀 Setup & Installation

### Prerequisites
- PHP >= 8.2
- Composer
- Node.js >= 18
- MySQL or SQLite

### Steps

```bash
# 1. Clone the project
git clone <https://github.com/Mostafa-Khalifaa/iti-laravel-posthub.git>
cd lab2

# 2. Install PHP dependencies
composer install

# 3. Install Node dependencies
npm install

# 4. Copy environment file
cp .env.example .env

# 5. Generate app key
php artisan key:generate

# 6. Configure your database in .env
DB_CONNECTION=mysql
DB_DATABASE=posthub
DB_USERNAME=root
DB_PASSWORD=

# 7. Run migrations
php artisan migrate

# 8. Seed with sample data (optional)
php artisan db:seed

# 9. Create storage symlink (for image uploads)
php artisan storage:link

# 10. Build frontend assets
npm run build

# 11. Start the development server
php artisan serve
```

Open **http://127.0.0.1:8000** in your browser.

---

## 📡 API Usage

### Register
```http
POST /api/register
Content-Type: application/json

{
  "name": "Mostafa",
  "email": "mostafa@example.com",
  "password": "password",
  "password_confirmation": "password"
}
```

### Login
```http
POST /api/login
Content-Type: application/json

{
  "email": "mostafa@example.com",
  "password": "password"
}
```
Returns: `{ "token": "1|abc123..." }`

### Get All Posts
```http
GET /api/posts
Authorization: Bearer 1|abc123...
```

### Create a Post
```http
POST /api/posts
Authorization: Bearer 1|abc123...
Content-Type: application/json

{
  "title": "My first post",
  "content": "Hello world!",
  "author_id": 1
}
```

---

## 🗃️ Database Schema

```
users
  id, name, email, password, remember_token, timestamps

posts
  id, title, content, author_id (FK→users), slug, image, deleted_at, timestamps

comments
  id, body, user_id (FK→users), post_id (FK→posts), timestamps

likes
  id, user_id (FK→users), likeable_id, likeable_type (polymorphic), timestamps

personal_access_tokens
  id, tokenable_id, tokenable_type, name, token, abilities, timestamps
```

---

## 🔑 Key Concepts Demonstrated

| Concept | Where Used |
|---------|-----------|
| Resource Controllers | `PostController`, `CommentController` |
| Form Validation | `StorePostRequest` with rules & messages |
| Soft Deletes | `Post` model — `trashed()`, `restore()`, `forceDelete()` |
| Polymorphism | `Like` — can like any model (comments, posts, etc.) |
| API Resources | `PostResource`, `UserResource` — JSON formatting layer |
| Sanctum Tokens | API login returns token, used in `Authorization: Bearer` header |
| Sluggable | Auto-generates post slugs from titles |
| Storage Facade | `Storage::put()`, `Storage::delete()` for image management |
| Pagination | `->paginate(10)` with Blade `$posts->links()` |
| Alpine.js | Dropdown menus, mobile nav, conditional display |

---
