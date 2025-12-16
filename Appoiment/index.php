<?php
// Simple mockup connection if database not available
// Ideally, this file 'db_connect.php' handles the actual connection.
$host = 'localhost';
$user = 'root';
$pass = ''; // Default XAMPP/WAMP password
$db   = 'appointment_system';

// Suppress errors for demo purposes if DB isn't set up
error_reporting(E_ALL);
ini_set('display_errors', 0);

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    // If connection fails, we might still want to show the UI for the user, 
    // but in a real scenario, we'd log this.
    $db_connected = false;
} else {
    $db_connected = true;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NexBook | Premium Appointment Scheduling</title>
    <link rel="stylesheet" href="style.css">
    <!-- FontAwesome & Google Fonts -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;700;800&display=swap" rel="stylesheet">
</head>
<body>
    <header>
        <div class="container">
            <nav>
                <div class="logo">NexBook.</div>
                <ul class="nav-links">
                    <li><a href="index.php">Home</a></li>
                    <li><a href="#services">Services</a></li>
                    <li><a href="admin.php" class="btn btn-primary" style="padding: 0.5rem 1rem;">Admin Login</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <section class="hero">
        <div class="container">
            <h1>Effortless Booking <br><span style="background: var(--gradient-1); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">For Every Need</span></h1>
            <p>Experience the seamless way to schedule your appointments. Whether it's health, beauty, or vehicle maintenance, we've got you covered.</p>
            <a href="#services" class="btn btn-primary">Book Now <i class="fas fa-arrow-right"></i></a>
        </div>
    </section>

    <section id="services">
        <div class="container">
            <div class="services-grid">
                <!-- Doctor Card -->
                <div class="service-card">
                    <div class="icon-box">
                        <i class="fas fa-user-md"></i>
                    </div>
                    <h3>Medical Consultation</h3>
                    <p>Book appointments with top specialists. General checkups, specialized treatments, and health advice.</p>
                    <a href="booking.php?type=doctor" class="btn btn-outline" style="width: 100%; text-align: center;">Book Doctor</a>
                </div>

                <!-- Salon Card -->
                <div class="service-card">
                    <div class="icon-box">
                        <i class="fas fa-spa"></i>
                    </div>
                    <h3>Salon & Spa</h3>
                    <p>Pamper yourself with our premium beauty services. Hair styling, manicures, and relaxing spa sessions.</p>
                    <a href="booking.php?type=salon" class="btn btn-outline" style="width: 100%; text-align: center;">Book Salon</a>
                </div>

                <!-- Vehicle Card -->
                <div class="service-card">
                    <div class="icon-box">
                        <i class="fas fa-car-side"></i>
                    </div>
                    <h3>Vehicle Service</h3>
                    <p>Keep your ride in top shape. Maintenance, repairs, washing, and detailed inspections.</p>
                    <a href="booking.php?type=vehicle" class="btn btn-outline" style="width: 100%; text-align: center;">Book Service</a>
                </div>
            </div>
        </div>
    </section>

    <footer style="text-align: center; padding: 2rem; color: var(--text-muted); border-top: 1px solid var(--border);">
        <p>&copy; 2025 NexBook Systems.</p>
    </footer>
</body>
</html>
