
<?php
$page_title = "Blog";
require_once '../includes/config.php';
require_once '../includes/header.php';

// Get blog posts with pagination
$current_page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$posts_per_page = 6;
$offset = ($current_page - 1) * $posts_per_page;

$blog_posts = get_blog_posts($posts_per_page, $offset);
$total_posts = get_total_blog_posts_count();
$total_pages = calculate_total_pages($total_posts, $posts_per_page);

// Get recent posts for sidebar
$recent_posts = get_recent_blog_posts(5);
$categories = get_blog_categories();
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
            <span class="text-sm font-medium text-white">Insights & Updates</span>
        </div>
        
        <h1 class="text-5xl lg:text-6xl font-bold mb-6 leading-tight">
            <span class="text-white">Shivaay International</span>
            <span class="text-transparent bg-clip-text bg-gradient-to-r from-yellow-400 to-orange-500 block leading-relaxed">Blog</span>
        </h1>
        
        <p class="text-xl text-blue-100 leading-relaxed max-w-3xl mx-auto">
            Stay updated with the latest trends, insights, and news in the global agro export industry. 
            Expert analysis and valuable information for importers and distributors.
        </p>
    </div>
</section>

<!-- Blog Section -->
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-6">
        <div class="grid lg:grid-cols-4 gap-8">
            <!-- Main Content -->
            <div class="lg:col-span-3">
                <!-- Blog Posts Grid -->
                <div class="grid md:grid-cols-2 gap-8 mb-12">
                    <?php if ($blog_posts && count($blog_posts) > 0): ?>
                        <?php foreach ($blog_posts as $post): ?>
                            <article class="bg-white rounded-2xl overflow-hidden hover-lift border border-gray-100 shadow-lg blog-post">
                                <div class="h-48 bg-gradient-to-br from-blue-400 to-blue-600 relative overflow-hidden">
                                    <?php if ($post['image']): ?>
                                        <img src="<?php echo UPLOAD_URL . 'blog/' . $post['image']; ?>" 
                                             alt="<?php echo $post['title']; ?>" 
                                             class="w-full h-full object-cover">
                                    <?php else: ?>
                                        <div class="w-full h-full flex items-center justify-center">
                                            <i class="fas fa-newspaper text-white text-6xl opacity-50"></i>
                                        </div>
                                    <?php endif; ?>
                                    <div class="absolute top-4 left-4 bg-white/20 backdrop-blur-sm rounded-full px-3 py-1">
                                        <span class="text-white text-sm font-semibold">Article</span>
                                    </div>
                                </div>
                                
                                <div class="p-6">
                                    <div class="flex items-center space-x-4 text-sm text-gray-500 mb-3">
                                        <div class="flex items-center space-x-1">
                                            <i class="fas fa-user"></i>
                                            <span><?php echo $post['author'] ?: 'Shivaay International'; ?></span>
                                        </div>
                                        <div class="flex items-center space-x-1">
                                            <i class="fas fa-calendar"></i>
                                            <span><?php echo format_date($post['created_at'], 'M j, Y'); ?></span>
                                        </div>
                                    </div>
                                    
                                    <h2 class="text-xl font-bold text-gray-900 mb-3 leading-tight">
                                        <a href="blog-detail.php?id=<?php echo $post['id']; ?>" class="hover:text-blue-600 transition-colors duration-300">
                                            <?php echo $post['title']; ?>
                                        </a>
                                    </h2>
                                    
                                    <p class="text-gray-600 leading-relaxed mb-4">
                                        <?php echo truncate_text(strip_tags($post['content']), 120); ?>
                                    </p>
                                    
                                    <a href="blog-detail.php?id=<?php echo $post['id']; ?>" 
                                       class="inline-flex items-center space-x-2 text-blue-600 font-semibold hover:text-blue-700 transition-colors duration-300 group">
                                        <span>Read More</span>
                                        <i class="fas fa-arrow-right group-hover:translate-x-1 transition-transform duration-300"></i>
                                    </a>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <!-- Placeholder Blog Posts -->
                        <article class="bg-white rounded-2xl overflow-hidden hover-lift border border-gray-100 shadow-lg blog-post">
                            <div class="h-48 bg-gradient-to-br from-blue-400 to-blue-600 relative overflow-hidden">
                                <div class="w-full h-full flex items-center justify-center">
                                    <i class="fas fa-newspaper text-white text-6xl opacity-50"></i>
                                </div>
                                <div class="absolute top-4 left-4 bg-white/20 backdrop-blur-sm rounded-full px-3 py-1">
                                    <span class="text-white text-sm font-semibold">Industry</span>
                                </div>
                            </div>
                            
                            <div class="p-6">
                                <div class="flex items-center space-x-4 text-sm text-gray-500 mb-3">
                                    <div class="flex items-center space-x-1">
                                        <i class="fas fa-user"></i>
                                        <span>Rajesh Kumar</span>
                                    </div>
                                    <div class="flex items-center space-x-1">
                                        <i class="fas fa-calendar"></i>
                                        <span>Jan 15, 2024</span>
                                    </div>
                                </div>
                                
                                <h2 class="text-xl font-bold text-gray-900 mb-3 leading-tight">
                                    <a href="#" class="hover:text-blue-600 transition-colors duration-300">
                                        The Future of Global Agri-Exports: Trends and Opportunities
                                    </a>
                                </h2>
                                
                                <p class="text-gray-600 leading-relaxed mb-4">
                                    The global agricultural export market is undergoing significant transformation. 
                                    With increasing demand for organic and sustainably sourced products...
                                </p>
                                
                                <a href="#" class="inline-flex items-center space-x-2 text-blue-600 font-semibold hover:text-blue-700 transition-colors duration-300 group">
                                    <span>Read More</span>
                                    <i class="fas fa-arrow-right group-hover:translate-x-1 transition-transform duration-300"></i>
                                </a>
                            </div>
                        </article>

                        <article class="bg-white rounded-2xl overflow-hidden hover-lift border border-gray-100 shadow-lg blog-post">
                            <div class="h-48 bg-gradient-to-br from-green-400 to-green-600 relative overflow-hidden">
                                <div class="w-full h-full flex items-center justify-center">
                                    <i class="fas fa-seedling text-white text-6xl opacity-50"></i>
                                </div>
                            </div>
                            
                            <div class="p-6">
                                <div class="flex items-center space-x-4 text-sm text-gray-500 mb-3">
                                    <div class="flex items-center space-x-1">
                                        <i class="fas fa-user"></i>
                                        <span>Priya Sharma</span>
                                    </div>
                                    <div class="flex items-center space-x-1">
                                        <i class="fas fa-calendar"></i>
                                        <span>Jan 12, 2024</span>
                                    </div>
                                </div>
                                
                                <h2 class="text-xl font-bold text-gray-900 mb-3 leading-tight">
                                    <a href="#" class="hover:text-blue-600 transition-colors duration-300">
                                        Quality Standards in Rice Export: What Buyers Look For
                                    </a>
                                </h2>
                                
                                <p class="text-gray-600 leading-relaxed mb-4">
                                    Exporting rice requires adherence to strict quality standards that vary by destination market. 
                                    Key parameters include grain length, aroma, moisture content...
                                </p>
                                
                                <a href="#" class="inline-flex items-center space-x-2 text-green-600 font-semibold hover:text-green-700 transition-colors duration-300 group">
                                    <span>Read More</span>
                                    <i class="fas fa-arrow-right group-hover:translate-x-1 transition-transform duration-300"></i>
                                </a>
                            </div>
                        </article>

                        <article class="bg-white rounded-2xl overflow-hidden hover-lift border border-gray-100 shadow-lg blog-post">
                            <div class="h-48 bg-gradient-to-br from-yellow-400 to-yellow-600 relative overflow-hidden">
                                <div class="w-full h-full flex items-center justify-center">
                                    <i class="fas fa-tractor text-white text-6xl opacity-50"></i>
                                </div>
                            </div>
                            
                            <div class="p-6">
                                <div class="flex items-center space-x-4 text-sm text-gray-500 mb-3">
                                    <div class="flex items-center space-x-1">
                                        <i class="fas fa-user"></i>
                                        <span>Amit Patel</span>
                                    </div>
                                    <div class="flex items-center space-x-1">
                                        <i class="fas fa-calendar"></i>
                                        <span>Jan 8, 2024</span>
                                    </div>
                                </div>
                                
                                <h2 class="text-xl font-bold text-gray-900 mb-3 leading-tight">
                                    <a href="#" class="hover:text-blue-600 transition-colors duration-300">
                                        Sustainable Farming Practices in Modern Agriculture
                                    </a>
                                </h2>
                                
                                <p class="text-gray-600 leading-relaxed mb-4">
                                    Sustainability is no longer an option but a necessity in modern agriculture. 
                                    At Shivaay International, we work with farmers who implement water conservation...
                                </p>
                                
                                <a href="#" class="inline-flex items-center space-x-2 text-yellow-600 font-semibold hover:text-yellow-700 transition-colors duration-300 group">
                                    <span>Read More</span>
                                    <i class="fas fa-arrow-right group-hover:translate-x-1 transition-transform duration-300"></i>
                                </a>
                            </div>
                        </article>

                        <article class="bg-white rounded-2xl overflow-hidden hover-lift border border-gray-100 shadow-lg blog-post">
                            <div class="h-48 bg-gradient-to-br from-purple-400 to-purple-600 relative overflow-hidden">
                                <div class="w-full h-full flex items-center justify-center">
                                    <i class="fas fa-ship text-white text-6xl opacity-50"></i>
                                </div>
                            </div>
                            
                            <div class="p-6">
                                <div class="flex items-center space-x-4 text-sm text-gray-500 mb-3">
                                    <div class="flex items-center space-x-1">
                                        <i class="fas fa-user"></i>
                                        <span>Neha Gupta</span>
                                    </div>
                                    <div class="flex items-center space-x-1">
                                        <i class="fas fa-calendar"></i>
                                        <span>Jan 5, 2024</span>
                                    </div>
                                </div>
                                
                                <h2 class="text-xl font-bold text-gray-900 mb-3 leading-tight">
                                    <a href="#" class="hover:text-blue-600 transition-colors duration-300">
                                        Understanding International Shipping for Agro Products
                                    </a>
                                </h2>
                                
                                <p class="text-gray-600 leading-relaxed mb-4">
                                    Shipping agricultural products internationally involves navigating complex logistics and regulations. 
                                    Key considerations include proper documentation, temperature control...
                                </p>
                                
                                <a href="#" class="inline-flex items-center space-x-2 text-purple-600 font-semibold hover:text-purple-700 transition-colors duration-300 group">
                                    <span>Read More</span>
                                    <i class="fas fa-arrow-right group-hover:translate-x-1 transition-transform duration-300"></i>
                                </a>
                            </div>
                        </article>
                    <?php endif; ?>
                </div>

                <!-- Pagination -->
                <?php if ($total_pages > 1): ?>
                    <div class="flex justify-center items-center space-x-4">
                        <?php if ($current_page > 1): ?>
                            <a href="blog.php?page=<?php echo $current_page - 1; ?>" 
                               class="px-6 py-3 bg-blue-600 text-white rounded-xl font-semibold hover:bg-blue-700 transition-all duration-300 shadow-lg flex items-center space-x-2">
                                <i class="fas fa-arrow-left"></i>
                                <span>Previous</span>
                            </a>
                        <?php endif; ?>
                        
                        <div class="flex items-center space-x-2">
                            <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                                <?php if ($i == $current_page): ?>
                                    <span class="px-4 py-3 bg-blue-800 text-white rounded-xl font-semibold shadow-lg">
                                        <?php echo $i; ?>
                                    </span>
                                <?php else: ?>
                                    <a href="blog.php?page=<?php echo $i; ?>" 
                                       class="px-4 py-3 bg-gray-100 text-gray-700 rounded-xl font-semibold hover:bg-blue-600 hover:text-white transition-all duration-300">
                                        <?php echo $i; ?>
                                    </a>
                                <?php endif; ?>
                            <?php endfor; ?>
                        </div>
                        
                        <?php if ($current_page < $total_pages): ?>
                            <a href="blog.php?page=<?php echo $current_page + 1; ?>" 
                               class="px-6 py-3 bg-blue-600 text-white rounded-xl font-semibold hover:bg-blue-700 transition-all duration-300 shadow-lg flex items-center space-x-2">
                                <span>Next</span>
                                <i class="fas fa-arrow-right"></i>
                            </a>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Sidebar -->
            <div class="lg:col-span-1">
                <!-- Search Widget -->
                <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-lg mb-8">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">Search Blog</h3>
                    <div class="relative">
                        <input type="text" id="blogSearch" placeholder="Search articles..." 
                               class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <i class="fas fa-search absolute right-4 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                    </div>
                </div>

                <!-- Recent Posts Widget -->
                <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-lg mb-8">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">Recent Posts</h3>
                    <div class="space-y-4">
                        <?php if ($recent_posts && count($recent_posts) > 0): ?>
                            <?php foreach ($recent_posts as $recent_post): ?>
                                <a href="blog-detail.php?id=<?php echo $recent_post['id']; ?>" 
                                   class="flex items-start space-x-3 group hover:bg-gray-50 p-2 rounded-lg transition-colors duration-300">
                                    <?php if ($recent_post['image']): ?>
                                        <img src="<?php echo UPLOAD_URL . 'blog/' . $recent_post['image']; ?>" 
                                             alt="<?php echo $recent_post['title']; ?>" 
                                             class="w-12 h-12 rounded-lg object-cover flex-shrink-0">
                                    <?php else: ?>
                                        <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                            <i class="fas fa-newspaper text-blue-600 text-sm"></i>
                                        </div>
                                    <?php endif; ?>
                                    <div class="flex-1 min-w-0">
                                        <h4 class="text-sm font-semibold text-gray-900 group-hover:text-blue-600 transition-colors duration-300 truncate">
                                            <?php echo $recent_post['title']; ?>
                                        </h4>
                                        <p class="text-xs text-gray-500 mt-1">
                                            <?php echo format_date($recent_post['created_at'], 'M j, Y'); ?>
                                        </p>
                                    </div>
                                </a>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="text-gray-500 text-sm">No recent posts available.</div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Categories Widget -->
                <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-lg">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">Categories</h3>
                    <div class="space-y-2">
                        <?php if ($categories && count($categories) > 0): ?>
                            <?php foreach ($categories as $category): ?>
                                <a href="#" class="flex items-center justify-between py-2 px-3 rounded-lg hover:bg-gray-50 transition-colors duration-300 group">
                                    <span class="text-gray-700 group-hover:text-blue-600 transition-colors duration-300">
                                        <?php echo $category['category'] ?: 'Uncategorized'; ?>
                                    </span>
                                    <span class="bg-blue-100 text-blue-600 text-xs font-semibold px-2 py-1 rounded-full">
                                        <?php echo $category['post_count']; ?>
                                    </span>
                                </a>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="space-y-2">
                                <a href="#" class="flex items-center justify-between py-2 px-3 rounded-lg hover:bg-gray-50 transition-colors duration-300 group">
                                    <span class="text-gray-700 group-hover:text-blue-600 transition-colors duration-300">Industry Insights</span>
                                    <span class="bg-blue-100 text-blue-600 text-xs font-semibold px-2 py-1 rounded-full">4</span>
                                </a>
                                <a href="#" class="flex items-center justify-between py-2 px-3 rounded-lg hover:bg-gray-50 transition-colors duration-300 group">
                                    <span class="text-gray-700 group-hover:text-blue-600 transition-colors duration-300">Export Guidelines</span>
                                    <span class="bg-blue-100 text-blue-600 text-xs font-semibold px-2 py-1 rounded-full">2</span>
                                </a>
                                <a href="#" class="flex items-center justify-between py-2 px-3 rounded-lg hover:bg-gray-50 transition-colors duration-300 group">
                                    <span class="text-gray-700 group-hover:text-blue-600 transition-colors duration-300">Quality Standards</span>
                                    <span class="bg-blue-100 text-blue-600 text-xs font-semibold px-2 py-1 rounded-full">3</span>
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Newsletter Section -->
<section class="py-20 bg-gradient-to-br from-gray-50 to-blue-50">
    <div class="max-w-4xl mx-auto px-6 text-center">
        <h2 class="text-4xl font-bold text-gray-900 mb-6">Stay Updated</h2>
        <p class="text-xl text-gray-600 mb-8 max-w-2xl mx-auto leading-relaxed">
            Subscribe to our newsletter and never miss the latest insights, trends, and updates 
            from the world of agro exports.
        </p>
        <form id="blogNewsletterForm" class="max-w-md mx-auto">
            <div class="flex flex-col sm:flex-row gap-4">
                <input type="email" name="email" placeholder="Enter your email" 
                       class="flex-1 px-6 py-4 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent shadow-sm"
                       required>
                <button type="submit" class="bg-blue-600 text-white px-8 py-4 rounded-xl font-semibold hover:bg-blue-700 transition-all duration-300 shadow-lg hover:shadow-xl">
                    Subscribe
                </button>
            </div>
        </form>
    </div>
</section>

<!-- Blog JavaScript -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // initializeBlogAnimations();
    initializeBlogSearch();
    initializeBlogNewsletter();
});

function initializeBlogAnimations() {
    if (typeof gsap !== 'undefined' && typeof ScrollTrigger !== 'undefined') {
        gsap.registerPlugin(ScrollTrigger);
        
        // Hero section animations
        gsap.from('.hero-gradient .bg-white\\/10', {
            duration: 1.2,
            y: 50,
            opacity: 0,
            ease: 'power3.out'
        });
        
        // Blog posts animation - FIXED: Use refresh on scroll trigger
        const blogPosts = document.querySelectorAll('.blog-post');
        if (blogPosts.length > 0) {
            gsap.from('.blog-post', {
                scrollTrigger: {
                    trigger: '.blog-grid-container', // Use a parent container
                    start: 'top 80%',
                    end: 'bottom 20%',
                    toggleActions: 'play none none none', // Don't reverse on scroll up
                    markers: false, // Set to true for debugging
                    onEnter: () => {
                        // Force re-animation when entering again
                        gsap.to('.blog-post', {
                            duration: 1,
                            y: 0,
                            opacity: 1,
                            stagger: 0.2,
                            ease: 'power3.out'
                        });
                    }
                },
                duration: 1,
                y: 60,
                opacity: 0,
                stagger: 0.2,
                ease: 'power3.out'
            });
        }
        
        // Sidebar widgets animation - FIXED
        const sidebarWidgets = document.querySelectorAll('.bg-white.rounded-2xl');
        if (sidebarWidgets.length > 0) {
            gsap.from('.bg-white.rounded-2xl', {
                scrollTrigger: {
                    trigger: '.sidebar-container', // Use sidebar container
                    start: 'top 80%',
                    toggleActions: 'play none none none', // Don't reverse
                    once: true // Only animate once
                },
                duration: 1,
                x: 50,
                opacity: 0,
                stagger: 0.3,
                ease: 'power3.out'
            });
        }
        
        // Refresh ScrollTrigger after animations are set up
        ScrollTrigger.refresh();
    }
}

function initializeBlogSearch() {
    const searchInput = document.getElementById('blogSearch');
    const blogPosts = document.querySelectorAll('.blog-post');
    
    if (searchInput && blogPosts.length > 0) {
        searchInput.addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase().trim();
            let visibleCount = 0;
            
            blogPosts.forEach(post => {
                const title = post.querySelector('h2').textContent.toLowerCase();
                const excerpt = post.querySelector('p').textContent.toLowerCase();
                
                if (title.includes(searchTerm) || excerpt.includes(searchTerm)) {
                    post.style.display = 'block';
                    gsap.to(post, { 
                        duration: 0.3, 
                        opacity: 1, 
                        scale: 1,
                        y: 0
                    });
                    visibleCount++;
                } else {
                    gsap.to(post, { 
                        duration: 0.3, 
                        opacity: 0, 
                        scale: 0.8,
                        y: 20,
                        onComplete: () => {
                            post.style.display = 'none';
                        }
                    });
                }
            });
            
            // Refresh ScrollTrigger after search to account for layout changes
            if (typeof ScrollTrigger !== 'undefined') {
                ScrollTrigger.refresh();
            }
        });
    }
}

function initializeBlogNewsletter() {
    const newsletterForm = document.getElementById('blogNewsletterForm');
    
    if (newsletterForm) {
        newsletterForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const email = this.querySelector('input[name="email"]').value;
            
            if (!validateEmail(email)) {
                showNotification('Please enter a valid email address.', 'error');
                return;
            }
            
            const submitBtn = this.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Subscribing...';
            submitBtn.disabled = true;
            
            // Simulate API call
            setTimeout(() => {
                showNotification('Thank you for subscribing to our newsletter!', 'success');
                this.reset();
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
            }, 1500);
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

// Alternative simpler approach - remove GSAP and use CSS animations
function initializeSimpleAnimations() {
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
                observer.unobserve(entry.target); // Only animate once
            }
        });
    }, observerOptions);

    // Observe blog posts
    document.querySelectorAll('.blog-post').forEach(post => {
        post.style.opacity = '0';
        post.style.transform = 'translateY(60px)';
        post.style.transition = 'all 0.8s ease-out';
        observer.observe(post);
    });

    // Observe sidebar widgets
    document.querySelectorAll('.bg-white.rounded-2xl').forEach(widget => {
        widget.style.opacity = '0';
        widget.style.transform = 'translateX(50px)';
        widget.style.transition = 'all 0.8s ease-out';
        observer.observe(widget);
    });
}

// Uncomment the line below and comment out initializeBlogAnimations() if GSAP issues persist
initializeSimpleAnimations();
</script>

<?php 
require_once '../includes/footer.php';
?>