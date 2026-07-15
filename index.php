<?php
session_start();
include '../config/db.php';

// Route guards to authenticate sessions
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Handle status updates
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action']) && $_POST['action'] == 'update_status') {
    $booking_id = intval($_POST['booking_id']);
    $status = htmlspecialchars(trim($_POST['order_status']));
    
    $stmt = $conn->prepare("UPDATE bookings SET order_status = ? WHERE booking_id = ?");
    $stmt->bind_param("si", $status, $booking_id);
    $stmt->execute();
    $stmt->close();
    header("Location: index.php");
    exit();
}

// Retrieve basic analytics calculations from data records
$booking_count = $conn->query("SELECT COUNT(*) AS total FROM bookings")->fetch_assoc()['total'];
$enquiry_count = $conn->query("SELECT COUNT(*) AS total FROM enquiries")->fetch_assoc()['total'];
$menu_count = $conn->query("SELECT COUNT(*) AS total FROM menu_items")->fetch_assoc()['total'];

// Pull live customer operational streams
$recent_bookings = $conn->query("SELECT * FROM bookings ORDER BY created_at DESC LIMIT 5");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Management Dashboard - Adehye</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 1.5rem;
            width: 100%;
            margin-bottom: 2.5rem;
        }
        .stat-card {
            text-align: center;
            padding: 1.5rem;
        }
        .stat-card h3 { font-size: 1rem; color: var(--text-secondary); text-transform: uppercase; }
        .stat-card .num { font-size: 2.5rem; color: var(--accent-color); font-weight: bold; margin-top: 0.5rem; }
    </style>
</head>
<body>
    <header>
        <div class="logo">ADEHYE ADMIN <span style="font-size: 0.8rem; font-weight: normal; color: #94a3b8;">(<?php echo htmlspecialchars($_SESSION['role']); ?>)</span></div>
        <div class="admin-nav">
            <a href="index.php" style="color: var(--accent-color);">Analytics Home</a>
            <a href="manage-food.php">Manage Food CRUD</a>
            <a href="manage-enquiries.php">Manage Enquiries</a>
            <a href="completed-orders.php">Completed Orders</a>
            <a href="logout.php" style="border: 1px solid #f87171; padding: 0.3rem 0.8rem; border-radius: 4px; color: #f87171;">Logout</a>
        </div>
    </header>
    
    <main style="width: 100%; max-width: 1200px; margin: 0 auto; padding: 2rem 5%;">
        <h2 style="margin-bottom: 1.5rem;">System Overview Summary Analytics</h2>
        
        <div class="dashboard-grid">
            <div class="glass-container stat-card">
                <h3>Total System Orders</h3>
                <div class="num"><?php echo $booking_count; ?></div>
            </div>
            <div class="glass-container stat-card">
                <h3>Customer Enquiries</h3>
                <div class="num"><?php echo $enquiry_count; ?></div>
            </div>
            <div class="glass-container stat-card">
                <h3>Active Menu Items</h3>
                <div class="num"><?php echo $menu_count; ?></div>
            </div>
        </div>

        <div class="glass-container">
            <h3 style="color: var(--accent-color); margin-bottom: 1rem;">Recent Booking & Order Requests Queue</h3>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Customer</th>
                            <th>Phone</th>
                            <th>Event Date</th>
                            <th>Order Details</th>
                            <th>Status Flags</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if($recent_bookings && $recent_bookings->num_rows > 0): ?>
                            <?php while($b = $recent_bookings->fetch_assoc()): ?>
                                <tr>
                                    <td>#<?php echo $b['booking_id']; ?></td>
                                    <td><strong><?php echo htmlspecialchars($b['customer_name']); ?></strong><br><span style="font-size:0.8rem; color:#94a3b8;"><?php echo htmlspecialchars($b['customer_email']); ?></span></td>
                                    <td><?php echo htmlspecialchars($b['customer_phone']); ?></td>
                                    <td><?php echo htmlspecialchars($b['event_date']); ?></td>
                                    <td style="max-width: 300px; font-size: 0.9rem;"><?php echo htmlspecialchars($b['package_details']); ?></td>
                                    <td>
                                        <div style="display: flex; gap: 0.5rem; align-items: center; flex-wrap: wrap;">
                                            <form action="index.php" method="POST" style="margin: 0;">
                                                <input type="hidden" name="action" value="update_status">
                                                <input type="hidden" name="booking_id" value="<?php echo $b['booking_id']; ?>">
                                                <select name="order_status" onchange="this.form.submit()" style="background: rgba(255,183,3,0.1); border: 1px solid var(--glass-border); border-radius: 4px; color: var(--accent-color); font-weight: bold; padding: 0.2rem 0.4rem; cursor: pointer; outline: none; font-size: 0.8rem;">
                                                    <option value="pending" <?php if($b['order_status'] == 'pending') echo 'selected'; ?> style="background: #1e1b4b; color: #fff;">PENDING</option>
                                                    <option value="approved" <?php if($b['order_status'] == 'approved') echo 'selected'; ?> style="background: #1e1b4b; color: #fff;">APPROVED</option>
                                                    <option value="completed" <?php if($b['order_status'] == 'completed') echo 'selected'; ?> style="background: #1e1b4b; color: #fff;">COMPLETED</option>
                                                    <option value="cancelled" <?php if($b['order_status'] == 'cancelled') echo 'selected'; ?> style="background: #1e1b4b; color: #fff;">CANCELLED</option>
                                                </select>
                                            </form>
                                            <?php if ($b['order_status'] !== 'completed'): ?>
                                                <form action="index.php" method="POST" style="margin: 0;">
                                                    <input type="hidden" name="action" value="update_status">
                                                    <input type="hidden" name="booking_id" value="<?php echo $b['booking_id']; ?>">
                                                    <input type="hidden" name="order_status" value="completed">
                                                    <button type="submit" class="glass-btn" style="padding: 0.25rem 0.6rem; font-size: 0.75rem; width: auto; background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: #0f172a; border-radius: 4px;">Mark Complete</button>
                                                </form>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" style="text-align: center; color: #94a3b8;">No current catering records logged into databases.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</body>
</html>