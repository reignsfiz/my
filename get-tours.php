<?php
// Connect to the database
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "tours";

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get all tours from the database
$sql = "SELECT * FROM tours";
$result = $conn->query($sql);

$tours = array();

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $tours[] = $row;
    }
}

// Send back as JSON
header('Content-Type: application/json');
echo json_encode($tours);

$conn->close();
?>