# News Portal With Laravel - Community News & Comments Platform

A full-stack news portal built with **Laravel 13**, where users can publish articles written in Markdown, comment on them and rate them, all governed by time-based business rules enforced on the server.

[![Laravel](https://img.shields.io/badge/Laravel-13-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)](https://laravel.com/) [![PHP](https://img.shields.io/badge/PHP-8.3+-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://www.php.net/) [![Bootstrap](https://img.shields.io/badge/Bootstrap-5-7952B3?style=for-the-badge&logo=bootstrap&logoColor=white)](https://getbootstrap.com/) [![SQLite](https://img.shields.io/badge/SQLite-Database-003B57?style=for-the-badge&logo=sqlite&logoColor=white)](https://www.sqlite.org/) [![PHPUnit](https://img.shields.io/badge/PHPUnit-12-3C9CD7?style=for-the-badge&logo=php&logoColor=white)](https://phpunit.de/)

## Features
- **Full CRUD for articles** using Laravel resource controllers.
- **Markdown support**: write the article in the editor or upload a `.md` / `.txt` file (max. 2 MB); content is rendered to HTML on display.
- **Comments with ratings**: each comment is rated as **positive** or **negative**, and every article shows its rating balance.
- **Time-based business rules**, enforced in the models and controllers (not only in the UI):
  - Articles can be edited only during the **first 20 minutes** after publication.
  - Comments can be edited or deleted only during the **first 5 minutes**.
  - Articles with comments **cannot be deleted** (referential integrity via a `RESTRICT` foreign key).
- **Live countdown badges** showing how many minutes remain to edit each article or comment.
- **Server-side validation** with custom, user-friendly error messages.
- **Responsive UI** with Bootstrap 5: featured hero article, highlighted cards, paginated listing and sidebar with rules and statistics.
- **Feature tests** covering article creation, Markdown file upload, updates and validation errors.

## Installation

### Requirements
- **PHP** 8.3 or higher
- **Composer** 2.x
- **Node.js** 20+ and npm
- **SQLite** (default) or MySQL / MariaDB

### Steps
1. Clone the repository:
   ```text
   git clone https://github.com/sitowork07/News-Portal-With-Laravel.git
   cd News-Portal-With-Laravel
   ```
2. Install the dependencies and set up the environment:
   ```text
   composer install
   npm install
   cp .env.example .env
   php artisan key:generate
   ```
3. Create the database and run the migrations:
   ```text
   php artisan migrate
   ```
4. Build the front-end assets and start the server:
   ```text
   npm run build
   php artisan serve
   ```
5. Open `http://localhost:8000` in your browser.

> To use MySQL instead of SQLite, set `DB_CONNECTION=mysql` and the `DB_*` credentials in your `.env` file.

## Running the tests
```text
php artisan test
```

## Database
| Table        | Columns                                                              | Notes |
|--------------|----------------------------------------------------------------------|-------|
| `noticia`    | `id`, `titulo` (max. 200), `texto` (long text), timestamps           | News articles. |
| `Comentario` | `id`, `noticia_id`, `mensaje`, `valoracion` (`pos` / `neg`), timestamps | Foreign key to `noticia` with `ON DELETE RESTRICT`. |

## Project structure
| Path | Description |
|------|-------------|
| `app/Http/Controllers/NoticiaController.php`    | Article CRUD: listing with pagination, creation (text or file upload), editing window and deletion rules. |
| `app/Http/Controllers/ComentarioController.php` | Creating, editing and deleting comments, with validation and the 5-minute window. |
| `app/Models/Noticia.php`    | Article model: `comentarios()` relationship and `sePuedeEditar()` / `sePuedeBorrar()` rules. |
| `app/Models/Comentario.php` | Comment model: `noticia()` relationship and `sePuedeModificarOBorrar()` rule. |
| `resources/views/`          | Blade templates: base layout, partials, article and comment views. |
| `routes/web.php`            | Resource routes for articles and comments. |
| `tests/Feature/`            | Feature tests for storing and updating articles. |

## Tech stack
- **Backend**: Laravel 13, PHP 8.3, Eloquent ORM.
- **Frontend**: Blade, Bootstrap 5, Bootstrap Icons, Vite, Tailwind CSS.
- **Database**: SQLite / MySQL with migrations.
- **Testing**: PHPUnit 12.

## License
Distributed under the MIT License.
