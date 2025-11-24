
<?php
$page_title = "Our Services";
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
            <span class="text-sm font-medium text-white">What We Offer</span>
        </div>
        
        <h1 class="text-5xl lg:text-6xl font-bold mb-6 leading-tight">
            <span class="text-white">Comprehensive</span>
            <span class="text-transparent bg-clip-text bg-gradient-to-r from-yellow-400 to-orange-500 block">Export Services</span>
        </h1>
        
        <p class="text-xl text-blue-100 leading-relaxed max-w-3xl mx-auto">
            End-to-end agro export solutions tailored to meet global market demands. 
            From sourcing to delivery, we handle every aspect of your export requirements.
        </p>
    </div>
</section>

<!-- Main Services Section -->
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-6">
        <div class="text-center mb-16">
            <div class="inline-flex items-center space-x-2 bg-blue-100 text-blue-600 rounded-full px-4 py-2 mb-4">
                <i class="fas fa-cogs"></i>
                <span class="font-semibold">Our Services</span>
            </div>
            <h2 class="text-4xl font-bold text-gray-900 mb-4">End-to-End Export Solutions</h2>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                We provide comprehensive agro export services that ensure quality, reliability, and timely delivery to international markets.
            </p>
        </div>
        
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- Service 1 -->
            <div class="bg-gradient-to-br from-white to-blue-50 rounded-2xl p-8 hover-lift border border-blue-100 shadow-lg service-card">
                <div class="w-16 h-16 bg-gradient-to-br from-blue-500 to-blue-600 rounded-2xl flex items-center justify-center mb-6 shadow-lg">
                    <i class="fas fa-search text-white text-2xl"></i>
                </div>
                <h3 class="text-2xl font-bold text-gray-900 mb-4">Quality Sourcing</h3>
                <p class="text-gray-600 leading-relaxed mb-6">
                    We source premium quality agro products directly from trusted farmers and certified suppliers, 
                    ensuring consistent quality and reliable supply.
                </p>
                <ul class="space-y-3 text-gray-600">
                    <li class="flex items-center space-x-3">
                        <i class="fas fa-check-circle text-green-500 text-sm"></i>
                        <span>Direct farmer partnerships</span>
                    </li>
                    <li class="flex items-center space-x-3">
                        <i class="fas fa-check-circle text-green-500 text-sm"></i>
                        <span>Rigorous quality checks</span>
                    </li>
                    <li class="flex items-center space-x-3">
                        <i class="fas fa-check-circle text-green-500 text-sm"></i>
                        <span>Certified suppliers only</span>
                    </li>
                </ul>
            </div>
            
            <!-- Service 2 -->
            <div class="bg-gradient-to-br from-white to-green-50 rounded-2xl p-8 hover-lift border border-green-100 shadow-lg service-card">
                <div class="w-16 h-16 bg-gradient-to-br from-green-500 to-green-600 rounded-2xl flex items-center justify-center mb-6 shadow-lg">
                    <i class="fas fa-vial text-white text-2xl"></i>
                </div>
                <h3 class="text-2xl font-bold text-gray-900 mb-4">Quality Control</h3>
                <p class="text-gray-600 leading-relaxed mb-6">
                    Comprehensive quality testing and certification to meet international standards and 
                    specific client requirements.
                </p>
                <ul class="space-y-3 text-gray-600">
                    <li class="flex items-center space-x-3">
                        <i class="fas fa-check-circle text-green-500 text-sm"></i>
                        <span>Laboratory testing</span>
                    </li>
                    <li class="flex items-center space-x-3">
                        <i class="fas fa-check-circle text-green-500 text-sm"></i>
                        <span>International certifications</span>
                    </li>
                    <li class="flex items-center space-x-3">
                        <i class="fas fa-check-circle text-green-500 text-sm"></i>
                        <span>Custom quality parameters</span>
                    </li>
                </ul>
            </div>
            
            <!-- Service 3 -->
            <div class="bg-gradient-to-br from-white to-purple-50 rounded-2xl p-8 hover-lift border border-purple-100 shadow-lg service-card">
                <div class="w-16 h-16 bg-gradient-to-br from-purple-500 to-purple-600 rounded-2xl flex items-center justify-center mb-6 shadow-lg">
                    <i class="fas fa-box text-white text-2xl"></i>
                </div>
                <h3 class="text-2xl font-bold text-gray-900 mb-4">Processing & Packaging</h3>
                <p class="text-gray-600 leading-relaxed mb-6">
                    State-of-the-art processing facilities and customized packaging solutions to preserve 
                    product quality and meet market specifications.
                </p>
                <ul class="space-y-3 text-gray-600">
                    <li class="flex items-center space-x-3">
                        <i class="fas fa-check-circle text-green-500 text-sm"></i>
                        <span>Custom packaging</span>
                    </li>
                    <li class="flex items-center space-x-3">
                        <i class="fas fa-check-circle text-green-500 text-sm"></i>
                        <span>Modern processing units</span>
                    </li>
                    <li class="flex items-center space-x-3">
                        <i class="fas fa-check-circle text-green-500 text-sm"></i>
                        <span>Quality preservation</span>
                    </li>
                </ul>
            </div>
            
            <!-- Service 4 -->
            <div class="bg-gradient-to-br from-white to-yellow-50 rounded-2xl p-8 hover-lift border border-yellow-100 shadow-lg service-card">
                <div class="w-16 h-16 bg-gradient-to-br from-yellow-500 to-yellow-600 rounded-2xl flex items-center justify-center mb-6 shadow-lg">
                    <i class="fas fa-ship text-white text-2xl"></i>
                </div>
                <h3 class="text-2xl font-bold text-gray-900 mb-4">International Logistics</h3>
                <p class="text-gray-600 leading-relaxed mb-6">
                    Efficient shipping and logistics management by sea and air, ensuring timely delivery 
                    to destinations worldwide.
                </p>
                <ul class="space-y-3 text-gray-600">
                    <li class="flex items-center space-x-3">
                        <i class="fas fa-check-circle text-green-500 text-sm"></i>
                        <span>Sea & air freight</span>
                    </li>
                    <li class="flex items-center space-x-3">
                        <i class="fas fa-check-circle text-green-500 text-sm"></i>
                        <span>Temperature control</span>
                    </li>
                    <li class="flex items-center space-x-3">
                        <i class="fas fa-check-circle text-green-500 text-sm"></i>
                        <span>Real-time tracking</span>
                    </li>
                </ul>
            </div>
            
            <!-- Service 5 -->
            <div class="bg-gradient-to-br from-white to-red-50 rounded-2xl p-8 hover-lift border border-red-100 shadow-lg service-card">
                <div class="w-16 h-16 bg-gradient-to-br from-red-500 to-red-600 rounded-2xl flex items-center justify-center mb-6 shadow-lg">
                    <i class="fas fa-file-contract text-white text-2xl"></i>
                </div>
                <h3 class="text-2xl font-bold text-gray-900 mb-4">Documentation & Compliance</h3>
                <p class="text-gray-600 leading-relaxed mb-6">
                    Complete documentation handling and regulatory compliance for smooth customs clearance 
                    and international trade.
                </p>
                <ul class="space-y-3 text-gray-600">
                    <li class="flex items-center space-x-3">
                        <i class="fas fa-check-circle text-green-500 text-sm"></i>
                        <span>Export documentation</span>
                    </li>
                    <li class="flex items-center space-x-3">
                        <i class="fas fa-check-circle text-green-500 text-sm"></i>
                        <span>Customs clearance</span>
                    </li>
                    <li class="flex items-center space-x-3">
                        <i class="fas fa-check-circle text-green-500 text-sm"></i>
                        <span>Regulatory compliance</span>
                    </li>
                </ul>
            </div>
            
            <!-- Service 6 -->
            <div class="bg-gradient-to-br from-white to-indigo-50 rounded-2xl p-8 hover-lift border border-indigo-100 shadow-lg service-card">
                <div class="w-16 h-16 bg-gradient-to-br from-indigo-500 to-indigo-600 rounded-2xl flex items-center justify-center mb-6 shadow-lg">
                    <i class="fas fa-headset text-white text-2xl"></i>
                </div>
                <h3 class="text-2xl font-bold text-gray-900 mb-4">Customer Support</h3>
                <p class="text-gray-600 leading-relaxed mb-6">
                    Dedicated account management and 24/7 support to ensure seamless communication 
                    and address any concerns promptly.
                </p>
                <ul class="space-y-3 text-gray-600">
                    <li class="flex items-center space-x-3">
                        <i class="fas fa-check-circle text-green-500 text-sm"></i>
                        <span>Dedicated account managers</span>
                    </li>
                    <li class="flex items-center space-x-3">
                        <i class="fas fa-check-circle text-green-500 text-sm"></i>
                        <span>24/7 multilingual support</span>
                    </li>
                    <li class="flex items-center space-x-3">
                        <i class="fas fa-check-circle text-green-500 text-sm"></i>
                        <span>Regular updates</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- Process Section -->
<section class="py-20 bg-gradient-to-br from-gray-50 to-blue-50">
    <div class="max-w-7xl mx-auto px-6">
        <div class="text-center mb-16">
            <div class="inline-flex items-center space-x-2 bg-green-100 text-green-600 rounded-full px-4 py-2 mb-4">
                <i class="fas fa-sitemap"></i>
                <span class="font-semibold">Our Process</span>
            </div>
            <h2 class="text-4xl font-bold text-gray-900 mb-4">How We Work</h2>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                A streamlined export process designed for efficiency, transparency, and customer satisfaction
            </p>
        </div>
        
        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
            <!-- Step 1 -->
            <div class="text-center process-step">
                <div class="relative mb-6">
                    <div class="w-20 h-20 bg-blue-600 rounded-2xl flex items-center justify-center mx-auto shadow-lg">
                        <span class="text-white text-2xl font-bold">1</span>
                    </div>
                    <div class="absolute -right-4 top-1/2 transform -translate-y-1/2 w-8 h-0.5 bg-blue-200 hidden lg:block"></div>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-3">Enquiry & Requirement Analysis</h3>
                <p class="text-gray-600 text-sm">
                    We understand your specific needs, quality requirements, and delivery expectations.
                </p>
            </div>
            
            <!-- Step 2 -->
            <div class="text-center process-step">
                <div class="relative mb-6">
                    <div class="w-20 h-20 bg-green-600 rounded-2xl flex items-center justify-center mx-auto shadow-lg">
                        <span class="text-white text-2xl font-bold">2</span>
                    </div>
                    <div class="absolute -right-4 top-1/2 transform -translate-y-1/2 w-8 h-0.5 bg-green-200 hidden lg:block"></div>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-3">Sourcing & Quality Check</h3>
                <p class="text-gray-600 text-sm">
                    We source the best products and conduct rigorous quality testing to meet standards.
                </p>
            </div>
            
            <!-- Step 3 -->
            <div class="text-center process-step">
                <div class="relative mb-6">
                    <div class="w-20 h-20 bg-yellow-600 rounded-2xl flex items-center justify-center mx-auto shadow-lg">
                        <span class="text-white text-2xl font-bold">3</span>
                    </div>
                    <div class="absolute -right-4 top-1/2 transform -translate-y-1/2 w-8 h-0.5 bg-yellow-200 hidden lg:block"></div>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-3">Processing & Packaging</h3>
                <p class="text-gray-600 text-sm">
                    Products are processed, packaged, and labeled according to your specifications.
                </p>
            </div>
            
            <!-- Step 4 -->
            <div class="text-center process-step">
                <div class="relative mb-6">
                    <div class="w-20 h-20 bg-purple-600 rounded-2xl flex items-center justify-center mx-auto shadow-lg">
                        <span class="text-white text-2xl font-bold">4</span>
                    </div>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-3">Shipping & Delivery</h3>
                <p class="text-gray-600 text-sm">
                    We handle all logistics and ensure timely delivery to your specified destination.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Why Choose Us Section -->
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-6">
        <div class="grid lg:grid-cols-2 gap-12 items-center">
            <!-- Content -->
            <div class="services-content">
                <div class="inline-flex items-center space-x-2 bg-orange-100 text-orange-600 rounded-full px-4 py-2 mb-6">
                    <i class="fas fa-star"></i>
                    <span class="font-semibold">Why Choose Us</span>
                </div>
                
                <h2 class="text-4xl font-bold text-gray-900 mb-6">The Shivaay International Advantage</h2>
                
                <div class="space-y-6">
                    <div class="flex items-start space-x-4 advantage-item">
                        <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-shield-alt text-blue-600 text-xl"></i>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-gray-900 mb-2">Quality Assurance</h3>
                            <p class="text-gray-600">
                                Rigorous quality control at every stage ensures that only the finest products reach our clients.
                            </p>
                        </div>
                    </div>
                    
                    <div class="flex items-start space-x-4 advantage-item">
                        <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-clock text-green-600 text-xl"></i>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-gray-900 mb-2">Timely Delivery</h3>
                            <p class="text-gray-600">
                                Efficient logistics and established shipping partnerships guarantee on-time delivery worldwide.
                            </p>
                        </div>
                    </div>
                    
                    <div class="flex items-start space-x-4 advantage-item">
                        <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-hand-holding-usd text-purple-600 text-xl"></i>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-gray-900 mb-2">Competitive Pricing</h3>
                            <p class="text-gray-600">
                                Direct sourcing and efficient operations enable us to offer competitive prices without compromising quality.
                            </p>
                        </div>
                    </div>
                    
                    <div class="flex items-start space-x-4 advantage-item">
                        <div class="w-12 h-12 bg-red-100 rounded-xl flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-globe text-red-600 text-xl"></i>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-gray-900 mb-2">Global Network</h3>
                            <p class="text-gray-600">
                                Extensive experience in exporting to multiple countries with understanding of diverse market requirements.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Image -->
            <div class="relative">
                <img src="https://images.unsplash.com/photo-1560472354-b33ff0c44a43?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2064&q=80" 
                     alt="Export Services" 
                     class="rounded-2xl shadow-2xl">
                <div class="absolute -bottom-6 -right-6 bg-white rounded-2xl p-6 shadow-2xl">
                    <div class="flex items-center space-x-4">
                        <div class="w-16 h-16 bg-green-100 rounded-2xl flex items-center justify-center">
                            <i class="fas fa-trophy text-green-600 text-2xl"></i>
                        </div>
                        <div>
                            <div class="font-bold text-gray-900 text-lg">Trusted Partner</div>
                            <div class="text-sm text-gray-600">1000+ Clients Worldwide</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-20 relative overflow-hidden">
    <div class="absolute inset-0 bg-gradient-to-br from-blue-600 to-blue-800"></div>
    <div class="absolute inset-0 bg-[url('https://images.unsplash.com/photo-1558618047-3c8c76ca7d13?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2128&q=80')] bg-cover bg-center opacity-10"></div>
    
    <div class="relative max-w-4xl mx-auto px-6 text-center">
        <h2 class="text-4xl lg:text-5xl font-bold text-white mb-6">Ready to Start Exporting?</h2>
        <p class="text-xl text-blue-100 mb-8 max-w-2xl mx-auto leading-relaxed">
            Let us handle your agro export needs with our comprehensive services and expertise in international trade.
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="contact-us.php" class="bg-white text-blue-600 px-8 py-4 rounded-xl font-semibold hover:bg-gray-50 transition-all duration-300 shadow-lg hover:shadow-xl text-lg group">
                <span class="flex items-center justify-center space-x-2">
                    <span>Get Free Consultation</span>
                    <i class="fas fa-arrow-right group-hover:translate-x-1 transition-transform duration-300"></i>
                </span>
            </a>
            <a href="tel:+1234567890" class="border-2 border-white/30 text-white px-8 py-4 rounded-xl font-semibold hover:bg-white/10 transition-all duration-300 backdrop-blur-sm text-lg group">
                <span class="flex items-center justify-center space-x-2">
                    <span>Call Our Experts</span>
                    <i class="fas fa-phone group-hover:scale-110 transition-transform duration-300"></i>
                </span>
            </a>
        </div>
    </div>
</section>

<!-- Services JavaScript -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    initializeServicesAnimations();
});

function initializeServicesAnimations() {
    if (typeof gsap !== 'undefined' && typeof ScrollTrigger !== 'undefined') {
        gsap.registerPlugin(ScrollTrigger);
        
        // Hero section animations
        gsap.from('.hero-gradient .bg-white\\/10', {
            duration: 1.2,
            y: 50,
            opacity: 0,
            ease: 'power3.out'
        });
        
        // Services cards animation
        const serviceCards = document.querySelectorAll('.service-card');
        if (serviceCards.length > 0) {
            gsap.from('.service-card', {
                scrollTrigger: {
                    trigger: '.service-card',
                    start: 'top 85%',
                    toggleActions: 'play none none reverse'
                },
                duration: 1,
                y: 60,
                opacity: 0,
                stagger: 0.2,
                ease: 'power3.out'
            });
        }
        
        // Process steps animation
        const processSteps = document.querySelectorAll('.process-step');
        if (processSteps.length > 0) {
            gsap.from('.process-step', {
                scrollTrigger: {
                    trigger: '.process-step',
                    start: 'top 90%',
                    toggleActions: 'play none none reverse'
                },
                duration: 1,
                y: 40,
                opacity: 0,
                stagger: 0.3,
                ease: 'power3.out'
            });
        }
        
        // Advantages animation
        const advantageItems = document.querySelectorAll('.advantage-item');
        if (advantageItems.length > 0) {
            gsap.from('.advantage-item', {
                scrollTrigger: {
                    trigger: '.advantage-item',
                    start: 'top 85%',
                    toggleActions: 'play none none reverse'
                },
                duration: 1,
                x: -50,
                opacity: 0,
                stagger: 0.2,
                ease: 'power3.out'
            });
        }
        
        // Services content animation
        gsap.from('.services-content', {
            scrollTrigger: {
                trigger: '.services-content',
                start: 'top 80%',
                toggleActions: 'play none none reverse'
            },
            duration: 1,
            x: -50,
            opacity: 0,
            ease: 'power3.out'
        });
    }
}
</script>

<?php 
require_once '../includes/footer.php';
?>