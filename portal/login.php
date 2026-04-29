<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Portal Login - CanNova (CIS)</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#5D0E7F', // Deep Purple
                        secondary: '#FFB800', // Gold
                        dark: '#1E1B4B',
                    },
                    fontFamily: {
                        outfit: ['Outfit', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Outfit', sans-serif; }
        .tab-active { @apply border-b-4 border-primary text-primary font-bold; }
        .tab-inactive { @apply text-gray-400 font-medium hover:text-gray-600; }
    </style>
</head>
<body class="bg-gray-50 flex items-center justify-center min-h-screen p-4">

    <div class="max-w-5xl w-full bg-white rounded-[2rem] shadow-2xl overflow-hidden flex flex-col md:flex-row min-h-[600px]">
        <!-- Left Side: Image & Branding -->
        <div class="md:w-1/2 relative bg-primary p-12 text-white flex flex-col justify-between overflow-hidden">
            <!-- Decorative circle -->
            <div class="absolute -top-20 -left-20 w-64 h-64 bg-white/10 rounded-full blur-3xl"></div>
            
            <div class="relative z-10">
                <div class="flex items-center space-x-3 mb-12">
                    <img src="../assets/img/WhatsApp Image 2026-04-27 at 21.48.15.jpeg" alt="Logo" class="h-20 w-auto bg-white p-2 rounded-xl">
                    <span class="text-xl font-bold">CanNova <span class="text-secondary">International School (CIS)</span></span>
                </div>
                
                <h1 class="text-5xl font-extrabold leading-tight mb-6">
                    Your <span class="text-secondary">Future</span> <br> Starts Here.
                </h1>
                <p class="text-primary-100 text-lg opacity-80 leading-relaxed max-w-sm">
                    Access your student records, academic resources, and staff portal in one secure place.
                </p>
            </div>

            <div class="relative z-10 text-sm opacity-60">
                &copy; <?php echo date('Y'); ?> CanNova International School (CIS). All Rights Reserved.
            </div>
            
            <!-- Background Image Overlay -->
            <div class="absolute inset-0 opacity-20 pointer-events-none">
                <img src="../assets/img/home.jpeg" class="w-full h-full object-cover" alt="Background">
            </div>
        </div>

        <!-- Right Side: Login Form -->
        <div class="md:w-1/2 p-8 md:p-16 flex flex-col justify-center">
            <div class="text-center mb-10">
                <div id="real-time-clock" class="bg-gray-100 inline-block px-8 py-4 rounded-3xl mb-4 border border-gray-100 shadow-sm">
                    <div id="clock-time" class="text-3xl font-extrabold text-dark leading-none mb-1">--:--:-- --</div>
                    <div id="clock-date" class="text-[10px] font-bold text-gray-400 uppercase tracking-[0.2em]">--------, ----- --, ----</div>
                </div>
                <h2 class="text-3xl font-bold text-dark mb-2">Welcome Back</h2>
                <p class="text-gray-400">Sign in to your portal to continue</p>
            </div>

            <!-- Role Tabs -->
            <div class="flex border-b border-gray-100 mb-10">
                <button class="flex-1 pb-4 tab-active">STAFF</button>
                <button class="flex-1 pb-4 tab-inactive">STUDENT</button>
                <button class="flex-1 pb-4 tab-inactive">PARENT</button>
            </div>

            <!-- Form -->
            <form action="#" method="POST" class="space-y-6">
                <div class="space-y-2">
                    <label class="text-xs font-bold text-gray-400 uppercase tracking-widest">Email or ID Number</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-gray-400">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                        </span>
                        <input type="text" placeholder="Enter your credentials" 
                            class="w-full pl-12 pr-4 py-4 bg-gray-50 border border-gray-100 rounded-2xl focus:ring-2 focus:ring-primary focus:border-transparent outline-none transition-all">
                    </div>
                </div>

                <div class="space-y-2">
                    <div class="flex justify-between items-center">
                        <label class="text-xs font-bold text-gray-400 uppercase tracking-widest">Password</label>
                        <a href="#" class="text-xs font-bold text-primary hover:underline">Forgot?</a>
                    </div>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-gray-400">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                        </span>
                        <input type="password" placeholder="••••••••" 
                            class="w-full pl-12 pr-4 py-4 bg-gray-50 border border-gray-100 rounded-2xl focus:ring-2 focus:ring-primary focus:border-transparent outline-none transition-all">
                    </div>
                </div>

                <div class="flex items-center">
                    <input type="checkbox" id="remember" class="w-4 h-4 text-primary border-gray-300 rounded focus:ring-primary">
                    <label for="remember" class="ml-2 text-sm text-gray-500 font-medium">Remember me</label>
                </div>

                <button type="submit" class="w-full bg-primary text-white py-4 rounded-2xl font-bold text-lg hover:bg-opacity-90 transition-all shadow-xl shadow-primary/20 flex items-center justify-center group">
                    Sign In
                    <svg class="w-5 h-5 ml-2 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                </button>
            </form>
        </div>
    </div>

    <script>
        function updateClock() {
            const now = new Date();
            
            // Time formatting
            let hours = now.getHours();
            let minutes = now.getMinutes();
            let seconds = now.getSeconds();
            const ampm = hours >= 12 ? 'PM' : 'AM';
            
            hours = hours % 12;
            hours = hours ? hours : 12; // the hour '0' should be '12'
            minutes = minutes < 10 ? '0' + minutes : minutes;
            seconds = seconds < 10 ? '0' + seconds : seconds;
            hours = hours < 10 ? '0' + hours : hours;
            
            const timeString = `${hours}:${minutes}:${seconds} ${ampm}`;
            
            // Date formatting
            const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
            const dateString = now.toLocaleDateString('en-US', options);
            
            document.getElementById('clock-time').textContent = timeString;
            document.getElementById('clock-date').textContent = dateString;
        }

        setInterval(updateClock, 1000);
        updateClock(); // Initial call
    </script>

</body>
</html>
