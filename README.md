<div align="center">

<img src="public/moviebox-logo.svg" alt="MovieBox logo" width="84" height="84" />

# MovieBox

### A movie and web series discovery app built with Laravel and MySQL

Browse titles, find something to watch, save a watchlist, and rate or discuss movies in a polished dark interface.

![Laravel](https://img.shields.io/badge/Laravel-10.x-FF2D20?style=flat-square&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.1%2B-777BB4?style=flat-square&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-XAMPP-4479A1?style=flat-square&logo=mysql&logoColor=white)
![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-3.x-38B2AC?style=flat-square&logo=tailwind-css&logoColor=white)

[Live demo](#live-demo) · [Features](#features) · [Screenshots](#screenshots) · [Setup](#run-locally-with-xampp) · [Demo accounts](#demo-accounts)

</div>

---

## Features

- **Discover titles:** browse movies and series by type, language, genre, and collection.
- **Search quickly:** live search with keyboard shortcuts and suggestions.
- **Movie details:** view trailers, ratings, comments, and title information.
- **Watchlist:** save titles to a personal list.
- **Rate and comment:** share ratings and comments while signed in.
- **Admin dashboard:** manage titles, featured picks, users, and watch statistics.
- **Responsive dark interface:** works across desktop and mobile screen sizes.

## Live Demo

Try the live web app directly in your browser without setting anything up locally:

**[https://moviebox-streaming-app.onrender.com](https://moviebox-streaming-app.onrender.com)**

> Hosted on Render's free tier — if the server is asleep from inactivity, the first page load can take around 40–50 seconds to wake up. Once loaded, you can browse movies, watch trailers, or sign in with the demo accounts below.

## Screenshots

### Homepage
<img src="docs/screenshots/home-hero.png" alt="MovieBox homepage" width="100%" />

### Movie Detail & Rating
<img src="docs/screenshots/movie-detail.png" alt="MovieBox movie detail page" width="100%" />

### Video Player, Comments & Performance Graph
<img src="docs/screenshots/movie-player-comments.png" alt="MovieBox video player, comments, and performance graph" width="100%" />

## Built with

- Laravel 10 and PHP
- MySQL / MariaDB (included with XAMPP)
- Blade, Tailwind CSS, Alpine.js, and Vite

## Run locally with XAMPP

### Requirements

- XAMPP with PHP 8.1+ and MySQL/MariaDB
- Composer
- Node.js and npm

### Steps

1. **Clone the repository** and open its folder:

   ```powershell
   git clone https://github.com/divy-73/moviebox-streaming-webapp-xampp.git
   cd moviebox-streaming-webapp-xampp
   ```

2. **Start MySQL** from the XAMPP Control Panel. Apache is optional when using Laravel's development server.

3. **Create a database:** open [phpMyAdmin](http://localhost/phpmyadmin), choose **New**, and create a database named `moviebox`.

4. **Open a terminal** in the project folder and install dependencies:

   ```powershell
   composer install
   npm install
   npm run build
   ```

5. **Create your local environment file and app key:**

   ```powershell
   if (-not (Test-Path .env)) {
       Copy-Item .env.example .env
       php artisan key:generate
   }
   ```

6. **Configure the database** in `.env`:

   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=moviebox
   DB_USERNAME=root
   DB_PASSWORD=
   ```

   Set `DB_PASSWORD` if you have configured a MySQL password in XAMPP.

7. **Create the tables and sample content:**

   ```powershell
   php artisan migrate --seed
   php artisan storage:link
   ```

8. **Start the app:**

   ```powershell
   php artisan serve
   ```

9. Open [http://127.0.0.1:8000](http://127.0.0.1:8000).

For frontend development with live reload, run `npm run dev` in a second terminal.

## Demo accounts

The database seeder creates these local demo accounts:

| Role | Email | Password |
| --- | --- | --- |
| Admin | `admin@moviebox.id` | `password` |
| User | `user@moviebox.id` | `password` |

These are for local testing only. Do not use the demo credentials on a public deployment.

## Media and database notes

- The app can show generated poster placeholders when no poster is configured.
- Movie and series poster artwork is not included. Only add artwork that you own or are licensed to redistribute.
- Use `php artisan migrate --seed` to create a fresh database. Local SQL exports and uploaded media are intentionally excluded.
- Keep your real `.env` file private; configure a separate production environment before deployment.

## Contributing

Bug reports and improvements are welcome. Please open an issue before submitting a large change.

---

<div align="center">

**Developed by Divy Solanki,Aksh Soni,Parth patel**

</div>
