<?php
$page_title = "Our Clients";
require_once '../includes/config.php';
require_once '../includes/header.php';

// Get all active clients
$clients = get_clients();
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
            <span class="text-sm font-medium text-white">Global Network</span>
        </div>
        
        <h1 class="text-5xl lg:text-6xl font-bold mb-6 leading-tight">
            <span class="text-white">Our Global</span>
            <span class="text-transparent bg-clip-text bg-gradient-to-r from-yellow-400 to-orange-500 block">Client Partners</span>
        </h1>
        
        <p class="text-xl text-blue-100 leading-relaxed max-w-3xl mx-auto">
            Trusted by distributors and importers worldwide who rely on Shivaay International 
            for premium quality agro products and reliable export services.
        </p>
    </div>
</section>

<!-- Clients Grid Section -->
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-6">
        <div class="text-center mb-16">
            <div class="inline-flex items-center space-x-2 bg-blue-100 text-blue-600 rounded-full px-4 py-2 mb-4">
                <i class="fas fa-handshake"></i>
                <span class="font-semibold">Our Partners</span>
            </div>
            <h2 class="text-4xl font-bold text-gray-900 mb-4">Trusted Worldwide</h2>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                We are proud to serve a diverse portfolio of clients across continents, 
                building lasting relationships based on trust and quality.
            </p>
        </div>

        <!-- Clients Grid -->
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">
            <?php if ($clients && count($clients) > 0): ?>
                <?php foreach ($clients as $client): ?>
                    <div class="bg-white rounded-2xl p-6 hover-lift border border-gray-100 shadow-sm client-card">
                        <div class="h-24 flex items-center justify-center mb-4">
                            <?php if ($client['logo']): ?>
                                <img src="<?php echo UPLOAD_URL . 'clients/' . $client['logo']; ?>" 
                                     alt="<?php echo $client['name']; ?>" 
                                     class="max-h-16 max-w-full object-contain">
                            <?php else: ?>
                                <div class="w-16 h-16 bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl flex items-center justify-center">
                                    <span class="text-white font-bold text-sm"><?php echo substr($client['name'], 0, 2); ?></span>
                                </div>
                            <?php endif; ?>
                        </div>
                        <h3 class="text-lg font-bold text-gray-900 text-center mb-2"><?php echo $client['name']; ?></h3>
                        <p class="text-sm text-gray-600 text-center"><?php echo $client['country']; ?></p>
                        <?php if ($client['website']): ?>
                            <a href="<?php echo $client['website']; ?>" target="_blank" 
                               class="block text-center text-blue-600 hover:text-blue-700 text-sm mt-2">
                                Visit Website
                            </a>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <!-- Placeholder Clients -->
                <div class="bg-white rounded-2xl p-6 hover-lift border border-gray-100 shadow-sm client-card">
                    <div class="h-24 flex items-center justify-center mb-4">
                        <div class="w-16 h-16 bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl flex items-center justify-center">
                            <span class="text-white font-bold text-sm">GF</span>
                        </div>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 text-center mb-2">Global Food Distributors Inc.</h3>
                    <p class="text-sm text-gray-600 text-center">USA</p>
                    <a href="https://globalfooddistributors.com" target="_blank" 
                       class="block text-center text-blue-600 hover:text-blue-700 text-sm mt-2">
                        Visit Website
                    </a>
                </div>

                <div class="bg-white rounded-2xl p-6 hover-lift border border-gray-100 shadow-sm client-card">
                    <div class="h-24 flex items-center justify-center mb-4">
                        <div class="w-16 h-16 bg-gradient-to-br from-green-500 to-green-600 rounded-xl flex items-center justify-center">
                            <span class="text-white font-bold text-sm">ME</span>
                        </div>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 text-center mb-2">Middle East Trading Company</h3>
                    <p class="text-sm text-gray-600 text-center">UAE</p>
                    <a href="https://metrading.ae" target="_blank" 
                       class="block text-center text-blue-600 hover:text-blue-700 text-sm mt-2">
                        Visit Website
                    </a>
                </div>

                <div class="bg-white rounded-2xl p-6 hover-lift border border-gray-100 shadow-sm client-card">
                    <div class="h-24 flex items-center justify-center mb-4">
                        <div class="w-16 h-16 bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl flex items-center justify-center">
                            <span class="text-white font-bold text-sm">EO</span>
                        </div>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 text-center mb-2">European Organic Markets</h3>
                    <p class="text-sm text-gray-600 text-center">Germany</p>
                    <a href="https://euorganicmarkets.eu" target="_blank" 
                       class="block text-center text-blue-600 hover:text-blue-700 text-sm mt-2">
                        Visit Website
                    </a>
                </div>

                <div class="bg-white rounded-2xl p-6 hover-lift border border-gray-100 shadow-sm client-card">
                    <div class="h-24 flex items-center justify-center mb-4">
                        <div class="w-16 h-16 bg-gradient-to-br from-yellow-500 to-yellow-600 rounded-xl flex items-center justify-center">
                            <span class="text-white font-bold text-sm">AI</span>
                        </div>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 text-center mb-2">African Import Export Ltd</h3>
                    <p class="text-sm text-gray-600 text-center">South Africa</p>
                    <a href="https://africaimports.co.za" target="_blank" 
                       class="block text-center text-blue-600 hover:text-blue-700 text-sm mt-2">
                        Visit Website
                    </a>
                </div>

                <div class="bg-white rounded-2xl p-6 hover-lift border border-gray-100 shadow-sm client-card">
                    <div class="h-24 flex items-center justify-center mb-4">
                        <div class="w-16 h-16 bg-gradient-to-br from-red-500 to-red-600 rounded-xl flex items-center justify-center">
                            <span class="text-white font-bold text-sm">AP</span>
                        </div>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 text-center mb-2">Asia Pacific Foods</h3>
                    <p class="text-sm text-gray-600 text-center">Singapore</p>
                    <a href="https://asiapacificfoods.sg" target="_blank" 
                       class="block text-center text-blue-600 hover:text-blue-700 text-sm mt-2">
                        Visit Website
                    </a>
                </div>

                <div class="bg-white rounded-2xl p-6 hover-lift border border-gray-100 shadow-sm client-card">
                    <div class="h-24 flex items-center justify-center mb-4">
                        <div class="w-16 h-16 bg-gradient-to-br from-indigo-500 to-indigo-600 rounded-xl flex items-center justify-center">
                            <span class="text-white font-bold text-sm">UK</span>
                        </div>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 text-center mb-2">UK Food Importers</h3>
                    <p class="text-sm text-gray-600 text-center">United Kingdom</p>
                    <a href="https://ukfoodimporters.co.uk" target="_blank" 
                       class="block text-center text-blue-600 hover:text-blue-700 text-sm mt-2">
                        Visit Website
                    </a>
                </div>

                <div class="bg-white rounded-2xl p-6 hover-lift border border-gray-100 shadow-sm client-card">
                    <div class="h-24 flex items-center justify-center mb-4">
                        <div class="w-16 h-16 bg-gradient-to-br from-pink-500 to-pink-600 rounded-xl flex items-center justify-center">
                            <span class="text-white font-bold text-sm">CG</span>
                        </div>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 text-center mb-2">Canadian Grains Corporation</h3>
                    <p class="text-sm text-gray-600 text-center">Canada</p>
                    <a href="https://canadagrains.ca" target="_blank" 
                       class="block text-center text-blue-600 hover:text-blue-700 text-sm mt-2">
                        Visit Website
                    </a>
                </div>

                <div class="bg-white rounded-2xl p-6 hover-lift border border-gray-100 shadow-sm client-card">
                    <div class="h-24 flex items-center justify-center mb-4">
                        <div class="w-16 h-16 bg-gradient-to-br from-teal-500 to-teal-600 rounded-xl flex items-center justify-center">
                            <span class="text-white font-bold text-sm">AM</span>
                        </div>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 text-center mb-2">Australian Markets Pty Ltd</h3>
                    <p class="text-sm text-gray-600 text-center">Australia</p>
                    <a href="https://australiamarkets.com.au" target="_blank" 
                       class="block text-center text-blue-600 hover:text-blue-700 text-sm mt-2">
                        Visit Website
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Global Reach Section -->
<section class="py-20 bg-gradient-to-br from-gray-50 to-blue-50">
    <div class="max-w-7xl mx-auto px-6">
        <div class="text-center mb-16">
            <div class="inline-flex items-center space-x-2 bg-green-100 text-green-600 rounded-full px-4 py-2 mb-4">
                <i class="fas fa-globe-americas"></i>
                <span class="font-semibold">Global Reach</span>
            </div>
            <h2 class="text-4xl font-bold text-gray-900 mb-4">Serving Clients Across Continents</h2>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                Our extensive network spans multiple continents, connecting Indian agricultural excellence with global markets.
            </p>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
            <!-- Region 1 -->
            <div class="text-center region-card">
                <div class="w-20 h-20 bg-blue-100 rounded-2xl flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-flag-usa text-blue-600 text-3xl"></i>
                </div>
                <h3 class="text-2xl font-bold text-gray-900 mb-2">North America</h3>
                <p class="text-gray-600 mb-4">Serving major distributors in USA and Canada with premium agro products</p>
                <div class="text-blue-600 font-semibold">50+ Clients</div>
            </div>

            <!-- Region 2 -->
            <div class="text-center region-card">
                <div class="w-20 h-20 bg-green-100 rounded-2xl flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-globe-europe text-green-600 text-3xl"></i>
                </div>
                <h3 class="text-2xl font-bold text-gray-900 mb-2">Europe</h3>
                <p class="text-gray-600 mb-4">Exporting to UK, Germany, France and other European markets</p>
                <div class="text-green-600 font-semibold">80+ Clients</div>
            </div>

            <!-- Region 3 -->
            <div class="text-center region-card">
                <div class="w-20 h-20 bg-yellow-100 rounded-2xl flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-mosque text-yellow-600 text-3xl"></i>
                </div>
                <h3 class="text-2xl font-bold text-gray-900 mb-2">Middle East</h3>
                <p class="text-gray-600 mb-4">Strong presence in UAE, Saudi Arabia, and GCC countries</p>
                <div class="text-yellow-600 font-semibold">120+ Clients</div>
            </div>

            <!-- Region 4 -->
            <div class="text-center region-card">
                <div class="w-20 h-20 bg-purple-100 rounded-2xl flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-globe-africa text-purple-600 text-3xl"></i>
                </div>
                <h3 class="text-2xl font-bold text-gray-900 mb-2">Africa & Asia</h3>
                <p class="text-gray-600 mb-4">Extensive network across African nations and Southeast Asia</p>
                <div class="text-purple-600 font-semibold">150+ Clients</div>
            </div>
        </div>
    </div>
</section>

<!-- Partnership Benefits Section -->
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-6">
        <div class="grid lg:grid-cols-2 gap-12 items-center">
            <!-- Content -->
            <div class="partnership-content">
                <div class="inline-flex items-center space-x-2 bg-orange-100 text-orange-600 rounded-full px-4 py-2 mb-6">
                    <i class="fas fa-star"></i>
                    <span class="font-semibold">Partnership Benefits</span>
                </div>
                
                <h2 class="text-4xl font-bold text-gray-900 mb-6">Why Clients Choose Us</h2>
                
                <div class="space-y-6">
                    <div class="flex items-start space-x-4 benefit-item">
                        <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-award text-blue-600 text-xl"></i>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-gray-900 mb-2">Consistent Quality</h3>
                            <p class="text-gray-600">
                                Rigorous quality control ensures every shipment meets international standards and client specifications.
                            </p>
                        </div>
                    </div>
                    
                    <div class="flex items-start space-x-4 benefit-item">
                        <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-shipping-fast text-green-600 text-xl"></i>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-gray-900 mb-2">Reliable Delivery</h3>
                            <p class="text-gray-600">
                                Efficient logistics and established shipping partnerships guarantee on-time delivery worldwide.
                            </p>
                        </div>
                    </div>
                    
                    <div class="flex items-start space-x-4 benefit-item">
                        <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-headset text-purple-600 text-xl"></i>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-gray-900 mb-2">Dedicated Support</h3>
                            <p class="text-gray-600">
                                Personalized account management and 24/7 support for seamless communication and issue resolution.
                            </p>
                        </div>
                    </div>
                    
                    <div class="flex items-start space-x-4 benefit-item">
                        <div class="w-12 h-12 bg-red-100 rounded-xl flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-handshake text-red-600 text-xl"></i>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-gray-900 mb-2">Long-term Partnership</h3>
                            <p class="text-gray-600">
                                We build lasting relationships based on trust, transparency, and mutual growth opportunities.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Testimonial -->
            <div class="bg-gradient-to-br from-blue-600 to-blue-800 rounded-2xl p-8 text-white shadow-2xl">
                <div class="flex items-center space-x-4 mb-6">
                    <div class="w-16 h-16 bg-white/20 rounded-full flex items-center justify-center">
                        <i class="fas fa-quote-left text-white text-2xl"></i>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold">Mohammed Al-Rashid</h3>
                        <p class="text-blue-100">Middle East Food Distributors</p>
                    </div>
                </div>
                <p class="text-lg leading-relaxed mb-6">
                    "Shivaay International has been our trusted partner for rice imports for over 3 years. 
                    Their consistent quality and reliable delivery have helped us grow our business significantly 
                    across the Middle East region."
                </p>
                <div class="flex items-center space-x-1">
                    <?php for ($i = 0; $i < 5; $i++): ?>
                        <i class="fas fa-star text-yellow-400"></i>
                    <?php endfor; ?>
                    <span class="ml-2 text-blue-100">5.0 Rating</span>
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
        <h2 class="text-4xl lg:text-5xl font-bold text-white mb-6">Join Our Global Family</h2>
        <p class="text-xl text-blue-100 mb-8 max-w-2xl mx-auto leading-relaxed">
            Become part of our growing network of satisfied clients worldwide and experience 
            the Shivaay International difference in quality and service.
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="contact-us.php" class="bg-white text-blue-600 px-8 py-4 rounded-xl font-semibold hover:bg-gray-50 transition-all duration-300 shadow-lg hover:shadow-xl text-lg group">
                <span class="flex items-center justify-center space-x-2">
                    <span>Become a Client</span>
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

<!-- Clients JavaScript -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    initializeClientsAnimations();
});

function initializeClientsAnimations() {
    if (typeof gsap !== 'undefined' && typeof ScrollTrigger !== 'undefined') {
        gsap.registerPlugin(ScrollTrigger);
        
        // Hero section animations
        gsap.from('.hero-gradient .bg-white\\/10', {
            duration: 1.2,
            y: 50,
            opacity: 0,
            ease: 'power3.out'
        });
        
        // Clients grid animation
        const clientCards = document.querySelectorAll('.client-card');
        if (clientCards.length > 0) {
            gsap.from('.client-card', {
                scrollTrigger: {
                    trigger: '.client-card',
                    start: 'top 85%',
                    toggleActions: 'play none none reverse'
                },
                duration: 1,
                y: 60,
                opacity: 0,
                stagger: 0.1,
                ease: 'power3.out'
            });
        }
        
        // Region cards animation
        const regionCards = document.querySelectorAll('.region-card');
        if (regionCards.length > 0) {
            gsap.from('.region-card', {
                scrollTrigger: {
                    trigger: '.region-card',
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
                x: -50,
                opacity: 0,
                stagger: 0.2,
                ease: 'power3.out'
            });
        }
        
        // Partnership content animation
        gsap.from('.partnership-content', {
            scrollTrigger: {
                trigger: '.partnership-content',
                start: 'top 80%',
                toggleActions: 'play none none reverse'
            },
            duration: 1,
            x: -50,
            opacity: 0,
            ease: 'power3.out'
        });
        
        // Testimonial animation
        gsap.from('.bg-gradient-to-br', {
            scrollTrigger: {
                trigger: '.bg-gradient-to-br',
                start: 'top 80%',
                toggleActions: 'play none none reverse'
            },
            duration: 1,
            x: 50,
            opacity: 0,
            ease: 'power3.out'
        });
    }
}
</script>

<?php 
require_once '../includes/footer.php';
?>