<?php include 'includes/header.php'; ?>

<!-- Page Hero -->
<section class="relative py-32 overflow-hidden m-0 mt-[-42px]">
    <!-- Background Image with Overlay -->
    <div class="absolute inset-0 z-0">
        <img src="assets/img/home.jpeg" alt="Contact Banner" class="w-full h-full object-cover">
        <div class="absolute inset-0 bg-primary/90 mix-blend-multiply"></div>
        <div class="absolute inset-0 bg-gradient-to-b from-primary/50 to-primary"></div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10 text-white pt-20 md:pt-28">
        <span class="inline-block bg-secondary/20 text-secondary px-4 py-1 rounded-full font-bold text-xs uppercase tracking-widest mb-6">Contact Us</span>
        <h1 class="text-5xl md:text-6xl font-black mb-6 tracking-tight">Get in <span class="text-secondary italic">Touch</span></h1>
        <p class="text-xl text-primary-100 max-w-2xl mx-auto opacity-90 font-medium leading-relaxed">Have questions about admissions, programs, or our school? We're here to help and excited to hear from you. Reach out today!</p>
    </div>
</section>

<!-- Contact Quick Info Cards -->
<section class="py-16 bg-gradient-to-br from-gray-50 via-white to-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid md:grid-cols-3 gap-8">
            <!-- Quick Call Card -->
            <div class="bg-white rounded-[2rem] p-8 border-2 border-secondary/20 hover:border-secondary/50 shadow-md hover:shadow-lg transition-all text-center group">
                <div class="w-16 h-16 bg-gradient-to-br from-secondary/20 to-secondary/10 rounded-2xl flex items-center justify-center mx-auto mb-6 group-hover:scale-110 transition-transform">
                    <i class="fas fa-phone text-secondary text-2xl"></i>
                </div>
                <h3 class="text-xl font-black text-dark mb-2">Quick Call</h3>
                <p class="text-gray-500 text-sm mb-4">Speak with admissions</p>
                <a href="tel:+231777297443" class="text-secondary font-black text-lg hover:text-dark transition-colors">(+231) 777-297-443</a>
            </div>

            <!-- Email Card -->
            <div class="bg-white rounded-[2rem] p-8 border-2 border-primary/20 hover:border-primary/50 shadow-md hover:shadow-lg transition-all text-center group">
                <div class="w-16 h-16 bg-gradient-to-br from-primary/20 to-primary/10 rounded-2xl flex items-center justify-center mx-auto mb-6 group-hover:scale-110 transition-transform">
                    <i class="fas fa-envelope text-primary text-2xl"></i>
                </div>
                <h3 class="text-xl font-black text-dark mb-2">Email Us</h3>
                <p class="text-gray-500 text-sm mb-4">Response within 24 hours</p>
                <a href="mailto:info@cannova.edu.ng" class="text-primary font-black text-lg hover:text-dark transition-colors">info@cannova.edu.ng</a>
            </div>

            <!-- Visit Card -->
            <div class="bg-white rounded-[2rem] p-8 border-2 border-dark/20 hover:border-dark/50 shadow-md hover:shadow-lg transition-all text-center group">
                <div class="w-16 h-16 bg-gradient-to-br from-dark/20 to-dark/10 rounded-2xl flex items-center justify-center mx-auto mb-6 group-hover:scale-110 transition-transform">
                    <i class="fas fa-location-dot text-dark text-2xl"></i>
                </div>
                <h3 class="text-xl font-black text-dark mb-2">Visit Us</h3>
                <p class="text-gray-500 text-sm mb-4">See our campus</p>
                <p class="text-dark font-black">Congo Town, Liberia</p>
            </div>
        </div>
    </div>
</section>

<!-- Contact Content -->
<section class="py-24 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-2 gap-20">
            <!-- Contact Info -->
            <div class="space-y-12">
                <div>
                    <h2 class="text-3xl md:text-4xl font-black text-dark mb-10">Contact Information</h2>
                    
                    <!-- Location Card -->
                    <div class="bg-gradient-to-br from-primary/5 to-primary/0 p-8 rounded-[2rem] border-2 border-primary/20 mb-8 group hover:border-primary/50 hover:shadow-lg transition-all">
                        <div class="flex items-start space-x-6">
                            <div class="w-14 h-14 bg-gradient-to-br from-primary/30 to-primary/20 rounded-2xl flex items-center justify-center shrink-0 flex-shrink-0 group-hover:scale-110 transition-transform">
                                <i class="fas fa-map-marker-alt text-primary text-xl"></i>
                            </div>
                            <div class="flex-grow">
                                <h4 class="font-black text-dark text-lg mb-2">Our Location</h4>
                                <p class="text-gray-600 leading-relaxed font-medium">Block C, Pagos Island<br>Congo Town, Liberia</p>
                                <a href="https://maps.google.com" target="_blank" class="text-primary font-bold hover:text-dark transition-colors text-sm mt-2 inline-flex items-center group">View on Google Maps <i class="fas fa-external-link-alt ml-2 text-xs"></i></a>
                            </div>
                        </div>
                    </div>

                    <!-- Phone Card -->
                    <div class="bg-gradient-to-br from-secondary/5 to-secondary/0 p-8 rounded-[2rem] border-2 border-secondary/20 mb-8 group hover:border-secondary/50 hover:shadow-lg transition-all">
                        <div class="flex items-start space-x-6">
                            <div class="w-14 h-14 bg-gradient-to-br from-secondary/30 to-secondary/20 rounded-2xl flex items-center justify-center shrink-0 flex-shrink-0 group-hover:scale-110 transition-transform">
                                <i class="fas fa-phone text-secondary text-xl"></i>
                            </div>
                            <div class="flex-grow">
                                <h4 class="font-black text-dark text-lg mb-2">Call Us</h4>
                                <a href="tel:+231777297443" class="text-secondary font-black text-xl hover:text-dark transition-colors">(+231) 777-297-443</a>
                                <p class="text-gray-500 text-sm mt-2 font-medium">Monday - Friday, 8:00 AM - 4:00 PM<br>Saturday: 9:00 AM - 2:00 PM</p>
                            </div>
                        </div>
                    </div>

                    <!-- Email Card -->
                    <div class="bg-gradient-to-br from-primary/5 to-primary/0 p-8 rounded-[2rem] border-2 border-primary/20 group hover:border-primary/50 hover:shadow-lg transition-all">
                        <div class="flex items-start space-x-6">
                            <div class="w-14 h-14 bg-gradient-to-br from-primary/30 to-primary/20 rounded-2xl flex items-center justify-center shrink-0 flex-shrink-0 group-hover:scale-110 transition-transform">
                                <i class="fas fa-envelope text-primary text-xl"></i>
                            </div>
                            <div class="flex-grow">
                                <h4 class="font-black text-dark text-lg mb-2">Email Us</h4>
                                <a href="mailto:info@cannova.edu.ng" class="text-primary font-black text-lg hover:text-dark transition-colors">info@cannova.edu.ng</a>
                                <p class="text-gray-500 text-sm mt-2 font-medium">We aim to respond within 24 business hours</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Office Hours -->
                <div class="bg-dark text-white p-10 rounded-[2rem] border-2 border-dark/50">
                    <h3 class="text-2xl font-black mb-6 flex items-center">
                        <i class="fas fa-clock mr-3 text-secondary"></i> Office Hours
                    </h3>
                    <div class="space-y-3 text-sm font-medium">
                        <div class="flex justify-between items-center pb-3 border-b border-white/20">
                            <span>Monday - Friday:</span>
                            <span class="text-secondary font-bold">8:00 AM - 4:00 PM</span>
                        </div>
                        <div class="flex justify-between items-center pb-3 border-b border-white/20">
                            <span>Saturday:</span>
                            <span class="text-secondary font-bold">9:00 AM - 2:00 PM</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span>Sunday & Holidays:</span>
                            <span class="text-secondary font-bold">Closed</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Form -->
            <div class="bg-gradient-to-br from-primary/5 to-primary/0 p-10 md:p-16 rounded-[2.5rem] shadow-lg border-2 border-primary/20 hover:border-primary/50 transition-all">
                <h2 class="text-3xl md:text-4xl font-black text-dark mb-2">Send us an <span class="text-primary">Enquiry</span></h2>
                <p class="text-gray-600 font-medium mb-8">Fill out the form below and we'll get back to you as soon as possible.</p>
                
                <form action="forms/submit_contact.php" method="POST" class="space-y-6">
                    <div class="grid md:grid-cols-2 gap-6">
                        <div class="space-y-2">
                            <label class="text-xs font-bold uppercase tracking-widest text-dark ml-2">Full Name *</label>
                            <input type="text" name="name" required class="w-full px-6 py-4 rounded-xl border-2 border-gray-200 focus:border-primary focus:ring-0 outline-none transition-all placeholder:text-gray-400 font-medium bg-white" placeholder="Your full name">
                        </div>
                        <div class="space-y-2">
                            <label class="text-xs font-bold uppercase tracking-widest text-dark ml-2">Email Address *</label>
                            <input type="email" name="email" required class="w-full px-6 py-4 rounded-xl border-2 border-gray-200 focus:border-primary focus:ring-0 outline-none transition-all placeholder:text-gray-400 font-medium bg-white" placeholder="your@email.com">
                        </div>
                    </div>
                    
                    <div class="space-y-2">
                        <label class="text-xs font-bold uppercase tracking-widest text-dark ml-2">Subject *</label>
                        <select name="subject" required class="w-full px-6 py-4 rounded-xl border-2 border-gray-200 focus:border-primary focus:ring-0 outline-none transition-all font-medium bg-white">
                            <option value="">Select a subject</option>
                            <option value="general">General Inquiry</option>
                            <option value="admission">Admission Question</option>
                            <option value="programs">Academic Programs</option>
                            <option value="tuition">Tuition & Fees</option>
                            <option value="facilities">Facilities & Tour</option>
                            <option value="feedback">Feedback & Suggestions</option>
                            <option value="other">Other</option>
                        </select>
                    </div>

                    <div class="space-y-2">
                        <label class="text-xs font-bold uppercase tracking-widest text-dark ml-2">Phone Number</label>
                        <input type="tel" name="phone" class="w-full px-6 py-4 rounded-xl border-2 border-gray-200 focus:border-primary focus:ring-0 outline-none transition-all placeholder:text-gray-400 font-medium bg-white" placeholder="(+231) XXX-XXX-XXX">
                    </div>

                    <div class="space-y-2">
                        <label class="text-xs font-bold uppercase tracking-widest text-dark ml-2">Message *</label>
                        <textarea name="message" rows="5" required class="w-full px-6 py-4 rounded-xl border-2 border-gray-200 focus:border-primary focus:ring-0 outline-none transition-all placeholder:text-gray-400 font-medium bg-white resize-none" placeholder="Please tell us how we can help..."></textarea>
                    </div>

                    <div class="bg-primary/5 border border-primary/30 rounded-lg p-4 mb-2">
                        <label class="flex items-center space-x-3 cursor-pointer">
                            <input type="checkbox" name="terms" required class="w-5 h-5 text-primary rounded focus:ring-primary cursor-pointer">
                            <span class="text-sm text-gray-600">I agree to the privacy policy and terms of service</span>
                        </label>
                    </div>

                    <button type="submit" class="w-full bg-gradient-to-r from-primary to-dark text-white py-5 rounded-xl font-black text-lg hover:shadow-2xl transition-all flex items-center justify-center space-x-3 group border-2 border-primary">
                        <span>Send Enquiry</span>
                        <i class="fas fa-paper-plane group-hover:translate-x-1 transition-transform"></i>
                    </button>

                    <p class="text-center text-gray-500 text-xs font-medium" id="form-help">We typically respond within 24 hours on business days.</p>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- FAQ Section -->
<section class="py-24 bg-gradient-to-br from-gray-50 via-white to-gray-50">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <span class="inline-block bg-primary/10 text-primary px-4 py-1 rounded-full font-bold text-xs uppercase tracking-widest mb-4">Frequently Asked</span>
            <h2 class="text-4xl md:text-5xl font-black text-dark mb-6">Common Questions</h2>
            <p class="text-xl text-gray-600 font-medium">Find answers to questions parents often ask about admissions and CanNova.</p>
        </div>

        <div class="space-y-6">
            <!-- FAQ Item 1 -->
            <div class="bg-white rounded-[2rem] border-2 border-gray-100 hover:border-primary/30 hover:shadow-lg transition-all overflow-hidden">
                <button onclick="toggleFAQ(this)" class="w-full px-8 py-6 flex items-center justify-between group">
                    <span class="text-lg md:text-xl font-black text-dark text-left">What is the admission timeline?</span>
                    <i class="fas fa-chevron-down text-primary transition-transform group-hover:translate-x-1"></i>
                </button>
                <div class="hidden px-8 pb-6 text-gray-600 leading-relaxed">
                    <p>CanNova operates a rolling admissions process. Applications can be submitted at any time, and we review them on a continuous basis. We typically notify families of admission decisions within 7-10 business days of submission.</p>
                </div>
            </div>

            <!-- FAQ Item 2 -->
            <div class="bg-white rounded-[2rem] border-2 border-gray-100 hover:border-primary/30 hover:shadow-lg transition-all overflow-hidden">
                <button onclick="toggleFAQ(this)" class="w-full px-8 py-6 flex items-center justify-between group">
                    <span class="text-lg md:text-xl font-black text-dark text-left">What are the entry requirements?</span>
                    <i class="fas fa-chevron-down text-primary transition-transform group-hover:translate-x-1"></i>
                </button>
                <div class="hidden px-8 pb-6 text-gray-600 leading-relaxed">
                    <p>Students are required to submit an application form, birth certificate, proof of vaccination, previous academic records, and two passport photographs. An entrance assessment may also be conducted to determine grade placement.</p>
                </div>
            </div>

            <!-- FAQ Item 3 -->
            <div class="bg-white rounded-[2rem] border-2 border-gray-100 hover:border-primary/30 hover:shadow-lg transition-all overflow-hidden">
                <button onclick="toggleFAQ(this)" class="w-full px-8 py-6 flex items-center justify-between group">
                    <span class="text-lg md:text-xl font-black text-dark text-left">Can we schedule a campus tour?</span>
                    <i class="fas fa-chevron-down text-primary transition-transform group-hover:translate-x-1"></i>
                </button>
                <div class="hidden px-8 pb-6 text-gray-600 leading-relaxed">
                    <p>Absolutely! We encourage families to visit our campus. Campus tours can be scheduled on weekdays from 9 AM to 3 PM. Please contact our admissions office at (231) 777-297-443 or email info@cannova.edu.ng to arrange a tour.</p>
                </div>
            </div>

            <!-- FAQ Item 4 -->
            <div class="bg-white rounded-[2rem] border-2 border-gray-100 hover:border-primary/30 hover:shadow-lg transition-all overflow-hidden">
                <button onclick="toggleFAQ(this)" class="w-full px-8 py-6 flex items-center justify-between group">
                    <span class="text-lg md:text-xl font-black text-dark text-left">What curriculum does CanNova follow?</span>
                    <i class="fas fa-chevron-down text-primary transition-transform group-hover:translate-x-1"></i>
                </button>
                <div class="hidden px-8 pb-6 text-gray-600 leading-relaxed">
                    <p>CanNova follows an internationally-recognized curriculum blending best practices from multiple pedagogical approaches. We emphasize critical thinking, creativity, and character development alongside academic excellence.</p>
                </div>
            </div>

            <!-- FAQ Item 5 -->
            <div class="bg-white rounded-[2rem] border-2 border-gray-100 hover:border-primary/30 hover:shadow-lg transition-all overflow-hidden">
                <button onclick="toggleFAQ(this)" class="w-full px-8 py-6 flex items-center justify-between group">
                    <span class="text-lg md:text-xl font-black text-dark text-left">What extracurricular activities are available?</span>
                    <i class="fas fa-chevron-down text-primary transition-transform group-hover:translate-x-1"></i>
                </button>
                <div class="hidden px-8 pb-6 text-gray-600 leading-relaxed">
                    <p>We offer a wide range of extracurricular activities including sports programs, music and arts, debate club, robotics, community service projects, and more. These programs help develop well-rounded students beyond the classroom.</p>
                </div>
            </div>
        </div>

        <div class="mt-12 text-center">
            <p class="text-gray-600 font-medium mb-6">Didn't find your answer?</p>
            <a href="#form" class="bg-primary text-white px-12 py-4 rounded-full font-black text-lg hover:bg-dark hover:shadow-2xl transition-all inline-block">Ask Us a Question</a>
        </div>
    </div>
</section>

<!-- Final CTA Section -->
<section class="py-24 bg-gradient-to-r from-primary via-primary/90 to-dark text-white">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-4xl md:text-5xl font-black mb-6">Ready to Join CanNova?</h2>
        <p class="text-xl text-primary-100 font-medium mb-10 max-w-3xl mx-auto">Take the first step toward an exceptional education. Contact us today to learn more about our programs and start your child's journey with us.</p>
        
        <div class="flex flex-col sm:flex-row justify-center gap-4">
            <a href="admissions.php" class="bg-secondary text-primary px-12 py-4 rounded-full font-black text-lg hover:shadow-2xl hover:scale-105 transition-all inline-flex items-center group">
                <i class="fas fa-pencil mr-2"></i> Begin Application
            </a>
            <a href="tel:+231777297443" class="bg-white/10 border-2 border-white/30 text-white px-12 py-4 rounded-full font-black text-lg hover:bg-white/20 hover:shadow-2xl transition-all inline-flex items-center group">
                <i class="fas fa-phone mr-2"></i> Call Admissions
            </a>
        </div>
    </div>
</section>

<script>
function toggleFAQ(button) {
    const content = button.nextElementSibling;
    const icon = button.querySelector('i');
    
    // Close other FAQs
    document.querySelectorAll('.hidden').forEach(div => {
        if (div !== content && div.parentElement.querySelector('button')) {
            div.classList.add('hidden');
            div.parentElement.querySelector('i').style.transform = 'rotate(0deg)';
        }
    });
    
    // Toggle current
    content.classList.toggle('hidden');
    icon.style.transform = content.classList.contains('hidden') ? 'rotate(0deg)' : 'rotate(180deg)';
}
</script>

<?php include 'includes/footer.php'; ?>
