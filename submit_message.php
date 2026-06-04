<?php
$host = "localhost";
$user = "root";
$password = "";
$dbname = "db"; // Replace with your actual DB name

// Create connection
$conn = new mysqli($host, $user, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get form data (sanitize as needed)
$fullname = $_POST['name'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$subject = $_POST['subject'];
$message = $_POST['message'];

// Insert into database
$sql = "INSERT INTO messages (fullname, email, phone, subject, message) VALUES (?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sssss", $fullname, $email, $phone, $subject, $message);

if ($stmt->execute()) {
    // Show alert and redirect back or show confirmation page
    echo "<script>alert('✅ Message sent! We will get back to you soon.'); window.location.href = 'index.html';</script>";
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
