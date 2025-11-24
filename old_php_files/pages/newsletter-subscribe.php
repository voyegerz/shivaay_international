
<?php
$page_title = "Newsletter Subscription";
require_once '../includes/config.php';
require_once '../includes/header.php';

// Handle newsletter subscription
$message = '';
$message_type = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = sanitize_input($_POST['email'], 'email');
    
    if (validate_email($email)) {
        $result = add_newsletter_subscriber($email);
        $message = $result['message'];
        $message_type = $result['success'] ? 'success' : 'error';
    } else {
        $message = 'Please enter a valid email address.';
        $message_type = 'error';
    }
}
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
            <span class="text-sm font-medium text-white">Stay Informed</span>
        </div>
        
        <h1 class="text-5xl lg:text-6xl font-bold mb-6 leading-tight">
            <span class="text-white">Stay Updated with</span>
            <span class="text-transparent bg-clip-text bg-gradient-to-r from-yellow-400 to-orange-500 block">Our Newsletter</span>
        </h1>
        
        <p class="text-xl text-blue-100 leading-relaxed max-w-3xl mx-auto">
            Get the latest insights, market trends, and exclusive updates from Shivaay International 
            delivered directly to your inbox.
        </p>
    </div>
</section>

<!-- Newsletter Subscription Section -->
<section class="py-20 bg-white">
    <div class="max-w-4xl mx-auto px-6">
        <div class="grid lg:grid-cols-2 gap-12 items-center">
            <!-- Subscription Form -->
            <div class="newsletter-content">
                <div class="inline-flex items-center space-x-2 bg-blue-100 text-blue-600 rounded-full px-4 py-2 mb-6">
                    <i class="fas fa-envelope"></i>
                    <span class="font-semibold">Subscribe Now</span>
                </div>
                
                <h2 class="text-4xl font-bold text-gray-900 mb-6">Join Our Community</h2>
                
                <p class="text-lg text-gray-600 leading-relaxed mb-8">
                    Be the first to know about new product launches, market insights, export opportunities, 
                    and industry trends. Our newsletter is packed with valuable information for agro product 
                    importers and distributors.
                </p>

                <!-- Success/Error Messages -->
                <?php if ($message): ?>
                    <div class="mb-6 p-4 rounded-xl <?php echo $message_type == 'success' ? 'bg-green-100 text-green-700 border border-green-200' : 'bg-red-100 text-red-700 border border-red-200'; ?>">
                        <div class="flex items-center space-x-3">
                            <i class="fas <?php echo $message_type == 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'; ?>"></i>
                            <span><?php echo $message; ?></span>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Subscription Form -->
                <form method="POST" id="newsletterSubscriptionForm" class="space-y-6">
                    <div>
                        <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">
                            Email Address *
                        </label>
                        <input type="email" 
                               id="email" 
                               name="email" 
                               required 
                               placeholder="your.email@example.com"
                               class="w-full px-6 py-4 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent shadow-sm transition-all duration-300"
                               value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                    </div>
                    
                    <button type="submit" 
                            class="w-full bg-blue-600 text-white py-4 rounded-xl font-semibold hover:bg-blue-700 transition-all duration-300 shadow-lg hover:shadow-xl flex items-center justify-center space-x-3 group">
                        <span>Subscribe to Newsletter</span>
                        <i class="fas fa-paper-plane group-hover:translate-x-1 transition-transform duration-300"></i>
                    </button>
                    
                    <p class="text-sm text-gray-500 text-center">
                        We respect your privacy. Unsubscribe at any time. Read our 
                        <a href="#" class="text-blue-600 hover:text-blue-700 font-semibold">Privacy Policy</a>.
                    </p>
                </form>
            </div>
            
            <!-- Benefits Section -->
            <div class="bg-gradient-to-br from-blue-50 to-indigo-100 rounded-2xl p-8">
                <h3 class="text-2xl font-bold text-gray-900 mb-6">What You'll Receive</h3>
                
                <div class="space-y-6">
                    <div class="flex items-start space-x-4 benefit-item">
                        <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-chart-line text-blue-600 text-xl"></i>
                        </div>
                        <div>
                            <h4 class="text-lg font-semibold text-gray-900 mb-2">Market Insights</h4>
                            <p class="text-gray-600">
                                Regular updates on global agro market trends, pricing, and demand patterns.
                            </p>
                        </div>
                    </div>
                    
                    <div class="flex items-start space-x-4 benefit-item">
                        <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-box-open text-green-600 text-xl"></i>
                        </div>
                        <div>
                            <h4 class="text-lg font-semibold text-gray-900 mb-2">New Product Launches</h4>
                            <p class="text-gray-600">
                                Be the first to know about new agro products and seasonal availability.
                            </p>
                        </div>
                    </div>
                    
                    <div class="flex items-start space-x-4 benefit-item">
                        <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-tags text-purple-600 text-xl"></i>
                        </div>
                        <div>
                            <h4 class="text-lg font-semibold text-gray-900 mb-2">Exclusive Offers</h4>
                            <p class="text-gray-600">
                                Special discounts and promotional offers available only to subscribers.
                            </p>
                        </div>
                    </div>
                    
                    <div class="flex items-start space-x-4 benefit-item">
                        <div class="w-12 h-12 bg-orange-100 rounded-xl flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-graduation-cap text-orange-600 text-xl"></i>
                        </div>
                        <div>
                            <h4 class="text-lg font-semibold text-gray-900 mb-2">Expert Knowledge</h4>
                            <p class="text-gray-600">
                                Tips, guides, and best practices from our export specialists.
                            </p>
                        </div>
                    </div>
                </div>
                
                <!-- Stats -->
                <div class="mt-8 pt-8 border-t border-gray-200">
                    <div class="grid grid-cols-3 gap-4 text-center">
                        <div>
                            <div class="text-2xl font-bold text-blue-600">2,500+</div>
                            <div class="text-sm text-gray-600">Subscribers</div>
                        </div>
                        <div>
                            <div class="text-2xl font-bold text-green-600">Monthly</div>
                            <div class="text-sm text-gray-600">Updates</div>
                        </div>
                        <div>
                            <div class="text-2xl font-bold text-purple-600">98%</div>
                            <div class="text-sm text-gray-600">Satisfaction</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Testimonials Section -->
<section class="py-20 bg-gradient-to-br from-gray-50 to-blue-50">
    <div class="max-w-7xl mx-auto px-6">
        <div class="text-center mb-16">
            <div class="inline-flex items-center space-x-2 bg-green-100 text-green-600 rounded-full px-4 py-2 mb-4">
                <i class="fas fa-comments"></i>
                <span class="font-semibold">What Subscribers Say</span>
            </div>
            <h2 class="text-4xl font-bold text-gray-900 mb-4">Trusted by Industry Professionals</h2>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                Hear from distributors and importers who rely on our newsletter for valuable market insights.
            </p>
        </div>
        
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- Testimonial 1 -->
            <div class="bg-white rounded-2xl p-6 shadow-lg border border-gray-100 testimonial-card">
                <div class="flex items-center space-x-4 mb-4">
                    <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
                        <span class="text-blue-600 font-bold text-sm">JD</span>
                    </div>
                    <div>
                        <h4 class="font-semibold text-gray-900">John Davis</h4>
                        <p class="text-sm text-gray-600">Food Imports USA</p>
                    </div>
                </div>
                <p class="text-gray-600 leading-relaxed">
                    "The market insights from Shivaay International's newsletter have been invaluable for our 
                    purchasing decisions. We've saved thousands by timing our orders based on their trend analysis."
                </p>
                <div class="flex items-center space-x-1 mt-4">
                    <?php for ($i = 0; $i < 5; $i++): ?>
                        <i class="fas fa-star text-yellow-400 text-sm"></i>
                    <?php endfor; ?>
                </div>
            </div>
            
            <!-- Testimonial 2 -->
            <div class="bg-white rounded-2xl p-6 shadow-lg border border-gray-100 testimonial-card">
                <div class="flex items-center space-x-4 mb-4">
                    <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center">
                        <span class="text-green-600 font-bold text-sm">SM</span>
                    </div>
                    <div>
                        <h4 class="font-semibold text-gray-900">Sarah Mohammed</h4>
                        <p class="text-sm text-gray-600">Middle East Distributors</p>
                    </div>
                </div>
                <p class="text-gray-600 leading-relaxed">
                    "As a distributor in the Gulf region, staying updated on Indian agro exports is crucial. 
                    Their newsletter provides exactly the information we need to make informed decisions."
                </p>
                <div class="flex items-center space-x-1 mt-4">
                    <?php for ($i = 0; $i < 5; $i++): ?>
                        <i class="fas fa-star text-yellow-400 text-sm"></i>
                    <?php endfor; ?>
                </div>
            </div>
            
            <!-- Testimonial 3 -->
            <div class="bg-white rounded-2xl p-6 shadow-lg border border-gray-100 testimonial-card">
                <div class="flex items-center space-x-4 mb-4">
                    <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center">
                        <span class="text-purple-600 font-bold text-sm">MC</span>
                    </div>
                    <div>
                        <h4 class="font-semibold text-gray-900">Michael Chen</h4>
                        <p class="text-sm text-gray-600">Asia Pacific Foods</p>
                    </div>
                </div>
                <p class="text-gray-600 leading-relaxed">
                    "The quality standards and export guidelines shared in their newsletter have helped us 
                    maintain excellent relationships with our suppliers. Highly recommended for anyone in agro trade."
                </p>
                <div class="flex items-center space-x-1 mt-4">
                    <?php for ($i = 0; $i < 5; $i++): ?>
                        <i class="fas fa-star text-yellow-400 text-sm"></i>
                    <?php endfor; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FAQ Section -->
<section class="py-20 bg-white">
    <div class="max-w-4xl mx-auto px-6">
        <div class="text-center mb-16">
            <div class="inline-flex items-center space-x-2 bg-yellow-100 text-yellow-600 rounded-full px-4 py-2 mb-4">
                <i class="fas fa-question-circle"></i>
                <span class="font-semibold">FAQ</span>
            </div>
            <h2 class="text-4xl font-bold text-gray-900 mb-4">Frequently Asked Questions</h2>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                Everything you need to know about our newsletter subscription.
            </p>
        </div>
        
        <div class="space-y-6">
            <!-- FAQ Item 1 -->
            <div class="bg-gray-50 rounded-2xl p-6 faq-item">
                <h3 class="text-lg font-semibold text-gray-900 mb-3 flex items-center justify-between cursor-pointer">
                    <span>How often will I receive the newsletter?</span>
                    <i class="fas fa-chevron-down text-gray-400 transition-transform duration-300"></i>
                </h3>
                <div class="text-gray-600 leading-relaxed hidden">
                    We send our main newsletter monthly, with occasional special editions for important 
                    market updates, new product launches, or exclusive offers. You'll typically receive 
                    1-2 emails per month.
                </div>
            </div>
            
            <!-- FAQ Item 2 -->
            <div class="bg-gray-50 rounded-2xl p-6 faq-item">
                <h3 class="text-lg font-semibold text-gray-900 mb-3 flex items-center justify-between cursor-pointer">
                    <span>Can I unsubscribe at any time?</span>
                    <i class="fas fa-chevron-down text-gray-400 transition-transform duration-300"></i>
                </h3>
                <div class="text-gray-600 leading-relaxed hidden">
                    Absolutely! Every newsletter includes an unsubscribe link in the footer. You can also 
                    contact us directly to be removed from our mailing list. We process unsubscribe requests 
                    immediately.
                </div>
            </div>
            
            <!-- FAQ Item 3 -->
            <div class="bg-gray-50 rounded-2xl p-6 faq-item">
                <h3 class="text-lg font-semibold text-gray-900 mb-3 flex items-center justify-between cursor-pointer">
                    <span>What type of content do you share?</span>
                    <i class="fas fa-chevron-down text-gray-400 transition-transform duration-300"></i>
                </h3>
                <div class="text-gray-600 leading-relaxed hidden">
                    Our newsletter includes market trends, new product information, export regulations updates, 
                    pricing insights, success stories from our clients, and expert tips for agro product 
                    importers and distributors.
                </div>
            </div>
            
            <!-- FAQ Item 4 -->
            <div class="bg-gray-50 rounded-2xl p-6 faq-item">
                <h3 class="text-lg font-semibold text-gray-900 mb-3 flex items-center justify-between cursor-pointer">
                    <span>Is my email address safe with you?</span>
                    <i class="fas fa-chevron-down text-gray-400 transition-transform duration-300"></i>
                </h3>
                <div class="text-gray-600 leading-relaxed hidden">
                    Yes, we take your privacy seriously. We never share, sell, or rent your email address 
                    to third parties. Your information is stored securely and used only for sending our 
                    newsletter and relevant updates.
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Final CTA Section -->
<section class="py-20 relative overflow-hidden">
    <div class="absolute inset-0 bg-gradient-to-br from-blue-600 to-blue-800"></div>
    <div class="absolute inset-0 bg-[url('https://images.unsplash.com/photo-1558618047-3c8c76ca7d13?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2128&q=80')] bg-cover bg-center opacity-10"></div>
    
    <div class="relative max-w-4xl mx-auto px-6 text-center">
        <h2 class="text-4xl lg:text-5xl font-bold text-white mb-6">Ready to Stay Informed?</h2>
        <p class="text-xl text-blue-100 mb-8 max-w-2xl mx-auto leading-relaxed">
            Join thousands of industry professionals who rely on our insights for their business success.
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="#newsletterSubscriptionForm" 
               class="bg-white text-blue-600 px-8 py-4 rounded-xl font-semibold hover:bg-gray-50 transition-all duration-300 shadow-lg hover:shadow-xl text-lg group scroll-smooth">
                <span class="flex items-center justify-center space-x-2">
                    <span>Subscribe Now</span>
                    <i class="fas fa-arrow-down group-hover:translate-y-1 transition-transform duration-300"></i>
                </span>
            </a>
            <a href="contact-us.php" 
               class="border-2 border-white/30 text-white px-8 py-4 rounded-xl font-semibold hover:bg-white/10 transition-all duration-300 backdrop-blur-sm text-lg group">
                <span class="flex items-center justify-center space-x-2">
                    <span>Contact Us</span>
                    <i class="fas fa-envelope group-hover:scale-110 transition-transform duration-300"></i>
                </span>
            </a>
        </div>
    </div>
</section>

<!-- Newsletter JavaScript -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    initializeNewsletterAnimations();
    initializeFAQAccordion();
    initializeFormValidation();
});

function initializeNewsletterAnimations() {
    if (typeof gsap !== 'undefined' && typeof ScrollTrigger !== 'undefined') {
        gsap.registerPlugin(ScrollTrigger);
        
        // Hero section animations
        gsap.from('.hero-gradient .bg-white\\/10', {
            duration: 1.2,
            y: 50,
            opacity: 0,
            ease: 'power3.out'
        });
        
        // Newsletter content animation
        gsap.from('.newsletter-content', {
            scrollTrigger: {
                trigger: '.newsletter-content',
                start: 'top 80%',
                toggleActions: 'play none none reverse'
            },
            duration: 1,
            x: -50,
            opacity: 0,
            ease: 'power3.out'
        });
        
        // Benefits animation
        const benefitItems = document.querySelectorAll('.benefit-item');
        if (benefitItems.length > 0) {
            gsap.from('.benefit-item', {
                scrollTrigger: {
                    trigger: '.benefit-item',
                    start: 'top 85%',
                    toggleActions: 'play none none reverse'
                },
                duration: 1,
                x: 50,
                opacity: 0,
                stagger: 0.2,
                ease: 'power3.out'
            });
        }
        
        // Testimonials animation
        const testimonialCards = document.querySelectorAll('.testimonial-card');
        if (testimonialCards.length > 0) {
            gsap.from('.testimonial-card', {
                scrollTrigger: {
                    trigger: '.testimonial-card',
                    start: 'top 85%',
                    toggleActions: 'play none none reverse'
                },
                duration: 1,
                y: 60,
                opacity: 0,
                stagger: 0.3,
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
    const form = document.getElementById('newsletterSubscriptionForm');
    const emailInput = document.getElementById('email');
    
    if (form && emailInput) {
        form.addEventListener('submit', function(e) {
            const email = emailInput.value.trim();
            
            if (!validateEmail(email)) {
                e.preventDefault();
                showNotification('Please enter a valid email address.', 'error');
                emailInput.focus();
                return;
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

// Smooth scroll for CTA button
document.querySelectorAll('.scroll-smooth').forEach(link => {
    link.addEventListener('click', function(e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            target.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }
    });
});
</script>

<?php 
require_once '../includes/footer.php';
?>