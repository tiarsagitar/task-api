# Task Management API

A Laravel-based RESTful API for managing tasks programs.

## Setup Instructions

### Prerequisites
- PHP >= 8.2
- PostgreSQL
- Composer

### Installation

1. **Clone the repository** and navigate to the project directory
   ```bash
   cd /path/to/task-api
   ```

2. **Install PHP dependencies**
   ```bash
   composer install
   ```

3. **Environment configuration**
   ```bash
   cp .env.example .env
   ```
   
   Update the following in your `.env` file:
   ```env
   DB_CONNECTION=pgsql
   DB_HOST=127.0.0.1
   DB_PORT=5432
   DB_DATABASE=tasks
   DB_USERNAME=your_username
   DB_PASSWORD=your_password
   ```

5. **Generate application key**
   ```bash
   php artisan key:generate
   ```

6. **Run database migrations**
   ```bash
   php artisan migrate
   ```

7. **Seed the database**
   ```bash
   php artisan db:seed
   ```

8. **Create storage link**
   ```bash
   php artisan storage:link
   ```

### Running the Application

This starts:
- Laravel development server (port 8000)

**Individual services**
```bash
# API server only
php artisan serve

```
## API Documentation

### Base URL
```
http://localhost:8000/api
```

### Main Endpoints
- `GET /tasks` - List tasks
- `POST /tasks` - Create task
- `PUT /tasks/:id` - Update task
- `GET /tasks/:id` - Show task
- `DELETE /tasks/:id` - Delete task
- `PUT /tasks/:id/update-status` - Update status task