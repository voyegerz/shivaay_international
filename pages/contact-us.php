
<?php
$page_title = "Contact Us";
require_once '../includes/config.php';
require_once '../includes/header.php';

// Handle contact form submission
$message = '';
$message_type = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = sanitize_input($_POST['name']);
    $email = sanitize_input($_POST['email']);
    $phone = sanitize_input($_POST['phone'] ?? '');
    $company = sanitize_input($_POST['company'] ?? '');
    $subject = sanitize_input($_POST['subject']);
    $message_text = sanitize_input($_POST['message']);
    
    // Basic validation
    if (empty($name) || empty($email) || empty($subject) || empty($message_text)) {
        $message = 'Please fill in all required fields.';
        $message_type = 'error';
    } elseif (!validate_email($email)) {
        $message = 'Please enter a valid email address.';
        $message_type = 'error';
    } else {
        // Save to database
        $result = submit_contact_enquiry([
            'name' => $name,
            'email' => $email,
            'phone' => $phone,
            'company' => $company,
            'subject' => $subject,
            'message' => $message_text
        ]);
        
        $message = $result['message'];
        $message_type = $result['success'] ? 'success' : 'error';
        
        // Clear form on success
        if ($result['success']) {
            $_POST = [];
        }
    }
}

// Get product from URL if specified
$product_query = isset($_GET['product']) ? sanitize_input($_GET['product']) : '';
?>

<!-- Hero Section -->
<section class="pt-32 pb-20 hero-gradient relative overflow-hidden">
    <!-- Animated Background Elements -->
    <div class="absolute inset-0 overflow-hidden">
        <div class="absolute -top-40 -right-40 w-80 h-80 bg-yellow-400/10 rounded-full blur-3xl floating"></div>
        <div class="absolute -bottom-40 -left-40 w-80 h-80 bg-green-400/10 rounded-full blur-3xl floating" style="animation-delay: 2s;"></div>
    </div>
    
    <div class="relative max-w-7xl mx-auto px-6 text-center z-20">
        <div class="inline-flex items-center space-x-2 bg-white/10 backdrop-blur-sm rounded-full px-4 py-2 mb-6">
            <span class="w-2 h-2 bg-yellow-400 rounded-full"></span>
            <span class="text-sm font-medium text-white">Get In Touch</span>
        </div>
        
        <h1 class="text-5xl lg:text-6xl font-bold mb-6 leading-tight">
            <span class="text-white">Contact Shivaay</span>
            <span class="text-transparent bg-clip-text bg-gradient-to-r from-yellow-400 to-orange-500 block">International</span>
        </h1>
        
        <p class="text-xl text-blue-100 leading-relaxed max-w-3xl mx-auto">
            Ready to partner with us? Get in touch with our export specialists for premium agro products, 
            competitive pricing, and reliable global delivery.
        </p>
    </div>
</section>

<!-- Contact Section -->
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-6">
        <div class="grid lg:grid-cols-2 gap-12 items-start">
            <!-- Contact Information -->
            <div class="contact-info">
                <div class="inline-flex items-center space-x-2 bg-blue-100 text-blue-600 rounded-full px-4 py-2 mb-6">
                    <i class="fas fa-map-marker-alt"></i>
                    <span class="font-semibold">Our Office</span>
                </div>
                
                <h2 class="text-4xl font-bold text-gray-900 mb-6">Let's Start a Conversation</h2>
                
                <p class="text-lg text-gray-600 leading-relaxed mb-8">
                    Whether you're looking for specific agro products, need export consultation, 
                    or want to discuss partnership opportunities, our team is here to help you 
                    succeed in the global market.
                </p>

                <!-- Contact Details -->
                <div class="space-y-6 mb-8">
                    <div class="flex items-start space-x-4 contact-item">
                        <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-phone text-blue-600 text-xl"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900 mb-1">Phone</h3>
                            <p class="text-gray-600">+1 (555) 123-4567</p>
                            <p class="text-gray-600">+91 98765 43210</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start space-x-4 contact-item">
                        <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-envelope text-green-600 text-xl"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900 mb-1">Email</h3>
                            <p class="text-gray-600">info@shivaayinternational.com</p>
                            <p class="text-gray-600">export@shivaayinternational.com</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start space-x-4 contact-item">
                        <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-map-marker-alt text-purple-600 text-xl"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900 mb-1">Address</h3>
                            <p class="text-gray-600">123 Agro Export Street</p>
                            <p class="text-gray-600">Mumbai, Maharashtra 400001</p>
                            <p class="text-gray-600">India</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start space-x-4 contact-item">
                        <div class="w-12 h-12 bg-yellow-100 rounded-xl flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-clock text-yellow-600 text-xl"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900 mb-1">Business Hours</h3>
                            <p class="text-gray-600">Monday - Friday: 9:00 AM - 6:00 PM</p>
                            <p class="text-gray-600">Saturday: 9:00 AM - 1:00 PM</p>
                            <p class="text-gray-600">Sunday: Closed</p>
                        </div>
                    </div>
                </div>

                <!-- Quick Stats -->
                <div class="bg-gradient-to-br from-blue-50 to-indigo-100 rounded-2xl p-6">
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Why Choose Us?</h3>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="text-center">
                            <div class="text-2xl font-bold text-blue-600 mb-1">50+</div>
                            <div class="text-sm text-gray-600">Countries Served</div>
                        </div>
                        <div class="text-center">
                            <div class="text-2xl font-bold text-green-600 mb-1">1000+</div>
                            <div class="text-sm text-gray-600">Happy Clients</div>
                        </div>
                        <div class="text-center">
                            <div class="text-2xl font-bold text-purple-600 mb-1">24/7</div>
                            <div class="text-sm text-gray-600">Support</div>
                        </div>
                        <div class="text-center">
                            <div class="text-2xl font-bold text-yellow-600 mb-1">15+</div>
                            <div class="text-sm text-gray-600">Years Experience</div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Contact Form -->
            <div class="bg-gray-50 rounded-2xl p-8 contact-form">
                <h3 class="text-2xl font-bold text-gray-900 mb-6">Send Us a Message</h3>
                
                <!-- Success/Error Messages -->
                <?php if ($message): ?>
                    <div class="mb-6 p-4 rounded-xl <?php echo $message_type == 'success' ? 'bg-green-100 text-green-700 border border-green-200' : 'bg-red-100 text-red-700 border border-red-200'; ?>">
                        <div class="flex items-center space-x-3">
                            <i class="fas <?php echo $message_type == 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'; ?>"></i>
                            <span><?php echo $message; ?></span>
                        </div>
                    </div>
                <?php endif; ?>

                <form method="POST" id="contactForm" class="space-y-6">
                    <div class="grid md:grid-cols-2 gap-6">
                        <div>
                            <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">
                                Full Name *
                            </label>
                            <input type="text" 
                                   id="name" 
                                   name="name" 
                                   required 
                                   placeholder="Your full name"
                                   class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-300"
                                   value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>">
                        </div>
                        
                        <div>
                            <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">
                                Email Address *
                            </label>
                            <input type="email" 
                                   id="email" 
                                   name="email" 
                                   required 
                                   placeholder="your.email@example.com"
                                   class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-300"
                                   value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                        </div>
                    </div>
                    
                    <div class="grid md:grid-cols-2 gap-6">
                        <div>
                            <label for="phone" class="block text-sm font-semibold text-gray-700 mb-2">
                                Phone Number
                            </label>
                            <input type="tel" 
                                   id="phone" 
                                   name="phone" 
                                   placeholder="+1 (555) 123-4567"
                                   class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-300"
                                   value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>">
                        </div>
                        
                        <div>
                            <label for="company" class="block text-sm font-semibold text-gray-700 mb-2">
                                Company Name
                            </label>
                            <input type="text" 
                                   id="company" 
                                   name="company" 
                                   placeholder="Your company name"
                                   class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-300"
                                   value="<?php echo isset($_POST['company']) ? htmlspecialchars($_POST['company']) : ''; ?>">
                        </div>
                    </div>
                    
                    <div>
                        <label for="subject" class="block text-sm font-semibold text-gray-700 mb-2">
                            Subject *
                        </label>
                        <select id="subject" 
                                name="subject" 
                                required
                                class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-300">
                            <option value="">Select a subject</option>
                            <option value="Product Enquiry" <?php echo (isset($_POST['subject']) && $_POST['subject'] == 'Product Enquiry') ? 'selected' : ''; ?>>Product Enquiry</option>
                            <option value="Price Quotation" <?php echo (isset($_POST['subject']) && $_POST['subject'] == 'Price Quotation') ? 'selected' : ''; ?>>Price Quotation</option>
                            <option value="Partnership Opportunity" <?php echo (isset($_POST['subject']) && $_POST['subject'] == 'Partnership Opportunity') ? 'selected' : ''; ?>>Partnership Opportunity</option>
                            <option value="Shipping & Logistics" <?php echo (isset($_POST['subject']) && $_POST['subject'] == 'Shipping & Logistics') ? 'selected' : ''; ?>>Shipping & Logistics</option>
                            <option value="Quality Standards" <?php echo (isset($_POST['subject']) && $_POST['subject'] == 'Quality Standards') ? 'selected' : ''; ?>>Quality Standards</option>
                            <option value="Other" <?php echo (isset($_POST['subject']) && $_POST['subject'] == 'Other') ? 'selected' : ''; ?>>Other</option>
                        </select>
                    </div>
                    
                    <?php if ($product_query): ?>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Product of Interest
                        </label>
                        <div class="bg-blue-50 border border-blue-200 rounded-xl px-4 py-3 text-blue-700">
                            <i class="fas fa-info-circle mr-2"></i>
                            You're enquiring about: <strong><?php echo htmlspecialchars($product_query); ?></strong>
                        </div>
                        <input type="hidden" name="product_interest" value="<?php echo htmlspecialchars($product_query); ?>">
                    </div>
                    <?php endif; ?>
                    
                    <div>
                        <label for="message" class="block text-sm font-semibold text-gray-700 mb-2">
                            Message *
                        </label>
                        <textarea id="message" 
                                  name="message" 
                                  required 
                                  rows="6"
                                  placeholder="Please provide details about your enquiry, including product specifications, quantities, and any specific requirements..."
                                  class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-300 resize-none"><?php echo isset($_POST['message']) ? htmlspecialchars($_POST['message']) : ''; ?></textarea>
                    </div>
                    
                    <button type="submit" 
                            class="w-full bg-blue-600 text-white py-4 rounded-xl font-semibold hover:bg-blue-700 transition-all duration-300 shadow-lg hover:shadow-xl flex items-center justify-center space-x-3 group">
                        <span>Send Message</span>
                        <i class="fas fa-paper-plane group-hover:translate-x-1 transition-transform duration-300"></i>
                    </button>
                    
                    <p class="text-sm text-gray-500 text-center">
                        We typically respond within 24 hours during business days.
                    </p>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- FAQ Section -->
<section class="py-20 bg-gradient-to-br from-gray-50 to-blue-50">
    <div class="max-w-7xl mx-auto px-6">
        <div class="text-center mb-16">
            <div class="inline-flex items-center space-x-2 bg-green-100 text-green-600 rounded-full px-4 py-2 mb-4">
                <i class="fas fa-question-circle"></i>
                <span class="font-semibold">FAQ</span>
            </div>
            <h2 class="text-4xl font-bold text-gray-900 mb-4">Frequently Asked Questions</h2>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                Quick answers to common questions about our export process and services
            </p>
        </div>
        
        <div class="grid md:grid-cols-2 gap-8">
            <!-- FAQ Column 1 -->
            <div class="space-y-6">
                <div class="bg-white rounded-2xl p-6 shadow-lg border border-gray-100 faq-item">
                    <h3 class="text-lg font-semibold text-gray-900 mb-3 flex items-center justify-between cursor-pointer">
                        <span>What is your minimum order quantity?</span>
                        <i class="fas fa-chevron-down text-gray-400 transition-transform duration-300"></i>
                    </h3>
                    <div class="text-gray-600 leading-relaxed hidden">
                        Our minimum order quantity varies by product. For most agro products, we can accommodate 
                        orders starting from 1 container (20-25 tons). We also offer smaller trial orders for 
                        new clients to test product quality.
                    </div>
                </div>
                
                <div class="bg-white rounded-2xl p-6 shadow-lg border border-gray-100 faq-item">
                    <h3 class="text-lg font-semibold text-gray-900 mb-3 flex items-center justify-between cursor-pointer">
                        <span>Do you provide product samples?</span>
                        <i class="fas fa-chevron-down text-gray-400 transition-transform duration-300"></i>
                    </h3>
                    <div class="text-gray-600 leading-relaxed hidden">
                        Yes, we provide product samples for quality verification. Sample costs and shipping 
                        arrangements depend on the product and destination. Contact us with your specific 
                        requirements for sample availability.
                    </div>
                </div>
                
                <div class="bg-white rounded-2xl p-6 shadow-lg border border-gray-100 faq-item">
                    <h3 class="text-lg font-semibold text-gray-900 mb-3 flex items-center justify-between cursor-pointer">
                        <span>What shipping methods do you use?</span>
                        <i class="fas fa-chevron-down text-gray-400 transition-transform duration-300"></i>
                    </h3>
                    <div class="text-gray-600 leading-relaxed hidden">
                        We primarily use sea freight for bulk orders and air freight for urgent or smaller 
                        shipments. We work with reliable shipping partners to ensure safe and timely delivery 
                        worldwide.
                    </div>
                </div>
            </div>
            
            <!-- FAQ Column 2 -->
            <div class="space-y-6">
                <div class="bg-white rounded-2xl p-6 shadow-lg border border-gray-100 faq-item">
                    <h3 class="text-lg font-semibold text-gray-900 mb-3 flex items-center justify-between cursor-pointer">
                        <span>What quality certifications do you have?</span>
                        <i class="fas fa-chevron-down text-gray-400 transition-transform duration-300"></i>
                    </h3>
                    <div class="text-gray-600 leading-relaxed hidden">
                        Our products meet international quality standards including ISO, FSSAI, and other 
                        relevant certifications. We provide all necessary documentation for customs clearance 
                        and quality assurance.
                    </div>
                </div>
                
                <div class="bg-white rounded-2xl p-6 shadow-lg border border-gray-100 faq-item">
                    <h3 class="text-lg font-semibold text-gray-900 mb-3 flex items-center justify-between cursor-pointer">
                        <span>How long does delivery take?</span>
                        <i class="fas fa-chevron-down text-gray-400 transition-transform duration-300"></i>
                    </h3>
                    <div class="text-gray-600 leading-relaxed hidden">
                        Delivery time depends on the destination and shipping method. Sea freight typically 
                        takes 15-45 days, while air freight takes 3-10 days. We provide exact timelines 
                        based on your specific requirements.
                    </div>
                </div>
                
                <div class="bg-white rounded-2xl p-6 shadow-lg border border-gray-100 faq-item">
                    <h3 class="text-lg font-semibold text-gray-900 mb-3 flex items-center justify-between cursor-pointer">
                        <span>Do you offer customized packaging?</span>
                        <i class="fas fa-chevron-down text-gray-400 transition-transform duration-300"></i>
                    </h3>
                    <div class="text-gray-600 leading-relaxed hidden">
                        Yes, we offer customized packaging solutions including private labeling, different 
                        bag sizes, and special packaging requirements. Discuss your needs with our team for 
                        customized options.
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Map Section -->
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-6">
        <div class="text-center mb-16">
            <div class="inline-flex items-center space-x-2 bg-purple-100 text-purple-600 rounded-full px-4 py-2 mb-4">
                <i class="fas fa-map-marked-alt"></i>
                <span class="font-semibold">Visit Us</span>
            </div>
            <h2 class="text-4xl font-bold text-gray-900 mb-4">Our Location</h2>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                Visit our office to discuss your agro export requirements in person
            </p>
        </div>
        
        <div class="bg-gray-100 rounded-2xl overflow-hidden shadow-lg h-96 map-container">
            <!-- Placeholder for Google Maps -->
            <!-- <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-blue-100 to-blue-200">
                <div class="text-center">
                    <i class="fas fa-map-marker-alt text-blue-600 text-6xl mb-4"></i>
                    <h3 class="text-2xl font-bold text-gray-900 mb-2">Mumbai Office</h3>
                    <p class="text-gray-600">123 Agro Export Street, Mumbai, Maharashtra 400001, India</p>
                </div>
            </div> -->
        
            <iframe 
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3771.75583729284!2d72.83412831538567!3d19.075557987111!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3be7c8a0f8f8f8f8%3A0x8f8f8f8f8f8f8f8f!2sMumbai%2C%20Maharashtra!5e0!3m2!1sen!2sin!4v1620000000000!5m2!1sen!2sin" 
                width="100%" 
                height="100%" 
                style="border:0;" 
                allowfullscreen="" 
                loading="lazy">
            </iframe>
           
        </div>
    </div>
</section>

<!-- Contact JavaScript -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    initializeContactAnimations();
    initializeFAQAccordion();
    initializeFormValidation();
});

function initializeContactAnimations() {
    if (typeof gsap !== 'undefined' && typeof ScrollTrigger !== 'undefined') {
        gsap.registerPlugin(ScrollTrigger);
        
        // Hero section animations
        gsap.from('.hero-gradient .bg-white\\/10', {
            duration: 1.2,
            y: 50,
            opacity: 0,
            ease: 'power3.out'
        });
        
        // Contact info animation
        gsap.from('.contact-info', {
            scrollTrigger: {
                trigger: '.contact-info',
                start: 'top 80%',
                toggleActions: 'play none none reverse'
            },
            duration: 1,
            x: -50,
            opacity: 0,
            ease: 'power3.out'
        });
        
        // Contact form animation
        gsap.from('.contact-form', {
            scrollTrigger: {
                trigger: '.contact-form',
                start: 'top 80%',
                toggleActions: 'play none none reverse'
            },
            duration: 1,
            x: 50,
            opacity: 0,
            ease: 'power3.out'
        });
        
        // Contact items animation
        const contactItems = document.querySelectorAll('.contact-item');
        if (contactItems.length > 0) {
            gsap.from('.contact-item', {
                scrollTrigger: {
                    trigger: '.contact-item',
                    start: 'top 85%',
                    toggleActions: 'play none none reverse'
                },
                duration: 1,
                y: 30,
                opacity: 0,
                stagger: 0.2,
                ease: 'power3.out'
            });
        }
        
        // FAQ animation
        const faqItems = document.querySelectorAll('.faq-item');
        if (faqItems.length > 0) {
            gsap.from('.faq-item', {
                scrollTrigger: {
                    trigger: '.faq-item',
                    start: 'top 90%',
                    toggleActions: 'play none none reverse'
                },
                duration: 1,
                y: 40,
                opacity: 0,
                stagger: 0.2,
                ease: 'power3.out'
            });
        }
        
        // Map animation
        gsap.from('.map-container', {
            scrollTrigger: {
                trigger: '.map-container',
                start: 'top 85%',
                toggleActions: 'play none none reverse'
            },
            duration: 1,
            y: 60,
            opacity: 0,
            ease: 'power3.out'
        });
    }
}

function initializeFAQAccordion() {
    const faqItems = document.querySelectorAll('.faq-item');
    
    faqItems.forEach(item => {
        const question = item.querySelector('h3');
        const answer = item.querySelector('div');
        const icon = item.querySelector('i');
        
        question.addEventListener('click', () => {
            const isOpen = answer.classList.contains('hidden');
            
            // Close all other items
            faqItems.forEach(otherItem => {
                if (otherItem !== item) {
                    otherItem.querySelector('div').classList.add('hidden');
                    otherItem.querySelector('i').classList.remove('rotate-180');
                }
            });
            
            // Toggle current item
            if (isOpen) {
                answer.classList.remove('hidden');
                icon.classList.add('rotate-180');
                gsap.fromTo(answer, 
                    { height: 0, opacity: 0 },
                    { height: 'auto', opacity: 1, duration: 0.3, ease: 'power2.out' }
                );
            } else {
                answer.classList.add('hidden');
                icon.classList.remove('rotate-180');
            }
        });
    });
}

function initializeFormValidation() {
    const form = document.getElementById('contactForm');
    
    if (form) {
        form.addEventListener('submit', function(e) {
            const requiredFields = form.querySelectorAll('[required]');
            let isValid = true;
            
            requiredFields.forEach(field => {
                if (!field.value.trim()) {
                    isValid = false;
                    field.classList.add('border-red-300');
                } else {
                    field.classList.remove('border-red-300');
                }
            });
            
            // Email validation
            const emailField = form.querySelector('#email');
            if (emailField && emailField.value.trim() && !validateEmail(emailField.value)) {
                isValid = false;
                emailField.classList.add('border-red-300');
            }
            
            if (!isValid) {
                e.preventDefault();
                showNotification('Please fill in all required fields correctly.', 'error');
            }
        });
    }
}

function validateEmail(email) {
    const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return re.test(email);
}

function showNotification(message, type = 'info') {
    // Remove existing notifications
    const existingNotification = document.querySelector('.custom-notification');
    if (existingNotification) {
        existingNotification.remove();
    }
    
    // Create notification element
    const notification = document.createElement('div');
    notification.className = `custom-notification fixed top-4 right-4 z-50 px-6 py-4 rounded-lg shadow-lg transform transition-all duration-300 ${
        type === 'success' ? 'bg-green-500 text-white' :
        type === 'error' ? 'bg-red-500 text-white' :
        'bg-blue-500 text-white'
    }`;
    
    notification.innerHTML = `
        <div class="flex items-center space-x-3">
            <i class="fas ${
                type === 'success' ? 'fa-check-circle' :
                type === 'error' ? 'fa-exclamation-circle' :
                'fa-info-circle'
            }"></i>
            <span>${message}</span>
        </div>
    `;
    
    // Add to page
    document.body.appendChild(notification);
    
    // Animate in
    setTimeout(() => {
        notification.classList.add('translate-x-0', 'opacity-100');
    }, 10);
    
    // Remove after 5 seconds
    setTimeout(() => {
        notification.classList.remove('translate-x-0', 'opacity-100');
        notification.classList.add('translate-x-full', 'opacity-0');
        setTimeout(() => {
            notification.remove();
        }, 300);
    }, 5000);
}
</script>

<?php 
require_once '../includes/footer.php';
?>