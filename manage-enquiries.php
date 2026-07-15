<?php
session_start();
include '../config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$feedback = '';

// Handle Delete Operations
if (isset($_GET['delete'])) {
    $id_to_delete = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM enquiries WHERE enquiry_id = ?");
    $stmt->bind_param("i", $id_to_delete);
    if ($stmt->execute()) {
        $feedback = "<div class='alert alert-success'>Enquiry record removed successfully.</div>";
    } else {
        $feedback = "<div class='alert alert-danger'>Failed to delete enquiry record.</div>";
    }
    $stmt->close();
}

$enquiries_res = $conn->query("SELECT * FROM enquiries ORDER BY enquiry_id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Enquiries - Staff Dashboard</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <header>
        <div class="logo">ADEHYE ENQUIRY PANEL</div>
        <div class="admin-nav">
            <a href="index.php">Analytics Home</a>
            <a href="manage-food.php">Manage Food CRUD</a>
            <a href="manage-enquiries.php" style="color: var(--accent-color);">Manage Enquiries</a>
            <a href="completed-orders.php">Completed Orders</a>
            <a href="logout.php" style="border: 1px solid #f87171; padding: 0.3rem 0.8rem; border-radius: 4px; color: #f87171;">Logout</a>
        </div>
    </header>

    <main style="width: 100%; max-width: 1200px; margin: 0 auto; padding: 2rem 5%;">
        
        <div style="width: 100%;"><?php echo $feedback; ?></div>

        <div class="glass-container" style="width: 100%;">
            <h3 style="color: var(--accent-color); margin-bottom: 1rem;">Customer Enquiries Queue</h3>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Sender Details</th>
                            <th>Subject</th>
                            <th>Message</th>
                            <th>Received At</th>
                            <th>Operations</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($enquiries_res && $enquiries_res->num_rows > 0): ?>
                            <?php while ($e = $enquiries_res->fetch_assoc()): ?>
                                <tr>
                                    <td>#<?php echo $e['enquiry_id']; ?></td>
                                    <td>
                                        <strong><?php echo htmlspecialchars($e['name']); ?></strong><br>
                                        <span style="font-size:0.8rem; color:#94a3b8;"><?php echo htmlspecialchars($e['email']); ?></span>
                                    </td>
                                    <td><strong><?php echo htmlspecialchars($e['subject'] ? $e['subject'] : 'No Subject'); ?></strong></td>
                                    <td style="max-width: 400px; font-size: 0.9rem; line-height: 1.4; color: #e2e8f0;"><?php echo nl2br(htmlspecialchars($e['message'])); ?></td>
                                    <td style="font-size: 0.85rem; color: #94a3b8;"><?php echo $e['created_at']; ?></td>
                                    <td>
                                        <a href="manage-enquiries.php?delete=<?php echo $e['enquiry_id']; ?>" onclick="return confirm('Wipe out this customer query permanently?');" style="color: #f87171; text-decoration: none; font-weight: bold;">Delete</a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" style="text-align: center; color: #94a3b8;">No customer contact messages in system databases.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </main>
</body>
</html>
