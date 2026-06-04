<?php
session_start();

// If already logged in as admin, redirect to dashboard
if (!empty($_SESSION['is_admin'])) {
    header("Location: admin_dashboard.php");
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    // Hardcoded admin credentials
    $adminEmail = 'admin@gmail.com';
    $adminPass = 'admin'; // Change this to a strong password in production!

    if ($email == $adminEmail && $password == $adminPass) {
        $_SESSION['is_admin'] = true;
        header("Location: admin_dashboard.php");
        exit();
    } else {
        $error = "Invalid admin email or password.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<title>Admin Login</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 h-screen flex items-center justify-center">
  <div class="bg-white p-8 rounded shadow-md w-full max-w-md">
    <h1 class="text-2xl font-bold mb-6 text-center">Admin Login</h1>

    <?php if ($error): ?>
      <div class="bg-red-100 text-red-700 p-3 rounded mb-4"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

   <form method="POST" class="space-y-4">
  <input type="email" name="email" placeholder="Admin Email" required class="w-full border rounded px-4 py-2" />
  <input type="password" name="password" placeholder="Password" required class="w-full border rounded px-4 py-2" />
  <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded hover:bg-blue-700">Login</button>

  <!-- Back button -->
  <a href="login.html" 
     class="block mt-4 text-center w-full bg-gray-500 text-white py-2 rounded hover:bg-gray-600 transition duration-300"
  >
    Back to User Login
  </a>
</form>

  </div>
</body>
</html>


