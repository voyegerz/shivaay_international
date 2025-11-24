
<?php
$page_title = "Our Products";
require_once '../includes/config.php';
require_once '../includes/header.php';

// Get all active products
$products = get_products();
?>

<!-- Hero Section -->
<section class="pt-32 pb-20 hero-gradient relative overflow-hidden">
    <!-- Animated Background Elements -->
    <div class="absolute inset-0 overflow-hidden">
        <div class="absolute -top-40 -right-40 w-80 h-80 bg-yellow-400/10 rounded-full blur-3xl floating"></div>
        <div class="absolute -bottom-40 -left-40 w-80 h-80 bg-green-400/10 rounded-full blur-3xl floating" style="animation-delay: 2s;"></div>
    </div>
    
    <div class="relative max-w-7xl mx-auto px-6 text-center">
        <div class="inline-flex items-center space-x-2 bg-white/10 backdrop-blur-sm rounded-full px-4 py-2 mb-6">
            <span class="w-2 h-2 bg-yellow-400 rounded-full"></span>
            <span class="text-sm font-medium text-white">Premium Agro Products</span>
        </div>
        
        <h1 class="text-5xl lg:text-6xl font-bold text-white mb-6 leading-tight">
            Our Premium
            <span class="gradient-text">Product Range</span>
        </h1>
        
        <p class="text-xl text-blue-100 leading-relaxed max-w-3xl mx-auto">
            Discover our extensive range of high-quality agricultural products, carefully sourced and exported 
            to meet international standards and customer expectations worldwide.
        </p>
    </div>
</section>

<!-- Products Grid Section -->
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-6">
        <!-- Filter Section -->
        <div class="text-center mb-16">
            <div class="inline-flex flex-wrap justify-center gap-4 mb-8">
                <button class="filter-btn px-6 py-3 bg-blue-600 text-white rounded-xl font-semibold hover:bg-blue-700 transition-all duration-300 shadow-lg" data-filter="all">
                    All Products
                </button>
                <button class="filter-btn px-6 py-3 bg-gray-100 text-gray-700 rounded-xl font-semibold hover:bg-blue-100 hover:text-blue-600 transition-all duration-300" data-filter="rice">
                    Rice Varieties
                </button>
                <button class="filter-btn px-6 py-3 bg-gray-100 text-gray-700 rounded-xl font-semibold hover:bg-blue-100 hover:text-blue-600 transition-all duration-300" data-filter="wheat">
                    Wheat Grains
                </button>
                <button class="filter-btn px-6 py-3 bg-gray-100 text-gray-700 rounded-xl font-semibold hover:bg-blue-100 hover:text-blue-600 transition-all duration-300" data-filter="spices">
                    Spices
                </button>
                <button class="filter-btn px-6 py-3 bg-gray-100 text-gray-700 rounded-xl font-semibold hover:bg-blue-100 hover:text-blue-600 transition-all duration-300" data-filter="pulses">
                    Pulses
                </button>
            </div>
            
            <div class="relative max-w-md mx-auto">
                <input type="text" id="productSearch" placeholder="Search products..." 
                       class="w-full px-6 py-4 border border-gray-200 rounded-2xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent shadow-sm">
                <i class="fas fa-search absolute right-6 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
            </div>
        </div>

        <!-- Products Grid -->
        <div id="productsGrid" class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php if ($products && count($products) > 0): ?>
                <?php foreach ($products as $product): ?>
                    <?php
                    // Determine product category and colors
                    $category = strtolower($product['category'] ?? 'general');
                    $colors = [
                        'rice' => ['from' => 'from-amber-400', 'to' => 'to-amber-600', 'text' => 'text-amber-600'],
                        'wheat' => ['from' => 'from-yellow-400', 'to' => 'to-yellow-600', 'text' => 'text-yellow-600'],
                        'spices' => ['from' => 'from-red-400', 'to' => 'to-red-600', 'text' => 'text-red-600'],
                        'pulses' => ['from' => 'from-green-400', 'to' => 'to-green-600', 'text' => 'text-green-600'],
                        'general' => ['from' => 'from-blue-400', 'to' => 'to-blue-600', 'text' => 'text-blue-600']
                    ];
                    
                    $color = $colors[$category] ?? $colors['general'];
                    ?>
                    
                    <div class="product-item bg-white rounded-2xl overflow-hidden hover-lift border border-gray-100 shadow-lg" 
                         data-category="<?php echo $category; ?>" 
                         data-name="<?php echo strtolower($product['name']); ?>">
                        <div class="h-48 bg-gradient-to-br <?php echo $color['from'] . ' ' . $color['to']; ?> relative overflow-hidden">
                            <?php if ($product['image']): ?>
                                <img src="<?php echo UPLOAD_URL . 'products/' . $product['image']; ?>" 
                                     alt="<?php echo $product['name']; ?>" 
                                     class="w-full h-full object-cover">
                            <?php else: ?>
                                <div class="w-full h-full flex items-center justify-center">
                                    <i class="fas fa-seedling text-white text-6xl opacity-50"></i>
                                </div>
                            <?php endif; ?>
                            <div class="absolute top-4 right-4 bg-white/20 backdrop-blur-sm rounded-full px-3 py-1">
                                <span class="text-white text-sm font-semibold">Premium</span>
                            </div>
                        </div>
                        
                        <div class="p-6">
                            <div class="flex items-center justify-between mb-3">
                                <h3 class="text-xl font-bold text-gray-900"><?php echo $product['name']; ?></h3>
                                <span class="text-xs font-semibold px-3 py-1 bg-gray-100 text-gray-600 rounded-full">
                                    <?php echo ucfirst($category); ?>
                                </span>
                            </div>
                            
                            <p class="text-gray-600 mb-4 leading-relaxed">
                                <?php echo $product['description'] ?: 'High-quality product meeting international standards and export requirements.'; ?>
                            </p>
                            
                            <?php if ($product['specifications']): ?>
                                <div class="mb-4">
                                    <h4 class="font-semibold text-gray-800 mb-2">Key Specifications:</h4>
                                    <p class="text-sm text-gray-600"><?php echo $product['specifications']; ?></p>
                                </div>
                            <?php endif; ?>
                            
                            <div class="flex items-center justify-between">
                                <a href="product-detail.php?id=<?php echo $product['id']; ?>" 
                                   class="inline-flex items-center space-x-2 <?php echo $color['text']; ?> font-semibold hover:opacity-80 transition-all duration-300 group">
                                    <span>View Details</span>
                                    <i class="fas fa-arrow-right group-hover:translate-x-1 transition-transform duration-300"></i>
                                </a>
                                <a href="contact-us.php?product=<?php echo urlencode($product['name']); ?>" 
                                   class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-all duration-300 text-sm font-semibold">
                                    Enquire Now
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <!-- Placeholder Products -->
                <div class="product-item bg-white rounded-2xl overflow-hidden hover-lift border border-gray-100 shadow-lg" data-category="rice" data-name="basmati rice">
                    <div class="h-48 bg-gradient-to-br from-amber-400 to-amber-600 relative overflow-hidden">
                        <div class="w-full h-full flex items-center justify-center">
                            <i class="fas fa-wheat-alt text-white text-6xl opacity-50"></i>
                        </div>
                        <div class="absolute top-4 right-4 bg-white/20 backdrop-blur-sm rounded-full px-3 py-1">
                            <span class="text-white text-sm font-semibold">Premium</span>
                        </div>
                    </div>
                    <div class="p-6">
                        <div class="flex items-center justify-between mb-3">
                            <h3 class="text-xl font-bold text-gray-900">Premium Basmati Rice</h3>
                            <span class="text-xs font-semibold px-3 py-1 bg-amber-100 text-amber-600 rounded-full">Rice</span>
                        </div>
                        <p class="text-gray-600 mb-4 leading-relaxed">
                            Aromatic long-grain rice known for its distinctive fragrance and exquisite flavor. Perfect for international markets and premium culinary applications.
                        </p>
                        <div class="mb-4">
                            <h4 class="font-semibold text-gray-800 mb-2">Key Specifications:</h4>
                            <p class="text-sm text-gray-600">Extra long grain, aromatic, non-sticky texture, aged for superior quality</p>
                        </div>
                        <div class="flex items-center justify-between">
                            <a href="#" class="inline-flex items-center space-x-2 text-amber-600 font-semibold hover:opacity-80 transition-all duration-300 group">
                                <span>View Details</span>
                                <i class="fas fa-arrow-right group-hover:translate-x-1 transition-transform duration-300"></i>
                            </a>
                            <a href="contact-us.php?product=Basmati+Rice" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-all duration-300 text-sm font-semibold">
                                Enquire Now
                            </a>
                        </div>
                    </div>
                </div>

                <div class="product-item bg-white rounded-2xl overflow-hidden hover-lift border border-gray-100 shadow-lg" data-category="wheat" data-name="wheat grains">
                    <div class="h-48 bg-gradient-to-br from-yellow-400 to-yellow-600 relative overflow-hidden">
                        <div class="w-full h-full flex items-center justify-center">
                            <i class="fas fa-bread-slice text-white text-6xl opacity-50"></i>
                        </div>
                    </div>
                    <div class="p-6">
                        <div class="flex items-center justify-between mb-3">
                            <h3 class="text-xl font-bold text-gray-900">Quality Wheat Grains</h3>
                            <span class="text-xs font-semibold px-3 py-1 bg-yellow-100 text-yellow-600 rounded-full">Wheat</span>
                        </div>
                        <p class="text-gray-600 mb-4 leading-relaxed">
                            High-protein wheat grains suitable for various culinary applications. Sourced from trusted farmers with rigorous quality control.
                        </p>
                        <div class="mb-4">
                            <h4 class="font-semibold text-gray-800 mb-2">Key Specifications:</h4>
                            <p class="text-sm text-gray-600">High protein content, low moisture, uniform grain size, excellent milling quality</p>
                        </div>
                        <div class="flex items-center justify-between">
                            <a href="#" class="inline-flex items-center space-x-2 text-yellow-600 font-semibold hover:opacity-80 transition-all duration-300 group">
                                <span>View Details</span>
                                <i class="fas fa-arrow-right group-hover:translate-x-1 transition-transform duration-300"></i>
                            </a>
                            <a href="contact-us.php?product=Wheat+Grains" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-all duration-300 text-sm font-semibold">
                                Enquire Now
                            </a>
                        </div>
                    </div>
                </div>

                <div class="product-item bg-white rounded-2xl overflow-hidden hover-lift border border-gray-100 shadow-lg" data-category="spices" data-name="organic spices">
                    <div class="h-48 bg-gradient-to-br from-red-400 to-red-600 relative overflow-hidden">
                        <div class="w-full h-full flex items-center justify-center">
                            <i class="fas fa-pepper-hot text-white text-6xl opacity-50"></i>
                        </div>
                    </div>
                    <div class="p-6">
                        <div class="flex items-center justify-between mb-3">
                            <h3 class="text-xl font-bold text-gray-900">Organic Spices</h3>
                            <span class="text-xs font-semibold px-3 py-1 bg-red-100 text-red-600 rounded-full">Spices</span>
                        </div>
                        <p class="text-gray-600 mb-4 leading-relaxed">
                            Naturally grown spices with rich aroma and flavor. Processed under strict quality control measures to preserve natural properties.
                        </p>
                        <div class="mb-4">
                            <h4 class="font-semibold text-gray-800 mb-2">Key Specifications:</h4>
                            <p class="text-sm text-gray-600">100% organic, rich aroma, vibrant color, no artificial additives</p>
                        </div>
                        <div class="flex items-center justify-between">
                            <a href="#" class="inline-flex items-center space-x-2 text-red-600 font-semibold hover:opacity-80 transition-all duration-300 group">
                                <span>View Details</span>
                                <i class="fas fa-arrow-right group-hover:translate-x-1 transition-transform duration-300"></i>
                            </a>
                            <a href="contact-us.php?product=Organic+Spices" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-all duration-300 text-sm font-semibold">
                                Enquire Now
                            </a>
                        </div>
                    </div>
                </div>

                <div class="product-item bg-white rounded-2xl overflow-hidden hover-lift border border-gray-100 shadow-lg" data-category="pulses" data-name="lentils">
                    <div class="h-48 bg-gradient-to-br from-green-400 to-green-600 relative overflow-hidden">
                        <div class="w-full h-full flex items-center justify-center">
                            <i class="fas fa-seedling text-white text-6xl opacity-50"></i>
                        </div>
                    </div>
                    <div class="p-6">
                        <div class="flex items-center justify-between mb-3">
                            <h3 class="text-xl font-bold text-gray-900">Premium Lentils</h3>
                            <span class="text-xs font-semibold px-3 py-1 bg-green-100 text-green-600 rounded-full">Pulses</span>
                        </div>
                        <p class="text-gray-600 mb-4 leading-relaxed">
                            High-quality lentils with excellent nutritional value. Carefully processed and packed to maintain freshness and quality.
                        </p>
                        <div class="mb-4">
                            <h4 class="font-semibold text-gray-800 mb-2">Key Specifications:</h4>
                            <p class="text-sm text-gray-600">High protein, uniform size, clean processing, excellent cooking quality</p>
                        </div>
                        <div class="flex items-center justify-between">
                            <a href="#" class="inline-flex items-center space-x-2 text-green-600 font-semibold hover:opacity-80 transition-all duration-300 group">
                                <span>View Details</span>
                                <i class="fas fa-arrow-right group-hover:translate-x-1 transition-transform duration-300"></i>
                            </a>
                            <a href="contact-us.php?product=Premium+Lentils" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-all duration-300 text-sm font-semibold">
                                Enquire Now
                            </a>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <!-- No Results Message -->
        <div id="noResults" class="hidden text-center py-12">
            <div class="bg-gray-50 rounded-2xl p-8 max-w-md mx-auto">
                <i class="fas fa-search text-gray-400 text-5xl mb-4"></i>
                <h3 class="text-xl font-bold text-gray-900 mb-2">No Products Found</h3>
                <p class="text-gray-600">Try adjusting your search or filter criteria</p>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-20 bg-gradient-to-br from-gray-50 to-blue-50">
    <div class="max-w-4xl mx-auto px-6 text-center">
        <h2 class="text-4xl font-bold text-gray-900 mb-6">Can't Find What You're Looking For?</h2>
        <p class="text-xl text-gray-600 mb-8 max-w-2xl mx-auto leading-relaxed">
            We source a wide variety of agro products. Contact us with your specific requirements, and we'll help you find the perfect solution.
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="contact-us.php" class="bg-blue-600 text-white px-8 py-4 rounded-xl font-semibold hover:bg-blue-700 transition-all duration-300 shadow-lg hover:shadow-xl text-lg group">
                <span class="flex items-center justify-center space-x-2">
                    <span>Custom Enquiry</span>
                    <i class="fas fa-arrow-right group-hover:translate-x-1 transition-transform duration-300"></i>
                </span>
            </a>
            <a href="tel:+1234567890" class="border-2 border-blue-600 text-blue-600 px-8 py-4 rounded-xl font-semibold hover:bg-blue-600 hover:text-white transition-all duration-300 text-lg group">
                <span class="flex items-center justify-center space-x-2">
                    <span>Call Our Experts</span>
                    <i class="fas fa-phone group-hover:scale-110 transition-transform duration-300"></i>
                </span>
            </a>
        </div>
    </div>
</section>

<!-- Products JavaScript -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize GSAP animations
    initializeProductsAnimations();
    
    // Initialize filter functionality
    initializeProductFilters();
});

function initializeProductsAnimations() {
    if (typeof gsap !== 'undefined' && typeof ScrollTrigger !== 'undefined') {
        gsap.registerPlugin(ScrollTrigger);
        
        // Hero section animations
        gsap.from('.hero-gradient ', {
            duration: 1.2,
            y: 100,
            opacity: 0,
            ease: 'power3.out'
        });
        
        // Products grid animations
        const productItems = document.querySelectorAll('.product-item');
        if (productItems.length > 0) {
            gsap.from('.product-item', {
                scrollTrigger: {
                    trigger: '.product-item',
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
    }
}

function initializeProductFilters() {
    const filterButtons = document.querySelectorAll('.filter-btn');
    const productItems = document.querySelectorAll('.product-item');
    const searchInput = document.getElementById('productSearch');
    const noResults = document.getElementById('noResults');

    let activeFilter = 'all';
    let searchTerm = '';

    // Filter button click handler
    filterButtons.forEach(button => {
        button.addEventListener('click', function() {
            const filter = this.getAttribute('data-filter');
            
            // Update active button styles
            filterButtons.forEach(btn => {
                btn.classList.remove('bg-blue-600', 'text-white', 'shadow-lg');
                btn.classList.add('bg-gray-100', 'text-gray-700');
            });
            
            this.classList.remove('bg-gray-100', 'text-gray-700');
            this.classList.add('bg-blue-600', 'text-white', 'shadow-lg');
            
            activeFilter = filter;
            filterProducts();
        });
    });

    // Search input handler
    searchInput.addEventListener('input', function() {
        searchTerm = this.value.toLowerCase().trim();
        filterProducts();
    });

    function filterProducts() {
        let visibleCount = 0;

        productItems.forEach(item => {
            const category = item.getAttribute('data-category');
            const name = item.getAttribute('data-name');
            const matchesFilter = activeFilter === 'all' || category === activeFilter;
            const matchesSearch = searchTerm === '' || name.includes(searchTerm);

            if (matchesFilter && matchesSearch) {
                item.style.display = 'block';
                visibleCount++;
                
                // Animate in
                gsap.to(item, {
                    duration: 0.3,
                    opacity: 1,
                    scale: 1,
                    ease: 'power2.out'
                });
            } else {
                // Animate out
                gsap.to(item, {
                    duration: 0.3,
                    opacity: 0,
                    scale: 0.8,
                    ease: 'power2.in',
                    onComplete: () => {
                        item.style.display = 'none';
                    }
                });
            }
        });

        // Show/hide no results message
        if (visibleCount === 0) {
            noResults.classList.remove('hidden');
            gsap.fromTo(noResults, 
                { opacity: 0, y: 20 },
                { opacity: 1, y: 0, duration: 0.5 }
            );
        } else {
            noResults.classList.add('hidden');
        }
    }
}
</script>

<?php 
require_once '../includes/footer.php';
?>