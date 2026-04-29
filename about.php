<?php include 'includes/header.php'; ?>

<!-- Page Hero -->
<section class="relative py-32 overflow-hidden m-0 mt-[-42px]">
    <!-- Background Image with Overlay -->
    <div class="absolute inset-0 z-0">
        <img src="assets/img/home.jpeg" alt="About Banner" class="w-full h-full object-cover">
        <div class="absolute inset-0 bg-primary/90 mix-blend-multiply"></div>
        <div class="absolute inset-0 bg-gradient-to-b from-primary/50 to-primary"></div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center text-white pt-20 md:pt-28">
        <span class="inline-block bg-secondary/20 text-secondary px-4 py-1 rounded-full font-bold text-xs uppercase tracking-widest mb-6">Who We Are</span>
        <h1 class="text-5xl md:text-6xl font-black mb-6 tracking-tight">Our Story, <span class="text-secondary italic">Leadership</span> & Purpose</h1>
        <p class="text-xl text-primary-100 max-w-3xl mx-auto opacity-90 font-medium">Building the foundations of future leadership through excellence in early childhood education, values-based learning, and dedicated guidance for every child.</p>
        <div class="flex flex-col sm:flex-row justify-center gap-4 mt-10">
            <a href="admissions.php" class="bg-secondary text-primary px-10 py-4 rounded-full font-black text-lg hover:shadow-2xl transition-all">Apply for Admission</a>
            <a href="contact.php" class="bg-white/10 backdrop-blur-md border-2 border-white/30 text-white px-10 py-4 rounded-full font-bold text-lg hover:bg-white/20 transition-all">Talk to Us</a>
        </div>
    </div>
</section>

<!-- Mission & Vision -->
<section class="py-24 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid md:grid-cols-2 gap-12">
            <!-- Mission Card -->
            <div class="bg-gray-50 p-10 rounded-[2.5rem] border border-gray-100 shadow-sm hover:shadow-xl transition-all duration-500 group">
                <div class="w-16 h-16 bg-primary text-secondary rounded-2xl flex items-center justify-center mb-8 transform group-hover:rotate-6 transition-transform">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                </div>
                <h2 class="text-3xl font-bold text-dark mb-6">Our Mission</h2>
                <p class="text-gray-600 leading-relaxed text-lg">
                    To provide a nurturing, high-quality international education that fosters critical thinking, creativity, and a lifelong love for learning in every child.
                </p>
            </div>
            
            <!-- Vision Card -->
            <div class="bg-gray-50 p-10 rounded-[2.5rem] border border-gray-100 shadow-sm hover:shadow-xl transition-all duration-500 group">
                <div class="w-16 h-16 bg-secondary text-primary rounded-2xl flex items-center justify-center mb-8 transform group-hover:-rotate-6 transition-transform">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                </div>
                <h2 class="text-3xl font-bold text-dark mb-6">Our Vision</h2>
                <p class="text-gray-600 leading-relaxed text-lg">
                    To be the leading early childhood education provider in the region, recognized for developing confident, globally-minded, and responsible future leaders.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Core Values -->
<section class="py-24 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-bold text-dark mb-4">Our Core Values</h2>
            <p class="text-gray-500 max-w-xl mx-auto italic">The pillars that define the CanNova experience.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            <!-- Value 1 -->
            <div class="bg-white p-8 rounded-3xl text-center shadow-sm hover:-translate-y-2 transition-all duration-300">
                <div class="w-14 h-14 bg-primary/10 text-primary rounded-full flex items-center justify-center mx-auto mb-6 font-bold text-xl">01</div>
                <h3 class="text-2xl font-black text-dark mb-3">Excellence</h3>
                <p class="text-gray-500 text-lg leading-relaxed">We strive for the highest standards in everything we do.</p>
            </div>
            <!-- Value 2 -->
            <div class="bg-white p-8 rounded-3xl text-center shadow-sm hover:-translate-y-2 transition-all duration-300">
                <div class="w-14 h-14 bg-secondary/10 text-secondary rounded-full flex items-center justify-center mx-auto mb-6 font-bold text-xl">02</div>
                <h3 class="text-2xl font-black text-dark mb-3">Integrity</h3>
                <p class="text-gray-500 text-lg leading-relaxed">Honesty and transparency are at our core.</p>
            </div>
            <!-- Value 3 -->
            <div class="bg-white p-8 rounded-3xl text-center shadow-sm hover:-translate-y-2 transition-all duration-300">
                <div class="w-14 h-14 bg-primary/10 text-primary rounded-full flex items-center justify-center mx-auto mb-6 font-bold text-xl">03</div>
                <h3 class="text-2xl font-black text-dark mb-3">Creativity</h3>
                <p class="text-gray-500 text-lg leading-relaxed">We encourage innovation and out-of-the-box thinking.</p>
            </div>
            <!-- Value 4 -->
            <div class="bg-white p-8 rounded-3xl text-center shadow-sm hover:-translate-y-2 transition-all duration-300">
                <div class="w-14 h-14 bg-secondary/10 text-secondary rounded-full flex items-center justify-center mx-auto mb-6 font-bold text-xl">04</div>
                <h3 class="text-2xl font-black text-dark mb-3">Empathy</h3>
                <p class="text-gray-500 text-lg leading-relaxed">We nurture kindness and respect for others.</p>
            </div>
        </div>
        
    </div>
</section>

<!-- Leadership Section -->
<section class="py-24 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-black text-dark mb-4">Our Leadership</h2>
            <p class="text-gray-500 max-w-2xl mx-auto italic">Meet the people guiding CanNova International School with vision and integrity.</p>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            <div class="bg-gray-50 rounded-3xl p-8 text-center border border-gray-100 hover:shadow-xl transition-all duration-300">
                <img src="assets/img/CIS-propritor.png" alt="Proprietor" class="w-28 h-28 rounded-full mx-auto mb-5 object-cover border-4 border-primary/10">
                <h3 class="text-lg font-black text-dark">Mr. Jacob G. Madehdou</h3>
                <p class="text-primary font-bold text-sm uppercase tracking-widest mt-2">Proprietor</p>
            </div>
            <div class="bg-gray-50 rounded-3xl p-8 text-center border border-gray-100 hover:shadow-xl transition-all duration-300">
                <img src="assets/img/CIS-Principal.png" alt="Principal" class="w-28 h-28 rounded-full mx-auto mb-5 object-cover border-4 border-primary/10">
                <h3 class="text-lg font-black text-dark">Mr. Beyan Mulbah</h3>
                <p class="text-primary font-bold text-sm uppercase tracking-widest mt-2">Principal</p>
            </div>
            <div class="bg-gray-50 rounded-3xl p-8 text-center border border-gray-100 hover:shadow-xl transition-all duration-300">
                <img src="assets/img/CIS-Vprincipal.png" alt="Vice Principal" class="w-28 h-28 rounded-full mx-auto mb-5 object-cover border-4 border-primary/10">
                <h3 class="text-lg font-black text-dark">Miss Muahn Joyce Bodah</h3>
                <p class="text-primary font-bold text-sm uppercase tracking-widest mt-2">Vice Principal</p>
            </div>
            <div class="bg-gray-50 rounded-3xl p-8 text-center border border-gray-100 hover:shadow-xl transition-all duration-300">
                <img src="assets/img/CIS-Registrar.png" alt="Registrar" class="w-28 h-28 rounded-full mx-auto mb-5 object-cover border-4 border-primary/10">
                <h3 class="text-lg font-black text-dark">Mr. Oliver Nyemah</h3>
                <p class="text-primary font-bold text-sm uppercase tracking-widest mt-2">Registrar</p>
            </div>
        </div>
    </div>
</section>

<!-- Team Section -->
<section class="py-24 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-black text-dark mb-4">Our Team</h2>
            <p class="text-gray-500 max-w-2xl mx-auto italic">From classrooms to administration, our team works together to nurture every learner.</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="bg-white rounded-[2.5rem] p-10 shadow-sm border border-gray-100 hover:shadow-xl transition-all duration-300">
                <div class="w-14 h-14 bg-primary/10 text-primary rounded-2xl flex items-center justify-center mb-6"><i class="fas fa-chalkboard-teacher text-xl"></i></div>
                <h3 class="text-2xl font-black text-dark mb-3">Teaching Team</h3>
                <p class="text-gray-500">Experienced and caring educators committed to strong academic foundations and child-centered learning.</p>
            </div>
            <div class="bg-white rounded-[2.5rem] p-10 shadow-sm border border-gray-100 hover:shadow-xl transition-all duration-300">
                <div class="w-14 h-14 bg-secondary/10 text-secondary rounded-2xl flex items-center justify-center mb-6"><i class="fas fa-user-shield text-xl"></i></div>
                <h3 class="text-2xl font-black text-dark mb-3">Administrative Team</h3>
                <p class="text-gray-500">A dependable operations team ensuring smooth communication, admissions, and student record management.</p>
            </div>
            <div class="bg-white rounded-[2.5rem] p-10 shadow-sm border border-gray-100 hover:shadow-xl transition-all duration-300">
                <div class="w-14 h-14 bg-primary/10 text-primary rounded-2xl flex items-center justify-center mb-6"><i class="fas fa-hands-helping text-xl"></i></div>
                <h3 class="text-2xl font-black text-dark mb-3">Student Support Team</h3>
                <p class="text-gray-500">Focused on student wellbeing, safety, discipline, and positive personal development in every school day.</p>
            </div>
        </div>
        <div class="mt-14 text-center">
            <a href="index.php" class="inline-flex items-center text-primary font-bold hover:text-secondary transition-colors group">
                <svg class="w-5 h-5 mr-2 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                Back to Home
            </a>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
