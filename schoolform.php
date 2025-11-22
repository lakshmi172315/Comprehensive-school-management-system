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
$stdname = $_POST['stdname'];
$dob = $_POST['dob'];
$email = $_POST['email'];
$mobileno = $_POST['mobileno'];
$adhaarno = $_POST['adhaarno'];
$grades = $_POST['grades'];
$groups = $_POST['groups'];
$address = $_POST['address'];
$parent_name = $_POST['Parent/GuardianName'];
$parent_contact = $_POST['Parent/GuardianContact'];

// Insert data into the database
$sql = "INSERT INTO applications (stdname, dob, email, mobileno, adhaarno, grades, groups, address, parent_name, parent_contact)
        VALUES ('$stdname', '$dob', '$email', '$mobileno', '$adhaarno', '$grades', '$groups', '$address', '$parent_name', '$parent_contact')";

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
