# Game Showcase

A fullstack web application for browsing and viewing details of popular games.  
Built with **React** (frontend) and **pure PHP** (backend, REST API, MySQL).

---

## Features

- 📋 **Game Catalog:** Browse a list of games with posters, names, and ratings.
- 🔍 **Sorting:** Sort games by rating.
- 🃏 **Game Cards:** Responsive, mobile-first layout.
- 📄 **Game Detail:** Click a card to view full info: poster, name, rating, release date, description.
- 🔒 **Authorization:** Simple token-based API protection.

---

## Technologies

- **Frontend:** React, React Hooks, React Router, CSS (no UI libraries), Webpack
- **Backend:** PHP, PDO, MySQL
- **Database:** MySQL

---

## Getting Started

### 1. Clone the repository

```sh
git clone https://github.com/your-username/game-showcase.git
cd game-showcase
```

### 2. Setup the Backend

#### a) Import the database

- Make sure MySQL is running.
- Import `backend/db.sql` using phpMyAdmin or MySQL CLI:

```sh
mysql -u root -P 3310 < backend/db.sql
```

#### b) Start the PHP backend

```sh
cd backend/public
php -S localhost:8000
```

### 3. Setup the Frontend

```sh
cd frontend
npm install
npm start
```

- The frontend runs at [http://localhost:3000](http://localhost:3000)
- The backend API runs at [http://localhost:8000](http://localhost:8000)

---

## API Endpoints

- `GET /games`  
  Returns a list of all games:
  ```json
  [
    {
      "id": 1,
      "slug": "elden-ring",
      "name": "Elden Ring",
      "poster": "/images/elden-ring.jpg",
      "rating": 9
    },
    ...
  ]
  ```

- `GET /game/[slug]`  
  Returns details for a specific game:
  ```json
  {
    "id": 1,
    "slug": "elden-ring",
    "name": "Elden Ring",
    "description": "An action RPG developed by FromSoftware.",
    "released": "2022-02-25",
    "poster": "/images/elden-ring.jpg",
    "rating": 9
  }
  ```

**All requests require header:**
```
Authorization: Basic secret_token
```

