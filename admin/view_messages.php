<?php
// admin/view_messages.php
require_once 'auth_check.php';
require_once '../config/db.php';

try {
    $stmt = $pdo->query("SELECT * FROM messages ORDER BY created_at DESC");
    $messages = $stmt->fetchAll();
} catch (PDOException $e) {
    error_log($e->getMessage());
    die("Error fetching messages.");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Messages - CanNova Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: { primary: '#5D0E7F', secondary: '#FFB800' },
                    fontFamily: { outfit: ['Outfit', 'sans-serif'] }
                }
            }
        }
    </script>
</head>
<body class="bg-gray-50 font-outfit min-h-screen flex">

    <!-- Sidebar (Same as dashboard) -->
    <aside class="w-72 bg-primary text-white flex flex-col shadow-2xl">
        <div class="p-8 border-b border-white/10">
            <div class="flex items-center space-x-3">
                <img src="../assets/img/WhatsApp Image 2026-04-27 at 21.48.15.jpeg" class="h-10 w-auto bg-white p-1 rounded-lg">
                <span class="text-xl font-black tracking-tight">CIS Admin</span>
            </div>
        </div>
        <nav class="flex-1 p-6 space-y-2">
            <a href="dashboard.php" class="flex items-center space-x-3 hover:bg-white/5 p-4 rounded-2xl font-semibold transition-all">
                <i class="fas fa-th-large w-6 text-secondary/50"></i>
                <span>Dashboard</span>
            </a>
            <a href="view_admissions.php" class="flex items-center space-x-3 hover:bg-white/5 p-4 rounded-2xl font-semibold transition-all">
                <i class="fas fa-user-graduate w-6 text-secondary/50"></i>
                <span>Admissions</span>
            </a>
            <a href="view_messages.php" class="flex items-center space-x-3 bg-white/10 p-4 rounded-2xl font-bold transition-all">
                <i class="fas fa-envelope w-6 text-secondary"></i>
                <span>Messages</span>
            </a>
        </nav>
        <div class="p-6 border-t border-white/10">
            <a href="logout.php" class="flex items-center space-x-3 text-red-300 hover:text-white p-4 rounded-2xl font-bold transition-all">
                <i class="fas fa-sign-out-alt w-6"></i>
                <span>Logout</span>
            </a>
        </div>
    </aside>

    <main class="flex-1 flex flex-col h-screen overflow-y-auto">
        <header class="bg-white border-b border-gray-100 p-6 sticky top-0 z-10 flex justify-between items-center">
            <h2 class="text-2xl font-black text-primary">Inquiries</h2>
            <div class="text-sm text-gray-400 font-bold uppercase tracking-widest">Total: <?php echo count($messages); ?></div>
        </header>

        <div class="p-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <?php foreach ($messages as $msg): ?>
                    <div class="bg-white p-8 rounded-[2.5rem] shadow-sm border border-gray-100 hover:shadow-xl transition-all flex flex-col">
                        <div class="flex justify-between items-start mb-6">
                            <div class="w-12 h-12 bg-primary/5 text-primary rounded-2xl flex items-center justify-center text-xl">
                                <i class="fas fa-user"></i>
                            </div>
                            <span class="text-[10px] font-black text-gray-300 uppercase tracking-widest"><?php echo date('M d', strtotime($msg['created_at'])); ?></span>
                        </div>
                        <h4 class="text-xl font-black text-dark mb-1"><?php echo $msg['name']; ?></h4>
                        <p class="text-primary font-bold text-sm mb-6"><?php echo $msg['email']; ?></p>
                        <div class="bg-gray-50 p-6 rounded-2xl flex-1">
                            <p class="text-gray-500 italic leading-relaxed text-sm">"<?php echo nl2br($msg['message']); ?>"</p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            
            <?php if (count($messages) == 0): ?>
                <div class="text-center py-20">
                    <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-inbox text-3xl text-gray-300"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-400">No messages yet.</h3>
                </div>
            <?php endif; ?>
        </div>
    </main>

</body>
</html>
