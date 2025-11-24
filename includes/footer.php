
<?php
// File: includes/footer.php
?>
<footer class="bg-blue-900 text-white">
    <div class="max-w-7xl mx-auto px-4 py-12">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
            <div>
                <h3 class="text-xl font-bold mb-4">Shivaay International</h3>
                <p class="text-blue-200">Global exporters of premium agro products including rice, wheat, and more.</p>
            </div>
            <div>
                <h4 class="font-semibold mb-4">Quick Links</h4>
                <ul class="space-y-2">
                    <li><a href="index.php" class="text-blue-200 hover:text-white">Home</a></li>
                    <li><a href="about-us.php" class="text-blue-200 hover:text-white">About Us</a></li>
                    <li><a href="products.php" class="text-blue-200 hover:text-white">Products</a></li>
                    <li><a href="contact-us.php" class="text-blue-200 hover:text-white">Contact</a></li>
                </ul>
            </div>
            <div>
                <h4 class="font-semibold mb-4">Products</h4>
                <ul class="space-y-2">
                    <li><a href="#" class="text-blue-200 hover:text-white">Rice</a></li>
                    <li><a href="#" class="text-blue-200 hover:text-white">Wheat</a></li>
                    <li><a href="#" class="text-blue-200 hover:text-white">Grains</a></li>
                </ul>
            </div>
            <div>
                <h4 class="font-semibold mb-4">Newsletter</h4>
                <form id="newsletterForm" class="space-y-2">
                    <input type="email" placeholder="Your email" class="w-full px-3 py-2 rounded text-gray-800" required>
                    <button type="submit" class="bg-blue-600 px-4 py-2 rounded hover:bg-blue-700 w-full">Subscribe</button>
                </form>
            </div>
        </div>
        <div class="border-t border-blue-800 mt-8 pt-8 text-center text-blue-200">
            <p>&copy; <?php echo date('Y'); ?> Shivaay International. All rights reserved.</p>
        </div>
    </div>
</footer>
<script src="../assets/js/main.js"></script>
</body>
</html>
<?php
?>