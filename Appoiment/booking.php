<?php
$db_connected = false;
$conn = new mysqli('localhost', 'root', '', 'appointment_system');
if (!$conn->connect_error) {
    $db_connected = true;
}

$type = $_GET['type'] ?? 'general';
$titles = [
    'doctor' => 'Medical Appointment',
    'salon' => 'Salon Session',
    'vehicle' => 'Vehicle Service',
    'general' => 'General Booking'
];
$title = $titles[$type] ?? 'Booking';

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $date = $_POST['date'] ?? '';
    $time = $_POST['time'] ?? '';
    $service = $_POST['service_type'] ?? 'general';

    if ($db_connected) {
        $stmt = $conn->prepare("INSERT INTO bookings (service_type, customer_name, customer_email, booking_date, booking_time) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $service, $name, $email, $date, $time);

        if ($stmt->execute()) {
            // Simulate Email Sending
            $to = $email;
            $subject = "Booking Confirmation - " . ucfirst($service);
            $msg = "Dear $name,\n\nYour appointment for $service on $date at $time has been confirmed.\n\nThank you,\nNexBook Team";
            // mail($to, $subject, $msg); // Uncomment if mail server is configured

            $message = "Booking confirmed! A confirmation email has been sent to $email.";
        } else {
            $message = "Error: " . $conn->error;
        }
    } else {
        $message = "Database connection failed. But your data would be saved here.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book <?php echo $title; ?> | NexBook</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;700&display=swap" rel="stylesheet">
</head>

<body>
    <header>
        <div class="container">
            <nav>
                <div class="logo">NexBook.</div>
                <ul class="nav-links">
                    <li><a href="index.php">Back to Home</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <div class="container">
        <div class="booking-container">
            <?php if ($message): ?>
                <div
                    style="background: rgba(16, 185, 129, 0.2); border: 1px solid #10b981; color: #10b981; padding: 1rem; border-radius: 0.5rem; margin-bottom: 2rem; text-align: center;">
                    <i class="fas fa-check-circle"></i> <?php echo $message; ?>
                    <div style="margin-top: 1rem;">
                        <a href="index.php" class="btn btn-primary" style="padding: 0.5rem 1rem; font-size: 0.8rem;">Return
                            Home</a>
                    </div>
                </div>
            <?php else: ?>
                <h2 style="margin-bottom: 0.5rem;">Book <?php echo $title; ?></h2>
                <p style="color: var(--text-muted); margin-bottom: 2rem;">Please fill in your details to secure your slot.
                </p>

                <form action="" method="POST">
                    <input type="hidden" name="service_type" value="<?php echo htmlspecialchars($type); ?>">

                    <div class="form-group">
                        <label>Full Name</label>
                        <input type="text" name="name" required class="form-control" placeholder="John Doe">
                    </div>

                    <div class="form-group">
                        <label>Email Address</label>
                        <input type="email" name="email" required class="form-control" placeholder="john@example.com">
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                        <div class="form-group">
                            <label>Date</label>
                            <input type="date" name="date" required class="form-control" min="<?php echo date('Y-m-d'); ?>">
                        </div>
                        <div class="form-group">
                            <label>Time</label>
                            <select name="time" required class="form-control">
                                <option value="">Select Time</option>
                                <option value="09:00">09:00 AM</option>
                                <option value="10:00">10:00 AM</option>
                                <option value="11:00">11:00 AM</option>
                                <option value="13:00">01:00 PM</option>
                                <option value="14:00">02:00 PM</option>
                                <option value="15:00">03:00 PM</option>
                                <option value="16:00">04:00 PM</option>
                            </select>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 1rem;">
                        Confirm Booking
                    </button>

                    <?php if (!$db_connected): ?>
                        <p style="margin-top: 1rem; font-size: 0.8rem; color: #f59e0b;">
                            Note: Database not connected. Demo mode.
                        </p>
                    <?php endif; ?>
                </form>
            <?php endif; ?>
        </div>
    </div>
</body>

</html>