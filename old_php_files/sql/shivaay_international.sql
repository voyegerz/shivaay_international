-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 24, 2025 at 05:09 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `shivaay_international`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin_users`
--

CREATE TABLE `admin_users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin_users`
--

INSERT INTO `admin_users` (`id`, `username`, `password`, `email`, `created_at`) VALUES
(1, 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin@shivaayinternational.com', '2025-10-17 10:15:58');

-- --------------------------------------------------------

--
-- Table structure for table `blog_posts`
--

CREATE TABLE `blog_posts` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `author` varchar(100) DEFAULT NULL,
  `status` enum('published','draft') DEFAULT 'draft',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `category` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `blog_posts`
--

INSERT INTO `blog_posts` (`id`, `title`, `content`, `image`, `author`, `status`, `created_at`, `updated_at`, `category`) VALUES
(1, 'The Future of Global Agri-Exports: Trends and Opportunities', 'The global agricultural export market is undergoing significant transformation. With increasing demand for organic and sustainably sourced products, exporters need to adapt to changing consumer preferences. Digital platforms are revolutionizing supply chains, making it easier for buyers and sellers to connect directly. Climate-smart agriculture and traceability are becoming key differentiators in international markets.\r\n\r\nAt Shivaay International, we are committed to staying ahead of these trends by investing in sustainable farming practices and digital infrastructure. Our focus on quality control and customer relationships positions us well for the future of agri-exports.', 'agri_exports_future.jpg', 'Rajesh Kumar', 'published', '2025-10-17 10:15:58', '2025-10-17 10:15:58', NULL),
(2, 'Quality Standards in Rice Export: What Buyers Look For', 'Exporting rice requires adherence to strict quality standards that vary by destination market. Key parameters include grain length, aroma, moisture content, and purity levels. International buyers typically look for:\r\n- Uniform grain size and color\r\n- Minimum broken grains\r\n- Proper packaging and labeling\r\n- Certification of origin\r\n- Food safety compliance\r\n\r\nOur premium basmati rice exceeds these standards with extra-long grains, strong aroma, and rigorous quality checks at every stage of processing.', 'rice_quality_standards.jpg', 'Priya Sharma', 'published', '2025-10-17 10:15:58', '2025-10-17 10:15:58', NULL),
(3, 'Sustainable Farming Practices in Modern Agriculture', 'Sustainability is no longer an option but a necessity in modern agriculture. At Shivaay International, we work with farmers who implement:\r\n- Water conservation techniques\r\n- Organic farming methods\r\n- Soil health management\r\n- Integrated pest management\r\n- Renewable energy usage\r\n\r\nThese practices not only protect the environment but also produce higher quality crops that command premium prices in international markets.', 'sustainable_farming.jpg', 'Amit Patel', 'published', '2025-10-17 10:15:58', '2025-10-17 10:15:58', NULL),
(4, 'Understanding International Shipping for Agro Products', 'Shipping agricultural products internationally involves navigating complex logistics and regulations. Key considerations include:\r\n- Proper documentation and certifications\r\n- Temperature-controlled containers\r\n- Pest control treatments\r\n- Customs clearance procedures\r\n- Insurance coverage\r\n\r\nWe have established reliable partnerships with shipping companies to ensure your products reach their destination safely and on time.', 'international_shipping.jpg', 'Neha Gupta', 'published', '2025-10-17 10:15:58', '2025-10-17 10:15:58', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `clients`
--

CREATE TABLE `clients` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `website` varchar(255) DEFAULT NULL,
  `country` varchar(100) DEFAULT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `clients`
--

INSERT INTO `clients` (`id`, `name`, `logo`, `website`, `country`, `status`, `created_at`) VALUES
(1, 'Global Food Distributors Inc.', 'global_food.png', 'https://globalfooddistributors.com', 'USA', 'active', '2025-10-17 10:15:58'),
(2, 'Middle East Trading Company', 'me_trading.png', 'https://metrading.ae', 'UAE', 'active', '2025-10-17 10:15:58'),
(3, 'European Organic Markets', 'eu_organic.png', 'https://euorganicmarkets.eu', 'Germany', 'active', '2025-10-17 10:15:58'),
(4, 'African Import Export Ltd', 'africa_imports.png', 'https://africaimports.co.za', 'South Africa', 'active', '2025-10-17 10:15:58'),
(5, 'Asia Pacific Foods', 'asia_pacific.png', 'https://asiapacificfoods.sg', 'Singapore', 'active', '2025-10-17 10:15:58'),
(6, 'UK Food Importers', 'uk_food.png', 'https://ukfoodimporters.co.uk', 'United Kingdom', 'active', '2025-10-17 10:15:58'),
(7, 'Canadian Grains Corporation', 'canada_grains.png', 'https://canadagrains.ca', 'Canada', 'active', '2025-10-17 10:15:58'),
(8, 'Australian Markets Pty Ltd', 'australia_markets.png', 'https://australiamarkets.com.au', 'Australia', 'active', '2025-10-17 10:15:58');

-- --------------------------------------------------------

--
-- Table structure for table `contact_enquiries`
--

CREATE TABLE `contact_enquiries` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `company` varchar(255) DEFAULT NULL,
  `subject` varchar(255) DEFAULT NULL,
  `message` text NOT NULL,
  `status` enum('new','read','replied') DEFAULT 'new',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contact_enquiries`
--

INSERT INTO `contact_enquiries` (`id`, `name`, `email`, `phone`, `company`, `subject`, `message`, `status`, `created_at`) VALUES
(1, 'Robert Johnson', 'robert.j@usafoods.com', '+1-555-0123', 'USA Foods Inc.', 'Rice Quotation Request', 'We are interested in importing 1000 tons of premium basmati rice. Please share your best quotation and shipping schedule.', 'new', '2025-10-17 10:15:58'),
(2, 'Fatima Al-Mansoor', 'fatima@uaeimports.ae', '+971-50-1234567', 'Al-Mansoor Trading', 'Wheat Samples Needed', 'We require samples of your sharbati wheat for quality testing. Please advise on shipping and documentation.', 'new', '2025-10-17 10:15:58'),
(3, 'James Wilson', 'james.wilson@eurograins.eu', '+44-20-7946-0958', 'European Grains Ltd', 'Bulk Order Discussion', 'We are looking for a reliable supplier for multiple agro products. Can we schedule a meeting to discuss long-term partnership?', 'new', '2025-10-17 10:15:58'),
(4, 'Chen Wei', 'chen.wei@chinatrading.cn', '+86-10-8521-4567', 'China Trading Corp', 'Spices Export Opportunity', 'Interested in your organic spices range. Please share product catalog and MOQ details.', 'new', '2025-10-17 10:15:58');

-- --------------------------------------------------------

--
-- Table structure for table `newsletter_subscribers`
--

CREATE TABLE `newsletter_subscribers` (
  `id` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `subscribed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `newsletter_subscribers`
--

INSERT INTO `newsletter_subscribers` (`id`, `email`, `status`, `subscribed_at`) VALUES
(1, 'john.doe@example.com', 'active', '2025-10-17 10:15:58'),
(2, 'sarah.wilson@tradingco.com', 'active', '2025-10-17 10:15:58'),
(3, 'mike.zhang@globalfoods.net', 'active', '2025-10-17 10:15:58'),
(4, 'lisa.garcia@importexport.com', 'active', '2025-10-17 10:15:58'),
(5, 'ahmed.ali@middleeasttrading.com', 'active', '2025-10-17 10:15:58'),
(6, 'maria.silva@europeanfoods.eu', 'active', '2025-10-17 10:15:58'),
(7, 'david.brown@africaimports.co.za', 'active', '2025-10-17 10:15:58'),
(8, 'yuki.tanaka@asiadistributors.jp', 'active', '2025-10-17 10:15:58'),
(9, 'nirajkumaruiflow@gmail.com', 'active', '2025-10-17 14:48:57');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `category` varchar(100) DEFAULT NULL,
  `specifications` text DEFAULT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `description`, `image`, `category`, `specifications`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Premium Basmati Rice', 'Extra long grain aromatic basmati rice known for its distinctive fragrance and delicate flavor. Perfect for biryanis and premium rice dishes.', 'basmati_rice.jpg', 'rice', 'Grain Length: Extra Long, Aroma: Strong, Color: White, Moisture: 12% max, Broken Grains: 2% max', 'active', '2025-10-17 10:15:58', '2025-10-17 10:15:58'),
(2, 'Sharbati Wheat', 'High-quality sharbati wheat grains with excellent protein content. Ideal for making premium quality flour and bakery products.', 'sharbati_wheat.jpg', 'wheat', 'Protein: 12-14%, Moisture: 10% max, Foreign Matter: 0.5% max, Test Weight: 78-80 kg/hl', 'active', '2025-10-17 10:15:58', '2025-10-17 10:15:58'),
(3, 'Organic Turmeric Powder', '100% organic turmeric powder with rich golden color and high curcumin content. Sourced from certified organic farms.', 'turmeric_powder.jpg', 'spices', 'Curcumin Content: 3-5%, Color: Bright Yellow, Moisture: 10% max, Purity: 100% Organic', 'active', '2025-10-17 10:15:58', '2025-10-17 10:15:58'),
(4, 'Toor Dal (Pigeon Peas)', 'Premium quality toor dal with uniform size and excellent cooking properties. Rich in protein and essential nutrients.', 'toor_dal.jpg', 'pulses', 'Protein: 22-24%, Moisture: 10% max, Broken: 2% max, Cooking Time: 15-20 minutes', 'active', '2025-10-17 10:15:58', '2025-10-17 10:15:58'),
(5, 'Jasmine Rice', 'Fragrant jasmine rice with soft texture and subtle floral aroma. Excellent for Thai and Southeast Asian cuisine.', 'jasmine_rice.jpg', 'rice', 'Grain Length: Long, Aroma: Mild Floral, Texture: Soft, Moisture: 14% max', 'active', '2025-10-17 10:15:58', '2025-10-17 10:15:58'),
(6, 'Whole Red Chilies', 'Spicy whole red chilies with vibrant color and intense heat. Perfect for adding flavor and color to dishes.', 'red_chilies.jpg', 'spices', 'Heat Level: Medium-Hot, Color: Deep Red, Moisture: 12% max, Length: 5-7 cm', 'active', '2025-10-17 10:15:58', '2025-10-17 10:15:58'),
(7, 'Chana Dal', 'High-quality split chickpeas with excellent nutritional value. Great for traditional Indian dishes and snacks.', 'chana_dal.jpg', 'pulses', 'Protein: 20-22%, Moisture: 10% max, Cooking Time: 20-25 minutes, Color: Yellow', 'active', '2025-10-17 10:15:58', '2025-10-17 10:15:58'),
(8, 'Sonora Wheat', 'Premium sonora wheat variety known for its excellent milling quality and high gluten content.', 'sonora_wheat.jpg', 'wheat', 'Protein: 11-13%, Gluten: 28-30%, Moisture: 12% max, Ash Content: 0.5%', 'active', '2025-10-17 10:15:58', '2025-10-17 10:15:58'),
(9, 'Cumin Seeds', 'Aromatic cumin seeds with strong flavor and medicinal properties. Essential for Indian and Middle Eastern cuisine.', 'cumin_seeds.jpg', 'spices', 'Purity: 99.5%, Moisture: 10% max, Volatile Oil: 2-4%, Color: Brownish Green', 'active', '2025-10-17 10:15:58', '2025-10-17 10:15:58'),
(10, 'Moong Dal', 'Split green gram with quick cooking time and high protein content. Light and easy to digest.', 'moong_dal.jpg', 'pulses', 'Protein: 24-26%, Moisture: 10% max, Cooking Time: 10-15 minutes, Color: Yellow', 'active', '2025-10-17 10:15:58', '2025-10-17 10:15:58');

-- --------------------------------------------------------

--
-- Table structure for table `testimonials`
--

CREATE TABLE `testimonials` (
  `id` int(11) NOT NULL,
  `client_name` varchar(255) NOT NULL,
  `company` varchar(255) DEFAULT NULL,
  `testimonial` text NOT NULL,
  `rating` int(11) DEFAULT 5,
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `testimonials`
--

INSERT INTO `testimonials` (`id`, `client_name`, `company`, `testimonial`, `rating`, `status`, `created_at`) VALUES
(1, 'Mohammed Al-Rashid', 'Middle East Food Distributors', 'Shivaay International has been our trusted partner for rice imports for over 3 years. Their consistent quality and reliable delivery have helped us grow our business significantly.', 5, 'active', '2025-10-17 10:15:58'),
(2, 'Jennifer Martinez', 'Global Food Imports USA', 'The quality of their agro products exceeds international standards. Their customer service team is always responsive and professional. Highly recommended!', 5, 'active', '2025-10-17 10:15:58'),
(3, 'David Okafor', 'African Markets Ltd', 'We have been importing wheat and pulses from Shivaay International for 2 years. Their products are always fresh, well-packaged, and delivered on time.', 4, 'active', '2025-10-17 10:15:58'),
(4, 'Sarah Johnson', 'European Organic Foods', 'Their commitment to sustainable farming and organic practices aligns with our company values. The turmeric powder we received had excellent color and aroma.', 5, 'active', '2025-10-17 10:15:58'),
(5, 'Kenji Yamamoto', 'Japan Trading House', 'Professional service and high-quality products. The basmati rice we imported received positive feedback from our customers. Looking forward to long-term cooperation.', 4, 'active', '2025-10-17 10:15:58');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin_users`
--
ALTER TABLE `admin_users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `blog_posts`
--
ALTER TABLE `blog_posts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `clients`
--
ALTER TABLE `clients`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `contact_enquiries`
--
ALTER TABLE `contact_enquiries`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `newsletter_subscribers`
--
ALTER TABLE `newsletter_subscribers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `testimonials`
--
ALTER TABLE `testimonials`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin_users`
--
ALTER TABLE `admin_users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `blog_posts`
--
ALTER TABLE `blog_posts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `clients`
--
ALTER TABLE `clients`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `contact_enquiries`
--
ALTER TABLE `contact_enquiries`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `newsletter_subscribers`
--
ALTER TABLE `newsletter_subscribers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `testimonials`
--
ALTER TABLE `testimonials`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
