<?php
session_start();
include '../config/db.php';

$feedback = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $role = trim($_POST['role']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    
    // Server-Side Validation Check
    if (empty($username) || empty($role) || empty($password) || empty($confirm_password)) {
        $feedback = "<div class='alert alert-danger'>Please fill in all registration fields.</div>";
    } elseif ($password !== $confirm_password) {
        $feedback = "<div class='alert alert-danger'>Password fields do not match!</div>";
    } elseif (strlen($password) < 6) {
        $feedback = "<div class='alert alert-danger'>Password must be at least 6 characters long.</div>";
    } else {
        // Check if username is already taken to avoid SQL constraint violations
        $check_stmt = $conn->prepare("SELECT user_id FROM users WHERE username = ?");
        $check_stmt->bind_param("s", $username);
        $check_stmt->execute();
        $check_stmt->store_result();
        
        if ($check_stmt->num_rows > 0) {
            $feedback = "<div class='alert alert-danger'>Username is already taken. Choose another.</div>";
            $check_stmt->close();
        } else {
            $check_stmt->close();
            
            // Secure Password Hashing
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            
            // Insert user into database
            $insert_stmt = $conn->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, ?)");
            $insert_stmt->bind_param("sss", $username, $hashed_password, $role);
            
            if ($insert_stmt->execute()) {
                $_SESSION['registration_success'] = "Account configured successfully! Log in below.";
                header("Location: login.php");
                exit();
            } else {
                $feedback = "<div class='alert alert-danger'>System database error during registration.</div>";
            }
            $insert_stmt->close();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff Registration - Adehye Catering</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body style="justify-content: center; align-items: center; padding: 2rem;">

    <div class="glass-container" style="width: 100%; max-width: 450px; margin: 2rem auto;">
        <h2 style="text-align: center; margin-bottom: 0.5rem; color: var(--accent-color);">Staff Sign Up Portal</h2>
        <p style="text-align: center; font-size: 0.85rem; color: #94a3b8; margin-bottom: 1.5rem;">Create an administrative employee account</p>
        
        <?php echo $feedback; ?>

        <form action="register.php" method="POST">
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" class="glass-input" required value="<?php echo isset($username) ? htmlspecialchars($username) : ''; ?>">
            </div>

            <div class="form-group">
                <label for="role">Assigned Operations Role</label>
                <select id="role" name="role" class="glass-input" style="background: #1e1b4b; color: white;" required>
                    <option value="admin">System Administrator</option>
                    <option value="catering_manager">Catering Manager</option>
                    <option value="support_agent">Support Agent</option>
                </select>
            </div>
            
            <div class="form-group">
                <label for="password">Password Security Code</label>
                <input type="password" id="password" name="password" class="glass-input" required placeholder="Min. 6 characters">
            </div>

            <div class="form-group">
                <label for="confirm_password">Confirm Password</label>
                <input type="password" id="confirm_password" name="confirm_password" class="glass-input" required>
            </div>
            
            <button type="submit" class="glass-btn" style="margin-top: 0.5rem;">Register New Account</button>
        </form>
        
        <div style="text-align: center; margin-top: 1.5rem; font-size: 0.9rem; color: #94a3b8;">
            Already have a profile? <a href="login.php" style="color: var(--accent-color); text-decoration: none; font-weight: bold;">Login here</a>
        </div>
    </div>

</body>
</html>