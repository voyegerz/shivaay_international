<?php
// File: includes/navigation.php
?>
<!-- Navigation -->
<nav class="fixed w-full bg-white/95 backdrop-blur-md z-50 shadow-lg border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-6">
        <div class="flex justify-between items-center py-4">
            <!-- Logo -->
            <div class="flex items-center">
                <a href="<?php echo SITE_URL; ?>/pages/index.php" class="flex items-center space-x-3">
                    <div class="w-12 h-12 bg-gradient-to-br from-blue-600 to-blue-800 rounded-xl flex items-center justify-center shadow-lg">
                        <span class="text-white font-bold text-lg">SI</span>
                    </div>
                    <div>
                        <span class="text-2xl font-bold bg-gradient-to-r from-blue-600 to-blue-800 bg-clip-text text-transparent">Shivaay International</span>
                    </div>
                </a>
            </div>
            
            <!-- Desktop Menu -->
            <div class="hidden lg:flex items-center space-x-8">
                <a href="<?php echo SITE_URL; ?>/pages/index.php" class="text-gray-700 hover:text-blue-600 font-medium transition-all duration-300 relative group">
                    Home
                    <span class="absolute -bottom-1 left-0 w-0 h-0.5 bg-blue-600 transition-all duration-300 group-hover:w-full"></span>
                </a>
                <a href="<?php echo SITE_URL; ?>/pages/about-us.php" class="text-gray-700 hover:text-blue-600 font-medium transition-all duration-300 relative group">
                    About Us
                    <span class="absolute -bottom-1 left-0 w-0 h-0.5 bg-blue-600 transition-all duration-300 group-hover:w-full"></span>
                </a>
                <a href="<?php echo SITE_URL; ?>/pages/products.php" class="text-gray-700 hover:text-blue-600 font-medium transition-all duration-300 relative group">
                    Products
                    <span class="absolute -bottom-1 left-0 w-0 h-0.5 bg-blue-600 transition-all duration-300 group-hover:w-full"></span>
                </a>
                <a href="<?php echo SITE_URL; ?>/pages/services.php" class="text-gray-700 hover:text-blue-600 font-medium transition-all duration-300 relative group">
                    Services
                    <span class="absolute -bottom-1 left-0 w-0 h-0.5 bg-blue-600 transition-all duration-300 group-hover:w-full"></span>
                </a>
                <a href="<?php echo SITE_URL; ?>/pages/clients.php" class="text-gray-700 hover:text-blue-600 font-medium transition-all duration-300 relative group">
                    Clients
                    <span class="absolute -bottom-1 left-0 w-0 h-0.5 bg-blue-600 transition-all duration-300 group-hover:w-full"></span>
                </a>
                <a href="<?php echo SITE_URL; ?>/pages/blog.php" class="text-gray-700 hover:text-blue-600 font-medium transition-all duration-300 relative group">
                    Blog
                    <span class="absolute -bottom-1 left-0 w-0 h-0.5 bg-blue-600 transition-all duration-300 group-hover:w-full"></span>
                </a>
                <a href="<?php echo SITE_URL; ?>/pages/newsletter-subscribe.php" class="text-gray-700 hover:text-blue-600 font-medium transition-all duration-300 relative group">
                    Newsletter
                    <span class="absolute -bottom-1 left-0 w-0 h-0.5 bg-blue-600 transition-all duration-300 group-hover:w-full"></span>
                </a>
                <a href="<?php echo SITE_URL; ?>/pages/contact-us.php" class="bg-gradient-to-r from-blue-600 to-blue-700 text-white px-6 py-2.5 rounded-xl hover:from-blue-700 hover:to-blue-800 transition-all duration-300 shadow-lg hover:shadow-xl font-semibold">
                    Contact Us
                </a>
            </div>

            <!-- Mobile menu button -->
            <div class="lg:hidden">
                <button id="mobileMenuButton" class="text-gray-700 hover:text-blue-600 p-2">
                    <i class="fas fa-bars text-xl"></i>
                </button>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div id="mobileMenu" class="hidden lg:hidden py-4 border-t border-gray-200 bg-white/95 backdrop-blur-md">
            <div class="flex flex-col space-y-4">
                <a href="<?php echo SITE_URL; ?>/pages/index.php" class="text-gray-700 hover:text-blue-600 font-medium py-2 transition-all duration-300">Home</a>
                <a href="<?php echo SITE_URL; ?>/pages/about-us.php" class="text-gray-700 hover:text-blue-600 font-medium py-2 transition-all duration-300">About Us</a>
                <a href="<?php echo SITE_URL; ?>/pages/products.php" class="text-gray-700 hover:text-blue-600 font-medium py-2 transition-all duration-300">Products</a>
                <a href="<?php echo SITE_URL; ?>/pages/services.php" class="text-gray-700 hover:text-blue-600 font-medium py-2 transition-all duration-300">Services</a>
                <a href="<?php echo SITE_URL; ?>/pages/clients.php" class="text-gray-700 hover:text-blue-600 font-medium py-2 transition-all duration-300">Clients</a>
                <a href="<?php echo SITE_URL; ?>/pages/blog.php" class="text-gray-700 hover:text-blue-600 font-medium py-2 transition-all duration-300">Blog</a>
                <a href="<?php echo SITE_URL; ?>/pages/newsletter-subscribe.php" class="text-gray-700 hover:text-blue-600 font-medium py-2 transition-all duration-300">Newsletter</a>
                <a href="<?php echo SITE_URL; ?>/pages/contact-us.php" class="bg-blue-600 text-white px-4 py-3 rounded-lg hover:bg-blue-700 text-center font-semibold transition-all duration-300">Contact Us</a>
            </div>
        </div>
    </div>
</nav>

<script>
// Mobile menu functionality
document.addEventListener('DOMContentLoaded', function() {
    const mobileMenuButton = document.getElementById('mobileMenuButton');
    const mobileMenu = document.getElementById('mobileMenu');
    
    if (mobileMenuButton && mobileMenu) {
        mobileMenuButton.addEventListener('click', function() {
            mobileMenu.classList.toggle('hidden');
        });
    }
});
</script>