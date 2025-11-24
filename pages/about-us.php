
<?php
$page_title = "About Us";
require_once '../includes/config.php';
require_once '../includes/header.php';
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
            <span class="text-sm font-medium text-white">Our Story</span>
        </div>
        
        <h1 class="text-5xl lg:text-6xl font-bold mb-6 leading-tight">
            <span class="text-white">About Shivaay</span>
            <span class="text-transparent bg-clip-text bg-gradient-to-r from-yellow-400 to-orange-500 block">International</span>
        </h1>
        
        <p class="text-xl text-blue-100 leading-relaxed max-w-3xl mx-auto">
            Leading the global agro export industry with trust, quality, and reliability since our inception. 
            Connecting Indian agricultural excellence with international markets.
        </p>
    </div>
</section>

<!-- Our Story Section -->
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-6">
        <div class="grid lg:grid-cols-2 gap-12 items-center">
            <!-- Story Content -->
            <div class="about-content">
                <div class="inline-flex items-center space-x-2 bg-blue-100 text-blue-600 rounded-full px-4 py-2 mb-6">
                    <i class="fas fa-history"></i>
                    <span class="font-semibold">Our Journey</span>
                </div>
                
                <h2 class="text-4xl font-bold text-gray-900 mb-6">Pioneering Agro Exports Since 2024</h2>
                
                <div class="space-y-4 text-gray-600 leading-relaxed">
                    <p>
                        Shivaay International was founded with a vision to bridge the gap between India's rich agricultural heritage 
                        and global market demands. What started as a small export venture has grown into a trusted name in 
                        international agro trade.
                    </p>
                    
                    <p>
                        We specialize in exporting premium quality rice, wheat, pulses, and spices to distributors across Africa, 
                        the United States, Europe, and the Middle East. Our commitment to quality and reliability has earned us 
                        the trust of clients worldwide.
                    </p>
                    
                    <p>
                        Today, we stand as a symbol of Indian agricultural excellence, connecting farmers with global opportunities 
                        while maintaining the highest standards of quality and service.
                    </p>
                </div>
                
                <!-- Stats -->
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-6 mt-8 pt-8 border-t border-gray-200">
                    <div class="text-center">
                        <div class="text-3xl font-bold text-blue-600 mb-2 about-counter" data-count="50">0</div>
                        <div class="text-sm text-gray-600">Countries Served</div>
                    </div>
                    <div class="text-center">
                        <div class="text-3xl font-bold text-green-600 mb-2 about-counter" data-count="1000">0</div>
                        <div class="text-sm text-gray-600">Happy Clients</div>
                    </div>
                    <div class="text-center">
                        <div class="text-3xl font-bold text-yellow-600 mb-2 about-counter" data-count="50000">0</div>
                        <div class="text-sm text-gray-600">Tons Exported</div>
                    </div>
                    <div class="text-center">
                        <div class="text-3xl font-bold text-purple-600 mb-2 about-counter" data-count="24">0</div>
                        <div class="text-sm text-gray-600">/7 Support</div>
                    </div>
                </div>
            </div>
            
            <!-- Story Image -->
            <div class="relative">
                <img src="https://images.unsplash.com/photo-1586773860418-d37222d8fce3?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2073&q=80" 
                     alt="Our Export Facility" 
                     class="rounded-2xl shadow-2xl">
                <div class="absolute -bottom-6 -left-6 bg-white rounded-2xl p-6 shadow-2xl">
                    <div class="flex items-center space-x-4">
                        <div class="w-16 h-16 bg-blue-100 rounded-2xl flex items-center justify-center">
                            <i class="fas fa-award text-blue-600 text-2xl"></i>
                        </div>
                        <div>
                            <div class="font-bold text-gray-900 text-lg">Certified Exporters</div>
                            <div class="text-sm text-gray-600">ISO & FSSAI Certified</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Mission & Vision Section -->
<section class="py-20 bg-gradient-to-br from-gray-50 to-blue-50">
    <div class="max-w-7xl mx-auto px-6">
        <div class="text-center mb-16">
            <div class="inline-flex items-center space-x-2 bg-blue-100 text-blue-600 rounded-full px-4 py-2 mb-4">
                <i class="fas fa-bullseye"></i>
                <span class="font-semibold">Our Philosophy</span>
            </div>
            <h2 class="text-4xl font-bold text-gray-900 mb-4">Mission & Vision</h2>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                Driving agricultural excellence through innovation, quality, and global partnerships
            </p>
        </div>
        
        <div class="grid md:grid-cols-2 gap-8">
            <!-- Mission -->
            <div class="bg-white rounded-2xl p-8 shadow-lg border border-blue-100 about-card">
                <div class="w-16 h-16 bg-blue-100 rounded-2xl flex items-center justify-center mb-6">
                    <i class="fas fa-rocket text-blue-600 text-2xl"></i>
                </div>
                <h3 class="text-2xl font-bold text-gray-900 mb-4">Our Mission</h3>
                <p class="text-gray-600 leading-relaxed mb-4">
                    To become the most trusted global partner for agro product exports by delivering 
                    superior quality, ensuring reliable supply chains, and building lasting relationships 
                    with our clients worldwide.
                </p>
                <ul class="space-y-2 text-gray-600">
                    <li class="flex items-center space-x-2">
                        <i class="fas fa-check text-green-500 text-sm"></i>
                        <span>Quality assurance at every stage</span>
                    </li>
                    <li class="flex items-center space-x-2">
                        <i class="fas fa-check text-green-500 text-sm"></i>
                        <span>Sustainable sourcing practices</span>
                    </li>
                    <li class="flex items-center space-x-2">
                        <i class="fas fa-check text-green-500 text-sm"></i>
                        <span>Timely global delivery</span>
                    </li>
                </ul>
            </div>
            
            <!-- Vision -->
            <div class="bg-white rounded-2xl p-8 shadow-lg border border-green-100 about-card">
                <div class="w-16 h-16 bg-green-100 rounded-2xl flex items-center justify-center mb-6">
                    <i class="fas fa-eye text-green-600 text-2xl"></i>
                </div>
                <h3 class="text-2xl font-bold text-gray-900 mb-4">Our Vision</h3>
                <p class="text-gray-600 leading-relaxed mb-4">
                    To revolutionize the global agro export industry by setting new standards of excellence, 
                    fostering innovation, and creating sustainable value for farmers, clients, and communities.
                </p>
                <ul class="space-y-2 text-gray-600">
                    <li class="flex items-center space-x-2">
                        <i class="fas fa-check text-green-500 text-sm"></i>
                        <span>Global market leadership</span>
                    </li>
                    <li class="flex items-center space-x-2">
                        <i class="fas fa-check text-green-500 text-sm"></i>
                        <span>Innovation in agricultural exports</span>
                    </li>
                    <li class="flex items-center space-x-2">
                        <i class="fas fa-check text-green-500 text-sm"></i>
                        <span>Community development initiatives</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- Values Section -->
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-6">
        <div class="text-center mb-16">
            <div class="inline-flex items-center space-x-2 bg-yellow-100 text-yellow-600 rounded-full px-4 py-2 mb-4">
                <i class="fas fa-heart"></i>
                <span class="font-semibold">Our Values</span>
            </div>
            <h2 class="text-4xl font-bold text-gray-900 mb-4">What Drives Us</h2>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                Core principles that guide every decision and action at Shivaay International
            </p>
        </div>
        
        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Value 1 -->
            <div class="text-center about-value">
                <div class="w-20 h-20 bg-blue-100 rounded-2xl flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-medal text-blue-600 text-3xl"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-3">Quality Excellence</h3>
                <p class="text-gray-600">
                    Uncompromising commitment to delivering products that meet the highest international standards and exceed customer expectations.
                </p>
            </div>
            
            <!-- Value 2 -->
            <div class="text-center about-value">
                <div class="w-20 h-20 bg-green-100 rounded-2xl flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-handshake text-green-600 text-3xl"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-3">Reliability</h3>
                <p class="text-gray-600">
                    Consistent performance and dependable service that builds trust and long-term partnerships with our global clients.
                </p>
            </div>
            
            <!-- Value 3 -->
            <div class="text-center about-value">
                <div class="w-20 h-20 bg-purple-100 rounded-2xl flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-users text-purple-600 text-3xl"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-3">Integrity</h3>
                <p class="text-gray-600">
                    Transparent business practices, ethical sourcing, and honest communication in all our dealings.
                </p>
            </div>
            
            <!-- Value 4 -->
            <div class="text-center about-value">
                <div class="w-20 h-20 bg-orange-100 rounded-2xl flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-lightbulb text-orange-600 text-3xl"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-3">Innovation</h3>
                <p class="text-gray-600">
                    Continuous improvement in processes, technology, and services to stay ahead in the dynamic global agro market.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Team Section -->
<section class="py-20 bg-gradient-to-br from-blue-50 to-indigo-100">
    <div class="max-w-7xl mx-auto px-6">
        <div class="text-center mb-16">
            <div class="inline-flex items-center space-x-2 bg-blue-600 text-white rounded-full px-4 py-2 mb-4">
                <i class="fas fa-users"></i>
                <span class="font-semibold">Our Team</span>
            </div>
            <h2 class="text-4xl font-bold text-gray-900 mb-4">Meet Our Leadership</h2>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                Experienced professionals dedicated to driving global agricultural excellence
            </p>
        </div>
        
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- Team Member 1 -->
            <div class="bg-white rounded-2xl p-6 text-center shadow-lg hover-lift border border-gray-100 team-member">
                <div class="w-24 h-24 bg-gradient-to-br from-blue-400 to-blue-600 rounded-full mx-auto mb-4 flex items-center justify-center">
                    <span class="text-white text-2xl font-bold">RK</span>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">Rajesh Kumar</h3>
                <p class="text-blue-600 font-semibold mb-3">Founder & CEO</p>
                <p class="text-gray-600 text-sm">
                    With over 15 years in international trade, Rajesh leads our vision and global expansion strategies.
                </p>
            </div>
            
            <!-- Team Member 2 -->
            <div class="bg-white rounded-2xl p-6 text-center shadow-lg hover-lift border border-gray-100 team-member">
                <div class="w-24 h-24 bg-gradient-to-br from-green-400 to-green-600 rounded-full mx-auto mb-4 flex items-center justify-center">
                    <span class="text-white text-2xl font-bold">PS</span>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">Priya Sharma</h3>
                <p class="text-green-600 font-semibold mb-3">Head of Operations</p>
                <p class="text-gray-600 text-sm">
                    Ensures seamless supply chain management and quality control across all our export operations.
                </p>
            </div>
            
            <!-- Team Member 3 -->
            <div class="bg-white rounded-2xl p-6 text-center shadow-lg hover-lift border border-gray-100 team-member">
                <div class="w-24 h-24 bg-gradient-to-br from-purple-400 to-purple-600 rounded-full mx-auto mb-4 flex items-center justify-center">
                    <span class="text-white text-2xl font-bold">AP</span>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">Amit Patel</h3>
                <p class="text-purple-600 font-semibold mb-3">International Relations</p>
                <p class="text-gray-600 text-sm">
                    Manages global client relationships and market development across Africa, US, and Europe.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-20 relative overflow-hidden">
    <div class="absolute inset-0 bg-gradient-to-br from-blue-600 to-blue-800"></div>
    <div class="absolute inset-0 bg-[url('https://images.unsplash.com/photo-1558618047-3c8c76ca7d13?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2128&q=80')] bg-cover bg-center opacity-10"></div>
    
    <div class="relative max-w-4xl mx-auto px-6 text-center">
        <h2 class="text-4xl lg:text-5xl font-bold text-white mb-6">Ready to Partner With Us?</h2>
        <p class="text-xl text-blue-100 mb-8 max-w-2xl mx-auto leading-relaxed">
            Join our global network of satisfied clients and experience the Shivaay International difference in quality and service.
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="contact-us.php" class="bg-white text-blue-600 px-8 py-4 rounded-xl font-semibold hover:bg-gray-50 transition-all duration-300 shadow-lg hover:shadow-xl text-lg group">
                <span class="flex items-center justify-center space-x-2">
                    <span>Get In Touch</span>
                    <i class="fas fa-arrow-right group-hover:translate-x-1 transition-transform duration-300"></i>
                </span>
            </a>
            <a href="products.php" class="border-2 border-white/30 text-white px-8 py-4 rounded-xl font-semibold hover:bg-white/10 transition-all duration-300 backdrop-blur-sm text-lg group">
                <span class="flex items-center justify-center space-x-2">
                    <span>View Products</span>
                    <i class="fas fa-box group-hover:scale-110 transition-transform duration-300"></i>
                </span>
            </a>
        </div>
    </div>
</section>

<!-- About Us JavaScript -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    initializeAboutAnimations();
    initializeCounterAnimation();
});

function initializeAboutAnimations() {
    if (typeof gsap !== 'undefined' && typeof ScrollTrigger !== 'undefined') {
        gsap.registerPlugin(ScrollTrigger);
        
        // Hero section animations
        gsap.from('.hero-gradient .bg-white\\/10', {
            duration: 1.2,
            y: 50,
            opacity: 0,
            ease: 'power3.out'
        });
        
        // Story section animations
        gsap.from('.about-content', {
            scrollTrigger: {
                trigger: '.about-content',
                start: 'top 80%',
                toggleActions: 'play none none reverse'
            },
            duration: 1,
            x: -50,
            opacity: 0,
            ease: 'power3.out'
        });
        
        // Mission & Vision cards
        const aboutCards = document.querySelectorAll('.about-card');
        if (aboutCards.length > 0) {
            gsap.from('.about-card', {
                scrollTrigger: {
                    trigger: '.about-card',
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
        
        // Values animation
        const aboutValues = document.querySelectorAll('.about-value');
        if (aboutValues.length > 0) {
            gsap.from('.about-value', {
                scrollTrigger: {
                    trigger: '.about-value',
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
        
        // Team members animation
        const teamMembers = document.querySelectorAll('.team-member');
        if (teamMembers.length > 0) {
            gsap.from('.team-member', {
                scrollTrigger: {
                    trigger: '.team-member',
                    start: 'top 85%',
                    toggleActions: 'play none none reverse'
                },
                duration: 1,
                y: 50,
                opacity: 0,
                stagger: 0.2,
                ease: 'power3.out'
            });
        }
    }
}

function initializeCounterAnimation() {
    const counters = document.querySelectorAll('.about-counter');
    
    if (counters.length > 0) {
        counters.forEach(counter => {
            const target = parseInt(counter.getAttribute('data-count'));
            const duration = 2000; // 2 seconds
            const step = target / (duration / 16); // 60fps
            
            let current = 0;
            
            const updateCounter = () => {
                current += step;
                if (current < target) {
                    counter.textContent = Math.floor(current);
                    requestAnimationFrame(updateCounter);
                } else {
                    counter.textContent = target;
                }
            };
            
            // Start counter when in viewport
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        updateCounter();
                        observer.unobserve(entry.target);
                    }
                });
            });
            
            observer.observe(counter);
        });
    }
}
</script>

<?php 
require_once '../includes/footer.php';
?>