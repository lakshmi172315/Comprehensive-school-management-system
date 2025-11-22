<?php
// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Database connection
$servername = "localhost";
$username = "root"; // Default username for XAMPP
$password = ""; // Default password for XAMPP
$dbname = "applicationform";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
// Collect form data
$name = $_POST['name'];
$email = $_POST['email'];
$grade = $_POST['grade'];
$cgrade = $_POST['cgrade'];
$message = $_POST['message'];


// Insert data into the database
$sql = "INSERT INTO contact (name, email, grade, cgrade, message)
        VALUES ('$name', '$grade', '$groups', '$cgrade', '$message')";

if ($conn->query($sql) === TRUE) {
    // Redirect to index.html
    header("Location: index.html");
    exit(); // Ensure no further execution after redirection
} else {
    echo "Error: " . $conn->error;
}

// Close connection
$conn->close();
?>
