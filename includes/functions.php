
<?php
// Sanitize input data
// Sanitize input data with multiple options
function sanitize_input($data, $type = 'string') {
    if (is_array($data)) {
        return array_map('sanitize_input', $data);
    }
    
    $data = trim($data);
    $data = stripslashes($data);
    
    switch ($type) {
        case 'email':
            $data = filter_var($data, FILTER_SANITIZE_EMAIL);
            break;
        case 'url':
            $data = filter_var($data, FILTER_SANITIZE_URL);
            break;
        case 'int':
            $data = filter_var($data, FILTER_SANITIZE_NUMBER_INT);
            break;
        case 'float':
            $data = filter_var($data, FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
            break;
        case 'string':
        default:
            $data = htmlspecialchars($data, ENT_QUOTES | ENT_HTML5, 'UTF-8');
            break;
    }
    
    return $data;
}

// Check if admin is logged in
function is_admin_logged_in() {
    return isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
}

// Redirect to login if not authenticated
function require_admin_login() {
    if (!is_admin_logged_in()) {
        header('Location: /shivaay-international/admin/login.php');
        exit;
    }
}

// Upload file function
function upload_file($file, $directory) {
    $target_dir = UPLOAD_PATH . $directory . '/';
    $target_file = $target_dir . basename($file['name']);
    $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
    
    // Check if image file is actual image
    $check = getimagesize($file['tmp_name']);
    if ($check === false) {
        return ['success' => false, 'message' => 'File is not an image.'];
    }
    
    // Check file size (5MB limit)
    if ($file['size'] > 5000000) {
        return ['success' => false, 'message' => 'File is too large.'];
    }
    
    // Allow certain file formats
    $allowed_formats = ['jpg', 'jpeg', 'png', 'gif'];
    if (!in_array($imageFileType, $allowed_formats)) {
        return ['success' => false, 'message' => 'Only JPG, JPEG, PNG & GIF files are allowed.'];
    }
    
    // Generate unique filename
    $new_filename = uniqid() . '.' . $imageFileType;
    $target_file = $target_dir . $new_filename;
    
    if (move_uploaded_file($file['tmp_name'], $target_file)) {
        return ['success' => true, 'filename' => $new_filename];
    } else {
        return ['success' => false, 'message' => 'Error uploading file.'];
    }
}

// Get all active clients
function get_clients($limit = null, $status = 'active') {
    global $pdo;
    
    $sql = "SELECT * FROM clients WHERE status = ? ORDER BY name ASC";
    $params = [$status];
    
    if ($limit) {
        $sql .= " LIMIT " . intval($limit);
    }
    
    try {
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Error fetching clients: " . $e->getMessage());
        return [];
    }
}

// Get client by ID
function get_client_by_id($id) {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("SELECT * FROM clients WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    } catch (PDOException $e) {
        error_log("Error fetching client by ID: " . $e->getMessage());
        return false;
    }
}

// Get clients by country
function get_clients_by_country($country, $limit = null) {
    global $pdo;
    
    $sql = "SELECT * FROM clients WHERE country = ? AND status = 'active' ORDER BY name ASC";
    $params = [$country];
    
    if ($limit) {
        $sql .= " LIMIT " . intval($limit);
    }
    
    try {
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Error fetching clients by country: " . $e->getMessage());
        return [];
    }
}

// Get clients count by region
function get_clients_count_by_region() {
    global $pdo;
    
    $regions = [
        'North America' => ['USA', 'Canada'],
        'Europe' => ['United Kingdom', 'Germany', 'France', 'Italy', 'Spain', 'Netherlands'],
        'Middle East' => ['UAE', 'Saudi Arabia', 'Qatar', 'Kuwait', 'Oman', 'Bahrain'],
        'Africa' => ['South Africa', 'Nigeria', 'Kenya', 'Egypt', 'Ghana'],
        'Asia' => ['Singapore', 'Malaysia', 'Japan', 'South Korea', 'Thailand'],
        'Australia' => ['Australia', 'New Zealand']
    ];
    
    $result = [];
    
    foreach ($regions as $region => $countries) {
        $placeholders = str_repeat('?,', count($countries) - 1) . '?';
        $sql = "SELECT COUNT(*) as count FROM clients WHERE country IN ($placeholders) AND status = 'active'";
        
        try {
            $stmt = $pdo->prepare($sql);
            $stmt->execute($countries);
            $count = $stmt->fetchColumn();
            $result[$region] = $count;
        } catch (PDOException $e) {
            error_log("Error counting clients for region $region: " . $e->getMessage());
            $result[$region] = 0;
        }
    }
    
    return $result;
}

// Add new client
function add_client($data) {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("INSERT INTO clients (name, logo, website, country, status) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([
            $data['name'],
            $data['logo'] ?? null,
            $data['website'] ?? null,
            $data['country'],
            $data['status'] ?? 'active'
        ]);
        
        return ['success' => true, 'message' => 'Client added successfully', 'id' => $pdo->lastInsertId()];
    } catch (PDOException $e) {
        return ['success' => false, 'message' => 'Failed to add client: ' . $e->getMessage()];
    }
}

// Update client
function update_client($id, $data) {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("UPDATE clients SET name = ?, logo = ?, website = ?, country = ?, status = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?");
        $stmt->execute([
            $data['name'],
            $data['logo'] ?? null,
            $data['website'] ?? null,
            $data['country'],
            $data['status'] ?? 'active',
            $id
        ]);
        
        return ['success' => true, 'message' => 'Client updated successfully'];
    } catch (PDOException $e) {
        return ['success' => false, 'message' => 'Failed to update client: ' . $e->getMessage()];
    }
}

// Delete client (soft delete by setting status to inactive)
function delete_client($id) {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("UPDATE clients SET status = 'inactive', updated_at = CURRENT_TIMESTAMP WHERE id = ?");
        $stmt->execute([$id]);
        
        return ['success' => true, 'message' => 'Client deleted successfully'];
    } catch (PDOException $e) {
        return ['success' => false, 'message' => 'Failed to delete client: ' . $e->getMessage()];
    }
}

// Get total clients count
function get_total_clients_count($status = 'active') {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM clients WHERE status = ?");
        $stmt->execute([$status]);
        return $stmt->fetchColumn();
    } catch (PDOException $e) {
        error_log("Error counting clients: " . $e->getMessage());
        return 0;
    }
}

// Get recent clients
function get_recent_clients($limit = 5) {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("SELECT * FROM clients WHERE status = 'active' ORDER BY created_at DESC LIMIT ?");
        $stmt->execute([$limit]);
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Error fetching recent clients: " . $e->getMessage());
        return [];
    }
}

// Get all published blog posts with pagination support
function get_blog_posts($limit = null, $offset = 0) {
    global $pdo;
    
    $sql = "SELECT * FROM blog_posts WHERE status = 'published' ORDER BY created_at DESC";
    
    if ($limit) {
        $sql .= " LIMIT " . intval($offset) . ", " . intval($limit);
    }
    
    try {
        $stmt = $pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Error fetching blog posts: " . $e->getMessage());
        return [];
    }
}

// Get total blog posts count
function get_total_blog_posts_count($status = 'published') {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM blog_posts WHERE status = ?");
        $stmt->execute([$status]);
        return $stmt->fetchColumn();
    } catch (PDOException $e) {
        error_log("Error counting blog posts: " . $e->getMessage());
        return 0;
    }
}

// Calculate total pages for pagination
function calculate_total_pages($total_items, $items_per_page) {
    return ceil($total_items / $items_per_page);
}

// Get recent blog posts
function get_recent_blog_posts($limit = 5) {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("SELECT id, title, image, created_at FROM blog_posts 
                              WHERE status = 'published' 
                              ORDER BY created_at DESC 
                              LIMIT ?");
        $stmt->execute([$limit]);
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Error fetching recent blog posts: " . $e->getMessage());
        return [];
    }
}

// Get blog categories with post count
function get_blog_categories() {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("SELECT category, COUNT(*) as post_count FROM blog_posts 
                              WHERE status = 'published' AND category IS NOT NULL
                              GROUP BY category 
                              ORDER BY post_count DESC");
        $stmt->execute();
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Error fetching blog categories: " . $e->getMessage());
        return [];
    }
}

// Format date for display
function format_date($date_string, $format = 'F j, Y') {
    try {
        $date = new DateTime($date_string);
        return $date->format($format);
    } catch (Exception $e) {
        error_log("Error formatting date: " . $e->getMessage());
        return $date_string;
    }
}

// Truncate text with ellipsis
function truncate_text($text, $length = 100) {
    if (strlen($text) <= $length) {
        return $text;
    }
    return substr($text, 0, $length) . '...';
}

// Get blog post by ID
function get_blog_post_by_id($id) {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("SELECT * FROM blog_posts WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    } catch (PDOException $e) {
        error_log("Error fetching blog post by ID: " . $e->getMessage());
        return false;
    }
}

// Add new blog post
function add_blog_post($data) {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("INSERT INTO blog_posts (title, content, image, author, category, status) 
                              VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([
            $data['title'],
            $data['content'],
            $data['image'] ?? null,
            $data['author'] ?? 'Shivaay International',
            $data['category'] ?? null,
            $data['status'] ?? 'draft'
        ]);
        
        return ['success' => true, 'message' => 'Blog post added successfully', 'id' => $pdo->lastInsertId()];
    } catch (PDOException $e) {
        return ['success' => false, 'message' => 'Failed to add blog post: ' . $e->getMessage()];
    }
}

// Update blog post
function update_blog_post($id, $data) {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("UPDATE blog_posts SET title = ?, content = ?, image = ?, author = ?, category = ?, status = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?");
        $stmt->execute([
            $data['title'],
            $data['content'],
            $data['image'] ?? null,
            $data['author'] ?? 'Shivaay International',
            $data['category'] ?? null,
            $data['status'] ?? 'draft',
            $id
        ]);
        
        return ['success' => true, 'message' => 'Blog post updated successfully'];
    } catch (PDOException $e) {
        return ['success' => false, 'message' => 'Failed to update blog post: ' . $e->getMessage()];
    }
}

// Delete blog post (soft delete by setting status to draft)
function delete_blog_post($id) {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("UPDATE blog_posts SET status = 'draft', updated_at = CURRENT_TIMESTAMP WHERE id = ?");
        $stmt->execute([$id]);
        
        return ['success' => true, 'message' => 'Blog post deleted successfully'];
    } catch (PDOException $e) {
        return ['success' => false, 'message' => 'Failed to delete blog post: ' . $e->getMessage()];
    }
}

// Search blog posts
function search_blog_posts($query, $limit = null) {
    global $pdo;
    
    $sql = "SELECT * FROM blog_posts WHERE status = 'published' AND (title LIKE ? OR content LIKE ?) ORDER BY created_at DESC";
    $params = ["%$query%", "%$query%"];
    
    if ($limit) {
        $sql .= " LIMIT " . intval($limit);
    }
    
    try {
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Error searching blog posts: " . $e->getMessage());
        return [];
    }
}

// Validate email address
function validate_email($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

// Add newsletter subscriber
function add_newsletter_subscriber($email) {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("INSERT INTO newsletter_subscribers (email) VALUES (?)");
        $stmt->execute([$email]);
        return ['success' => true, 'message' => 'Thank you for subscribing to our newsletter!'];
    } catch (PDOException $e) {
        if ($e->getCode() == 23000) { // Duplicate entry
            return ['success' => false, 'message' => 'This email is already subscribed to our newsletter.'];
        }
        return ['success' => false, 'message' => 'Failed to subscribe. Please try again.'];
    }
}

// Remove newsletter subscriber
function remove_newsletter_subscriber($email) {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("UPDATE newsletter_subscribers SET status = 'inactive' WHERE email = ?");
        $stmt->execute([$email]);
        return ['success' => true, 'message' => 'Successfully unsubscribed from newsletter.'];
    } catch (PDOException $e) {
        return ['success' => false, 'message' => 'Failed to unsubscribe. Please try again.'];
    }
}

// Get all active newsletter subscribers
function get_newsletter_subscribers($status = 'active') {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("SELECT * FROM newsletter_subscribers WHERE status = ? ORDER BY subscribed_at DESC");
        $stmt->execute([$status]);
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Error fetching newsletter subscribers: " . $e->getMessage());
        return [];
    }
}

// Get total newsletter subscribers count
function get_total_subscribers_count($status = 'active') {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM newsletter_subscribers WHERE status = ?");
        $stmt->execute([$status]);
        return $stmt->fetchColumn();
    } catch (PDOException $e) {
        error_log("Error counting newsletter subscribers: " . $e->getMessage());
        return 0;
    }
}

// Check if email is already subscribed
function is_email_subscribed($email) {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM newsletter_subscribers WHERE email = ? AND status = 'active'");
        $stmt->execute([$email]);
        return $stmt->fetchColumn() > 0;
    } catch (PDOException $e) {
        error_log("Error checking email subscription: " . $e->getMessage());
        return false;
    }
}

// Get recent subscribers
function get_recent_subscribers($limit = 10) {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("SELECT * FROM newsletter_subscribers WHERE status = 'active' ORDER BY subscribed_at DESC LIMIT ?");
        $stmt->execute([$limit]);
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Error fetching recent subscribers: " . $e->getMessage());
        return [];
    }
}

// Get product by ID
function get_product_by_id($id) {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ? AND status = 'active'");
        $stmt->execute([$id]);
        return $stmt->fetch();
    } catch (PDOException $e) {
        error_log("Error fetching product by ID: " . $e->getMessage());
        return false;
    }
}

// Get all active products with optional category filter and pagination
function get_products($limit = null, $category = null, $offset = 0) {
    global $pdo;
    
    $sql = "SELECT * FROM products WHERE status = 'active'";
    $params = [];
    
    if ($category) {
        $sql .= " AND category = ?";
        $params[] = $category;
    }
    
    $sql .= " ORDER BY created_at DESC";
    
    if ($limit) {
        $sql .= " LIMIT " . intval($offset) . ", " . intval($limit);
    }
    
    try {
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Error fetching products: " . $e->getMessage());
        return [];
    }
}

// Get products by category
function get_products_by_category($category, $limit = null) {
    global $pdo;
    
    $sql = "SELECT * FROM products WHERE category = ? AND status = 'active' ORDER BY created_at DESC";
    $params = [$category];
    
    if ($limit) {
        $sql .= " LIMIT " . intval($limit);
    }
    
    try {
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Error fetching products by category: " . $e->getMessage());
        return [];
    }
}

// Get featured products
function get_featured_products($limit = 6) {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("SELECT * FROM products WHERE status = 'active' ORDER BY created_at DESC LIMIT ?");
        $stmt->execute([$limit]);
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Error fetching featured products: " . $e->getMessage());
        return [];
    }
}

// Get total products count
function get_total_products_count($category = null) {
    global $pdo;
    
    $sql = "SELECT COUNT(*) as total FROM products WHERE status = 'active'";
    $params = [];
    
    if ($category) {
        $sql .= " AND category = ?";
        $params[] = $category;
    }
    
    try {
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchColumn();
    } catch (PDOException $e) {
        error_log("Error counting products: " . $e->getMessage());
        return 0;
    }
}

// Add new product
function add_product($data) {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("INSERT INTO products (name, description, image, category, specifications, status) 
                              VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([
            $data['name'],
            $data['description'],
            $data['image'] ?? null,
            $data['category'] ?? null,
            $data['specifications'] ?? null,
            $data['status'] ?? 'active'
        ]);
        
        return ['success' => true, 'message' => 'Product added successfully', 'id' => $pdo->lastInsertId()];
    } catch (PDOException $e) {
        return ['success' => false, 'message' => 'Failed to add product: ' . $e->getMessage()];
    }
}

// Update product
function update_product($id, $data) {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("UPDATE products SET name = ?, description = ?, image = ?, category = ?, specifications = ?, status = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?");
        $stmt->execute([
            $data['name'],
            $data['description'],
            $data['image'] ?? null,
            $data['category'] ?? null,
            $data['specifications'] ?? null,
            $data['status'] ?? 'active',
            $id
        ]);
        
        return ['success' => true, 'message' => 'Product updated successfully'];
    } catch (PDOException $e) {
        return ['success' => false, 'message' => 'Failed to update product: ' . $e->getMessage()];
    }
}

// Delete product (soft delete by setting status to inactive)
function delete_product($id) {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("UPDATE products SET status = 'inactive', updated_at = CURRENT_TIMESTAMP WHERE id = ?");
        $stmt->execute([$id]);
        
        return ['success' => true, 'message' => 'Product deleted successfully'];
    } catch (PDOException $e) {
        return ['success' => false, 'message' => 'Failed to delete product: ' . $e->getMessage()];
    }
}

// Search products
function search_products($query, $limit = null) {
    global $pdo;
    
    $sql = "SELECT * FROM products WHERE status = 'active' AND (name LIKE ? OR description LIKE ? OR category LIKE ?) ORDER BY created_at DESC";
    $params = ["%$query%", "%$query%", "%$query%"];
    
    if ($limit) {
        $sql .= " LIMIT " . intval($limit);
    }
    
    try {
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Error searching products: " . $e->getMessage());
        return [];
    }
}

// Get product categories
function get_product_categories() {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("SELECT DISTINCT category FROM products WHERE category IS NOT NULL AND status = 'active' ORDER BY category");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    } catch (PDOException $e) {
        error_log("Error fetching product categories: " . $e->getMessage());
        return [];
    }
}

// Calculate reading time for blog post
function calculate_reading_time($content) {
    $word_count = str_word_count(strip_tags($content));
    $reading_time = ceil($word_count / 200); // Average reading speed: 200 words per minute
    return max(1, $reading_time); // Minimum 1 minute
}

// Get article summary (first paragraph)
function get_article_summary($content, $length = 200) {
    $content = strip_tags($content);
    $sentences = preg_split('/(?<=[.?!])\s+(?=[a-z])/i', $content);
    $summary = $sentences[0] ?? $content;
    
    if (strlen($summary) > $length) {
        $summary = substr($summary, 0, $length) . '...';
    }
    
    return $summary;
}

// Get author initials for avatar
function get_author_initials($author_name) {
    $names = explode(' ', $author_name);
    $initials = '';
    
    foreach ($names as $name) {
        if (count($names) <= 2) {
            $initials .= strtoupper(substr($name, 0, 1));
        }
    }
    
    return $initials ?: 'SI';
}

// Submit contact enquiry
function submit_contact_enquiry($data) {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("INSERT INTO contact_enquiries (name, email, phone, company, subject, message) 
                              VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([
            $data['name'],
            $data['email'],
            $data['phone'] ?? null,
            $data['company'] ?? null,
            $data['subject'],
            $data['message']
        ]);
        
        return ['success' => true, 'message' => 'Thank you for your enquiry! We will contact you within 24 hours.', 'id' => $pdo->lastInsertId()];
    } catch (PDOException $e) {
        return ['success' => false, 'message' => 'Failed to submit enquiry. Please try again or contact us directly.'];
    }
}

// Get all contact enquiries
function get_contact_enquiries($status = null, $limit = null) {
    global $pdo;
    
    $sql = "SELECT * FROM contact_enquiries";
    $params = [];
    
    if ($status) {
        $sql .= " WHERE status = ?";
        $params[] = $status;
    }
    
    $sql .= " ORDER BY created_at DESC";
    
    if ($limit) {
        $sql .= " LIMIT " . intval($limit);
    }
    
    try {
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Error fetching contact enquiries: " . $e->getMessage());
        return [];
    }
}

// Get contact enquiry by ID
function get_contact_enquiry_by_id($id) {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("SELECT * FROM contact_enquiries WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    } catch (PDOException $e) {
        error_log("Error fetching contact enquiry by ID: " . $e->getMessage());
        return false;
    }
}

// Update contact enquiry status
function update_contact_enquiry_status($id, $status) {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("UPDATE contact_enquiries SET status = ? WHERE id = ?");
        $stmt->execute([$status, $id]);
        return ['success' => true, 'message' => 'Enquiry status updated successfully'];
    } catch (PDOException $e) {
        return ['success' => false, 'message' => 'Failed to update enquiry status: ' . $e->getMessage()];
    }
}

// Delete contact enquiry
function delete_contact_enquiry($id) {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("DELETE FROM contact_enquiries WHERE id = ?");
        $stmt->execute([$id]);
        return ['success' => true, 'message' => 'Enquiry deleted successfully'];
    } catch (PDOException $e) {
        return ['success' => false, 'message' => 'Failed to delete enquiry: ' . $e->getMessage()];
    }
}

// Get total enquiries count
function get_total_enquiries_count($status = null) {
    global $pdo;
    
    $sql = "SELECT COUNT(*) as total FROM contact_enquiries";
    $params = [];
    
    if ($status) {
        $sql .= " WHERE status = ?";
        $params[] = $status;
    }
    
    try {
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchColumn();
    } catch (PDOException $e) {
        error_log("Error counting enquiries: " . $e->getMessage());
        return 0;
    }
}

// Get recent enquiries
function get_recent_enquiries($limit = 10) {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("SELECT * FROM contact_enquiries ORDER BY created_at DESC LIMIT ?");
        $stmt->execute([$limit]);
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Error fetching recent enquiries: " . $e->getMessage());
        return [];
    }
}

// Get enquiries by status
function get_enquiries_by_status($status) {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("SELECT * FROM contact_enquiries WHERE status = ? ORDER BY created_at DESC");
        $stmt->execute([$status]);
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Error fetching enquiries by status: " . $e->getMessage());
        return [];
    }
}
?>