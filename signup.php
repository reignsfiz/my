<?php
// Database connection
$host = "localhost";
$user = "root";
$password = "";
$database = "travel_db"; // Create this database

$conn = mysqli_connect($host, $user, $password, $database);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Get form data
$name = mysqli_real_escape_string($conn, $_POST['name']);
$email = mysqli_real_escape_string($conn, $_POST['email']);
$tel = mysqli_real_escape_string($conn, $_POST['tel']);
$dob = mysqli_real_escape_string($conn, $_POST['dob']);
$gender = mysqli_real_escape_string($conn, $_POST['gender']);

// Insert data into database
$sql = "INSERT INTO users (name, email, tel, dob, gender) VALUES ('$name', '$email', '$tel', '$dob', '$gender')";

if (mysqli_query($conn, $sql)) {
    echo "Sign up successful!";
    header("Location: index.html"); // Redirect after success
} else {
    echo "Error: " . $sql . "<br>" . mysqli_error($conn);
}

mysqli_close($conn);
?>