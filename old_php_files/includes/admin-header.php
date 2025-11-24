
<?php
// Check if admin is logged in
if (!is_admin_logged_in()) {
    header('Location: login.php');
    exit;
}

$admin_username = $_SESSION['admin_username'] ?? 'Admin';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' - ' : ''; ?>Admin Panel - Shivaay International</title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    <!-- Custom Admin CSS -->
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/assets/css/admin.css">
    
    <style>
        .sidebar {
            transition: all 0.3s ease-in-out;
        }
        
        .sidebar.collapsed {
            width: 80px;
        }
        
        .sidebar.collapsed .sidebar-text {
            display: none;
        }
        
        .sidebar.collapsed .logo-text {
            display: none;
        }
        
        .main-content {
            transition: all 0.3s ease-in-out;
        }
        
        .sidebar.collapsed + .main-content {
            margin-left: 80px;
        }
        
        .nav-item.active {
            background: linear-gradient(135deg, #3b82f6, #1d4ed8);
            color: white;
        }
        
        .nav-item.active:hover {
            background: linear-gradient(135deg, #2563eb, #1e40af);
        }
        
        .stats-card {
            transition: all 0.3s ease;
        }
        
        .stats-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }
    </style>
</head>
<body class="bg-gray-50">
    <!-- Admin Layout -->
    <div class="flex h-screen">
        <!-- Sidebar -->
        <div class="sidebar bg-white shadow-lg w-64 fixed inset-y-0 left-0 z-50">
            <!-- Logo -->
            <div class="p-6 border-b border-gray-200">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-gradient-to-br from-blue-600 to-blue-800 rounded-xl flex items-center justify-center">
                        <span class="text-white font-bold text-lg">SI</span>
                    </div>
                    <div class="logo-text">
                        <span class="text-xl font-bold bg-gradient-to-r from-blue-600 to-blue-800 bg-clip-text text-transparent">Shivaay International</span>
                        <p class="text-xs text-gray-500 mt-1">Admin Panel</p>
                    </div>
                </div>
            </div>

            <!-- User Info -->
            <div class="p-4 border-b border-gray-200">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-gradient-to-br from-green-500 to-green-700 rounded-full flex items-center justify-center">
                        <span class="text-white font-bold text-sm"><?php echo strtoupper(substr($admin_username, 0, 2)); ?></span>
                    </div>
                    <div class="sidebar-text">
                        <p class="text-sm font-semibold text-gray-900"><?php echo htmlspecialchars($admin_username); ?></p>
                        <p class="text-xs text-gray-500">Administrator</p>
                    </div>
                </div>
            </div>

            <!-- Navigation -->
            <nav class="p-4 space-y-2">
                <!-- Dashboard -->
                <a href="dashboard.php" class="nav-item flex items-center space-x-3 px-4 py-3 text-gray-700 rounded-xl hover:bg-blue-50 hover:text-blue-600 transition-all duration-300 <?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : ''; ?>">
                    <i class="fas fa-tachometer-alt text-lg w-6 text-center"></i>
                    <span class="sidebar-text font-medium">Dashboard</span>
                </a>

                <!-- Products -->
                <a href="products/index.php" class="nav-item flex items-center space-x-3 px-4 py-3 text-gray-700 rounded-xl hover:bg-blue-50 hover:text-blue-600 transition-all duration-300 <?php echo strpos($_SERVER['PHP_SELF'], 'products/') !== false ? 'active' : ''; ?>">
                    <i class="fas fa-box text-lg w-6 text-center"></i>
                    <span class="sidebar-text font-medium">Products</span>
                </a>

                <!-- Blog -->
                <a href="blog/index.php" class="nav-item flex items-center space-x-3 px-4 py-3 text-gray-700 rounded-xl hover:bg-blue-50 hover:text-blue-600 transition-all duration-300 <?php echo strpos($_SERVER['PHP_SELF'], 'blog/') !== false ? 'active' : ''; ?>">
                    <i class="fas fa-newspaper text-lg w-6 text-center"></i>
                    <span class="sidebar-text font-medium">Blog</span>
                </a>

                <!-- Newsletter -->
                <a href="newsletter/index.php" class="nav-item flex items-center space-x-3 px-4 py-3 text-gray-700 rounded-xl hover:bg-blue-50 hover:text-blue-600 transition-all duration-300 <?php echo strpos($_SERVER['PHP_SELF'], 'newsletter/') !== false ? 'active' : ''; ?>">
                    <i class="fas fa-envelope text-lg w-6 text-center"></i>
                    <span class="sidebar-text font-medium">Newsletter</span>
                </a>

                <!-- Enquiries -->
                <a href="enquiries/index.php" class="nav-item flex items-center space-x-3 px-4 py-3 text-gray-700 rounded-xl hover:bg-blue-50 hover:text-blue-600 transition-all duration-300 <?php echo strpos($_SERVER['PHP_SELF'], 'enquiries/') !== false ? 'active' : ''; ?>">
                    <i class="fas fa-inbox text-lg w-6 text-center"></i>
                    <span class="sidebar-text font-medium">Enquiries</span>
                    <span class="bg-red-500 text-white text-xs px-2 py-1 rounded-full ml-auto">
                        <?php echo get_total_enquiries_count('new'); ?>
                    </span>
                </a>

                <!-- Clients -->
                <a href="../pages/clients.php" class="nav-item flex items-center space-x-3 px-4 py-3 text-gray-700 rounded-xl hover:bg-blue-50 hover:text-blue-600 transition-all duration-300">
                    <i class="fas fa-users text-lg w-6 text-center"></i>
                    <span class="sidebar-text font-medium">Clients</span>
                </a>

                <!-- Testimonials -->
                <a href="../pages/testimonials.php" class="nav-item flex items-center space-x-3 px-4 py-3 text-gray-700 rounded-xl hover:bg-blue-50 hover:text-blue-600 transition-all duration-300">
                    <i class="fas fa-star text-lg w-6 text-center"></i>
                    <span class="sidebar-text font-medium">Testimonials</span>
                </a>

                <!-- Divider -->
                <div class="border-t border-gray-200 my-4"></div>

                <!-- View Website -->
                <a href="<?php echo SITE_URL; ?>/pages/index.php" target="_blank" class="nav-item flex items-center space-x-3 px-4 py-3 text-gray-700 rounded-xl hover:bg-green-50 hover:text-green-600 transition-all duration-300">
                    <i class="fas fa-external-link-alt text-lg w-6 text-center"></i>
                    <span class="sidebar-text font-medium">View Website</span>
                </a>

                <!-- Logout -->
                <a href="logout.php" class="nav-item flex items-center space-x-3 px-4 py-3 text-gray-700 rounded-xl hover:bg-red-50 hover:text-red-600 transition-all duration-300">
                    <i class="fas fa-sign-out-alt text-lg w-6 text-center"></i>
                    <span class="sidebar-text font-medium">Logout</span>
                </a>
            </nav>

            <!-- Sidebar Toggle Button -->
            <div class="absolute -right-3 top-20">
                <button id="sidebarToggle" class="bg-white border border-gray-200 rounded-full w-6 h-6 flex items-center justify-center shadow-md hover:shadow-lg transition-all duration-300">
                    <i class="fas fa-chevron-left text-gray-600 text-xs"></i>
                </button>
            </div>
        </div>

        <!-- Main Content -->
        <div class="main-content flex-1 ml-64 transition-all duration-300">
            <!-- Top Header -->
            <header class="bg-white shadow-sm border-b border-gray-200">
                <div class="flex items-center justify-between px-6 py-4">
                    <!-- Page Title and Breadcrumb -->
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900">
                            <?php echo $page_title ?? 'Dashboard'; ?>
                        </h1>
                        <nav class="flex space-x-2 text-sm text-gray-500 mt-1">
                            <a href="dashboard.php" class="hover:text-blue-600">Admin</a>
                            <span>/</span>
                            <span class="text-gray-700"><?php echo $page_title ?? 'Dashboard'; ?></span>
                        </nav>
                    </div>

                    <!-- Header Actions -->
                    <div class="flex items-center space-x-4">
                        <!-- Notifications -->
                        <div class="relative">
                            <button id="notificationButton" class="w-10 h-10 bg-gray-100 rounded-xl flex items-center justify-center hover:bg-gray-200 transition-colors duration-300 relative">
                                <i class="fas fa-bell text-gray-600"></i>
                                <span class="absolute -top-1 -right-1 bg-red-500 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center">
                                    <?php echo get_total_enquiries_count('new'); ?>
                                </span>
                            </button>
                            
                            <!-- Notification Dropdown -->
                            <div id="notificationDropdown" class="absolute right-0 mt-2 w-80 bg-white rounded-xl shadow-lg border border-gray-200 py-2 hidden z-50">
                                <div class="px-4 py-2 border-b border-gray-200">
                                    <h3 class="font-semibold text-gray-900">Notifications</h3>
                                </div>
                                <div class="max-h-60 overflow-y-auto">
                                    <?php
                                    $recent_enquiries = get_recent_enquiries(5);
                                    if ($recent_enquiries):
                                        foreach ($recent_enquiries as $enquiry):
                                    ?>
                                    <div class="px-4 py-3 hover:bg-gray-50 border-b border-gray-100 last:border-b-0">
                                        <div class="flex items-start space-x-3">
                                            <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center flex-shrink-0">
                                                <i class="fas fa-envelope text-blue-600 text-sm"></i>
                                            </div>
                                            <div class="flex-1 min-w-0">
                                                <p class="text-sm font-medium text-gray-900 truncate"><?php echo htmlspecialchars($enquiry['name']); ?></p>
                                                <p class="text-xs text-gray-500 mt-1 truncate"><?php echo htmlspecialchars($enquiry['subject']); ?></p>
                                                <p class="text-xs text-gray-400 mt-1"><?php echo format_date($enquiry['created_at'], 'M j, g:i A'); ?></p>
                                            </div>
                                            <?php if ($enquiry['status'] == 'new'): ?>
                                            <span class="bg-red-500 text-white text-xs px-2 py-1 rounded-full">New</span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    <?php
                                        endforeach;
                                    else:
                                    ?>
                                    <div class="px-4 py-8 text-center text-gray-500">
                                        <i class="fas fa-bell-slash text-2xl mb-2"></i>
                                        <p>No new notifications</p>
                                    </div>
                                    <?php endif; ?>
                                </div>
                                <div class="px-4 py-2 border-t border-gray-200">
                                    <a href="enquiries/index.php" class="block text-center text-blue-600 hover:text-blue-700 font-medium text-sm">
                                        View All Enquiries
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Quick Stats -->
                        <div class="hidden md:flex items-center space-x-4 text-sm">
                            <div class="text-right">
                                <p class="font-semibold text-gray-900"><?php echo get_total_enquiries_count(); ?></p>
                                <p class="text-gray-500">Total Enquiries</p>
                            </div>
                            <div class="text-right">
                                <p class="font-semibold text-green-600"><?php echo get_total_subscribers_count(); ?></p>
                                <p class="text-gray-500">Subscribers</p>
                            </div>
                        </div>

                        <!-- User Menu -->
                        <div class="relative">
                            <button id="userMenuButton" class="flex items-center space-x-3 bg-gray-100 rounded-xl px-4 py-2 hover:bg-gray-200 transition-colors duration-300">
                                <div class="w-8 h-8 bg-gradient-to-br from-green-500 to-green-700 rounded-full flex items-center justify-center">
                                    <span class="text-white font-bold text-sm"><?php echo strtoupper(substr($admin_username, 0, 2)); ?></span>
                                </div>
                                <span class="font-medium text-gray-700 hidden md:block"><?php echo htmlspecialchars($admin_username); ?></span>
                                <i class="fas fa-chevron-down text-gray-500 text-sm"></i>
                            </button>

                            <!-- User Dropdown -->
                            <div id="userDropdown" class="absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-lg border border-gray-200 py-2 hidden z-50">
                                <a href="../pages/index.php" target="_blank" class="flex items-center space-x-3 px-4 py-2 text-gray-700 hover:bg-gray-50 transition-colors duration-300">
                                    <i class="fas fa-external-link-alt text-gray-400 text-sm w-5"></i>
                                    <span>View Website</span>
                                </a>
                                <a href="logout.php" class="flex items-center space-x-3 px-4 py-2 text-red-600 hover:bg-red-50 transition-colors duration-300">
                                    <i class="fas fa-sign-out-alt text-red-400 text-sm w-5"></i>
                                    <span>Logout</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Main Content Area -->
            <main class="p-6"></main>