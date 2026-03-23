# JY Movies

A cinema movie ticket booking web application built with PHP and MySQL. Users can browse currently showing movies, view movie details, choose a cinema location, pick seats, and complete a booking — all through a multi-step booking flow.

---

## Features

- **Home** — Landing page with movie promotional banners and a marquee image strip
- **Movies** — Browse all currently showing movies with posters, genres, and ratings fetched from the database
- **Movie Information** — Detailed page per movie showing synopsis, cast, director, producer, trailer, and gallery images
- **Cinema Locations** — View 8 cinema branches across Singapore (Woodlands, Farrer Park, Lavender, Serangoon, Pasir Ris, Sengkang, Orchard, Boon Keng)
- **Quick Booking** — Step-by-step booking flow: select movie → choose cinema, date, time, and ticket type → pick seats interactively → fill in personal details → confirm
- **Seat Selection** — Visual interactive seat map with real-time seat availability
- **Booking Confirmation** — Summary of booking details with a unique booking ID after successful payment
- **Check Booking** — Retrieve existing booking(s) by entering name, phone, and email

---

## Tech Stack

| Layer            | Technology                                                           |
| ---------------- | -------------------------------------------------------------------- |
| Frontend         | HTML5, CSS3, JavaScript (Vanilla)                                    |
| Backend          | PHP (server-side rendered)                                           |
| Database         | MySQL / MariaDB                                                      |
| CSS Libraries    | Google Fonts (Raleway, Lato), Font Awesome 4.7 & 5.15                |
| JS Modules       | Custom carousel, seat picker, cinema pop-up, quick booking logic     |
| Session Handling | PHP Sessions (CSRF-style random token to prevent duplicate bookings) |

---

## Project Structure

```
├── php/               # All PHP pages (entry points for the app)
│   ├── home.php           # Landing / home page
│   ├── movies.php         # Movie listing page
│   ├── moviesinformation.php  # Individual movie detail page
│   ├── cinema.php         # Cinema locations page
│   ├── quickbooking.php   # Booking form (cinema, date, time, ticket type)
│   ├── seat.html          # Interactive seat selection page
│   ├── confirmation.php   # Booking confirmation & DB insert
│   ├── checkbooking.php   # Booking lookup page
│   ├── bookinginfo.php    # Displays retrieved booking details
│   ├── seats_data.php     # Serves booked seat data (JSON)
│   ├── config.php         # DB credentials (gitignored — not committed)
│   └── config.example.php # Credential template to copy from
├── css/               # Stylesheets
│   ├── main.css           # Global layout and component styles
│   ├── style.css          # Page-specific styles
│   └── carousel.css       # Slideshow/carousel styles
├── js/                # Client-side scripts
│   ├── carousel.js        # Promotional slideshow logic
│   ├── seat.js            # Seat map interaction
│   ├── quickbooking.js    # Booking form validation and submission
│   └── cinemapop.js       # Cinema location image modal pop-up
├── sql/               # Database setup scripts
│   ├── initialize_all.sql     # Creates DB + all tables + seed data (run this first)
│   ├── createtables.sql       # Table definitions only
│   ├── insertmovies.sql       # Movie records
│   ├── insertmovieinfo.sql    # Movie detail records
│   └── insertothers.sql       # Ticket types and cinema records
└── images/            # Static assets (posters, banners, location images)
```

---

## How to Run

### Prerequisites

- **PHP** 7.4+ with MySQLi extension enabled
- **MySQL** or **MariaDB**
- A local web server — [XAMPP](https://www.apachefriends.org/), [MAMP](https://www.mamp.info/), or any Apache/Nginx + PHP setup

### Steps

1. **Clone the repository**

   ```bash
   git clone https://github.com/thejayden/JY_Movies.git
   ```

2. **Place the project in your web server's document root**
   - XAMPP: `C:/xampp/htdocs/JY_Movies` (Windows) or `/Applications/XAMPP/htdocs/JY_Movies` (macOS)
   - MAMP: `/Applications/MAMP/htdocs/JY_Movies`

3. **Set up the database**

   Open your MySQL client (phpMyAdmin or terminal) and run:

   ```sql
   source /path/to/JY_Movies/sql/initialize_all.sql
   ```

   This creates the `moviesdb` database, all tables, and inserts seed data for movies, cinemas, and ticket types.

4. **Configure database credentials**

   Copy the example config file and fill in your credentials:

   ```bash
   cp php/config.example.php php/config.php
   ```

   Then edit `php/config.php`:

   ```php
   <?php
   define('DB_HOST', 'localhost');
   define('DB_USER', 'your_db_user');
   define('DB_PASS', 'your_db_password');
   define('DB_NAME', 'your_db_name');
   ```

   `php/config.php` is listed in `.gitignore` and will never be committed.

   > **Note:** `initialize_all.sql` creates a database called `moviesdb`. Set `DB_NAME` to `moviesdb` (or whichever name you used) and ensure the MySQL user has access to it.

5. **Start the web server and open the app**

   Navigate to:

   ```
   http://localhost/JY_Movies/php/home.php
   ```

---

## Database Schema

| Table       | Description                                                                   |
| ----------- | ----------------------------------------------------------------------------- |
| `movies`    | Movie listings (title, genre, poster image, rating, duration, language)       |
| `movieinfo` | Extended movie details (summary, cast, director, trailer URL, gallery images) |
| `cinemas`   | Cinema branch IDs and names                                                   |
| `tickets`   | Ticket types and prices                                                       |
| `bookings`  | All booking records (movie, cinema, seats, customer info, date, time)         |
