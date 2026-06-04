<?php
session_start();

// Check if admin logged in
if (empty($_SESSION['is_admin'])) {
    header("Location: admin_login.php");
    exit();
}

// DB connection
$host = "localhost";
$user = "root";
$password = "";
$dbname = "db"; // Your DB name

$conn = new mysqli($host, $user, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch bookings
$bookings = $conn->query("SELECT * FROM bookings2 ORDER BY submitted_at DESC");

// Fetch applications
$applications = $conn->query("SELECT * FROM applications ORDER BY submitted_at DESC");

// Fetch messages
// Make sure your messages table has a user_id column to link to user
$messages = $conn->query("SELECT * FROM messages ORDER BY received_at DESC");

// Fetch ratings
$ratings = $conn->query("SELECT * FROM ratings ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<title>Admin Dashboard</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen p-6">

<header class="flex justify-between items-center bg-blue-700 p-4 rounded text-white mb-8">
    <h1 class="text-3xl font-bold">Admin Dashboard</h1>
    <a href="admin_logout.php" class="bg-red-600 hover:bg-red-700 px-4 py-2 rounded">Logout</a>
</header>

<main class="max-w-7xl mx-auto space-y-10">

    <!-- Bookings -->
    <section>
        <h2 class="text-xl font-bold mb-4">All Bookings</h2>
        <div class="overflow-x-auto bg-white rounded shadow">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-blue-100">
                    <tr>
                        <th class="px-4 py-2 text-left">ID</th>
                        <th class="px-4 py-2 text-left">Full Name</th>
                        <th class="px-4 py-2 text-left">Phone</th>
                        <th class="px-4 py-2 text-left">Service</th>
                        <th class="px-4 py-2 text-left">Vehicle</th>
                        <th class="px-4 py-2 text-left">Pickup Location</th>
                        <th class="px-4 py-2 text-left">Date</th>
                        <th class="px-4 py-2 text-left">Time</th>
                        <th class="px-4 py-2 text-left">Submitted At</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                <?php if ($bookings && $bookings->num_rows > 0): ?>
                    <?php while ($row = $bookings->fetch_assoc()): ?>
                    <tr>
                        <td class="px-4 py-2"><?= htmlspecialchars($row['id']) ?></td>
                        <td class="px-4 py-2"><?= htmlspecialchars($row['fullname']) ?></td>
                        <td class="px-4 py-2"><?= htmlspecialchars($row['phone']) ?></td>
                        <td class="px-4 py-2"><?= htmlspecialchars($row['service']) ?></td>
                        <td class="px-4 py-2"><?= htmlspecialchars($row['vehicle']) ?></td>
                        <td class="px-4 py-2"><?= htmlspecialchars($row['pickup_location']) ?></td>
                        <td class="px-4 py-2"><?= htmlspecialchars($row['booking_date']) ?></td>
                        <td class="px-4 py-2"><?= htmlspecialchars($row['booking_time']) ?></td>
                        <td class="px-4 py-2"><?= htmlspecialchars($row['submitted_at']) ?></td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="9" class="text-center py-4">No bookings found.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>

    <!-- Applications -->
    <section>
        <h2 class="text-xl font-bold mb-4">All Applications</h2>
        <div class="overflow-x-auto bg-white rounded shadow">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-purple-100">
                    <tr>
                        <th class="px-4 py-2 text-left">ID</th>
                        <th class="px-4 py-2 text-left">Full Name</th>
                        <th class="px-4 py-2 text-left">Email</th>
                        <th class="px-4 py-2 text-left">Phone</th>
                        <th class="px-4 py-2 text-left">Position</th>
                        <th class="px-4 py-2 text-left">CV Path</th>
                        <th class="px-4 py-2 text-left">Submitted At</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                <?php if ($applications && $applications->num_rows > 0): ?>
                    <?php while ($row = $applications->fetch_assoc()): ?>
                    <tr>
                        <td class="px-4 py-2"><?= htmlspecialchars($row['id']) ?></td>
                        <td class="px-4 py-2"><?= htmlspecialchars($row['fullname']) ?></td>
                        <td class="px-4 py-2"><?= htmlspecialchars($row['email']) ?></td>
                        <td class="px-4 py-2"><?= htmlspecialchars($row['phone']) ?></td>
                        <td class="px-4 py-2"><?= htmlspecialchars($row['position']) ?></td>
                        <td class="px-4 py-2"><?= htmlspecialchars($row['cv_path']) ?></td>
                        <td class="px-4 py-2"><?= htmlspecialchars($row['submitted_at']) ?></td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="7" class="text-center py-4">No applications found.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>

    <!-- Messages -->
    <section>
        <h2 class="text-xl font-bold mb-4">All Messages</h2>
        <div class="overflow-x-auto bg-white rounded shadow">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-green-100">
                    <tr>
                        <th class="px-4 py-2 text-left">ID</th>
                        <th class="px-4 py-2 text-left">User ID</th>
                        <th class="px-4 py-2 text-left">Full Name</th>
                        <th class="px-4 py-2 text-left">Email</th>
                        <th class="px-4 py-2 text-left">Phone</th>
                        <th class="px-4 py-2 text-left">Subject</th>
                        <th class="px-4 py-2 text-left">Message</th>
                        <th class="px-4 py-2 text-left">Received At</th>
                        <th class="px-4 py-2 text-left">Reply</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                <?php if ($messages && $messages->num_rows > 0): ?>
                    <?php while ($row = $messages->fetch_assoc()): ?>
                    <tr>
                        <td class="px-4 py-2"><?= htmlspecialchars($row['id']) ?></td>
                        <td class="px-4 py-2"><?= htmlspecialchars($row['user_id']) ?></td>
                        <td class="px-4 py-2"><?= htmlspecialchars($row['fullname']) ?></td>
                        <td class="px-4 py-2"><?= htmlspecialchars($row['email']) ?></td>
                        <td class="px-4 py-2"><?= htmlspecialchars($row['phone']) ?></td>
                        <td class="px-4 py-2"><?= htmlspecialchars($row['subject']) ?></td>
                        <td class="px-4 py-2"><?= nl2br(htmlspecialchars($row['message'])) ?></td>
                        <td class="px-4 py-2"><?= htmlspecialchars($row['received_at']) ?></td>
                        <td class="px-4 py-2">
                          <a href="admin_chat.php?user_id=<?= urlencode($row['user_id']) ?>" class="text-blue-600 hover:underline">Reply</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="9" class="text-center py-4">No messages found.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>

    <!-- Ratings -->
    <section>
        <h2 class="text-xl font-bold mb-4">All Ratings</h2>
        <div class="overflow-x-auto bg-white rounded shadow">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-yellow-100">
                    <tr>
                        <th class="px-4 py-2 text-left">ID</th>
                        <th class="px-4 py-2 text-left">User ID</th>
                        <th class="px-4 py-2 text-left">Rating</th>
                        <th class="px-4 py-2 text-left">Comment</th>
                        <th class="px-4 py-2 text-left">Created At</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                <?php if ($ratings && $ratings->num_rows > 0): ?>
                    <?php while ($row = $ratings->fetch_assoc()): ?>
                    <tr>
                        <td class="px-4 py-2"><?= htmlspecialchars($row['id']) ?></td>
                        <td class="px-4 py-2"><?= htmlspecialchars($row['user_id']) ?></td>
                        <td class="px-4 py-2"><?= htmlspecialchars($row['rating']) ?></td>
                        <td class="px-4 py-2"><?= nl2br(htmlspecialchars($row['comment'])) ?></td>
                        <td class="px-4 py-2"><?= htmlspecialchars($row['created_at']) ?></td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="5" class="text-center py-4">No ratings found.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>

</main>

</body>
</html>

<?php
$conn->close();
?>

