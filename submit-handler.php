<?php
session_start();
include 'config/db.php';

// Helper function to sanitize user inputs
function sanitize_input($data) {
    return htmlspecialchars(stripslashes(trim($data)));
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // 1. Process Service Booking & Food Orders
    if (isset($_POST['action']) && $_POST['action'] == 'book_service') {
        $name = sanitize_input($_POST['customer_name']);
        $email = filter_var($_POST['customer_email'], FILTER_SANITIZE_EMAIL);
        $phone = sanitize_input($_POST['customer_phone']);
        $date = sanitize_input($_POST['event_date']);
        $package = sanitize_input($_POST['package_details']);
        
        if (empty($name) || empty($email) || empty($phone) || empty($date) || empty($package)) {
            $_SESSION['msg'] = ["type" => "danger", "text" => "All booking parameters must be filled!"];
            header("Location: booking.php");
            exit();
        }
        
        $stmt = $conn->prepare("INSERT INTO bookings (customer_name, customer_email, customer_phone, event_date, package_details) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $name, $email, $phone, $date, $package);
        
        if ($stmt->execute()) {
            $_SESSION['msg'] = ["type" => "success", "text" => "Success! Your catering booking request has been securely registered."];
        } else {
            $_SESSION['msg'] = ["type" => "danger", "text" => "Database processing failure. Try later."];
        }
        $stmt->close();
        header("Location: booking.php");
        exit();
    }
    
    // 2. Process Contact Form General Enquiries
    if (isset($_POST['action']) && $_POST['action'] == 'send_enquiry') {
        $name = sanitize_input($_POST['name']);
        $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
        $subject = sanitize_input($_POST['subject']);
        $message = sanitize_input($_POST['message']);
        
        if (empty($name) || empty($email) || empty($message)) {
            $_SESSION['msg'] = ["type" => "danger", "text" => "Please complete all mandatory parameters."];
            header("Location: contact.php");
            exit();
        }
        
        $stmt = $conn->prepare("INSERT INTO enquiries (name, email, subject, message) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $name, $email, $subject, $message);
        
        if ($stmt->execute()) {
            $_SESSION['msg'] = ["type" => "success", "text" => "Your message has reached our support desk! We will reply via email shortly."];
        } else {
            $_SESSION['msg'] = ["type" => "danger", "text" => "Submission failed. Please check your data fields."];
        }
        $stmt->close();
        header("Location: contact.php");
        exit();
    }
}
$conn->close();
?>