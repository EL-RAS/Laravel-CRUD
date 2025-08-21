# Laravel Blog Post CRUD Application

This is a simple Blog Post management system built using Laravel. It demonstrates the use of "CRUD" (Create, Read, Update, Delete) operations for blog posts, including user associations.

## 🚀 Features

- Create, Read, Update, and Delete blog posts
- Associate posts with users
- Form validation with error feedback
- Confirmation dialog before deletion
- Bootstrap 5 for styling
- Blade components and layouts
- Clean and organized code structure

---

## 🛠️ Tech Stack

- PHP 8+
- Laravel 10+
- Blade Templating Engine
- Bootstrap 5
- MySQL / SQLite (or any Laravel-supported DB)

---

## 📁 Folder Structure

```

resources/
└── views/
└── posts/
├── index.blade.php
├── show\.blade.php
├── create.blade.php
├── edit.blade.php
└── components/
└── layout.blade.php

```

---

## ⚙️ Setup Instructions

### 1. Clone the Repository

```bash
git clone https://github.com/EL-RAS/Laravel-CRUD.git
cd Laravel-CRUD
```

### 2. Install Dependencies

```bash
composer install
npm install && npm run dev  # optional, for assets
```

### 3. Configure Environment

Copy `.env.example` to `.env` and set up your database connection.

```bash
cp .env.example .env
php artisan key:generate
```

Update the following variables in `.env`:

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_db_name
DB_USERNAME=your_db_user
DB_PASSWORD=your_db_password

### 4. Run Migrations

```bash
php artisan migrate
```

### 5. Seed Some Users (optional)

If you want to create dummy users to use in posts:

```bash
php artisan tinker
>>> \App\Models\User::factory()->count(5)->create();
```

### 6. Start the Development Server

```bash
php artisan serve
```

Visit `http://127.0.0.1:8000/posts` in your browser.

---

## 📌 Routes

| Method | URI              | Action  | Description             |
| ------ | ---------------- | ------- | ----------------------- |
| GET    | /posts           | index   | View all posts          |
| GET    | /posts/create    | create  | Show post creation form |
| POST   | /posts           | store   | Save new post           |
| GET    | /posts/{id}      | show    | Show single post        |
| GET    | /posts/{id}/edit | edit    | Show edit form          |
| PUT    | /posts/{id}      | update  | Update post             |
| DELETE | /posts/{id}      | destroy | Delete post             |

---

## 🧾 Validation Rules

* "Title": Required, minimum 2 characters
* "Description": Required, minimum 5 characters
* "Creator": Required, must be a valid `user_id` (exists in DB)

---

## 📦 Models

* `Post` (id, title, description, user\_id)
* `User` (id, name, email, ...)

---

## ✍️ Author

* "Ali EL-Ras"
* GitHub: [@EL-RAS](https://github.com/EL-RAS)

---

## 📜 License

This project is open-source and available under the [MIT License](LICENSE).

```

---

Let me know if you want the file customized with your name, GitHub link, or a real project repo URL.
```
