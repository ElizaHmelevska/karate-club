# Karate Club Management System

A web application for managing a karate club's trainings, built with Laravel as a course project.
Students can find and register for trainings, coaches manage schedules and student ranks, and admins manage users.

> **Note:** this is a course project for a fictional club. All names, emails and addresses are made up.

## Features

**Guests**
- Browse the public training schedule

**Students**
- Filter trainings by location, coach and date (AJAX, no page reload)
- Register for a training or cancel (full trainings are blocked, double registration is prevented)
- See a personal training schedule and karate rank history
- Edit profile and upload a profile photo

**Coaches**
- Create, edit and delete their own trainings
- See registered students for each training
- Update student ranks, with exam date saved in the rank history

**Admins**
- Manage all users and change roles
- Soft-delete users and trainings, and restore them from the trash
- Full access to all trainings

**General**
- Email and password authentication with hashed passwords
- Role-based access with middleware and policies
- Latvian and English interface
- Google Maps embed for each training location

## Tech stack

- PHP 8.4
- Laravel 13
- MySQL

## Setup

**Requirements:** PHP 8.4, Composer, Node.js and npm, MySQL

```bash
git clone https://github.com/ElizaHmelevska/karate-club.git
cd karate-club
composer install
npm install
cp .env.example .env
php artisan key:generate
```

Create an empty MySQL database, then set it in `.env`:

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=karate_club
DB_USERNAME=your_user
DB_PASSWORD=your_password
```

Then run:

```bash
php artisan migrate --seed
php artisan storage:link
npm run dev
php artisan serve
```

Open http://localhost:8000

## Demo accounts

Created by the seeder, for local use only.

| Role | Email | Password |
|---|---|---|
| Admin | admin@karate.lv | password |
| Coach | janis@karate.lv | password |
| Coach | anna@karate.lv | password |
| Student | andris@karate.lv | password |
| Student | marta@karate.lv | password |
