<?php
session_start();
if (!isset($_SESSION["user_id"])) {
    header("Location: login.html");
    exit;
}
?>


<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <title>Sports Page</title>
    <link rel="stylesheet" href="style.css" />
    <style>
      /* Additional CSS for sports cards */

      .sports-hero {
        height: 40vh;
        background: linear-gradient(rgba(0, 0, 0, 0.25), rgba(0, 0, 0, 0.25)),
          url("https://images.pexels.com/photos/3991871/pexels-photo-3991871.jpeg?auto=compress&cs=tinysrgb&dpr=2&h=500");
        background-size: cover;
        background-position: center;
        display: flex;
        justify-content: center;
        align-items: center;
        text-align: center;
        color: #fff;
        margin-top: 60px; /* space for fixed navbar */
      }

      .sports-hero h1 {
        font-size: 50px;
        background: linear-gradient(90deg, #ffd54f, #ffffff);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        text-shadow: 2px 2px 8px rgba(0, 0, 0, 0.4);
      }

      .cards-container {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        margin: 50px 20px;
        gap: 25px;
      }

      .card {
        background: #fff;
        border-radius: 15px;
        width: 280px;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
        overflow: hidden;
        transition: transform 0.3s, box-shadow 0.3s;
      }

      .card img {
        width: 100%;
        height: 180px;
        object-fit: cover;
      }

      .card-content {
        padding: 20px;
        text-align: center;
      }

      .card-content h3 {
        font-size: 22px;
        margin-bottom: 10px;
        color: #1e1e1e;
      }

      .card-content p {
        font-size: 16px;
        color: #555;
        margin-bottom: 20px;
      }

      .card-content a {
        display: inline-block;
        background: #ffd54f;
        color: black;
        padding: 12px 25px;
        border-radius: 10px;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s ease;
      }

      .card-content a:hover {
        background: #ffca28;
        transform: translateY(-3px) scale(1.05);
        box-shadow: 0 8px 20px rgba(255, 221, 87, 0.6),
          0 0 15px rgba(255, 221, 87, 0.4);
      }

      /* Responsive */
      @media screen and (max-width: 900px) {
        .cards-container {
          flex-direction: column;
          align-items: center;
        }

        .card {
          width: 90%;
        }
      }
    </style>
  </head>
  <body>
    <!-- Navbar -->
    <nav class="navbar">
      <div class="logo">SportsBooking</div>
      <div class="nav-links">
        <a href="index.html">Home</a>
        <a href="sports.php">Sports</a>
        <a href="booking.html">Book Now</a>
        <a href="dashboard.php">Dashboard</a>
        <a href="logout.php">Logout</a>

    </div>
    </nav>

    <!-- Hero Section -->
    <section class="sports-hero">
      <h1>Choose Your Sport</h1>
    </section>

    <!-- Sports Cards -->
    <section class="cards-container">
      <!-- Futsal -->
      <div class="card">
        <img src="images/futsal.jpg" alt="Futsal" />
        <div class="card-content">
          <h3>Futsal</h3>
          <p>
            Fast-paced indoor football for teams of 5. Reserve your slot now!
          </p>
          <a href="booking.html">Book Now</a>
        </div>
      </div>

      <!-- Football -->
      <div class="card">
        <img src="images/football.avif" alt="Football" />
        <div class="card-content">
          <h3>Football</h3>
          <p>
            Outdoor football fields available in Kathmandu. Grab your time slot!
          </p>
          <a href="booking.html">Book Now</a>
        </div>
      </div>

      <!-- Cricket -->
      <div class="card">
        <img src="images/cricket.jpeg" alt="Cricket" />
        <div class="card-content">
          <h3>Cricket</h3>
          <p>Book cricket grounds easily for practice or tournaments.</p>
          <a href="booking.html">Book Now</a>
        </div>
      </div>

      <!-- Badminton -->
      <div class="card">
        <img src="images/badminton.webp" alt="Badminton" />
        <div class="card-content">
          <h3>Badminton</h3>
          <p>
            Indoor badminton courts available for single or doubles matches.
          </p>
          <a href="booking.html">Book Now</a>
        </div>
      </div>

      <!-- Volleyball -->
      <div class="card">
        <img src="images/volleyball.jpg" alt="Volleyball" />
        <div class="card-content">
          <h3>Volleyball</h3>
          <p>Outdoor and indoor volleyball courts ready for booking.</p>
          <a href="booking.html">Book Now</a>
        </div>
      </div>
    </section>
  </body>
</html>
