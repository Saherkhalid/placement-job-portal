# Placement Job & Application Tracker Portal

A full-stack web application built with **Laravel**, **Vue 3**, **Inertia.js**, and **Tailwind CSS**.

## Local Setup Instructions

1. **Clone the repository**
   `git clone https://github.com`
   `cd placement-job-portal`

2. **Install PHP dependencies**
   `composer install --ignore-platform-reqs`

3. **Configure environment variables**
   `cp .env.example .env`
   `php artisan key:generate`
   Update `DB_DATABASE=placement_portal`, `DB_USERNAME=root`, and `DB_PASSWORD=` in `.env`.

4. **Run database migrations**
   `php artisan migrate`

5. **Install frontend dependencies & build assets**
   `npm install`
   `npm run build`

6. **Start the local development server**
   `php artisan serve`
