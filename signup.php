<?php
// Database connection
$host = "localhost";
$user = "root";
$password = "";
$database = "travel_db";

$conn = mysqli_connect($host, $user, $password, $database);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Check if form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form data safely
    $name = isset($_POST['name']) ? trim($_POST['name']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $tel = isset($_POST['tel']) ? trim($_POST['tel']) : '';
    $dob = isset($_POST['dob']) ? trim($_POST['dob']) : '';
    $gender = isset($_POST['gender']) ? trim($_POST['gender']) : '';
    
    // Validate inputs
    if (empty($name) || empty($email) || empty($tel) || empty($dob) || empty($gender)) {
        die("All fields are required!");
    }
    
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die("Invalid email format!");
    }
    
    // Use prepared statements (safer against SQL injection)
    $stmt = $conn->prepare("INSERT INTO users (name, email, tel, dob, gender) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $name, $email, $tel, $dob, $gender);
    
    if ($stmt->execute()) {
        echo "<h3>✅ Sign up successful!</h3>";
        echo "<p>Redirecting to home page...</p>";
        header("refresh:2;url=index.html"); // Redirect after 2 seconds
    } else {
        echo "❌ Error: " . $stmt->error;
    }
    
    $stmt->close();
}

$conn->close();
?>