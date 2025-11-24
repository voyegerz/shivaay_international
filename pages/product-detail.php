<?php
require_once '../includes/config.php';
require_once '../includes/header.php';

// Get product ID from URL
$product_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Fetch product details
$product = get_product_by_id($product_id);

if (!$product) {
    // Product not found, redirect to products page
    header('Location: products.php');
    exit;
}

$page_title = $product['name'] . " - Shivaay International";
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
            <span class="text-sm font-medium text-white">Premium Agro Product</span>
        </div>
        
        <h1 class="text-5xl lg:text-6xl font-bold mb-6 leading-tight">
            <span class="text-white"><?php echo $product['name']; ?></span>
        </h1>
        
        <p class="text-xl text-blue-100 leading-relaxed max-w-3xl mx-auto">
            Premium quality <?php echo strtolower($product['name']); ?> exported worldwide with strict quality control and international certifications.
        </p>
    </div>
</section>

<!-- Product Detail Section -->
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-6">
        <div class="grid lg:grid-cols-2 gap-12 items-start">
            <!-- Product Images -->
            <div class="product-images">
                <div class="bg-gray-100 rounded-2xl p-8 mb-6">
                    <div class="h-96 flex items-center justify-center">
                        <?php if ($product['image']): ?>
                            <img src="<?php echo UPLOAD_URL . 'products/' . $product['image']; ?>" 
                                 alt="<?php echo $product['name']; ?>" 
                                 class="max-h-full max-w-full object-contain rounded-xl product-main-image">
                        <?php else: ?>
                            <div class="text-center">
                                <i class="fas fa-seedling text-gray-400 text-8xl mb-4"></i>
                                <p class="text-gray-500">Product Image</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                
                <!-- Product Badges -->
                <div class="flex flex-wrap gap-4 mb-8">
                    <div class="bg-green-100 text-green-800 px-4 py-2 rounded-full text-sm font-semibold">
                        <i class="fas fa-check-circle mr-2"></i>Premium Quality
                    </div>
                    <div class="bg-blue-100 text-blue-800 px-4 py-2 rounded-full text-sm font-semibold">
                        <i class="fas fa-globe mr-2"></i>Export Ready
                    </div>
                    <div class="bg-yellow-100 text-yellow-800 px-4 py-2 rounded-full text-sm font-semibold">
                        <i class="fas fa-award mr-2"></i>Certified
                    </div>
                </div>
            </div>
            
            <!-- Product Information -->
            <div class="product-info">
                <div class="inline-flex items-center space-x-2 bg-blue-100 text-blue-600 rounded-full px-4 py-2 mb-6">
                    <i class="fas fa-info-circle"></i>
                    <span class="font-semibold">Product Details</span>
                </div>
                
                <h2 class="text-4xl font-bold text-gray-900 mb-4"><?php echo $product['name']; ?></h2>
                
                <div class="flex items-center space-x-4 mb-6">
                    <span class="bg-gray-100 text-gray-700 px-4 py-2 rounded-full text-sm font-semibold">
                        Category: <?php echo ucfirst($product['category'] ?? 'General'); ?>
                    </span>
                    <span class="bg-green-100 text-green-700 px-4 py-2 rounded-full text-sm font-semibold">
                        <i class="fas fa-check mr-1"></i>In Stock
                    </span>
                </div>
                
                <div class="prose prose-lg text-gray-600 leading-relaxed mb-8">
                    <?php echo $product['description'] ? nl2br(htmlspecialchars($product['description'])) : 'High-quality product meeting international standards and export requirements. Carefully sourced and processed to ensure premium quality for our global clients.'; ?>
                </div>
                
                <!-- Specifications -->
                <?php if ($product['specifications']): ?>
                <div class="mb-8">
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">Key Specifications</h3>
                    <div class="bg-gray-50 rounded-2xl p-6">
                        <div class="prose prose-gray max-w-none">
                            <?php echo nl2br(htmlspecialchars($product['specifications'])); ?>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
                
                <!-- Standard Specifications -->
                <div class="mb-8">
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">Standard Features</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="flex items-center space-x-3">
                            <i class="fas fa-check text-green-500 text-lg"></i>
                            <span class="text-gray-700">International Quality Standards</span>
                        </div>
                        <div class="flex items-center space-x-3">
                            <i class="fas fa-check text-green-500 text-lg"></i>
                            <span class="text-gray-700">Proper Packaging & Labeling</span>
                        </div>
                        <div class="flex items-center space-x-3">
                            <i class="fas fa-check text-green-500 text-lg"></i>
                            <span class="text-gray-700">Quality Certifications</span>
                        </div>
                        <div class="flex items-center space-x-3">
                            <i class="fas fa-check text-green-500 text-lg"></i>
                            <span class="text-gray-700">Timely Delivery</span>
                        </div>
                        <div class="flex items-center space-x-3">
                            <i class="fas fa-check text-green-500 text-lg"></i>
                            <span class="text-gray-700">Customizable Quantities</span>
                        </div>
                        <div class="flex items-center space-x-3">
                            <i class="fas fa-check text-green-500 text-lg"></i>
                            <span class="text-gray-700">Documentation Support</span>
                        </div>
                    </div>
                </div>
                
                <!-- Action Buttons -->
                <div class="flex flex-col sm:flex-row gap-4">
                    <a href="contact-us.php?product=<?php echo urlencode($product['name']); ?>" 
                       class="bg-blue-600 text-white px-8 py-4 rounded-xl font-semibold hover:bg-blue-700 transition-all duration-300 shadow-lg hover:shadow-xl text-lg text-center group flex-1">
                        <span class="flex items-center justify-center space-x-2">
                            <span>Request Quote</span>
                            <i class="fas fa-envelope group-hover:scale-110 transition-transform duration-300"></i>
                        </span>
                    </a>
                    <a href="tel:+1234567890" 
                       class="border-2 border-blue-600 text-blue-600 px-8 py-4 rounded-xl font-semibold hover:bg-blue-600 hover:text-white transition-all duration-300 text-lg text-center group flex-1">
                        <span class="flex items-center justify-center space-x-2">
                            <span>Call Expert</span>
                            <i class="fas fa-phone group-hover:scale-110 transition-transform duration-300"></i>
                        </span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Related Products Section -->
<section class="py-20 bg-gradient-to-br from-gray-50 to-blue-50">
    <div class="max-w-7xl mx-auto px-6">
        <div class="text-center mb-16">
            <div class="inline-flex items-center space-x-2 bg-green-100 text-green-600 rounded-full px-4 py-2 mb-4">
                <i class="fas fa-cubes"></i>
                <span class="font-semibold">Related Products</span>
            </div>
            <h2 class="text-4xl font-bold text-gray-900 mb-4">Explore Similar Products</h2>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                Discover more premium agro products from our extensive range
            </p>
        </div>
        
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php
            // Get related products (same category)
            $related_products = get_products(3, $product['category'] ?? null);
            $displayed_products = 0;
            
            if ($related_products && count($related_products) > 0):
                foreach ($related_products as $related_product):
                    if ($related_product['id'] != $product_id && $displayed_products < 3):
                        $displayed_products++;
            ?>
            <div class="bg-white rounded-2xl overflow-hidden hover-lift border border-gray-100 shadow-lg related-product">
                <div class="h-48 bg-gradient-to-br from-blue-400 to-blue-600 relative overflow-hidden">
                    <?php if ($related_product['image']): ?>
                        <img src="<?php echo UPLOAD_URL . 'products/' . $related_product['image']; ?>" 
                             alt="<?php echo $related_product['name']; ?>" 
                             class="w-full h-full object-cover">
                    <?php else: ?>
                        <div class="w-full h-full flex items-center justify-center">
                            <i class="fas fa-seedling text-white text-6xl opacity-50"></i>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-bold text-gray-900 mb-3"><?php echo $related_product['name']; ?></h3>
                    <p class="text-gray-600 mb-4 leading-relaxed">
                        <?php echo truncate_text($related_product['description'] ?? 'High-quality agro product', 80); ?>
                    </p>
                    <a href="product-detail.php?id=<?php echo $related_product['id']; ?>" 
                       class="inline-flex items-center space-x-2 text-blue-600 font-semibold hover:text-blue-700 transition-colors duration-300 group">
                        <span>View Details</span>
                        <i class="fas fa-arrow-right group-hover:translate-x-1 transition-transform duration-300"></i>
                    </a>
                </div>
            </div>
            <?php
                    endif;
                endforeach;
            endif;
            
            // Show placeholder if no related products
            if ($displayed_products == 0):
            ?>
            <div class="bg-white rounded-2xl overflow-hidden hover-lift border border-gray-100 shadow-lg related-product">
                <div class="h-48 bg-gradient-to-br from-amber-400 to-amber-600 relative overflow-hidden">
                    <div class="w-full h-full flex items-center justify-center">
                        <i class="fas fa-wheat-alt text-white text-6xl opacity-50"></i>
                    </div>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Premium Basmati Rice</h3>
                    <p class="text-gray-600 mb-4 leading-relaxed">
                        Aromatic long-grain rice known for its distinctive fragrance and exquisite flavor.
                    </p>
                    <a href="products.php" class="inline-flex items-center space-x-2 text-amber-600 font-semibold hover:text-amber-700 transition-colors duration-300 group">
                        <span>View Details</span>
                        <i class="fas fa-arrow-right group-hover:translate-x-1 transition-transform duration-300"></i>
                    </a>
                </div>
            </div>
            
            <div class="bg-white rounded-2xl overflow-hidden hover-lift border border-gray-100 shadow-lg related-product">
                <div class="h-48 bg-gradient-to-br from-yellow-400 to-yellow-600 relative overflow-hidden">
                    <div class="w-full h-full flex items-center justify-center">
                        <i class="fas fa-bread-slice text-white text-6xl opacity-50"></i>
                    </div>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Quality Wheat Grains</h3>
                    <p class="text-gray-600 mb-4 leading-relaxed">
                        High-protein wheat grains suitable for various culinary applications and bakery products.
                    </p>
                    <a href="products.php" class="inline-flex items-center space-x-2 text-yellow-600 font-semibold hover:text-yellow-700 transition-colors duration-300 group">
                        <span>View Details</span>
                        <i class="fas fa-arrow-right group-hover:translate-x-1 transition-transform duration-300"></i>
                    </a>
                </div>
            </div>
            
            <div class="bg-white rounded-2xl overflow-hidden hover-lift border border-gray-100 shadow-lg related-product">
                <div class="h-48 bg-gradient-to-br from-green-400 to-green-600 relative overflow-hidden">
                    <div class="w-full h-full flex items-center justify-center">
                        <i class="fas fa-pepper-hot text-white text-6xl opacity-50"></i>
                    </div>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Organic Spices</h3>
                    <p class="text-gray-600 mb-4 leading-relaxed">
                        Naturally grown spices with rich aroma and flavor, processed under strict quality control.
                    </p>
                    <a href="products.php" class="inline-flex items-center space-x-2 text-green-600 font-semibold hover:text-green-700 transition-colors duration-300 group">
                        <span>View Details</span>
                        <i class="fas fa-arrow-right group-hover:translate-x-1 transition-transform duration-300"></i>
                    </a>
                </div>
            </div>
            <?php endif; ?>
        </div>
        
        <div class="text-center mt-12">
            <a href="products.php" class="inline-flex items-center space-x-3 bg-blue-600 text-white px-8 py-4 rounded-xl font-semibold hover:bg-blue-700 transition-all duration-300 shadow-lg hover:shadow-xl group">
                <span>View All Products</span>
                <i class="fas fa-arrow-right group-hover:translate-x-1 transition-transform duration-300"></i>
            </a>
        </div>
    </div>
</section>

<!-- Why Choose Us Section -->
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-6">
        <div class="text-center mb-16">
            <div class="inline-flex items-center space-x-2 bg-purple-100 text-purple-600 rounded-full px-4 py-2 mb-4">
                <i class="fas fa-star"></i>
                <span class="font-semibold">Why Choose Us</span>
            </div>
            <h2 class="text-4xl font-bold text-gray-900 mb-4">The Shivaay International Advantage</h2>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                Experience the difference with our commitment to quality and service excellence
            </p>
        </div>
        
        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
            <div class="text-center feature-item">
                <div class="w-16 h-16 bg-blue-100 rounded-2xl flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-award text-blue-600 text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-3">Premium Quality</h3>
                <p class="text-gray-600">Rigorous quality control ensuring international standards</p>
            </div>
            
            <div class="text-center feature-item">
                <div class="w-16 h-16 bg-green-100 rounded-2xl flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-shipping-fast text-green-600 text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-3">Global Delivery</h3>
                <p class="text-gray-600">Efficient shipping to destinations worldwide</p>
            </div>
            
            <div class="text-center feature-item">
                <div class="w-16 h-16 bg-yellow-100 rounded-2xl flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-handshake text-yellow-600 text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-3">Trusted Partner</h3>
                <p class="text-gray-600">Reliable service with 1000+ satisfied clients</p>
            </div>
            
            <div class="text-center feature-item">
                <div class="w-16 h-16 bg-red-100 rounded-2xl flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-headset text-red-600 text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-3">Expert Support</h3>
                <p class="text-gray-600">Dedicated customer service and technical support</p>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-20 relative overflow-hidden">
    <div class="absolute inset-0 bg-gradient-to-br from-blue-600 to-blue-800"></div>
    <div class="absolute inset-0 bg-[url('https://images.unsplash.com/photo-1558618047-3c8c76ca7d13?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2128&q=80')] bg-cover bg-center opacity-10"></div>
    
    <div class="relative max-w-4xl mx-auto px-6 text-center">
        <h2 class="text-4xl lg:text-5xl font-bold text-white mb-6">Ready to Order <?php echo $product['name']; ?>?</h2>
        <p class="text-xl text-blue-100 mb-8 max-w-2xl mx-auto leading-relaxed">
            Contact us today for pricing, samples, and customized solutions tailored to your requirements.
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="contact-us.php?product=<?php echo urlencode($product['name']); ?>" 
               class="bg-white text-blue-600 px-8 py-4 rounded-xl font-semibold hover:bg-gray-50 transition-all duration-300 shadow-lg hover:shadow-xl text-lg group">
                <span class="flex items-center justify-center space-x-2">
                    <span>Get Free Quote</span>
                    <i class="fas fa-envelope group-hover:scale-110 transition-transform duration-300"></i>
                </span>
            </a>
            <a href="tel:+1234567890" 
               class="border-2 border-white/30 text-white px-8 py-4 rounded-xl font-semibold hover:bg-white/10 transition-all duration-300 backdrop-blur-sm text-lg group">
                <span class="flex items-center justify-center space-x-2">
                    <span>Call Our Expert</span>
                    <i class="fas fa-phone group-hover:scale-110 transition-transform duration-300"></i>
                </span>
            </a>
        </div>
    </div>
</section>

<!-- Product Detail JavaScript -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    initializeProductDetailAnimations();
});

function initializeProductDetailAnimations() {
    if (typeof gsap !== 'undefined' && typeof ScrollTrigger !== 'undefined') {
        gsap.registerPlugin(ScrollTrigger);
        
        // Hero section animations
        gsap.from('.hero-gradient .bg-white\\/10', {
            duration: 1.2,
            y: 50,
            opacity: 0,
            ease: 'power3.out'
        });
        
        // Product images animation
        gsap.from('.product-images', {
            scrollTrigger: {
                trigger: '.product-images',
                start: 'top 80%',
                toggleActions: 'play none none reverse'
            },
            duration: 1,
            x: -50,
            opacity: 0,
            ease: 'power3.out'
        });
        
        // Product info animation
        gsap.from('.product-info', {
            scrollTrigger: {
                trigger: '.product-info',
                start: 'top 80%',
                toggleActions: 'play none none reverse'
            },
            duration: 1,
            x: 50,
            opacity: 0,
            ease: 'power3.out'
        });
        
        // Related products animation
        const relatedProducts = document.querySelectorAll('.related-product');
        if (relatedProducts.length > 0) {
            gsap.from('.related-product', {
                scrollTrigger: {
                    trigger: '.related-product',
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
        
        // Features animation
        const featureItems = document.querySelectorAll('.feature-item');
        if (featureItems.length > 0) {
            gsap.from('.feature-item', {
                scrollTrigger: {
                    trigger: '.feature-item',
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
</script>

<?php 
require_once '../includes/footer.php';
?>