<?php
session_start();
if (empty($_SESSION['is_admin'])) {
    header("Location: admin_login.php");
    exit();
}

$host = "localhost";
$user = "root";
$password = "";
$dbname = "db";

$conn = new mysqli($host, $user, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$user_id = intval($_GET['user_id'] ?? 0);
if (!$user_id) {
    echo "User ID missing.";
    exit;
}

// Handle reply submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['message'])) {
    $msg = trim($_POST['message']);
    if ($msg !== '') {
        $stmt = $conn->prepare("INSERT INTO chat_messages (user_id, sender, message) VALUES (?, 'admin', ?)");
        $stmt->bind_param("is", $user_id, $msg);
        $stmt->execute();
        $stmt->close();
        header("Location: admin_chat.php?user_id=$user_id");
        exit;
    }
}

// Fetch chat messages with this user
$stmt = $conn->prepare("SELECT sender, message, created_at FROM chat_messages WHERE user_id = ? ORDER BY created_at ASC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

$messages = [];
while ($row = $result->fetch_assoc()) {
    $messages[] = $row;
}
$stmt->close();

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<title>Admin Chat with User #<?= $user_id ?></title>
<script src="https://cdn.tailwindcss.com"></script>
<style>
  #chat-box {
    border: 1px solid #ccc;
    height: 400px;
    overflow-y: scroll;
    padding: 1rem;
    background: #f9f9f9;
  }
  .message {
    margin-bottom: 0.5rem;
  }
  .message.user {
    color: green;
  }
  .message.admin {
    color: blue;
    text-align: right;
  }
</style>
</head>
<body class="max-w-4xl mx-auto p-6">
<h1 class="text-2xl font-bold mb-4">Chat with User #<?= $user_id ?></h1>

<div id="chat-box">
<?php foreach ($messages as $msg): ?>
  <div class="message <?= $msg['sender'] === 'admin' ? 'admin' : 'user' ?>">
    <strong><?= $msg['sender'] === 'admin' ? 'Admin' : 'User' ?>:</strong> <?= htmlspecialchars($msg['message']) ?><br>
    <small><?= $msg['created_at'] ?></small>
  </div>
<?php endforeach; ?>
</div>

<form method="POST" class="mt-4 flex gap-2">
  <input type="text" name="message" placeholder="Type your reply..." required class="flex-grow border rounded px-4 py-2" />
  <button type="submit" class="bg-blue-600 text-white px-4 rounded">Send Reply</button>
</form>

<p class="mt-6"><a href="admin_dashboard.php" class="text-blue-600 hover:underline">&larr; Back to Dashboard</a></p>

</body>
</html>

