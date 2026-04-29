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
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 mb-20">
            <!-- Gallery Item 1 -->
            <div class="group relative aspect-square overflow-hidden rounded-[2.5rem] bg-gray-200 shadow-md hover:shadow-2xl transition-all duration-500 border border-gray-100">
                <img src="assets/img/home.jpeg" alt="School Environment" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                <div class="absolute inset-0 bg-gradient-to-br from-primary/80 via-primary/70 to-dark/80 opacity-0 group-hover:opacity-100 transition-opacity duration-500 flex flex-col items-center justify-center p-8 text-center">
                    <div class="mb-4 text-secondary text-5xl group-hover:scale-125 transition-transform duration-500">
                        <i class="fas fa-building"></i>
                    </div>
                    <h3 class="text-white text-2xl font-black mb-2">Modern Campus</h3>
                    <p class="text-secondary text-sm font-bold uppercase tracking-widest">World-Class Environment</p>
                </div>
            </div>

            <!-- Gallery Item 2 -->
            <div class="group relative aspect-square overflow-hidden rounded-[2.5rem] bg-gray-200 shadow-md hover:shadow-2xl transition-all duration-500 border border-gray-100">
                <img src="assets/img/WhatsApp Image 2026-04-28 at 14.36.46.jpeg" alt="Learning Activity" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                <div class="absolute inset-0 bg-gradient-to-br from-primary/80 via-primary/70 to-dark/80 opacity-0 group-hover:opacity-100 transition-opacity duration-500 flex flex-col items-center justify-center p-8 text-center">
                    <div class="mb-4 text-secondary text-5xl group-hover:scale-125 transition-transform duration-500">
                        <i class="fas fa-chalkboard-user"></i>
                    </div>
                    <h3 class="text-white text-2xl font-black mb-2">Interactive Learning</h3>
                    <p class="text-secondary text-sm font-bold uppercase tracking-widest">Engaged Minds</p>
                </div>
            </div>

            <!-- Gallery Item 3 -->
            <div class="group relative aspect-square overflow-hidden rounded-[2.5rem] bg-gray-200 shadow-md hover:shadow-2xl transition-all duration-500 border border-gray-100">
                <img src="assets/img/WhatsApp Image 2026-04-28 at 14.36.42.jpeg" alt="Creative Arts" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                <div class="absolute inset-0 bg-gradient-to-br from-primary/80 via-primary/70 to-dark/80 opacity-0 group-hover:opacity-100 transition-opacity duration-500 flex flex-col items-center justify-center p-8 text-center">
                    <div class="mb-4 text-secondary text-5xl group-hover:scale-125 transition-transform duration-500">
                        <i class="fas fa-palette"></i>
                    </div>
                    <h3 class="text-white text-2xl font-black mb-2">Creative Expression</h3>
                    <p class="text-secondary text-sm font-bold uppercase tracking-widest">Arts & Culture</p>
                </div>
            </div>

            <!-- Gallery Item 4 -->
            <div class="group relative aspect-square overflow-hidden rounded-[2.5rem] bg-gray-200 shadow-md hover:shadow-2xl transition-all duration-500 border border-gray-100">
                <img src="assets/img/home.jpeg" alt="School Life" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                <div class="absolute inset-0 bg-gradient-to-br from-primary/80 via-primary/70 to-dark/80 opacity-0 group-hover:opacity-100 transition-opacity duration-500 flex flex-col items-center justify-center p-8 text-center">
                    <div class="mb-4 text-secondary text-5xl group-hover:scale-125 transition-transform duration-500">
                        <i class="fas fa-users"></i>
                    </div>
                    <h3 class="text-white text-2xl font-black mb-2">Student Life</h3>
                    <p class="text-secondary text-sm font-bold uppercase tracking-widest">Community & Friendship</p>
                </div>
            </div>
            
            <!-- Gallery Item 5 -->
            <div class="group relative aspect-square overflow-hidden rounded-[2.5rem] bg-gray-200 shadow-md hover:shadow-2xl transition-all duration-500 border border-gray-100">
                <img src="assets/img/WhatsApp Image 2026-04-28 at 14.36.46.jpeg" alt="Facilities" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                <div class="absolute inset-0 bg-gradient-to-br from-primary/80 via-primary/70 to-dark/80 opacity-0 group-hover:opacity-100 transition-opacity duration-500 flex flex-col items-center justify-center p-8 text-center">
                    <div class="mb-4 text-secondary text-5xl group-hover:scale-125 transition-transform duration-500">
                        <i class="fas fa-dumbbell"></i>
                    </div>
                    <h3 class="text-white text-2xl font-black mb-2">Athletic Facilities</h3>
                    <p class="text-secondary text-sm font-bold uppercase tracking-widest">Sports & Wellness</p>
                </div>
            </div>

            <!-- Gallery Item 6 -->
            <div class="group relative aspect-square overflow-hidden rounded-[2.5rem] bg-gray-200 shadow-md hover:shadow-2xl transition-all duration-500 border border-gray-100">
                <img src="assets/img/WhatsApp Image 2026-04-28 at 14.36.42.jpeg" alt="Events" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                <div class="absolute inset-0 bg-gradient-to-br from-primary/80 via-primary/70 to-dark/80 opacity-0 group-hover:opacity-100 transition-opacity duration-500 flex flex-col items-center justify-center p-8 text-center">
                    <div class="mb-4 text-secondary text-5xl group-hover:scale-125 transition-transform duration-500">
                        <i class="fas fa-star"></i>
                    </div>
                    <h3 class="text-white text-2xl font-black mb-2">Special Moments</h3>
                    <p class="text-secondary text-sm font-bold uppercase tracking-widest">Events & Celebrations</p>
                </div>
            </div>
        </div>

        <!-- CTA Section -->
        <div class="bg-gradient-to-r from-primary/10 to-secondary/10 rounded-[2.5rem] border-2 border-primary/20 p-12 md:p-16 text-center">
            <h3 class="text-3xl md:text-4xl font-black text-dark mb-4">Ready to Visit CanNova?</h3>
            <p class="text-lg text-gray-600 mb-8 max-w-2xl mx-auto">Experience our campus firsthand. Schedule a guided tour and see why CanNova International School is the choice of discerning families.</p>
            <div class="flex flex-col sm:flex-row justify-center gap-4">
                <a href="contact.php" class="bg-primary text-white px-12 py-4 rounded-full font-bold text-lg hover:bg-dark hover:shadow-2xl transition-all inline-flex items-center group">
                    <i class="fas fa-calendar-check mr-2"></i> Schedule a Tour
                </a>
                <a href="admissions.php" class="bg-white border-2 border-primary text-primary px-12 py-4 rounded-full font-bold text-lg hover:bg-primary hover:text-white hover:shadow-2xl transition-all inline-flex items-center group">
                    <i class="fas fa-clipboard-list mr-2"></i> Apply Now
                </a>
                <a href="https://www.instagram.com" target="_blank" class="bg-secondary text-primary px-12 py-4 rounded-full font-bold text-lg hover:shadow-2xl transition-all inline-flex items-center group">
                    <i class="fas fa-instagram mr-2"></i> Follow Us
                </a>
            </div>
        </div>
        
        <div class="mt-12 text-center">
            <p class="text-gray-500 italic text-sm">Follow us on social media @CanNovaSchool for daily updates and behind-the-scenes moments</p>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
