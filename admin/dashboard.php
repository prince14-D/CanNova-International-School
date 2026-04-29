<?php
// admin/dashboard.php
require_once 'auth_check.php';
require_once '../config/db.php';

// Fetch stats
try {
    $total_admissions = $pdo->query("SELECT COUNT(*) FROM admissions")->fetchColumn();
    $total_messages = $pdo->query("SELECT COUNT(*) FROM messages")->fetchColumn();
    
    // Get recent admissions
    $recent_admissions = $pdo->query("SELECT * FROM admissions ORDER BY created_at DESC LIMIT 5")->fetchAll();
} catch (PDOException $e) {
    error_log($e->getMessage());
    die("Error fetching dashboard data.");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - CanNova Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#5D0E7F',
                        secondary: '#FFB800',
                    },
                    fontFamily: { outfit: ['Outfit', 'sans-serif'] }
                }
            }
        }
    </script>
</head>
<body class="bg-gray-50 font-outfit min-h-screen flex">

    <!-- Sidebar -->
    <aside class="w-72 bg-primary text-white flex flex-col shadow-2xl">
        <div class="p-8 border-b border-white/10">
            <div class="flex items-center space-x-3">
                <img src="../assets/img/WhatsApp Image 2026-04-27 at 21.48.15.jpeg" class="h-10 w-auto bg-white p-1 rounded-lg">
                <span class="text-xl font-black tracking-tight">CIS Admin</span>
            </div>
        </div>
        
        <nav class="flex-1 p-6 space-y-2">
            <a href="dashboard.php" class="flex items-center space-x-3 bg-white/10 p-4 rounded-2xl font-bold transition-all">
                <i class="fas fa-th-large w-6 text-secondary"></i>
                <span>Dashboard</span>
            </a>
            <a href="view_admissions.php" class="flex items-center space-x-3 hover:bg-white/5 p-4 rounded-2xl font-semibold transition-all">
                <i class="fas fa-user-graduate w-6 text-secondary/50"></i>
                <span>Admissions</span>
            </a>
            <a href="view_messages.php" class="flex items-center space-x-3 hover:bg-white/5 p-4 rounded-2xl font-semibold transition-all">
                <i class="fas fa-envelope w-6 text-secondary/50"></i>
                <span>Messages</span>
            </a>
            <a href="../index.php" target="_blank" class="flex items-center space-x-3 hover:bg-white/5 p-4 rounded-2xl font-semibold transition-all">
                <i class="fas fa-external-link-alt w-6 text-secondary/50"></i>
                <span>View Website</span>
            </a>
        </nav>

        <div class="p-6 border-t border-white/10">
            <a href="logout.php" class="flex items-center space-x-3 text-red-300 hover:text-white p-4 rounded-2xl font-bold transition-all">
                <i class="fas fa-sign-out-alt w-6"></i>
                <span>Logout</span>
            </a>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 flex flex-col h-screen overflow-y-auto">
        <!-- Top Nav -->
        <header class="bg-white border-b border-gray-100 p-6 flex justify-between items-center sticky top-0 z-10">
            <h2 class="text-2xl font-black text-primary">Overview</h2>
            <div class="flex items-center space-x-4">
                <span class="text-gray-400 font-medium">Welcome back,</span>
                <span class="font-black text-dark uppercase tracking-wider"><?php echo $_SESSION['admin_name']; ?></span>
                <div class="w-10 h-10 bg-secondary text-primary rounded-full flex items-center justify-center font-black">
                    <?php echo strtoupper(substr($_SESSION['admin_name'], 0, 1)); ?>
                </div>
            </div>
        </header>

        <!-- Stats Grid -->
        <div class="p-8 space-y-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <!-- Stat Card 1 -->
                <div class="bg-white p-6 rounded-[2rem] shadow-sm border border-gray-100 flex items-center space-x-6">
                    <div class="w-16 h-16 bg-primary/5 text-primary rounded-2xl flex items-center justify-center text-2xl">
                        <i class="fas fa-user-graduate"></i>
                    </div>
                    <div>
                        <p class="text-gray-400 font-bold text-sm uppercase tracking-widest">Total Apps</p>
                        <h4 class="text-3xl font-black text-dark"><?php echo $total_admissions; ?></h4>
                    </div>
                </div>

                <!-- Stat Card 2 -->
                <div class="bg-white p-6 rounded-[2rem] shadow-sm border border-gray-100 flex items-center space-x-6">
                    <div class="w-16 h-16 bg-secondary/10 text-secondary rounded-2xl flex items-center justify-center text-2xl">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <div>
                        <p class="text-gray-400 font-bold text-sm uppercase tracking-widest">Messages</p>
                        <h4 class="text-3xl font-black text-dark"><?php echo $total_messages; ?></h4>
                    </div>
                </div>
            </div>

            <!-- Recent Admissions Table -->
            <div class="bg-white rounded-[2.5rem] shadow-sm border border-gray-100 overflow-hidden">
                <div class="p-8 border-b border-gray-50 flex justify-between items-center">
                    <h3 class="text-xl font-black text-dark">Recent Admissions</h3>
                    <a href="view_admissions.php" class="text-primary font-bold hover:text-secondary transition-colors">View All</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead class="bg-gray-50 text-gray-400 text-xs uppercase tracking-[0.2em] font-black">
                            <tr>
                                <th class="px-8 py-4">Student Name</th>
                                <th class="px-8 py-4">Class</th>
                                <th class="px-8 py-4">Parent</th>
                                <th class="px-8 py-4">Date</th>
                                <th class="px-8 py-4">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            <?php foreach ($recent_admissions as $app): ?>
                                <tr class="hover:bg-gray-50 transition-colors">
                                    <td class="px-8 py-5 font-bold text-dark"><?php echo $app['student_name']; ?></td>
                                    <td class="px-8 py-5"><span class="bg-primary/10 text-primary px-3 py-1 rounded-full text-xs font-bold"><?php echo $app['class']; ?></span></td>
                                    <td class="px-8 py-5 text-gray-500"><?php echo $app['parent_name']; ?></td>
                                    <td class="px-8 py-5 text-gray-400 text-sm"><?php echo date('M d, Y', strtotime($app['created_at'])); ?></td>
                                    <td class="px-8 py-5">
                                        <a href="../download_admission.php?id=<?php echo $app['id']; ?>" class="text-primary hover:text-secondary transition-colors"><i class="fas fa-file-download text-lg"></i></a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>

</body>
</html>
