<?php
// index.php
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Hotel Booking Platform</title>
  <style>
    body {
      margin: 0;
      font-family: 'Segoe UI', sans-serif;
      background-color: #fefefe;
      color: #222;
    }

    header {
      background: linear-gradient(to right, #0f2027, #203a43, #2c5364);
      color: #f1c40f;
      text-align: center;
      padding: 25px;
      font-size: 2rem;
      font-weight: bold;
      letter-spacing: 1px;
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    }

    .search-box {
      max-width: 700px;
      background: #ffffff;
      margin: 60px auto 30px;
      padding: 40px 30px;
      border-radius: 15px;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
    }

    .search-box h2 {
      text-align: center;
      margin-bottom: 30px;
      color: #2c3e50;
    }

    input[type="text"],
    input[type="date"],
    button {
      width: 100%;
      padding: 14px;
      margin-bottom: 15px;
      border-radius: 8px;
      border: 1px solid #ccc;
      font-size: 1rem;
      transition: all 0.3s ease;
    }

    input:focus {
      border-color: #2980b9;
      outline: none;
      box-shadow: 0 0 5px rgba(41, 128, 185, 0.4);
    }

    button {
      background: #f1c40f;
      color: #2c3e50;
      font-weight: bold;
      cursor: pointer;
      border: none;
    }

    button:hover {
      background-color: #d4ac0d;
    }

    .featured-hotels {
      max-width: 1000px;
      margin: 40px auto 60px;
      padding: 0 20px;
    }

    .featured-hotels h2 {
      text-align: center;
      font-size: 1.8rem;
      margin-bottom: 25px;
      color: #2c3e50;
    }

    .hotel-card {
      background: #fff;
      display: flex;
      margin-bottom: 25px;
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0 5px 20px rgba(0, 0, 0, 0.06);
      transition: transform 0.3s;
    }

    .hotel-card:hover {
      transform: translateY(-5px);
    }

    .hotel-card img {
      width: 240px;
      height: 170px;
      object-fit: cover;
    }

    .hotel-details {
      padding: 20px;
      flex: 1;
    }

    .hotel-details h3 {
      margin: 0;
      color: #34495e;
      font-size: 1.4rem;
    }

    .hotel-details p {
      margin: 8px 0;
      color: #555;
      font-size: 0.95rem;
    }

    .hotel-details strong {
      color: #e67e22;
      font-size: 1.1rem;
    }
  </style>
</head>
<body>

<header>
  🏨 Hotels Booking – Where Comfort Meets Luxury
</header>

<div class="search-box">
  <h2>Find Your Perfect Stay</h2>
  <input type="text" id="location" placeholder="Enter destination (e.g. Karachi, Lahore)" required>
  <input type="date" id="checkin" required>
  <input type="date" id="checkout" required>
  <button onclick="redirectToListings()">Search Hotels</button>
</div>

<div class="featured-hotels">
  <h2>🌟 Featured Hotels</h2>

  <div class="hotel-card">
    <img src="https://source.unsplash.com/400x300/?hotel" alt="Hotel Image">
    <div class="hotel-details">
      <h3>Royal Stay Karachi</h3>
      <p>Luxury hotel with beach view, pool, and fine dining. Rated 4.8 stars ⭐</p>
      <p><strong>PKR 12,500/night</strong></p>
    </div>
  </div>

  <div class="hotel-card">
    <img src="https://source.unsplash.com/400x300/?resort" alt="Hotel Image">
    <div class="hotel-details">
      <h3>Lahore Grand Inn</h3>
      <p>Peaceful resort in the heart of Lahore with 24/7 service. Rated 4.6 stars ⭐</p>
      <p><strong>PKR 9,000/night</strong></p>
    </div>
  </div>
</div>

<script>
function redirectToListings() {
  const location = document.getElementById('location').value;
  const checkin = document.getElementById('checkin').value;
  const checkout = document.getElementById('checkout').value;

  if (location && checkin && checkout) {
    window.location.href = `listings.php?location=${encodeURIComponent(location)}&checkin=${checkin}&checkout=${checkout}`;
  } else {
    alert("Please fill all fields!");
  }
}
</script>

</body>
</html>
