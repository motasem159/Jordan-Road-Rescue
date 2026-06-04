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

// Handle message submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['message'])) {
    $message = trim($_POST['message']);
    if ($message !== '') {
        $stmt = $conn->prepare("INSERT INTO messages (user_id, fullname, subject, message) VALUES (?, ?, 'User Message', ?)");
        $stmt->bind_param("iss", $user_id, $fullname, $message);
        $stmt->execute();
        $stmt->close();
    }
    header("Location: chat.php");
    exit();
}

// Fetch all messages for this user
$stmt = $conn->prepare("SELECT message, received_at FROM messages WHERE user_id = ? ORDER BY received_at ASC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$messages = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Chat with Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex flex-col items-center justify-center min-h-screen">
    <div class="bg-white p-6 rounded shadow-md w-full max-w-lg">
        <h2 class="text-2xl font-bold mb-4">Chat with Admin</h2>
        <div class="border rounded p-4 mb-4 bg-gray-50" style="max-height: 300px; overflow-y: auto;">
            <?php if (!empty($messages)): ?>
                <?php foreach ($messages as $msg): ?>
                    <div class="mb-2">
                        <p class="bg-blue-100 p-2 rounded"><?= htmlspecialchars($msg['message']) ?></p>
                        <span class="text-xs text-gray-500"><?= $msg['received_at'] ?></span>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="text-gray-500">No messages yet.</p>
            <?php endif; ?>
        </div>
        <form method="POST" class="flex space-x-2">
            <input type="text" name="message" placeholder="Type your message..." required class="flex-1 border rounded px-3 py-2">
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Send</button>
        </form>
        <a href="dashboard.php" class="text-blue-600 block mt-4 text-center">Back to Dashboard</a>
    </div>
</body>
</html>
