<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "tourism_db";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Validate and sanitize input data
$user_id = isset($_POST['user_id']) ? intval($_POST['user_id']) : 0;
$package_id = isset($_POST['package_id']) ? intval($_POST['package_id']) : 0;
$rate = isset($_POST['rate']) ? intval($_POST['rate']) : 0;
$review = isset($_POST['review']) ? $conn->real_escape_string($_POST['review']) : '';

// Use prepared statement to prevent SQL injection
$stmt = $conn->prepare("INSERT INTO rate_review (user_id, package_id, rate, review) VALUES (?, ?, ?, ?)");
$stmt->bind_param("iiis", $user_id, $package_id, $rate, $review);

// Execute the statement
if ($stmt->execute()) {
    $response = ['status' => 'success', 'message' => 'Review added successfully'];

    // Redirect back to the previous page
    header("Location: " . $_SERVER['HTTP_REFERER']);
    exit();
} else {
    $response = ['status' => 'error', 'message' => 'Error: ' . $stmt->error];
}

// Close the statement and connection
$stmt->close();
$conn->close();

// Return JSON response (optional)
header('Content-Type: application/json');
echo json_encode($response);
?>

