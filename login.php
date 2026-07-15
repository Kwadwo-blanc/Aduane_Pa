<?php
session_start();
include '../config/db.php';

$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    
    if(!empty($username) && !empty($password)) {
        $stmt = $conn->prepare("SELECT user_id, username, password, role FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if($result && $result->num_rows === 1) {
            $user = $result->fetch_assoc();
            // Verify password using modern hashing algorithms
            if(password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['user_id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['role'] = $user['role'];
                
                header("Location: index.php");
                exit();
            } else {
                $error = "Invalid credential combinations verified.";
            }
        } else {
            $error = "User profile does not exist within the system directories.";
        }
        $stmt->close();
    } else {
        $error = "Please fill in all standard validation logs.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff Login - Adehye Catering</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body style="justify-content: center; align-items: center; padding: 2rem;">

    <div class="glass-container" style="width: 100%; max-width: 420px;">
        <h2 style="text-align: center; margin-bottom: 0.5rem; color: var(--accent-color);">Internal System Login</h2>
        <p style="text-align: center; font-size: 0.85rem; color: #94a3b8; margin-bottom: 1.5rem;">Adehye Catering Administrative Gateway</p>
        
        <?php if(!empty($error)): ?>
            <div class="alert alert-danger" style="font-size: 0.9rem;"><?php echo $error; ?></div>
        <?php endif; ?>

        <?php if(isset($_SESSION['registration_success'])): ?>
            <div class="alert alert-success" style="font-size: 0.9rem;">
                <?php echo $_SESSION['registration_success']; unset($_SESSION['registration_success']); ?>
            </div>
        <?php endif; ?>

        <form action="login.php" method="POST">
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" class="glass-input" required>
            </div>
            
            <div class="form-group">
                <label for="password">Password Security Code</label>
                <input type="password" id="password" name="password" class="glass-input" required>
            </div>
            
            <button type="submit" class="glass-btn" style="margin-top: 0.5rem;">Authenticate Logins</button>
            <div style="text-align: center; margin-top: 1.5rem; font-size: 0.9rem; color: #94a3b8;">
            New system handler? <a href="register.php" style="color: var(--accent-color); text-decoration: none; font-weight: bold;">Sign up here</a>
        </div>
        </form>
        <div style="text-align: center; margin-top: 1.5rem;">
            <a href="../index.php" style="color: #94a3b8; font-size: 0.85rem; text-decoration: none;">&larr; Return to Main Site</a>
        </div>
    </div>

</body>
</html>