<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CanNova International School (CIS) | Preparing Future Leaders Today</title>
    <link rel="icon" type="image/jpeg" href="assets/img/WhatsApp Image 2026-04-27 at 21.48.15.jpeg">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
    <!-- Swiper JS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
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
        .nav-link { @apply text-white/90 hover:text-secondary transition-colors duration-300 font-bold relative py-2 text-base uppercase tracking-[0.1em]; }
        .nav-link.active { @apply text-white font-black; }
        .nav-link.active::after { content: ''; @apply absolute bottom-0 left-0 w-full h-0.5 bg-secondary rounded-full; }
        .btn-primary { @apply bg-primary text-white px-6 py-2 rounded-full hover:bg-opacity-90 transition-all duration-300 shadow-lg hover:shadow-primary/30; }
        
        /* Sticky/Fixed Nav Effects */
        #main-header.scrolled { @apply bg-primary/95 backdrop-blur-md shadow-2xl py-2; }
        #main-header.scrolled #header-inner { @apply py-2; }
        #main-header.scrolled .logo-text { @apply scale-90 origin-left; }
    </style>
</head>
<body class="bg-white text-gray-900 m-0 p-0">

<!-- Top Bar -->
<div class="bg-primary text-white py-2 hidden md:block border-b border-white/10 relative z-[60]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex justify-between items-center text-[10px] uppercase tracking-widest font-bold">
        <div class="flex space-x-6">
            <span class="flex items-center"><i class="fas fa-phone-alt text-secondary mr-2"></i> (+231) 777-297-443</span>
            <span class="flex items-center"><i class="fas fa-envelope text-secondary mr-2"></i> info@cannova.edu.ng</span>
        </div>
        <div class="flex space-x-4 items-center">
            <span>Follow us:</span>
            <a href="https://www.facebook.com/profile.php?id=61574152070180" target="_blank" class="hover:text-secondary transition-colors"><i class="fab fa-facebook-f"></i></a>
            <a href="https://instagram.com" target="_blank" class="hover:text-secondary transition-colors"><i class="fab fa-instagram"></i></a>
            <a href="https://www.youtube.com/@Logic-ADemonstrationSchool" target="_blank" class="hover:text-secondary transition-colors"><i class="fab fa-youtube"></i></a>
            <a href="https://wa.me/231777297443" target="_blank" class="hover:text-secondary transition-colors"><i class="fab fa-whatsapp"></i></a>
        </div>
    </div>
</div>

<header class="fixed top-0 md:top-[38px] w-full z-50 bg-primary text-white transition-all duration-500 py-4" id="main-header">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center transition-all duration-500" id="header-inner">
            <a href="index.php" class="flex items-center space-x-4 hover:opacity-90 transition-opacity logo-text">
                <img src="assets/img/WhatsApp Image 2026-04-27 at 21.48.15.jpeg" alt="Logo" class="h-14 md:h-16 w-auto bg-white p-1 rounded-lg">
                <div class="hidden sm:block">
                    <span class="text-2xl font-black tracking-tighter block leading-none">CanNova</span>
                    <span class="text-[10px] font-black text-secondary uppercase tracking-[0.25em] opacity-90">International School (CIS)</span>
                </div>
            </a>
            
            <nav class="hidden lg:flex space-x-8 items-center">
                <a href="index.php" class="nav-link <?php echo $current_page == 'index.php' ? 'active' : ''; ?>">Home</a>
                <a href="about.php" class="nav-link <?php echo $current_page == 'about.php' ? 'active' : ''; ?>">About</a>
                <a href="director.php" class="nav-link <?php echo $current_page == 'director.php' ? 'active' : ''; ?>">Director</a>
                <a href="academic.php" class="nav-link <?php echo $current_page == 'academic.php' ? 'active' : ''; ?>">Academic</a>
                <a href="admissions.php" class="nav-link <?php echo $current_page == 'admissions.php' ? 'active' : ''; ?>">Admission</a>
                <a href="gallery.php" class="nav-link <?php echo $current_page == 'gallery.php' ? 'active' : ''; ?>">Gallery</a>
                <a href="contact.php" class="nav-link <?php echo $current_page == 'contact.php' ? 'active' : ''; ?>">Contact</a>
                <a href="https://portal.logicatschool.com/login.php" target="_blank" class="bg-secondary text-primary px-8 py-3 rounded-full font-black hover:bg-white hover:text-primary transition-all shadow-xl text-base uppercase tracking-wider">E-Portal</a>
            </nav>

            <div class="lg:hidden flex items-center space-x-4">
                <a href="https://portal.logicatschool.com/login.php" target="_blank" class="bg-secondary text-primary px-4 py-1.5 rounded-full font-bold text-sm">E-Portal</a>
                <button id="mobile-menu-btn" class="text-white focus:outline-none p-2">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path></svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Menu -->
    <div id="mobile-menu" class="hidden lg:hidden bg-primary border-t border-white/10 overflow-hidden transition-all duration-300">
        <div class="px-4 py-6 space-y-4">
            <a href="index.php" class="block py-2 text-lg font-semibold <?php echo $current_page == 'index.php' ? 'text-secondary' : 'text-white'; ?>">Home</a>
            <a href="about.php" class="block py-2 text-lg font-semibold <?php echo $current_page == 'about.php' ? 'text-secondary' : 'text-white'; ?>">About</a>
            <a href="director.php" class="block py-2 text-lg font-semibold <?php echo $current_page == 'director.php' ? 'text-secondary' : 'text-white'; ?>">Director</a>
            <a href="academic.php" class="block py-2 text-lg font-semibold <?php echo $current_page == 'academic.php' ? 'text-secondary' : 'text-white'; ?>">Academic</a>
            <a href="admissions.php" class="block py-2 text-lg font-semibold <?php echo $current_page == 'admissions.php' ? 'text-secondary' : 'text-white'; ?>">Admission</a>
            <a href="gallery.php" class="block py-2 text-lg font-semibold <?php echo $current_page == 'gallery.php' ? 'text-secondary' : 'text-white'; ?>">Gallery</a>
            <a href="contact.php" class="block py-2 text-lg font-semibold <?php echo $current_page == 'contact.php' ? 'text-secondary' : 'text-white'; ?>">Contact</a>
        </div>
    </div>
</header>

<script>
    const btn = document.getElementById('mobile-menu-btn');
    const menu = document.getElementById('mobile-menu');
    btn.addEventListener('click', () => {
        menu.classList.toggle('hidden');
    });

    // Header scroll effect
    window.addEventListener('scroll', () => {
        const header = document.getElementById('main-header');
        if (window.scrollY > 50) {
            header.classList.add('scrolled');
            header.style.top = '0';
        } else {
            header.classList.remove('scrolled');
            if (window.innerWidth >= 768) {
                header.style.top = '38px';
            } else {
                header.style.top = '0';
            }
        }
    });

    // Initial check for scroll
    if (window.scrollY > 50) {
        document.getElementById('main-header').classList.add('scrolled');
        document.getElementById('main-header').style.top = '0';
    }
</script>

<main class="pt-24 md:pt-36">
