<?php
session_start();
$db_connected = false;
$conn = new mysqli('localhost', 'root', '', 'appointment_system');
if (!$conn->connect_error) {
    $db_connected = true;
}

// Simple Admin Login (Hardcoded for demo: admin / admin)
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: admin.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    if ($_POST['username'] === 'admin' && $_POST['password'] === 'admin') {
        $_SESSION['admin_logged_in'] = true;
    } else {
        $error = "Invalid credentials";
    }
}

$is_logged_in = isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'];

// Fetch Stats & Bookings
$total_bookings = 0;
$today_bookings = 0;
$bookings = [];

if ($is_logged_in && $db_connected) {
    // Stats
    $res = $conn->query("SELECT COUNT(*) as count FROM bookings");
    $total_bookings = $res->fetch_assoc()['count'];

    // bookings list
    $res = $conn->query("SELECT * FROM bookings ORDER BY created_at DESC");
    while ($row = $res->fetch_assoc()) {
        $bookings[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | NexBook</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;700&display=swap" rel="stylesheet">
</head>

<body style="background: #0f172a;">

    <?php if (!$is_logged_in): ?>
        <div style="height: 100vh; display: flex; align-items: center; justify-content: center;">
            <div class="booking-container" style="margin: 0; width: 400px;">
                <h2 style="text-align: center; margin-bottom: 2rem;">Admin Login</h2>
                <?php if (isset($error))
                    echo "<p style='color: #ef4444; text-align: center; margin-bottom: 1rem;'>$error</p>"; ?>
                <form method="POST">
                    <div class="form-group">
                        <label>Username</label>
                        <input type="text" name="username" class="form-control" placeholder="admin">
                    </div>
                    <div class="form-group">
                        <label>Password</label>
                        <input type="password" name="password" class="form-control" placeholder="admin">
                    </div>
                    <button type="submit" name="login" class="btn btn-primary" style="width: 100%;">Login</button>
                    <div style="text-align: center; margin-top: 1rem; color: var(--text-muted); font-size: 0.8rem;">
                        Default: admin / admin
                    </div>
                </form>
            </div>
        </div>
    <?php else: ?>
        <nav
            style="background: var(--surface); padding: 1rem 2rem; border-bottom: 1px solid var(--border); display: flex; justify-content: space-between; align-items: center;">
            <div class="logo">NexBook Admin</div>
            <a href="?logout" class="btn btn-outline" style="padding: 0.5rem 1rem;">Logout</a>
        </nav>

        <div class="dashboard-grid">
            <aside class="sidebar">
                <ul class="sidebar-menu">
                    <li><a href="#" class="active"><i class="fas fa-chart-pie"></i> Dashboard</a></li>
                    <li><a href="#"><i class="fas fa-calendar-alt"></i> Calendar</a></li>
                    <li><a href="#"><i class="fas fa-users"></i> Customers</a></li>
                    <li><a href="#"><i class="fas fa-cog"></i> Settings</a></li>
                </ul>
            </aside>

            <main class="main-content">
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-number" style="color: var(--primary);"><?php echo $total_bookings; ?></div>
                        <div style="color: var(--text-muted);">Total Bookings</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-number" style="color: var(--secondary);">
                            <?php echo count(array_filter($bookings, fn($b) => $b['service_type'] === 'doctor')); ?>
                        </div>
                        <div style="color: var(--text-muted);">Doctor Visits</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-number" style="color: var(--success);">
                            <?php echo count(array_filter($bookings, fn($b) => $b['service_type'] === 'salon')); ?>
                        </div>
                        <div style="color: var(--text-muted);">Salon Sessions</div>
                    </div>
                </div>

                <h3 style="margin-bottom: 1.5rem;">Recent Bookings</h3>

                <?php if (!$db_connected): ?>
                    <div
                        style="padding: 2rem; background: rgba(251, 191, 36, 0.1); color: #fbbf24; border-radius: 1rem; text-align: center;">
                        Database is not connected. This is a static preview of the dashboard.
                    </div>
                <?php else: ?>
                    <div style="overflow-x: auto;">
                        <table class="bookings-table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Customer</th>
                                    <th>Service</th>
                                    <th>Date</th>
                                    <th>Time</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($bookings as $b): ?>
                                    <tr>
                                        <td>#<?php echo $b['id']; ?></td>
                                        <td>
                                            <div style="font-weight: 500;"><?php echo htmlspecialchars($b['customer_name']); ?>
                                            </div>
                                            <div style="font-size: 0.8rem; color: var(--text-muted);">
                                                <?php echo htmlspecialchars($b['customer_email']); ?></div>
                                        </td>
                                        <td>
                                            <span style="text-transform: capitalize;">
                                                <?php
                                                $icon = match ($b['service_type']) {
                                                    'doctor' => 'fa-stethoscope',
                                                    'salon' => 'fa-scissors',
                                                    'vehicle' => 'fa-car',
                                                    default => 'fa-calendar'
                                                };
                                                echo "<i class='fas $icon' style='margin-right: 0.5rem;'></i>" . $b['service_type'];
                                                ?>
                                            </span>
                                        </td>
                                        <td><?php echo $b['booking_date']; ?></td>
                                        <td><?php echo date('h:i A', strtotime($b['booking_time'])); ?></td>
                                        <td>
                                            <span
                                                class="badge <?php echo $b['status'] == 'confirmed' ? 'badge-confirmed' : 'badge-pending'; ?>">
                                                <?php echo ucfirst($b['status']); ?>
                                            </span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </main>
        </div>
    <?php endif; ?>
</body>

</html>