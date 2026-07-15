<?php
$host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'adehye_db';

$conn = new mysqli($host, $db_user, $db_pass, $db_name);

if ($conn->connect_error) {
    die("Database connection failure: " . $conn->connect_error);
}
?>