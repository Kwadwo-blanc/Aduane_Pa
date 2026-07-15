<?php
$host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'adehye_db';

// 1. Connect without selecting database to create it
$conn = new mysqli($host, $db_user, $db_pass);

if ($conn->connect_error) {
    $error = "Initial connection failure: " . $conn->connect_error;
} else {
    // Create database
    if ($conn->query("CREATE DATABASE IF NOT EXISTS `$db_name`")) {
        $conn->select_db($db_name);
        
        // Create tables
        $tables_queries = [
            "CREATE TABLE IF NOT EXISTS `users` (
                `user_id` INT AUTO_INCREMENT PRIMARY KEY,
                `username` VARCHAR(50) NOT NULL UNIQUE,
                `password` VARCHAR(255) NOT NULL,
                `role` VARCHAR(30) NOT NULL,
                `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            )",
            "CREATE TABLE IF NOT EXISTS `menu_items` (
                `item_id` INT AUTO_INCREMENT PRIMARY KEY,
                `name` VARCHAR(100) NOT NULL,
                `description` TEXT,
                `price` DECIMAL(10,2) NOT NULL,
                `category` VARCHAR(50) NOT NULL,
                `image_path` VARCHAR(255) DEFAULT NULL,
                `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            )",
            "CREATE TABLE IF NOT EXISTS `bookings` (
                `booking_id` INT AUTO_INCREMENT PRIMARY KEY,
                `customer_name` VARCHAR(100) NOT NULL,
                `customer_email` VARCHAR(100) NOT NULL,
                `customer_phone` VARCHAR(20) NOT NULL,
                `event_date` DATE NOT NULL,
                `package_details` TEXT NOT NULL,
                `order_status` VARCHAR(20) DEFAULT 'pending',
                `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            )",
            "CREATE TABLE IF NOT EXISTS `enquiries` (
                `enquiry_id` INT AUTO_INCREMENT PRIMARY KEY,
                `name` VARCHAR(100) NOT NULL,
                `email` VARCHAR(100) NOT NULL,
                `subject` VARCHAR(150),
                `message` TEXT NOT NULL,
                `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            )"
        ];
        
        $table_errors = [];
        foreach ($tables_queries as $q) {
            if (!$conn->query($q)) {
                $table_errors[] = $conn->error;
            }
        }
        
        if (empty($table_errors)) {
            $success = "Database and tables configured successfully!";
            
            // Seed default items if empty
            $check = $conn->query("SELECT COUNT(*) AS total FROM `menu_items`")->fetch_assoc();
            if ($check['total'] == 0) {
                $seed_queries = [
                    "INSERT INTO `menu_items` (`name`, `description`, `price`, `category`, `image_path`) VALUES 
                    ('Jollof Feast Package', 'Premium smoky Ghanaian Jollof, roasted chicken chunks, fried plantain slices, and crisp vegetable salad mix.', 75.00, 'Event Packages', 'assets/images/jollof.png')",
                    "INSERT INTO `menu_items` (`name`, `description`, `price`, `category`, `image_path`) VALUES 
                    ('Royal Waakye Assortment', 'Traditional Waakye served with spiced shito sauce, hot tomato gravy, talia, wele extra, boiled egg, and beef.', 85.00, 'Local Dishes', 'assets/images/waakye.jpg')",
                    "INSERT INTO `menu_items` (`name`, `description`, `price`, `category`, `image_path`) VALUES 
                    ('Executive Buffet', 'Complete luxury setup offering an elite choice of 3 main courses, assorted proteins, customized dynamic juice bars.', 180.00, 'Event Packages', 'assets/images/buffet.jpg')"
                ];
                foreach ($seed_queries as $sq) {
                    $conn->query($sq);
                }
                $success .= " Default menu items seeded.";
            }
        } else {
            $error = "Error generating tables: " . implode(", ", $table_errors);
        }
    } else {
        $error = "Database creation failure: " . $conn->error;
    }
    $conn->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Database Setup - Adehye Catering</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body style="justify-content: center; align-items: center; padding: 2rem;">
    <div class="glass-container" style="width: 100%; max-width: 500px; text-align: center;">
        <h2 style="color: var(--accent-color); margin-bottom: 1rem;">System Database Initializer</h2>
        
        <?php if (isset($success)): ?>
            <div class="alert alert-success" style="margin-bottom: 1.5rem;">
                <?php echo $success; ?>
            </div>
            <p style="color: #cbd5e1; margin-bottom: 1.5rem;">
                You are ready to run the application. Default records have been imported.
            </p>
        <?php else: ?>
            <div class="alert alert-danger" style="margin-bottom: 1.5rem;">
                <?php echo $error; ?>
            </div>
            <p style="color: #cbd5e1; margin-bottom: 1.5rem;">
                Ensure your MySQL server (XAMPP/WAMP) is running locally on port 3306.
            </p>
        <?php endif; ?>
        
        <div style="display: flex; gap: 1rem; justify-content: center;">
            <a href="index.php" class="glass-btn" style="text-decoration: none; padding: 0.8rem 1.5rem; width: auto;">Go to Website</a>
            <a href="admin/login.php" class="glass-btn" style="text-decoration: none; padding: 0.8rem 1.5rem; width: auto; background: transparent; border: 1px solid var(--glass-border); color: #fff;">Staff Portal</a>
        </div>
    </div>
</body>
</html>
