<?php
require_once '../includes/config.php';
require_once '../includes/header.php';

// Get blog post ID from URL
$post_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Fetch blog post details
$blog_post = get_blog_post_by_id($post_id);

if (!$blog_post || $blog_post['status'] != 'published') {
    // Blog post not found or not published, redirect to blog page
    header('Location: blog.php');
    exit;
}

$page_title = $blog_post['title'] . " - Shivaay International Blog";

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
    
    <div class="relative max-w-4xl mx-auto px-6 text-center z-20">
        <div class="inline-flex items-center space-x-2 bg-white/10 backdrop-blur-sm rounded-full px-4 py-2 mb-6">
            <span class="w-2 h-2 bg-yellow-400 rounded-full"></span>
            <span class="text-sm font-medium text-white">Blog Article</span>
        </div>
        
        <h1 class="text-4xl lg:text-5xl font-bold text-white mb-6 leading-tight">
            <?php echo htmlspecialchars($blog_post['title']); ?>
        </h1>
        
        <div class="flex flex-wrap justify-center items-center gap-6 text-blue-100">
            <div class="flex items-center space-x-2">
                <i class="fas fa-user"></i>
                <span><?php echo htmlspecialchars($blog_post['author'] ?: 'Shivaay International'); ?></span>
            </div>
            <div class="flex items-center space-x-2">
                <i class="fas fa-calendar"></i>
                <span><?php echo format_date($blog_post['created_at'], 'F j, Y'); ?></span>
            </div>
            <?php if ($blog_post['category']): ?>
            <div class="flex items-center space-x-2">
                <i class="fas fa-folder"></i>
                <span><?php echo htmlspecialchars($blog_post['category']); ?></span>
            </div>
            <?php endif; ?>
            <div class="flex items-center space-x-2">
                <i class="fas fa-clock"></i>
                <span><?php echo calculate_reading_time($blog_post['content']); ?> min read</span>
            </div>
        </div>
    </div>
</section>

<!-- Blog Content Section -->
<section class="py-20 bg-white">
    <div class="max-w-6xl mx-auto px-6">
        <div class="grid lg:grid-cols-4 gap-12">
            <!-- Main Content -->
            <div class="lg:col-span-3">
                <!-- Featured Image -->
                <?php if ($blog_post['image']): ?>
                <div class="mb-8 rounded-2xl overflow-hidden shadow-lg">
                    <img src="<?php echo UPLOAD_URL . 'blog/' . $blog_post['image']; ?>" 
                         alt="<?php echo htmlspecialchars($blog_post['title']); ?>" 
                         class="w-full h-96 object-cover blog-featured-image">
                </div>
                <?php endif; ?>

                <!-- Blog Content -->
                <article class="prose prose-lg max-w-none blog-content">
                    <div class="bg-gray-50 rounded-2xl p-6 mb-8">
                        <h3 class="text-xl font-bold text-gray-900 mb-4">Article Summary</h3>
                        <p class="text-gray-600 leading-relaxed">
                            <?php echo get_article_summary($blog_post['content']); ?>
                        </p>
                    </div>

                    <?php echo nl2br(htmlspecialchars($blog_post['content'])); ?>
                </article>

                <!-- Tags -->
                <div class="flex flex-wrap gap-3 mt-8 pt-8 border-t border-gray-200">
                    <span class="text-gray-700 font-semibold">Tags:</span>
                    <a href="#" class="bg-blue-100 text-blue-700 px-4 py-2 rounded-full text-sm font-medium hover:bg-blue-200 transition-colors duration-300">
                        Agro Export
                    </a>
                    <a href="#" class="bg-green-100 text-green-700 px-4 py-2 rounded-full text-sm font-medium hover:bg-green-200 transition-colors duration-300">
                        Quality Standards
                    </a>
                    <a href="#" class="bg-purple-100 text-purple-700 px-4 py-2 rounded-full text-sm font-medium hover:bg-purple-200 transition-colors duration-300">
                        International Trade
                    </a>
                </div>

                <!-- Author Bio -->
                <div class="mt-12 pt-12 border-t border-gray-200">
                    <div class="flex items-start space-x-6 bg-gray-50 rounded-2xl p-6">
                        <div class="w-16 h-16 bg-gradient-to-br from-blue-500 to-blue-700 rounded-full flex items-center justify-center flex-shrink-0">
                            <span class="text-white font-bold text-lg">
                                <?php echo get_author_initials($blog_post['author'] ?: 'Shivaay International'); ?>
                            </span>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-gray-900 mb-2">
                                <?php echo htmlspecialchars($blog_post['author'] ?: 'Shivaay International'); ?>
                            </h3>
                            <p class="text-gray-600 leading-relaxed">
                                Expert in agro exports and international trade with years of experience helping 
                                distributors worldwide source premium quality agricultural products.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Navigation -->
                <div class="mt-12 flex justify-between items-center pt-12 border-t border-gray-200">
                    <a href="blog.php" class="flex items-center space-x-3 text-blue-600 hover:text-blue-700 font-semibold transition-colors duration-300 group">
                        <i class="fas fa-arrow-left group-hover:-translate-x-1 transition-transform duration-300"></i>
                        <span>Back to Blog</span>
                    </a>
                    <a href="contact-us.php" class="bg-blue-600 text-white px-6 py-3 rounded-xl hover:bg-blue-700 transition-all duration-300 shadow-lg hover:shadow-xl font-semibold">
                        Contact Expert
                    </a>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="lg:col-span-1">
                <!-- About Widget -->
                <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-lg mb-8">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">About Our Blog</h3>
                    <p class="text-gray-600 text-sm leading-relaxed mb-4">
                        Stay updated with the latest insights, trends, and expert advice in the global 
                        agro export industry from Shivaay International.
                    </p>
                    <a href="about-us.php" class="text-blue-600 hover:text-blue-700 font-semibold text-sm">
                        Learn More About Us →
                    </a>
                </div>

                <!-- Recent Posts Widget -->
                <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-lg mb-8">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">Recent Posts</h3>
                    <div class="space-y-4">
                        <?php if ($recent_posts && count($recent_posts) > 0): ?>
                            <?php foreach ($recent_posts as $recent_post): ?>
                                <?php if ($recent_post['id'] != $blog_post['id']): ?>
                                <a href="blog-detail.php?id=<?php echo $recent_post['id']; ?>" 
                                   class="flex items-start space-x-3 group hover:bg-gray-50 p-2 rounded-lg transition-colors duration-300">
                                    <?php if ($recent_post['image']): ?>
                                        <img src="<?php echo UPLOAD_URL . 'blog/' . $recent_post['image']; ?>" 
                                             alt="<?php echo htmlspecialchars($recent_post['title']); ?>" 
                                             class="w-12 h-12 rounded-lg object-cover flex-shrink-0">
                                    <?php else: ?>
                                        <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                            <i class="fas fa-newspaper text-blue-600 text-sm"></i>
                                        </div>
                                    <?php endif; ?>
                                    <div class="flex-1 min-w-0">
                                        <h4 class="text-sm font-semibold text-gray-900 group-hover:text-blue-600 transition-colors duration-300 line-clamp-2">
                                            <?php echo htmlspecialchars($recent_post['title']); ?>
                                        </h4>
                                        <p class="text-xs text-gray-500 mt-1">
                                            <?php echo format_date($recent_post['created_at'], 'M j, Y'); ?>
                                        </p>
                                    </div>
                                </a>
                                <?php endif; ?>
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
                                <a href="blog.php?category=<?php echo urlencode($category['category']); ?>" 
                                   class="flex items-center justify-between py-2 px-3 rounded-lg hover:bg-gray-50 transition-colors duration-300 group">
                                    <span class="text-gray-700 group-hover:text-blue-600 transition-colors duration-300 text-sm">
                                        <?php echo htmlspecialchars($category['category'] ?: 'Uncategorized'); ?>
                                    </span>
                                    <span class="bg-blue-100 text-blue-600 text-xs font-semibold px-2 py-1 rounded-full">
                                        <?php echo $category['post_count']; ?>
                                    </span>
                                </a>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="space-y-2">
                                <a href="#" class="flex items-center justify-between py-2 px-3 rounded-lg hover:bg-gray-50 transition-colors duration-300 group">
                                    <span class="text-gray-700 group-hover:text-blue-600 transition-colors duration-300 text-sm">Industry Insights</span>
                                    <span class="bg-blue-100 text-blue-600 text-xs font-semibold px-2 py-1 rounded-full">4</span>
                                </a>
                                <a href="#" class="flex items-center justify-between py-2 px-3 rounded-lg hover:bg-gray-50 transition-colors duration-300 group">
                                    <span class="text-gray-700 group-hover:text-blue-600 transition-colors duration-300 text-sm">Export Guidelines</span>
                                    <span class="bg-blue-100 text-blue-600 text-xs font-semibold px-2 py-1 rounded-full">2</span>
                                </a>
                                <a href="#" class="flex items-center justify-between py-2 px-3 rounded-lg hover:bg-gray-50 transition-colors duration-300 group">
                                    <span class="text-gray-700 group-hover:text-blue-600 transition-colors duration-300 text-sm">Quality Standards</span>
                                    <span class="bg-blue-100 text-blue-600 text-xs font-semibold px-2 py-1 rounded-full">3</span>
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Newsletter Widget -->
                <div class="bg-gradient-to-br from-blue-600 to-blue-800 rounded-2xl p-6 text-white mt-8">
                    <h3 class="text-lg font-bold mb-3">Stay Updated</h3>
                    <p class="text-blue-100 text-sm mb-4">
                        Get the latest agro export insights delivered to your inbox.
                    </p>
                    <a href="newsletter-subscribe.php" 
                       class="block w-full bg-white text-blue-600 text-center py-3 rounded-xl font-semibold hover:bg-gray-50 transition-all duration-300">
                        Subscribe Now
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Related Articles Section -->
<section class="py-20 bg-gradient-to-br from-gray-50 to-blue-50">
    <div class="max-w-7xl mx-auto px-6">
        <div class="text-center mb-16">
            <div class="inline-flex items-center space-x-2 bg-green-100 text-green-600 rounded-full px-4 py-2 mb-4">
                <i class="fas fa-book-open"></i>
                <span class="font-semibold">Continue Reading</span>
            </div>
            <h2 class="text-4xl font-bold text-gray-900 mb-4">Related Articles</h2>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                Discover more valuable insights from our blog
            </p>
        </div>
        
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php
            // Get related posts (same category)
            $related_posts = get_blog_posts(3);
            $displayed_posts = 0;
            
            if ($related_posts && count($related_posts) > 0):
                foreach ($related_posts as $related_post):
                    if ($related_post['id'] != $blog_post['id'] && $displayed_posts < 3):
                        $displayed_posts++;
            ?>
            <article class="bg-white rounded-2xl overflow-hidden hover-lift border border-gray-100 shadow-lg related-article">
                <div class="h-48 bg-gradient-to-br from-blue-400 to-blue-600 relative overflow-hidden">
                    <?php if ($related_post['image']): ?>
                        <img src="<?php echo UPLOAD_URL . 'blog/' . $related_post['image']; ?>" 
                             alt="<?php echo htmlspecialchars($related_post['title']); ?>" 
                             class="w-full h-full object-cover">
                    <?php else: ?>
                        <div class="w-full h-full flex items-center justify-center">
                            <i class="fas fa-newspaper text-white text-6xl opacity-50"></i>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="p-6">
                    <div class="flex items-center space-x-4 text-sm text-gray-500 mb-3">
                        <div class="flex items-center space-x-1">
                            <i class="fas fa-calendar"></i>
                            <span><?php echo format_date($related_post['created_at'], 'M j, Y'); ?></span>
                        </div>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3 leading-tight">
                        <a href="blog-detail.php?id=<?php echo $related_post['id']; ?>" class="hover:text-blue-600 transition-colors duration-300">
                            <?php echo htmlspecialchars($related_post['title']); ?>
                        </a>
                    </h3>
                    <p class="text-gray-600 leading-relaxed mb-4">
                        <?php echo truncate_text(strip_tags($related_post['content']), 100); ?>
                    </p>
                    <a href="blog-detail.php?id=<?php echo $related_post['id']; ?>" 
                       class="inline-flex items-center space-x-2 text-blue-600 font-semibold hover:text-blue-700 transition-colors duration-300 group">
                        <span>Read More</span>
                        <i class="fas fa-arrow-right group-hover:translate-x-1 transition-transform duration-300"></i>
                    </a>
                </div>
            </article>
            <?php
                    endif;
                endforeach;
            endif;
            
            // Show placeholder if no related posts
            if ($displayed_posts == 0):
            ?>
            <article class="bg-white rounded-2xl overflow-hidden hover-lift border border-gray-100 shadow-lg related-article">
                <div class="h-48 bg-gradient-to-br from-green-400 to-green-600 relative overflow-hidden">
                    <div class="w-full h-full flex items-center justify-center">
                        <i class="fas fa-seedling text-white text-6xl opacity-50"></i>
                    </div>
                </div>
                <div class="p-6">
                    <div class="flex items-center space-x-4 text-sm text-gray-500 mb-3">
                        <div class="flex items-center space-x-1">
                            <i class="fas fa-calendar"></i>
                            <span>Jan 12, 2024</span>
                        </div>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3 leading-tight">
                        <a href="#" class="hover:text-blue-600 transition-colors duration-300">
                            Quality Standards in Rice Export: What Buyers Look For
                        </a>
                    </h3>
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
            
            <article class="bg-white rounded-2xl overflow-hidden hover-lift border border-gray-100 shadow-lg related-article">
                <div class="h-48 bg-gradient-to-br from-yellow-400 to-yellow-600 relative overflow-hidden">
                    <div class="w-full h-full flex items-center justify-center">
                        <i class="fas fa-tractor text-white text-6xl opacity-50"></i>
                    </div>
                </div>
                <div class="p-6">
                    <div class="flex items-center space-x-4 text-sm text-gray-500 mb-3">
                        <div class="flex items-center space-x-1">
                            <i class="fas fa-calendar"></i>
                            <span>Jan 8, 2024</span>
                        </div>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3 leading-tight">
                        <a href="#" class="hover:text-blue-600 transition-colors duration-300">
                            Sustainable Farming Practices in Modern Agriculture
                        </a>
                    </h3>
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
            <?php endif; ?>
        </div>
        
        <div class="text-center mt-12">
            <a href="blog.php" class="inline-flex items-center space-x-3 bg-blue-600 text-white px-8 py-4 rounded-xl font-semibold hover:bg-blue-700 transition-all duration-300 shadow-lg hover:shadow-xl group">
                <span>View All Articles</span>
                <i class="fas fa-arrow-right group-hover:translate-x-1 transition-transform duration-300"></i>
            </a>
        </div>
    </div>
</section>

<!-- Blog Detail JavaScript -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    initializeBlogDetailAnimations();
});

function initializeBlogDetailAnimations() {
    if (typeof gsap !== 'undefined' && typeof ScrollTrigger !== 'undefined') {
        gsap.registerPlugin(ScrollTrigger);
        
        // Hero section animations
        gsap.from('.hero-gradient .bg-white\\/10', {
            duration: 1.2,
            y: 50,
            opacity: 0,
            ease: 'power3.out'
        });
        
        // Featured image animation
        const featuredImage = document.querySelector('.blog-featured-image');
        if (featuredImage) {
            gsap.from('.blog-featured-image', {
                scrollTrigger: {
                    trigger: '.blog-featured-image',
                    start: 'top 85%',
                    toggleActions: 'play none none reverse'
                },
                duration: 1,
                y: 60,
                opacity: 0,
                ease: 'power3.out'
            });
        }
        
        // Blog content animation
        gsap.from('.blog-content', {
            scrollTrigger: {
                trigger: '.blog-content',
                start: 'top 80%',
                toggleActions: 'play none none reverse'
            },
            duration: 1,
            y: 40,
            opacity: 0,
            ease: 'power3.out'
        });
        
        // Sidebar animations
        gsap.from('.bg-white.rounded-2xl', {
            scrollTrigger: {
                trigger: '.bg-white.rounded-2xl',
                start: 'top 90%',
                toggleActions: 'play none none reverse'
            },
            duration: 1,
            x: 50,
            opacity: 0,
            stagger: 0.3,
            ease: 'power3.out'
        });
        
        // Related articles animation - FIXED
        const relatedArticles = document.querySelectorAll('.related-article');
        if (relatedArticles.length > 0) {
            gsap.from('.related-article', {
                scrollTrigger: {
                    trigger: '.related-articles-container', // Use parent container
                    start: 'top 80%',
                    toggleActions: 'play none none none', // Don't reverse on scroll up
                    markers: false // Set to true for debugging
                },
                duration: 1,
                y: 60,
                opacity: 0,
                stagger: 0.3,
                ease: 'power3.out'
            });
        }
    }
}
</script>

<?php 
require_once '../includes/footer.php';
?>