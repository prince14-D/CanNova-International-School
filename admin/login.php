<?php
// admin/login.php
session_start();
require_once '../config/db.php';

if (isset($_SESSION['admin_id'])) {
    header("Location: dashboard.php");
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = filter_input(INPUT_POST, 'username', FILTER_SANITIZE_SPECIAL_CHARS);
    $password = $_POST['password'];

    if ($username && $password) {
        try {
            $stmt = $pdo->prepare("SELECT * FROM admins WHERE username = ?");
            $stmt->execute([$username]);
            $user = $stmt->fetch();

            if ($user && password_verify($password, $user['password'])) {
                $_SESSION['admin_id'] = $user['id'];
                $_SESSION['admin_name'] = $user['username'];
                header("Location: dashboard.php");
                exit();
            } else {
                $error = "Invalid username or password.";
            }
        } catch (PDOException $e) {
            error_log($e->getMessage());
            $error = "A system error occurred. Please try again later.";
        }
    } else {
        $error = "Please fill in all fields.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - CanNova School</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#5D0E7F',
                        secondary: '#FFB800',
                    },
                    fontFamily: {
                        outfit: ['Outfit', 'sans-serif'],
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-gray-50 font-outfit h-screen flex items-center justify-center">

    <div class="max-w-md w-full px-6">
        <div class="text-center mb-10">
            <img src="../assets/img/WhatsApp Image 2026-04-27 at 21.48.15.jpeg" alt="Logo" class="h-24 mx-auto mb-6 bg-white p-2 rounded-2xl shadow-sm">
            <h1 class="text-3xl font-black text-primary tracking-tight">Admin <span class="text-secondary italic">Portal</span></h1>
            <p class="text-gray-400 mt-2 font-medium">Please sign in to your dashboard</p>
        </div>

        <div class="bg-white p-10 rounded-[2.5rem] shadow-2xl border border-gray-100">
            <?php if ($error): ?>
                <div class="bg-red-50 text-red-600 p-4 rounded-2xl mb-6 text-sm font-bold flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <form action="login.php" method="POST" class="space-y-6">
                <div class="space-y-2">
                    <label class="text-sm font-bold text-gray-700 ml-1">Username</label>
                    <input type="text" name="username" required placeholder="admin"
                        class="w-full px-5 py-4 rounded-2xl border border-gray-100 bg-gray-50 focus:ring-4 focus:ring-primary/5 focus:bg-white focus:border-primary outline-none transition-all">
                </div>
                <div class="space-y-2">
                    <label class="text-sm font-bold text-gray-700 ml-1">Password</label>
                    <input type="password" name="password" required placeholder="••••••••"
                        class="w-full px-5 py-4 rounded-2xl border border-gray-100 bg-gray-50 focus:ring-4 focus:ring-primary/5 focus:bg-white focus:border-primary outline-none transition-all">
                </div>
                
                <div class="pt-4">
                    <button type="submit" 
                        class="w-full bg-primary text-white py-4 rounded-2xl font-black text-lg hover:bg-opacity-95 shadow-xl hover:shadow-primary/20 transition-all flex items-center justify-center group">
                        Sign In
                        <svg class="w-6 h-6 ml-2 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                    </button>
                </div>
            </form>
        </div>

        <p class="text-center mt-8 text-gray-400 text-sm font-medium">
            &copy; <?php echo date('Y'); ?> CanNova International School. All Rights Reserved.
        </p>
    </div>

</body>
</html>
