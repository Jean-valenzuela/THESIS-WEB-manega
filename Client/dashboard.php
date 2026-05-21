<?php
session_start();
include('../database.php');

if (!isset($_SESSION['client_id'])) {
    header("Location: ../login.php");
    exit;
}

$con = new database();


?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>DMAC Client Dashboard</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
  <link rel="stylesheet" href="style.css" />
</head>
<body>
  <div class="mobile-backdrop"></div>
  <div class="dashboard-shell">
    <aside class="sidebar">
      <div class="brand">
        <div class="brand-logo">D</div>
        <div><h2>DMAC Client</h2></div>
      </div>
      <div class="sidebar-nav">
        <p class="sidebar-label">MAIN MENU</p>
        <a href="dashboard.html" class="nav-item active"><i class="fa-solid fa-chart-line"></i>Dashboard</a>
        <a href="booking.php" class="nav-item "><i class="fa-solid fa-calendar-check"></i>Book Shipment</a>
        <a href="billing.html" class="nav-item "><i class="fa-solid fa-wallet"></i>Billing</a>
        <a href="order.html" class="nav-item "><i class="fa-solid fa-box"></i>Active Orders</a>
        <a href="transactions.php" class="nav-item "><i class="fa-solid fa-receipt"></i>Transactions</a>
        <p class="sidebar-label">GENERAL</p>
        <a href="#" class="nav-item"><i class="fa-solid fa-circle-question"></i>Help</a>
        <a href="#" class="nav-item"><i class="fa-solid fa-gear"></i>Settings</a>
        <a href="logout.php" class="nav-item"><i class="fa-solid fa-right-from-bracket"></i>Logout</a>
      </div>
      <div class="help-card">
        <h3>Need Help?</h3>
        <p>Contact DMAC support for assistance with bookings, billing, and shipments.</p>
      </div>
    </aside>
    <main class="main-content">
      <div class="topbar">
        <button class="icon-btn mobile-menu-btn"><i class="fa-solid fa-bars"></i></button>
        <div class="search-box"><i class="fa-solid fa-magnifying-glass"></i><input type="text" placeholder="Search shipments, billing..." /></div>
        <div class="top-actions">
          <button class="icon-btn notification-btn"><i class="fa-regular fa-bell"></i></button>
          <button class="icon-btn dark-mode-btn"><i class="fa-solid fa-moon"></i></button>
          <div class="profile-box"><div><strong>Rheeze Ayessa</strong><span>Client</span></div><div class="profile-avatar"><i class="fa-solid fa-user"></i></div></div>
        </div>
      </div>
      <section class="client-hero">
        <div class="hero-copy">
          <span class="eyebrow"><i class="fa-solid fa-leaf"></i> Premium logistics overview</span>
          <h1>Welcome back, 
    <?php echo htmlspecialchars($_SESSION['client_firstname'] . ' ' . $_SESSION['client_lastname']); ?>
</h1>
          <p>Monitor your shipments, payments, and delivery progress in one clean dashboard.</p>
          <div class="hero-actions">
           <a class="primary-btn" href="./booking.php"><i class="fa-solid fa-plus"></i>Book Shipment</a>
            <a class="secondary-btn" href="order.html"><i class="fa-solid fa-box-open"></i>View Orders</a>
          </div>
        </div>
        <div class="hero-panel">
          <p>Current Progress</p>
          <h2>66%</h2>
          <span>13 shipments in transit</span>
          <div class="hero-mini-track"><div style="width:66%"></div></div>
        </div>
      </section>

      <div class="stats-grid client-stats elegant-stats">
        <div class="stats-card green">
          <div class="stat-icon">
            <i class="fa-solid fa-boxes-stacked"></i>
          </div>
          <p>Active Orders</p>
          <?php

              $active_orders = $con->active_orders();
              foreach($active_orders as $ac){
              echo '<div style="font-size: 40px; font-weight: bold;">'. $ac ['active_orders'].'</div>';

              }
              ?>
          <span>Currently being processed</span>
        </div>
        <div class="stats-card purple"><div class="stat-icon"><i class="fa-solid fa-receipt"></i></div><p>Transactions</p><h2>20</h2><span>Previous completed payments</span></div>
        <div class="stats-card orange"><div class="stat-icon"><i class="fa-solid fa-truck-fast"></i></div><p>In Transit</p><h2>13</h2><span>On the way to delivery</span></div>
        <div class="stats-card red"><div class="stat-icon"><i class="fa-solid fa-credit-card"></i></div><p>Pending Payment</p><h2>2</h2><span>Needs billing confirmation</span></div>
      </div>

      <div class="client-dashboard-grid">
        <section class="card revenue-card elegant-card">
          <div class="card-header"><div><h2>Shipment Progress</h2><p>Your current shipment status overview</p></div><a href="order.html" class="secondary-btn compact"><i class="fa-solid fa-arrow-right"></i>View Orders</a></div>
          <div class="timeline-progress">
            <div class="timeline-step done"><i class="fa-solid fa-check"></i><strong>Processing</strong><span>Order confirmed</span></div>
            <div class="timeline-line active"></div>
            <div class="timeline-step done"><i class="fa-solid fa-truck"></i><strong>In Transit</strong><span>On the way</span></div>
            <div class="timeline-line"></div>
            <div class="timeline-step"><i class="fa-solid fa-house-chimney"></i><strong>Delivered</strong><span>Awaiting delivery</span></div>
          </div>
        </section>

      
      </div>
    </main>
  </div>
  <script src="script.js"></script>

</body>
</html>