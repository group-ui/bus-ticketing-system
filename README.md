# 🚌 Shaggar Bus Ticket Reservation and Tracking System

Shaggar Bus is a web-based bus ticket reservation and tracking system designed to make bus travel easier and more convenient. The system allows passengers to search for available buses, view routes, select seats, and make ticket reservations.

The project aims to improve the traditional bus booking process by providing a simple and user-friendly digital platform.

## 🎯 Project Objectives

- Make bus ticket reservation easier and faster.
- Allow passengers to search for buses by route and travel date.
- Provide seat selection before booking.
- Display bus route and travel information.
- Provide a live tracking interface for viewing bus location and estimated arrival information.
- Store booking and bus information using a database.

## ✨ Main Features

### 1. Bus Search
- Search buses by departure and destination.
- Select a travel date.
- View available bus information.

### 2. Seat Selection
- Display available seats.
- Allow passengers to select their preferred seats.
- Show selected seats and total fare.

### 3. Ticket Reservation
- Enter passenger information.
- Submit a booking.
- Display booking confirmation.

### 4. Live Bus Tracking
- Display bus information, including plate number.
- Show current and next stops.
- Display estimated arrival information.

*Note: Live tracking currently uses sample data. Real-time GPS tracking can be added in a future version.*

## 🛠️ Technologies Used

| Technology | Purpose |
|---|---|
| HTML5 | Website structure |
| CSS3 | Website styling and layout |
| JavaScript | Frontend interactions |
| PHP | Backend development |
| MySQL | Database management |
| WAMP Server | Local development environment |

## 📁 Project Structure

```text
bus-ticketing-system/
│
├── index.html
├── book.php
├── app.js
├── styles.css
├── .gitignore
│
├── api/
│   ├── book.php
│   ├── buses.php
│   ├── php.php
│   ├── seats.html
│   └── seats.php
│
├── database/
│   └── database.sql
│
└── images/
    └── bus.jpg
```

## ⚙️ Installation and Setup

Follow these steps to run the project locally.

### Step 1: Install Requirements

Install:
- [WAMP Server](https://www.wampserver.com/)
- [Visual Studio Code](https://code.visualstudio.com/)

### Step 2: Clone the Repository

Open your terminal and run:

```bash
git clone https://github.com/group-ui/bus-ticketing-system.git
```

### Step 3: Move the Project

Place the project folder inside the WAMP `www` directory:

```text
C:\wamp64\www\
```

### Step 4: Configure the Database

1. Start WAMP Server.
2. Open phpMyAdmin in your browser.
3. Create the required MySQL database.
4. Import the SQL file from:

```text
database/database.sql
```

5. Configure your local database connection in `api/db.php`.

**Important:** The `api/db.php` file contains local database credentials and is excluded from GitHub. Create your own local configuration file. Never upload passwords or database credentials to GitHub.

### Step 5: Run the Project

Open your browser and visit:

```text
http://localhost/bus-ticketing-system/
```

## 🔐 Security

- Database credentials are excluded from Git tracking.
- The `.gitignore` file protects the local database configuration.
- Database operations are handled through PHP backend files.

## 🚀 Future Improvements

- Real-time GPS bus tracking.
- Online payment integration.
- Passenger registration and login.
- Admin dashboard for managing buses and bookings.
- Booking history and ticket management.
- Improved mobile responsiveness.
- Notifications for booking confirmations and bus updates.

## 👥 Project Information

**Project Name:** Shaggar Bus Ticket Reservation and Tracking System

**Project Type:** Web-Based Application

**Purpose:** To simplify bus searching, seat selection, ticket reservation, and bus tracking.

**Development Status:** Under Development

## 📌 Contribution

Contributions and suggestions are welcome. You can improve the project by adding features, fixing bugs, or improving the user interface.

---

**Shaggar Bus — Making Bus Travel Easier.** 🚌
