<?php
$host = "localhost";
$user = "root";
$password = "";
$dbname = "db"; // Your existing database name

$conn = new mysqli($host, $user, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get values from form
$name = $_POST['name'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$position = $_POST['position'];

// Handle file upload
$cv_path = "";
if (isset($_FILES['cv']) && $_FILES['cv']['error'] === UPLOAD_ERR_OK) {
    $targetDir = "uploads/";
    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0755, true);
    }

    $cv_filename = basename($_FILES["cv"]["name"]);
    $targetFile = $targetDir . time() . "_" . $cv_filename;

    if (move_uploaded_file($_FILES["cv"]["tmp_name"], $targetFile)) {
        $cv_path = $targetFile;
    } else {
        die("Error uploading CV file.");
    }
}

// Insert into database
$stmt = $conn->prepare("INSERT INTO applications (fullname, email, phone, position, cv_path) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("sssss", $name, $email, $phone, $position, $cv_path);

if ($stmt->execute()) {
    echo "<script>alert('✅ Application submitted successfully!'); window.location.href = 'careers.html';</script>";
} else {
    echo "❌ Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
