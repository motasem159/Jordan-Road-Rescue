<?php
session_start();

$host = "localhost";
$user = "root";
$password = "";
$dbname = "db";

$conn = new mysqli($host, $user, $password, $dbname);
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

$email = $_POST['email'];
$password = $_POST['password'];

$stmt = $conn->prepare("SELECT id, fullname, password FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows === 1) {
  $stmt->bind_result($id, $fullname, $hashed_password);
  $stmt->fetch();
  
  if (password_verify($password, $hashed_password)) {
    $_SESSION['user_id'] = $id;
    $_SESSION['fullname'] = $fullname;
    echo "<script>alert('✅ Login successful'); window.location.href = 'dashboard.php';</script>";
  } else {
    echo "<script>alert('❌ Invalid password'); window.history.back();</script>";
  }
} else {
  echo "<script>alert('❌ Email not found'); window.history.back();</script>";
}

$stmt->close();
$conn->close();
?>
