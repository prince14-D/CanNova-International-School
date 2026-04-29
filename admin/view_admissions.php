<?php
// admin/view_admissions.php
require_once 'auth_check.php';
require_once '../config/db.php';

try {
    $stmt = $pdo->query("SELECT * FROM admissions ORDER BY created_at DESC");
    $admissions = $stmt->fetchAll();
} catch (PDOException $e) {
    error_log($e->getMessage());
    die("Error fetching admissions.");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Admissions - CanNova Admin</title>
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
            <a href="view_admissions.php" class="flex items-center space-x-3 bg-white/10 p-4 rounded-2xl font-bold transition-all">
                <i class="fas fa-user-graduate w-6 text-secondary"></i>
                <span>Admissions</span>
            </a>
            <a href="view_messages.php" class="flex items-center space-x-3 hover:bg-white/5 p-4 rounded-2xl font-semibold transition-all">
                <i class="fas fa-envelope w-6 text-secondary/50"></i>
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
            <h2 class="text-2xl font-black text-primary">Student Admissions</h2>
            <div class="text-sm text-gray-400 font-bold uppercase tracking-widest">Total: <?php echo count($admissions); ?></div>
        </header>

        <div class="p-8">
            <div class="bg-white rounded-[2.5rem] shadow-sm border border-gray-100 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead class="bg-gray-50 text-gray-400 text-xs uppercase tracking-[0.2em] font-black">
                            <tr>
                                <th class="px-8 py-4 text-center">ID</th>
                                <th class="px-8 py-4">Student</th>
                                <th class="px-8 py-4">DOB</th>
                                <th class="px-8 py-4">Gender</th>
                                <th class="px-8 py-4">Parent</th>
                                <th class="px-8 py-4">Phone</th>
                                <th class="px-8 py-4">Class</th>
                                <th class="px-8 py-4">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            <?php foreach ($admissions as $app): ?>
                                <tr class="hover:bg-gray-50 transition-colors">
                                    <td class="px-8 py-5 text-gray-400 font-bold text-center">#<?php echo $app['id']; ?></td>
                                    <td class="px-8 py-5 font-bold text-dark"><?php echo $app['student_name']; ?></td>
                                    <td class="px-8 py-5 text-gray-500"><?php echo $app['dob']; ?></td>
                                    <td class="px-8 py-5 text-gray-500"><?php echo $app['gender']; ?></td>
                                    <td class="px-8 py-5 font-medium text-dark"><?php echo $app['parent_name']; ?></td>
                                    <td class="px-8 py-5 text-gray-500 font-mono"><?php echo $app['phone']; ?></td>
                                    <td class="px-8 py-5"><span class="bg-secondary/10 text-primary px-3 py-1 rounded-full text-xs font-black uppercase"><?php echo $app['class']; ?></span></td>
                                    <td class="px-8 py-5">
                                        <a href="../download_admission.php?id=<?php echo $app['id']; ?>" class="bg-primary/5 text-primary p-2 rounded-xl hover:bg-primary hover:text-white transition-all">
                                            <i class="fas fa-eye"></i>
                                        </a>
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
