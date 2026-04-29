<?php include 'includes/header.php'; ?>

<!-- Page Hero -->
<section class="relative py-32 overflow-hidden m-0 mt-[-42px]">
    <!-- Background Image with Overlay -->
    <div class="absolute inset-0 z-0">
        <img src="assets/img/home.jpeg" alt="Gallery Banner" class="w-full h-full object-cover">
        <div class="absolute inset-0 bg-primary/90 mix-blend-multiply"></div>
        <div class="absolute inset-0 bg-gradient-to-b from-primary/50 to-primary"></div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10 text-white pt-20 md:pt-28">
        <span class="inline-block bg-secondary/20 text-secondary px-4 py-1 rounded-full font-bold text-xs uppercase tracking-widest mb-6">Visual Tour</span>
        <h1 class="text-5xl md:text-6xl font-black mb-6 tracking-tight">Campus <span class="text-secondary italic">Gallery</span></h1>
        <p class="text-xl text-primary-100 max-w-2xl mx-auto opacity-90 font-medium leading-relaxed">Explore the beauty and vibrancy of CanNova International School through our visual journey. Discover world-class facilities, engaged learners, and the vibrant community that makes CIS special.</p>
        <div class="flex flex-col sm:flex-row justify-center gap-4 mt-10">
            <a href="#gallery-grid" class="bg-secondary text-primary px-10 py-4 rounded-full font-black text-lg hover:shadow-2xl transition-all">View Gallery</a>
            <a href="contact.php" class="bg-white/10 backdrop-blur-md border-2 border-white/30 text-white px-10 py-4 rounded-full font-bold text-lg hover:bg-white/20 transition-all">Schedule a Visit</a>
        </div>
    </div>
</section>

<!-- Gallery Introduction Section -->
<section class="py-20 bg-white">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <span class="inline-block bg-primary/10 text-primary px-4 py-1 rounded-full font-bold text-xs uppercase tracking-widest mb-4">Photo Gallery</span>
        <h2 class="text-4xl md:text-5xl font-black text-dark mb-6">Experience CanNova</h2>
        <p class="text-xl text-gray-600 font-medium">Our photo gallery showcases the vibrant life, learning experiences, and community spirit that define CanNova International School. From modern facilities to engaging classrooms, see what makes us unique.</p>
    </div>
</section>

<!-- Gallery Grid -->
<section class="py-24 bg-gradient-to-br from-gray-50 via-white to-gray-50" id="gallery-grid">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- Gallery Item 1 -->
            <div class="group relative aspect-square overflow-hidden rounded-[2.5rem] bg-gray-200 shadow-sm hover:shadow-2xl transition-all duration-500">
                <img src="assets/img/home.jpeg" alt="School Environment" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                <div class="absolute inset-0 bg-primary/60 opacity-0 group-hover:opacity-100 transition-opacity duration-500 flex flex-col items-center justify-center p-8 text-center">
                    <h3 class="text-white text-2xl font-bold mb-2">Modern Campus</h3>
                    <p class="text-secondary text-sm font-bold uppercase tracking-widest">Environment</p>
                </div>
            </div>

            <!-- Gallery Item 2 -->
            <div class="group relative aspect-square overflow-hidden rounded-[2.5rem] bg-gray-200 shadow-sm hover:shadow-2xl transition-all duration-500">
                <img src="assets/img/WhatsApp Image 2026-04-28 at 14.36.46.jpeg" alt="Learning Activity" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                <div class="absolute inset-0 bg-primary/60 opacity-0 group-hover:opacity-100 transition-opacity duration-500 flex flex-col items-center justify-center p-8 text-center">
                    <h3 class="text-white text-2xl font-bold mb-2">Active Learning</h3>
                    <p class="text-secondary text-sm font-bold uppercase tracking-widest">Education</p>
                </div>
            </div>

            <!-- Gallery Item 3 -->
            <div class="group relative aspect-square overflow-hidden rounded-[2.5rem] bg-gray-200 shadow-sm hover:shadow-2xl transition-all duration-500">
                <img src="assets/img/WhatsApp Image 2026-04-28 at 14.36.42.jpeg" alt="Creative Arts" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                <div class="absolute inset-0 bg-primary/60 opacity-0 group-hover:opacity-100 transition-opacity duration-500 flex flex-col items-center justify-center p-8 text-center">
                    <h3 class="text-white text-2xl font-bold mb-2">Creative Minds</h3>
                    <p class="text-secondary text-sm font-bold uppercase tracking-widest">Arts & Culture</p>
                </div>
            </div>

            <!-- More items using existing placeholders or images -->
            <div class="group relative aspect-square overflow-hidden rounded-[2.5rem] bg-gray-200 shadow-sm hover:shadow-2xl transition-all duration-500">
                <img src="assets/img/home.jpeg" alt="School Life" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700 grayscale hover:grayscale-0">
                <div class="absolute inset-0 bg-primary/60 opacity-0 group-hover:opacity-100 transition-opacity duration-500 flex flex-col items-center justify-center p-8 text-center">
                    <h3 class="text-white text-2xl font-bold mb-2">Student Life</h3>
                    <p class="text-secondary text-sm font-bold uppercase tracking-widest">Community</p>
                </div>
            </div>
            
            <div class="group relative aspect-square overflow-hidden rounded-[2.5rem] bg-gray-200 shadow-sm hover:shadow-2xl transition-all duration-500">
                <img src="assets/img/WhatsApp Image 2026-04-28 at 14.36.46.jpeg" alt="Facilities" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                <div class="absolute inset-0 bg-primary/60 opacity-0 group-hover:opacity-100 transition-opacity duration-500 flex flex-col items-center justify-center p-8 text-center">
                    <h3 class="text-white text-2xl font-bold mb-2">World-Class Facilities</h3>
                    <p class="text-secondary text-sm font-bold uppercase tracking-widest">Infrastructure</p>
                </div>
            </div>

            <div class="group relative aspect-square overflow-hidden rounded-[2.5rem] bg-gray-200 shadow-sm hover:shadow-2xl transition-all duration-500">
                <img src="assets/img/WhatsApp Image 2026-04-28 at 14.36.42.jpeg" alt="Fun Moments" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                <div class="absolute inset-0 bg-primary/60 opacity-0 group-hover:opacity-100 transition-opacity duration-500 flex flex-col items-center justify-center p-8 text-center">
                    <h3 class="text-white text-2xl font-bold mb-2">Happy Moments</h3>
                    <p class="text-secondary text-sm font-bold uppercase tracking-widest">Social</p>
                </div>
            </div>
        </div>

        <div class="mt-20 text-center">
            <p class="text-gray-400 mb-8 italic">Follow us on social media for more updates.</p>
            <a href="contact.php" class="btn-primary !px-12 !py-4 text-lg inline-block">Schedule a School Visit</a>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
