<?php include 'includes/header.php'; ?>

<!-- Page Hero -->
<section class="relative py-32 overflow-hidden m-0 mt-[-42px]">
    <!-- Background Image with Overlay -->
    <div class="absolute inset-0 z-0">
        <img src="assets/img/home.jpeg" alt="Academic Banner" class="w-full h-full object-cover">
        <div class="absolute inset-0 bg-primary/90 mix-blend-multiply"></div>
        <div class="absolute inset-0 bg-gradient-to-b from-primary/50 to-primary"></div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center text-white pt-20 md:pt-28">
        <span class="inline-block bg-secondary/20 text-secondary px-4 py-1 rounded-full font-bold text-xs uppercase tracking-widest mb-6">World-Class Education</span>
        <h1 class="text-5xl md:text-6xl font-black mb-6 tracking-tight">Academic <span class="text-secondary italic">Excellence & Innovation</span></h1>
        <p class="text-xl text-primary-100 max-w-3xl mx-auto opacity-90 font-medium">A world-class curriculum designed to inspire curiosity, foster critical thinking, and cultivate leadership from the very first step.</p>
        <div class="flex flex-col sm:flex-row justify-center gap-4 mt-10">
            <a href="#programs" class="bg-secondary text-primary px-10 py-4 rounded-full font-black text-lg hover:shadow-2xl transition-all">Explore Programs</a>
            <a href="contact.php" class="bg-white/10 backdrop-blur-md border-2 border-white/30 text-white px-10 py-4 rounded-full font-bold text-lg hover:bg-white/20 transition-all">Contact Administration</a>
        </div>
        <div class="flex flex-col sm:flex-row justify-center gap-4 mt-6">
            <a href="assets/pdf/brochure.pdf" target="_blank" class="inline-flex items-center justify-center text-white hover:text-secondary transition-colors group">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                Download Brochure
            </a>
            <a href="assets/pdf/information-sheet.pdf" target="_blank" class="inline-flex items-center justify-center text-white hover:text-secondary transition-colors group">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4v.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                Information Sheet
            </a>
        </div>
    </div>
</section>

<!-- Programs Grid -->
<section class="py-24 bg-white" id="programs">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-3 gap-10">
            <!-- Program 1 -->
            <div class="bg-white rounded-[2.5rem] overflow-hidden shadow-sm hover:shadow-2xl transition-all duration-500 border border-gray-100 flex flex-col h-full group">
                <div class="h-64 relative overflow-hidden">
                    <img src="assets/img/home.jpeg" alt="Nursery" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                    <div class="absolute top-6 left-6 bg-secondary text-primary px-4 py-1.5 rounded-full font-bold text-xs uppercase tracking-widest shadow-lg">Early Years</div>
                </div>
                <div class="p-10 flex flex-col flex-grow">
                    <h3 class="text-2xl font-bold text-dark mb-4">Nursery School</h3>
                    <p class="text-gray-500 mb-8 flex-grow">Focusing on sensory development, motor skills, and social interaction in a playful environment.</p>
                    <ul class="space-y-3 mb-8 text-sm font-medium text-gray-400">
                        <li class="flex items-center"><svg class="w-4 h-4 mr-2 text-primary" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg> Creative Play</li>
                        <li class="flex items-center"><svg class="w-4 h-4 mr-2 text-primary" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg> Social Skills</li>
                    </ul>
                    <a href="admissions.php" class="text-primary font-bold hover:text-secondary transition-colors inline-flex items-center group">
                        Learn More <svg class="w-5 h-5 ml-2 group-hover:translate-x-1 transition-all" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                    </a>
                </div>
            </div>

            <!-- Program 2 -->
            <div class="bg-white rounded-[2.5rem] overflow-hidden shadow-sm hover:shadow-2xl transition-all duration-500 border border-gray-100 flex flex-col h-full group">
                <div class="h-64 relative overflow-hidden">
                    <img src="assets/img/WhatsApp Image 2026-04-28 at 14.36.46.jpeg" alt="Pre-K" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                    <div class="absolute top-6 left-6 bg-primary text-white px-4 py-1.5 rounded-full font-bold text-xs uppercase tracking-widest shadow-lg">Pre-Primary</div>
                </div>
                <div class="p-10 flex flex-col flex-grow">
                    <h3 class="text-2xl font-bold text-dark mb-4">Pre-Kindergarten</h3>
                    <p class="text-gray-500 mb-8 flex-grow">Introducing basic literacy, numeracy, and environmental awareness through structured discovery.</p>
                    <ul class="space-y-3 mb-8 text-sm font-medium text-gray-400">
                        <li class="flex items-center"><svg class="w-4 h-4 mr-2 text-primary" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg> Literacy Development</li>
                        <li class="flex items-center"><svg class="w-4 h-4 mr-2 text-primary" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg> Basic Math</li>
                    </ul>
                    <a href="admissions.php" class="text-primary font-bold hover:text-secondary transition-colors inline-flex items-center group">
                        Learn More <svg class="w-5 h-5 ml-2 group-hover:translate-x-1 transition-all" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                    </a>
                </div>
            </div>

            <!-- Program 3 -->
            <div class="bg-white rounded-[2.5rem] overflow-hidden shadow-sm hover:shadow-2xl transition-all duration-500 border border-gray-100 flex flex-col h-full group">
                <div class="h-64 relative overflow-hidden">
                    <img src="assets/img/WhatsApp Image 2026-04-28 at 14.36.42.jpeg" alt="Primary" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                    <div class="absolute top-6 left-6 bg-secondary text-primary px-4 py-1.5 rounded-full font-bold text-xs uppercase tracking-widest shadow-lg">Primary</div>
                </div>
                <div class="p-10 flex flex-col flex-grow">
                    <h3 class="text-2xl font-bold text-dark mb-4">Primary School</h3>
                    <p class="text-gray-500 mb-8 flex-grow">A robust international curriculum building core academic competence and leadership values.</p>
                    <ul class="space-y-3 mb-8 text-sm font-medium text-gray-400">
                        <li class="flex items-center"><svg class="w-4 h-4 mr-2 text-primary" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg> Global Perspective</li>
                        <li class="flex items-center"><svg class="w-4 h-4 mr-2 text-primary" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg> Advanced Science</li>
                    </ul>
                    <a href="admissions.php" class="text-primary font-bold hover:text-secondary transition-colors inline-flex items-center group">
                        Learn More <svg class="w-5 h-5 ml-2 group-hover:translate-x-1 transition-all" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Curriculum Highlight -->
<section class="py-24 bg-primary text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-4xl font-bold mb-12">Our Curriculum Philosophy</h2>
        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
            <div class="space-y-4">
                <div class="text-secondary text-5xl font-black">70%</div>
                <p class="font-bold">Practical Learning</p>
                <p class="text-sm text-gray-300">Hands-on activities that bridge theory and reality.</p>
            </div>
            <div class="space-y-4">
                <div class="text-secondary text-5xl font-black">20%</div>
                <p class="font-bold">Collaborative Work</p>
                <p class="text-sm text-gray-300">Building social intelligence through group projects.</p>
            </div>
            <div class="space-y-4">
                <div class="text-secondary text-5xl font-black">10%</div>
                <p class="font-bold">Individual Research</p>
                <p class="text-sm text-gray-300">Nurturing independent thought and discovery.</p>
            </div>
            <div class="space-y-4">
                <div class="text-secondary text-5xl font-black">100%</div>
                <p class="font-bold">Child-Centered</p>
                <p class="text-sm text-gray-300">Every child's unique pace is respected.</p>
            </div>
        </div>
        <div class="mt-16">
            <a href="admissions.php" class="bg-secondary text-primary px-10 py-4 rounded-full font-bold text-lg hover:shadow-2xl transition-all inline-block">Enroll Your Child Today</a>
        </div>
    </div>
</section>

<!-- Download & Resources Section -->
<section class="py-24 bg-gradient-to-br from-white via-gray-50 to-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <span class="inline-block bg-primary/10 text-primary px-4 py-1 rounded-full font-bold text-xs uppercase tracking-widest mb-4">Essential Resources</span>
            <h2 class="text-4xl md:text-5xl font-black text-dark mb-6">Get Started Today</h2>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto font-medium">Download our comprehensive resources to learn more about CanNova's programs, curriculum, and enrollment process.</p>
        </div>

        <div class="grid md:grid-cols-2 gap-8 mb-12">
            <!-- Brochure Card -->
            <div class="bg-white rounded-[2.5rem] overflow-hidden shadow-sm hover:shadow-2xl transition-all duration-500 border-2 border-primary/10 hover:border-primary/30 group p-10">
                <div class="flex items-start mb-8">
                    <div class="w-16 h-16 bg-gradient-to-br from-primary/20 to-primary/10 rounded-2xl flex items-center justify-center mr-6 group-hover:scale-110 transition-transform">
                        <svg class="w-8 h-8 text-primary" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8zm3.5-9c.83 0 1.5-.67 1.5-1.5S16.33 8 15.5 8 14 8.67 14 9.5s.67 1.5 1.5 1.5zm-7 0c.83 0 1.5-.67 1.5-1.5S9.33 8 8.5 8 7 8.67 7 9.5 7.67 11 8.5 11zm3.5 6.5c2.33 0 4.31-1.46 5.11-3.5H6.89c.8 2.04 2.78 3.5 5.11 3.5z"/>
                        </svg>
                    </div>
                    <div class="text-left flex-grow">
                        <h3 class="text-2xl font-bold text-dark mb-2">Comprehensive Brochure</h3>
                        <p class="text-gray-500 text-sm">PDF • 2.4 MB</p>
                    </div>
                </div>
                <p class="text-gray-600 mb-8 leading-relaxed">A comprehensive overview of CanNova International School including our philosophy, academic programs, world-class facilities, extracurricular activities, faculty expertise, and admissions process.</p>
                <div class="flex items-center justify-between">
                    <span class="text-sm font-bold text-primary">Download Now</span>
                    <a href="assets/pdf/brochure.pdf" target="_blank" class="relative inline-flex items-center justify-center w-16 h-16 bg-gradient-to-br from-primary to-dark rounded-full text-white hover:shadow-2xl transition-all group-hover:scale-125 group-hover:-rotate-12 animate-pulse">
                        <div class="absolute inset-0 bg-primary rounded-full opacity-20 animate-ping"></div>
                        <svg class="w-8 h-8 relative z-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19v-7m0 0V5m0 7H5m7-7h7"></path></svg>
                    </a>
                </div>
            </div>

            <!-- Information Sheet Card -->
            <div class="bg-white rounded-[2.5rem] overflow-hidden shadow-sm hover:shadow-2xl transition-all duration-500 border-2 border-secondary/10 hover:border-secondary/30 group p-10">
                <div class="flex items-start mb-8">
                    <div class="w-16 h-16 bg-gradient-to-br from-secondary/20 to-secondary/10 rounded-2xl flex items-center justify-center mr-6 group-hover:scale-110 transition-transform">
                        <svg class="w-8 h-8 text-secondary" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="12" y1="13" x2="12" y2="17"/><line x1="10" y1="15" x2="14" y2="15"/>
                        </svg>
                    </div>
                    <div class="text-left flex-grow">
                        <h3 class="text-2xl font-bold text-dark mb-2">Quick Information Sheet</h3>
                        <p class="text-gray-500 text-sm">PDF • 890 KB</p>
                    </div>
                </div>
                <p class="text-gray-600 mb-8 leading-relaxed">A quick reference guide with key facts about CanNova including program offerings, contact information, location, tuition guidelines, admission timeline, and essential enrollment steps.</p>
                <div class="flex items-center justify-between">
                    <span class="text-sm font-bold text-secondary">Download Now</span>
                    <a href="assets/pdf/information-sheet.pdf" target="_blank" class="relative inline-flex items-center justify-center w-16 h-16 bg-gradient-to-br from-secondary to-amber-700 rounded-full text-white hover:shadow-2xl transition-all group-hover:scale-125 group-hover:-rotate-12 animate-pulse">
                        <div class="absolute inset-0 bg-secondary rounded-full opacity-20 animate-ping"></div>
                        <svg class="w-8 h-8 relative z-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19v-7m0 0V5m0 7H5m7-7h7"></path></svg>
                    </a>
                </div>
            </div>
        </div>

        <!-- Additional CTA -->
        <div class="bg-gradient-to-r from-primary/5 to-secondary/5 rounded-[2.5rem] border-2 border-primary/20 p-12 text-center">
            <h3 class="text-2xl font-bold text-dark mb-4">Ready to Learn More?</h3>
            <p class="text-gray-600 mb-8 max-w-2xl mx-auto">Schedule a campus tour and speak with our admissions team to see CanNova's world-class facilities firsthand.</p>
            <div class="flex flex-col sm:flex-row justify-center gap-4">
                <a href="contact.php" class="bg-primary text-white px-10 py-4 rounded-full font-bold text-lg hover:shadow-2xl transition-all inline-block hover:bg-dark">Contact Us</a>
                <a href="gallery.php" class="bg-white border-2 border-primary text-primary px-10 py-4 rounded-full font-bold text-lg hover:shadow-2xl transition-all inline-block hover:bg-primary hover:text-white">View Campus Gallery</a>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
