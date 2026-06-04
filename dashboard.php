<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}

$user_id = $_SESSION['user_id'];
$fullname = $_SESSION['fullname'] ?? 'User';

// Database connection
$host = "localhost";
$user = "root";
$password = "";
$dbname = "db";

$conn = new mysqli($host, $user, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle booking submission
if (isset($_POST['book_service'])) {
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $service = $_POST['service'];
    $vehicle = $_POST['vehicle'];
    $location = $_POST['location'];
    $date = $_POST['date'];
    $time = $_POST['time'];

    $stmt = $conn->prepare("INSERT INTO bookings2 (fullname, phone, service, vehicle, pickup_location, booking_date, booking_time, user_id)
                            VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssssi", $name, $phone, $service, $vehicle, $location, $date, $time, $user_id);
    $stmt->execute();
    $stmt->close();
    header("Location: dashboard.php");
    exit();
}

// Handle application submission
if (isset($_POST['apply_job'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $position = $_POST['position'];

    // Save CV
    $cv_path = "";
    if (!empty($_FILES['cv']['name'])) {
        $cv_path = "uploads/" . basename($_FILES['cv']['name']);
        move_uploaded_file($_FILES['cv']['tmp_name'], $cv_path);
    }

    $stmt = $conn->prepare("INSERT INTO applications (fullname, email, phone, position, cv_path, user_id)
                            VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssi", $name, $email, $phone, $position, $cv_path, $user_id);
    $stmt->execute();
    $stmt->close();
    header("Location: dashboard.php");
    exit();
}

// Handle rating submission
if (isset($_POST['rate_service'])) {
    $rating = $_POST['rating'];
    $comment = $_POST['comment'];
    $stmt = $conn->prepare("INSERT INTO ratings (user_id, rating, comment) VALUES (?, ?, ?)");
    $stmt->bind_param("iis", $user_id, $rating, $comment);
    $stmt->execute();
    $stmt->close();
    header("Location: dashboard.php");
    exit();
}

// Fetch user data counts
function getUserCount($conn, $table, $user_id) {
    $stmt = $conn->prepare("SELECT COUNT(*) AS count FROM $table WHERE user_id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $count = $result->fetch_assoc()['count'] ?? 0;
    $stmt->close();
    return $count;
}

$bookingsCount = getUserCount($conn, 'bookings2', $user_id);
$applicationsCount = getUserCount($conn, 'applications', $user_id);
$messagesCount = getUserCount($conn, 'messages', $user_id);

// Fetch recent data
$recentBookings = $conn->query("SELECT service, booking_date, booking_time FROM bookings2 WHERE user_id = $user_id ORDER BY submitted_at DESC LIMIT 5");
$recentApplications = $conn->query("SELECT position, submitted_at FROM applications WHERE user_id = $user_id ORDER BY submitted_at DESC LIMIT 5");
$recentMessages = $conn->query("SELECT subject, received_at FROM messages WHERE user_id = $user_id ORDER BY received_at DESC LIMIT 5");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>User Dashboard</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">

<!-- Header -->
<header class="bg-blue-700 text-white p-6 flex justify-between items-center">
  <h1 class="text-2xl font-bold">Welcome, <?= htmlspecialchars($fullname) ?> 👋</h1>
  <div>
    <a href="chat.php" class="bg-green-600 px-4 py-2 rounded text-white mr-2 hover:bg-green-700">Chat with Admin</a>
    <a href="logout.php" class="bg-red-600 px-4 py-2 rounded text-white hover:bg-red-700">Logout</a>
  </div>
</header>

<main class="max-w-7xl mx-auto p-6">

  <!-- Overview Cards -->
  <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <div class="bg-white rounded shadow p-6 text-center">
      <h2 class="text-lg font-semibold mb-2">My Bookings</h2>
      <p class="text-4xl font-bold text-blue-600"><?= $bookingsCount ?></p>
    </div>
    <div class="bg-white rounded shadow p-6 text-center">
      <h2 class="text-lg font-semibold mb-2">My Applications</h2>
      <p class="text-4xl font-bold text-purple-600"><?= $applicationsCount ?></p>
    </div>
    <div class="bg-white rounded shadow p-6 text-center">
      <h2 class="text-lg font-semibold mb-2">My Messages</h2>
      <p class="text-4xl font-bold text-green-600"><?= $messagesCount ?></p>
    </div>
  </div>

  <!-- Book a Service -->
<section class="mb-10 bg-white shadow p-6 rounded">
  <h3 class="text-xl font-semibold mb-4">Book a Service</h3>
  <form method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <input type="hidden" name="book_service" value="1">

    <input type="text" name="name" placeholder="Full Name" required class="border p-2 rounded">
    <input type="text" name="phone" placeholder="Phone" required class="border p-2 rounded">

    <select name="service" required class="border p-2 rounded">
      <option value="" disabled selected>Select Service</option>
      <option value="Recovery">Recovery</option>
      <option value="Towing">Towing</option>
      <option value="Flat Tire Assistance">Flat Tire Assistance</option>
      <option value="Battery Jumpstart">Battery Jumpstart</option>
      <option value="Fuel Delivery">Fuel Delivery</option>
      <option value="Accident Assistance">Accident Assistance</option>
      <!-- Add more options as needed -->
    </select>

    <input type="text" name="vehicle" placeholder="Vehicle" required class="border p-2 rounded">
    <input type="text" name="location" placeholder="Pickup Location" required class="border p-2 rounded">
    <input type="date" name="date" required class="border p-2 rounded">
    <input type="time" name="time" required class="border p-2 rounded">

    <button type="submit" class="bg-blue-600 text-white py-2 rounded hover:bg-blue-700 col-span-full">Book Now</button>
  </form>
</section>


  <!-- Apply for Job -->
  <section class="mb-10 bg-white shadow p-6 rounded">
    <h3 class="text-xl font-semibold mb-4">Apply for a Job</h3>
    <form method="POST" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-2 gap-4">
      <input type="hidden" name="apply_job" value="1">
      <input type="text" name="name" placeholder="Full Name" required class="border p-2 rounded">
      <input type="email" name="email" placeholder="Email" required class="border p-2 rounded">
      <input type="text" name="phone" placeholder="Phone" required class="border p-2 rounded">
      <select name="position" required class="border p-2 rounded">
        <option value="">-- Select Position --</option>
        <option value="driver">Tow Truck Driver</option>
        <option value="mechanic">Roadside Mechanic</option>
        <option value="customer_service">Customer Service</option>
        <option value="dispatcher">Dispatcher</option>
        <option value="admin">Administrative Assistant</option>
      </select>
      <input type="file" name="cv" accept=".pdf,.doc,.docx" class="border p-2 rounded">
      <button type="submit" class="bg-purple-600 text-white py-2 rounded hover:bg-purple-700">Apply</button>
    </form>
  </section>

  <!-- Rate Service -->
  <section class="mb-10 bg-white shadow p-6 rounded">
    <h3 class="text-xl font-semibold mb-4">Rate Our Service</h3>
    <form method="POST" class="space-y-4">
      <input type="hidden" name="rate_service" value="1">
      <label>Rating (1-5):</label>
      <input type="number" name="rating" min="1" max="5" required class="border p-2 rounded w-20">
      <textarea name="comment" placeholder="Your feedback..." class="border p-2 rounded w-full"></textarea>
      <button type="submit" class="bg-green-600 text-white py-2 rounded hover:bg-green-700">Submit Rating</button>
    </form>
  </section>

  <!-- Recent Bookings -->
  <section class="mb-10 bg-white shadow p-6 rounded">
    <h3 class="text-xl font-semibold mb-4">Recent Bookings</h3>
    <table class="w-full">
      <thead class="bg-blue-100">
        <tr>
          <th class="p-2">Service</th>
          <th class="p-2">Date</th>
          <th class="p-2">Time</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($recentBookings->num_rows > 0): ?>
          <?php while ($row = $recentBookings->fetch_assoc()): ?>
            <tr class="border-t">
              <td class="p-2"><?= htmlspecialchars($row['service']) ?></td>
              <td class="p-2"><?= htmlspecialchars($row['booking_date']) ?></td>
              <td class="p-2"><?= htmlspecialchars($row['booking_time']) ?></td>
            </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <tr><td colspan="3" class="p-2 text-center">No bookings found.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </section>

</main>
</body>
</html>
<?php $conn->close(); ?>
