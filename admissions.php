<?php include 'includes/header.php'; ?>

<!-- Hero Section -->
<section class="relative py-32 overflow-hidden m-0 mt-[-42px]">
    <!-- Background Image with Overlay -->
    <div class="absolute inset-0 z-0">
        <img src="assets/img/home.jpeg" alt="Admissions Banner" class="w-full h-full object-cover">
        <div class="absolute inset-0 bg-primary/90 mix-blend-multiply"></div>
        <div class="absolute inset-0 bg-gradient-to-b from-primary/50 to-primary"></div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10 text-white pt-20 md:pt-28">
        <div class="inline-block px-4 py-1 bg-secondary/20 text-secondary rounded-full font-bold text-xs uppercase tracking-widest mb-6">Enrollment 2026</div>
        <h1 class="text-5xl md:text-7xl font-black mb-6 tracking-tight">Admission & <span class="text-secondary italic">Registration</span></h1>
        <p class="text-xl text-primary-100 max-w-2xl mx-auto opacity-90 font-medium leading-relaxed">Join the CanNova family. We provide a seamless registration process through our integrated school management system.</p>
    </div>
</section>

</section>

<!-- Registration Form Section -->
<section class="py-24 bg-gradient-to-br from-gray-50 via-white to-gray-50">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <span class="inline-block bg-primary/10 text-primary px-4 py-1 rounded-full font-bold text-xs uppercase tracking-widest mb-4">Forms & Registration</span>
            <h2 class="text-4xl md:text-5xl font-black text-dark mb-6">Student Registration Form</h2>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto font-medium">Fill out the registration form below and download it as a PDF to complete your enrollment process.</p>
        </div>

        <!-- Student Type Selector -->
        <div class="mb-12 flex flex-col sm:flex-row justify-center gap-4">
            <button onclick="switchStudentType('new')" id="btn-new" class="px-8 py-4 rounded-full font-bold text-lg transition-all bg-primary text-white shadow-lg hover:shadow-2xl">
                <i class="fas fa-user-plus mr-2"></i> New Student
            </button>
            <button onclick="switchStudentType('returning')" id="btn-returning" class="px-8 py-4 rounded-full font-bold text-lg transition-all bg-white text-primary border-2 border-primary hover:bg-primary/5">
                <i class="fas fa-user-check mr-2"></i> Returning Student
            </button>
        </div>

        <!-- Registration Form -->
        <form id="regForm" class="bg-white rounded-[3rem] shadow-lg border-2 border-gray-100 p-10 md:p-16">
            <!-- Student Information Section -->
            <div class="mb-12">
                <h3 class="text-2xl font-bold text-dark mb-8 flex items-center">
                    <span class="w-2 h-8 bg-primary rounded-full mr-4"></span>
                    Student Information
                </h3>
                <div class="grid md:grid-cols-2 gap-8">
                    <div>
                        <label class="block text-sm font-bold text-dark mb-3 uppercase tracking-widest">Full Name *</label>
                        <input type="text" name="student_name" required class="w-full px-6 py-4 border-2 border-gray-200 rounded-xl focus:border-primary focus:outline-none font-medium transition-all" placeholder="Enter student's full name">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-dark mb-3 uppercase tracking-widest">Date of Birth *</label>
                        <input type="date" name="dob" required class="w-full px-6 py-4 border-2 border-gray-200 rounded-xl focus:border-primary focus:outline-none font-medium transition-all">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-dark mb-3 uppercase tracking-widest">Gender *</label>
                        <select name="gender" required class="w-full px-6 py-4 border-2 border-gray-200 rounded-xl focus:border-primary focus:outline-none font-medium transition-all">
                            <option value="">Select Gender</option>
                            <option value="Male">Male</option>
                            <option value="Female">Female</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-dark mb-3 uppercase tracking-widest">Grade/Level Applying For *</label>
                        <select name="grade" required class="w-full px-6 py-4 border-2 border-gray-200 rounded-xl focus:border-primary focus:outline-none font-medium transition-all">
                            <option value="">Select Grade</option>
                            <option value="Nursery">Nursery</option>
                            <option value="Pre-K">Pre-Kindergarten</option>
                            <option value="Grade 1">Grade 1</option>
                            <option value="Grade 2">Grade 2</option>
                            <option value="Grade 3">Grade 3</option>
                            <option value="Grade 4">Grade 4</option>
                            <option value="Grade 5">Grade 5</option>
                            <option value="Grade 6">Grade 6</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-dark mb-3 uppercase tracking-widest">National ID / Passport Number *</label>
                        <input type="text" name="id_number" required class="w-full px-6 py-4 border-2 border-gray-200 rounded-xl focus:border-primary focus:outline-none font-medium transition-all" placeholder="Enter identification number">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-dark mb-3 uppercase tracking-widest">Nationality</label>
                        <input type="text" name="nationality" class="w-full px-6 py-4 border-2 border-gray-200 rounded-xl focus:border-primary focus:outline-none font-medium transition-all" placeholder="Enter nationality">
                    </div>
                </div>
            </div>

            <!-- Parent/Guardian Information Section -->
            <div class="mb-12 border-t-2 border-gray-200 pt-12">
                <h3 class="text-2xl font-bold text-dark mb-8 flex items-center">
                    <span class="w-2 h-8 bg-secondary rounded-full mr-4"></span>
                    Parent/Guardian Information
                </h3>
                <div class="grid md:grid-cols-2 gap-8">
                    <div>
                        <label class="block text-sm font-bold text-dark mb-3 uppercase tracking-widest">Parent/Guardian Full Name *</label>
                        <input type="text" name="parent_name" required class="w-full px-6 py-4 border-2 border-gray-200 rounded-xl focus:border-primary focus:outline-none font-medium transition-all" placeholder="Enter parent's full name">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-dark mb-3 uppercase tracking-widest">Email Address *</label>
                        <input type="email" name="email" required class="w-full px-6 py-4 border-2 border-gray-200 rounded-xl focus:border-primary focus:outline-none font-medium transition-all" placeholder="Enter email address">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-dark mb-3 uppercase tracking-widest">Phone Number *</label>
                        <input type="tel" name="phone" required class="w-full px-6 py-4 border-2 border-gray-200 rounded-xl focus:border-primary focus:outline-none font-medium transition-all" placeholder="Enter phone number">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-dark mb-3 uppercase tracking-widest">Relationship to Student *</label>
                        <select name="relationship" required class="w-full px-6 py-4 border-2 border-gray-200 rounded-xl focus:border-primary focus:outline-none font-medium transition-all">
                            <option value="">Select Relationship</option>
                            <option value="Father">Father</option>
                            <option value="Mother">Mother</option>
                            <option value="Guardian">Guardian</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-sm font-bold text-dark mb-3 uppercase tracking-widest">Residential Address</label>
                        <textarea name="address" rows="3" class="w-full px-6 py-4 border-2 border-gray-200 rounded-xl focus:border-primary focus:outline-none font-medium transition-all" placeholder="Enter residential address"></textarea>
                    </div>
                </div>
            </div>

            <!-- Additional Information (Returning Students) -->
            <div id="returning-section" class="mb-12 border-t-2 border-gray-200 pt-12 hidden">
                <h3 class="text-2xl font-bold text-dark mb-8 flex items-center">
                    <span class="w-2 h-8 bg-primary rounded-full mr-4"></span>
                    Previous Enrollment Information
                </h3>
                <div class="grid md:grid-cols-2 gap-8">
                    <div>
                        <label class="block text-sm font-bold text-dark mb-3 uppercase tracking-widest">Last Grade Attended</label>
                        <input type="text" name="last_grade" class="w-full px-6 py-4 border-2 border-gray-200 rounded-xl focus:border-primary focus:outline-none font-medium transition-all" placeholder="Enter last grade attended">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-dark mb-3 uppercase tracking-widest">Academic Year</label>
                        <input type="text" name="academic_year" class="w-full px-6 py-4 border-2 border-gray-200 rounded-xl focus:border-primary focus:outline-none font-medium transition-all" placeholder="e.g., 2025-2026">
                    </div>
                </div>
            </div>

            <!-- Form Actions -->
            <div class="flex flex-col sm:flex-row gap-4 justify-center mt-12 pt-8 border-t-2 border-gray-200">
                <button type="button" onclick="downloadFormAsPDF()" class="relative inline-flex items-center justify-center px-10 py-4 rounded-full font-bold text-lg transition-all bg-gradient-to-br from-secondary to-amber-700 text-white hover:shadow-2xl hover:scale-105 group">
                    <div class="absolute inset-0 bg-secondary rounded-full opacity-20 animate-ping"></div>
                    <i class="fas fa-download mr-2 relative z-10"></i>
                    <span class="relative z-10">Download as PDF</span>
                </button>
                <button type="submit" onclick="submitForm(event)" class="px-10 py-4 rounded-full font-bold text-lg transition-all bg-primary text-white hover:bg-dark hover:shadow-2xl">
                    <i class="fas fa-paper-plane mr-2"></i> Submit Application
                </button>
                <button type="reset" class="px-10 py-4 rounded-full font-bold text-lg transition-all bg-white text-primary border-2 border-primary hover:bg-primary/5">
                    <i class="fas fa-redo mr-2"></i> Clear Form
                </button>
            </div>
        </form>
    </div>
</section>


<!-- Admission Highlights Section -->
<section class="py-24 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <span class="inline-block bg-primary/10 text-primary px-4 py-1 rounded-full font-bold text-xs uppercase tracking-widest mb-4">Why Choose CanNova</span>
            <h2 class="text-4xl md:text-5xl font-black text-dark mb-6">Why Enroll at CanNova?</h2>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto font-medium">Discover what makes CanNova the preferred choice for families seeking excellence in education.</p>
        </div>

        <div class="grid lg:grid-cols-3 gap-8">
            <!-- Card 1 -->
            <div class="bg-gradient-to-br from-primary/5 to-primary/0 p-10 rounded-[2.5rem] border-2 border-primary/20 hover:border-primary/50 hover:shadow-xl transition-all group">
                <div class="w-16 h-16 bg-gradient-to-br from-primary to-dark rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform text-white">
                    <i class="fas fa-check-circle text-2xl"></i>
                </div>
                <h3 class="text-2xl font-black text-dark mb-4">Rolling Admissions</h3>
                <p class="text-gray-600 text-lg leading-relaxed">Applications are reviewed promptly during each intake period. We expedite the process to minimize wait times for families.</p>
            </div>

            <!-- Card 2 -->
            <div class="bg-gradient-to-br from-secondary/5 to-secondary/0 p-10 rounded-[2.5rem] border-2 border-secondary/20 hover:border-secondary/50 hover:shadow-xl transition-all group">
                <div class="w-16 h-16 bg-gradient-to-br from-secondary to-amber-700 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform text-white">
                    <i class="fas fa-headset text-2xl"></i>
                </div>
                <h3 class="text-2xl font-black text-dark mb-4">Parent Support</h3>
                <p class="text-gray-600 text-lg leading-relaxed">Our dedicated team guides parents through every step from initial inquiry to enrollment and beyond.</p>
            </div>

            <!-- Card 3 -->
            <div class="bg-gradient-to-br from-primary/5 to-primary/0 p-10 rounded-[2.5rem] border-2 border-primary/20 hover:border-primary/50 hover:shadow-xl transition-all group">
                <div class="w-16 h-16 bg-gradient-to-br from-primary to-dark rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform text-white">
                    <i class="fas fa-graduation-cap text-2xl"></i>
                </div>
                <h3 class="text-2xl font-black text-dark mb-4">Grade Placement</h3>
                <p class="text-gray-600 text-lg leading-relaxed">Students are placed based on age, academic records, and readiness assessments to ensure optimal learning success.</p>
            </div>
        </div>
    </div>
</section>

<!-- Admission Requirements & Process Section -->
<section class="py-24 bg-gradient-to-br from-gray-50 via-white to-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-2 gap-12">
            <!-- Admission Requirements -->
            <div class="bg-white p-10 md:p-14 rounded-[2.5rem] shadow-lg border-2 border-gray-100 hover:shadow-xl transition-all">
                <h3 class="text-3xl font-black text-dark mb-10 flex items-center">
                    <span class="w-2 h-10 bg-secondary rounded-full mr-4"></span>
                    Required Documents
                </h3>
                <ul class="space-y-5">
                    <li class="flex items-start text-gray-700 text-lg font-semibold group hover:translate-x-1 transition-transform">
                        <i class="fas fa-file-pdf text-primary mr-4 text-2xl mt-1 flex-shrink-0"></i>
                        <span>Completed Online Application Form</span>
                    </li>
                    <li class="flex items-start text-gray-700 text-lg font-semibold group hover:translate-x-1 transition-transform">
                        <i class="fas fa-certificate text-primary mr-4 text-2xl mt-1 flex-shrink-0"></i>
                        <span>Birth Certificate (Original & Photocopy)</span>
                    </li>
                    <li class="flex items-start text-gray-700 text-lg font-semibold group hover:translate-x-1 transition-transform">
                        <i class="fas fa-book text-primary mr-4 text-2xl mt-1 flex-shrink-0"></i>
                        <span>Previous School Academic Records/Transcripts</span>
                    </li>
                    <li class="flex items-start text-gray-700 text-lg font-semibold group hover:translate-x-1 transition-transform">
                        <i class="fas fa-image text-primary mr-4 text-2xl mt-1 flex-shrink-0"></i>
                        <span>Two (2) Recent Passport-Sized Photographs</span>
                    </li>
                    <li class="flex items-start text-gray-700 text-lg font-semibold group hover:translate-x-1 transition-transform">
                        <i class="fas fa-id-card text-primary mr-4 text-2xl mt-1 flex-shrink-0"></i>
                        <span>Valid Parent/Guardian Identification</span>
                    </li>
                    <li class="flex items-start text-gray-700 text-lg font-semibold group hover:translate-x-1 transition-transform">
                        <i class="fas fa-hospital-user text-primary mr-4 text-2xl mt-1 flex-shrink-0"></i>
                        <span>Medical/Vaccination Records (if applicable)</span>
                    </li>
                </ul>
            </div>

            <!-- Admission Process Steps -->
            <div class="bg-gradient-to-br from-primary to-dark p-10 md:p-14 rounded-[2.5rem] shadow-xl text-white">
                <h3 class="text-3xl font-black mb-10 flex items-center">
                    <span class="w-2 h-10 bg-secondary rounded-full mr-4"></span>
                    4-Step Process
                </h3>
                <div class="space-y-8 relative">
                    <!-- Vertical Line -->
                    <div class="absolute left-6 top-0 bottom-0 w-0.5 bg-white/20 hidden md:block"></div>

                    <!-- Step 1 -->
                    <div class="relative flex items-start space-x-6 group hover:translate-x-2 transition-transform">
                        <div class="w-12 h-12 bg-secondary text-primary rounded-full flex items-center justify-center shrink-0 font-black text-lg z-10 flex-shrink-0">1</div>
                        <div>
                            <h4 class="text-xl font-bold mb-2 group-hover:text-secondary transition-colors">Submit Application</h4>
                            <p class="text-primary-100 text-sm opacity-90 leading-relaxed">Fill out our online registration form with complete student and parent information.</p>
                        </div>
                    </div>

                    <!-- Step 2 -->
                    <div class="relative flex items-start space-x-6 group hover:translate-x-2 transition-transform">
                        <div class="w-12 h-12 bg-secondary text-primary rounded-full flex items-center justify-center shrink-0 font-black text-lg z-10 flex-shrink-0">2</div>
                        <div>
                            <h4 class="text-xl font-bold mb-2 group-hover:text-secondary transition-colors">Assessment & Interview</h4>
                            <p class="text-primary-100 text-sm opacity-90 leading-relaxed">We conduct readiness evaluations and may invite you for an in-person campus tour and interview.</p>
                        </div>
                    </div>

                    <!-- Step 3 -->
                    <div class="relative flex items-start space-x-6 group hover:translate-x-2 transition-transform">
                        <div class="w-12 h-12 bg-secondary text-primary rounded-full flex items-center justify-center shrink-0 font-black text-lg z-10 flex-shrink-0">3</div>
                        <div>
                            <h4 class="text-xl font-bold mb-2 group-hover:text-secondary transition-colors">Admission Decision</h4>
                            <p class="text-primary-100 text-sm opacity-90 leading-relaxed">You'll receive our admission decision along with enrollment and fee information.</p>
                        </div>
                    </div>

                    <!-- Step 4 -->
                    <div class="relative flex items-start space-x-6 group hover:translate-x-2 transition-transform">
                        <div class="w-12 h-12 bg-secondary text-primary rounded-full flex items-center justify-center shrink-0 font-black text-lg z-10 flex-shrink-0">4</div>
                        <div>
                            <h4 class="text-xl font-bold mb-2 group-hover:text-secondary transition-colors">Enrollment Complete</h4>
                            <p class="text-primary-100 text-sm opacity-90 leading-relaxed">Complete registration, pay fees, and access your E-Portal for student management and communication.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Final CTA Section -->
<section class="py-24 bg-white">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <span class="inline-block bg-primary/10 text-primary px-4 py-1 rounded-full font-bold text-xs uppercase tracking-widest mb-4">Ready to Join?</span>
        <h2 class="text-4xl md:text-5xl font-black text-dark mb-6">Start Your CanNova Journey</h2>
        <p class="text-xl text-gray-600 max-w-3xl mx-auto font-medium mb-12">We're excited to meet your family and help your child thrive academically and personally in our supportive learning community.</p>
        
        <div class="flex flex-col sm:flex-row justify-center gap-6">
            <a href="#regForm" class="bg-primary text-white px-12 py-5 rounded-full font-black text-lg hover:bg-dark hover:shadow-2xl transition-all inline-flex items-center group">
                <i class="fas fa-arrow-down mr-2"></i> Complete Registration
            </a>
            <a href="contact.php" class="bg-white border-2 border-primary text-primary px-12 py-5 rounded-full font-black text-lg hover:bg-primary hover:text-white hover:shadow-2xl transition-all inline-flex items-center group">
                <i class="fas fa-phone mr-2"></i> Contact Admissions
            </a>
        </div>
    </div>
</section>

   

<script>
function handleRedirection(btn) {
    const text = document.getElementById('btn-text');
    const icon = document.getElementById('btn-icon');
    const msg = document.getElementById('redirect-msg');
    
    text.innerText = 'Redirecting...';
    icon.classList.add('hidden');
    msg.classList.remove('hidden');
    
    setTimeout(() => {
        text.innerText = 'Start Application Now';
        icon.classList.remove('hidden');
        msg.classList.add('hidden');
    }, 3000);
}

// Student Type Switcher
function switchStudentType(type) {
    const newBtn = document.getElementById('btn-new');
    const returningBtn = document.getElementById('btn-returning');
    const returningSection = document.getElementById('returning-section');
    
    if (type === 'new') {
        newBtn.classList.add('bg-primary', 'text-white', 'shadow-lg');
        newBtn.classList.remove('bg-white', 'text-primary', 'border-2', 'border-primary');
        
        returningBtn.classList.remove('bg-primary', 'text-white', 'shadow-lg');
        returningBtn.classList.add('bg-white', 'text-primary', 'border-2', 'border-primary');
        
        returningSection.classList.add('hidden');
    } else {
        returningBtn.classList.add('bg-primary', 'text-white', 'shadow-lg');
        returningBtn.classList.remove('bg-white', 'text-primary', 'border-2', 'border-primary');
        
        newBtn.classList.remove('bg-primary', 'text-white', 'shadow-lg');
        newBtn.classList.add('bg-white', 'text-primary', 'border-2', 'border-primary');
        
        returningSection.classList.remove('hidden');
    }
}

// Download Form as PDF
function downloadFormAsPDF() {
    const form = document.getElementById('regForm');
    const studentName = form.elements['student_name'].value;
    
    if (!studentName) {
        alert('Please fill in at least the student name to download the form.');
        return;
    }
    
    // Create a printable version
    const printWindow = window.open('', '', 'height=800,width=900');
    const formHTML = `
        <!DOCTYPE html>
        <html>
        <head>
            <title>CanNova International School - Registration Form</title>
            <style>
                body { font-family: Arial, sans-serif; margin: 40px; background: white; }
                .header { text-align: center; margin-bottom: 30px; border-bottom: 3px solid #5D0E7F; padding-bottom: 20px; }
                .school-name { font-size: 28px; font-weight: bold; color: #5D0E7F; }
                .form-title { font-size: 18px; margin-top: 10px; color: #333; }
                .section-title { background: #5D0E7F; color: white; padding: 10px 15px; margin: 20px 0 15px 0; font-size: 14px; font-weight: bold; border-radius: 5px; }
                .form-row { display: flex; gap: 20px; margin-bottom: 15px; }
                .form-group { flex: 1; }
                .label { font-weight: bold; font-size: 12px; text-transform: uppercase; color: #333; margin-bottom: 5px; }
                .field-value { border-bottom: 1px solid #333; padding: 8px 5px; min-height: 20px; font-size: 13px; }
                .full-width { width: 100%; }
                .date-printed { text-align: right; margin-top: 30px; font-size: 11px; color: #666; }
            </style>
        </head>
        <body>
            <div class="header">
                <div class="school-name">CANNOVA INTERNATIONAL SCHOOL</div>
                <div class="form-title">Student Registration Form</div>
            </div>
            
            <div class="section-title">STUDENT INFORMATION</div>
            <div class="form-row">
                <div class="form-group">
                    <div class="label">Full Name</div>
                    <div class="field-value">${form.elements['student_name'].value}</div>
                </div>
                <div class="form-group">
                    <div class="label">Date of Birth</div>
                    <div class="field-value">${form.elements['dob'].value}</div>
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <div class="label">Gender</div>
                    <div class="field-value">${form.elements['gender'].value}</div>
                </div>
                <div class="form-group">
                    <div class="label">Grade/Level Applying For</div>
                    <div class="field-value">${form.elements['grade'].value}</div>
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <div class="label">National ID / Passport Number</div>
                    <div class="field-value">${form.elements['id_number'].value}</div>
                </div>
                <div class="form-group">
                    <div class="label">Nationality</div>
                    <div class="field-value">${form.elements['nationality'].value}</div>
                </div>
            </div>
            
            <div class="section-title">PARENT/GUARDIAN INFORMATION</div>
            <div class="form-row">
                <div class="form-group">
                    <div class="label">Parent/Guardian Full Name</div>
                    <div class="field-value">${form.elements['parent_name'].value}</div>
                </div>
                <div class="form-group">
                    <div class="label">Relationship</div>
                    <div class="field-value">${form.elements['relationship'].value}</div>
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <div class="label">Email Address</div>
                    <div class="field-value">${form.elements['email'].value}</div>
                </div>
                <div class="form-group">
                    <div class="label">Phone Number</div>
                    <div class="field-value">${form.elements['phone'].value}</div>
                </div>
            </div>
            
            <div class="form-row full-width">
                <div class="form-group full-width">
                    <div class="label">Residential Address</div>
                    <div class="field-value" style="min-height: 40px;">${form.elements['address'].value}</div>
                </div>
            </div>
            
            <div class="date-printed">
                <p>Date of Registration: ${new Date().toLocaleDateString('en-GB')}</p>
                <p style="margin-top: 50px;">Parent/Guardian Signature: ______________________</p>
            </div>
        </body>
        </html>
    `;
    
    printWindow.document.write(formHTML);
    printWindow.document.close();
    
    // Trigger print dialog
    setTimeout(() => {
        printWindow.print();
        printWindow.close();
    }, 250);
}

// Submit Form
function submitForm(event) {
    event.preventDefault();
    const form = document.getElementById('regForm');
    
    // Validate form
    if (!form.checkValidity()) {
        alert('Please fill in all required fields marked with *');
        return;
    }
    
    // For now, show success message
    alert('Thank you for your registration! Your application has been submitted. You will receive confirmation via email shortly.');
    
    // Reset form
    form.reset();
}
</script>

<?php include 'includes/footer.php'; ?>
