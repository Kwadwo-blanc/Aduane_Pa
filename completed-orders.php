<?php
session_start();
include '../config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$feedback = '';

// Handle status updates
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action']) && $_POST['action'] == 'update_status') {
    $booking_id = intval($_POST['booking_id']);
    $status = htmlspecialchars(trim($_POST['order_status']));
    
    $stmt = $conn->prepare("UPDATE bookings SET order_status = ? WHERE booking_id = ?");
    $stmt->bind_param("si", $status, $booking_id);
    if ($stmt->execute()) {
        $feedback = "<div class='alert alert-success'>Booking status updated successfully.</div>";
    } else {
        $feedback = "<div class='alert alert-danger'>Failed to update booking status.</div>";
    }
    $stmt->close();
}

// Fetch completed bookings
$completed_bookings = $conn->query("SELECT * FROM bookings WHERE order_status = 'completed' ORDER BY event_date DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Completed Orders - Staff Dashboard</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <header>
        <div class="logo">ADEHYE COMPLETED ORDERS</div>
        <div class="admin-nav">
            <a href="index.php">Analytics Home</a>
            <a href="manage-food.php">Manage Food CRUD</a>
            <a href="manage-enquiries.php">Manage Enquiries</a>
            <a href="completed-orders.php" style="color: var(--accent-color);">Completed Orders</a>
            <a href="logout.php" style="border: 1px solid #f87171; padding: 0.3rem 0.8rem; border-radius: 4px; color: #f87171;">Logout</a>
        </div>
    </header>

    <main style="width: 100%; max-width: 1200px; margin: 0 auto; padding: 2rem 5%;">
        
        <div style="width: 100%;"><?php echo $feedback; ?></div>

        <div class="glass-container" style="width: 100%;">
            <h3 style="color: #34d399; margin-bottom: 1rem;">Archive of Completed Catering Orders</h3>
            <p style="font-size: 0.95rem; color: #94a3b8; margin-bottom: 1.5rem;">Below is the history of all catering events successfully completed by the culinary and logistics team.</p>
            
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Booking ID</th>
                            <th>Customer Name</th>
                            <th>Phone</th>
                            <th>Event Date</th>
                            <th>Order Details</th>
                            <th>Current Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($completed_bookings && $completed_bookings->num_rows > 0): ?>
                            <?php while ($b = $completed_bookings->fetch_assoc()): ?>
                                <tr>
                                    <td>#<?php echo $b['booking_id']; ?></td>
                                    <td>
                                        <strong><?php echo htmlspecialchars($b['customer_name']); ?></strong><br>
                                        <span style="font-size:0.8rem; color:#94a3b8;"><?php echo htmlspecialchars($b['customer_email']); ?></span>
                                    </td>
                                    <td><?php echo htmlspecialchars($b['customer_phone']); ?></td>
                                    <td><?php echo htmlspecialchars($b['event_date']); ?></td>
                                    <td style="max-width: 350px; font-size: 0.9rem; line-height: 1.4; color: #e2e8f0;"><?php echo nl2br(htmlspecialchars($b['package_details'])); ?></td>
                                    <td>
                                        <form action="completed-orders.php" method="POST" style="margin: 0;">
                                            <input type="hidden" name="action" value="update_status">
                                            <input type="hidden" name="booking_id" value="<?php echo $b['booking_id']; ?>">
                                            <select name="order_status" onchange="this.form.submit()" style="background: rgba(16, 185, 129, 0.15); border: 1px solid rgba(16, 185, 129, 0.4); border-radius: 4px; color: #34d399; font-weight: bold; padding: 0.2rem 0.4rem; cursor: pointer; outline: none; font-size: 0.8rem;">
                                                <option value="completed" selected style="background: #1e1b4b; color: #34d399;">COMPLETED</option>
                                                <option value="pending" style="background: #1e1b4b; color: #fff;">PENDING</option>
                                                <option value="approved" style="background: #1e1b4b; color: #fff;">APPROVED</option>
                                                <option value="cancelled" style="background: #1e1b4b; color: #fff;">CANCELLED</option>
                                            </select>
                                        </form>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" style="text-align: center; color: #94a3b8;">No bookings have been marked as completed yet.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </main>
</body>
</html>
