<?php
$host = "localhost";
$user = "root";
$password = "";
$dbname = "db"; // Replace with your actual DB name

$conn = new mysqli($host, $user, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get and sanitize form data
$name     = $_POST['name'];
$phone    = $_POST['phone'];
$service  = $_POST['service'];
$vehicle  = $_POST['vehicle'];
$location = $_POST['location'];
$date     = $_POST['date'];
$time     = $_POST['time'];

// Prepare and insert into database
$sql = "INSERT INTO bookings2 (fullname, phone, service, vehicle, pickup_location, booking_date, booking_time)
        VALUES (?, ?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);
$stmt->bind_param("sssssss", $name, $phone, $service, $vehicle, $location, $date, $time);

if ($stmt->execute()) {
    echo "<script>alert('✅ Booking Confirmed: $service service booked. We will call you as soon as possible.'); window.location.href = 'booking.html';</script>";
} else {
    echo "❌ Error: " . $stmt->error;
}

$conn->close();
?> 

