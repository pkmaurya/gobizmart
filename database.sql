-- MySQL Database Schema for Global Business Directory
CREATE DATABASE IF NOT EXISTS `global_directory`;
USE `global_directory`;

-- Users Table
CREATE TABLE IF NOT EXISTS `users` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `username` VARCHAR(100) NOT NULL UNIQUE,
    `first_name` VARCHAR(50) DEFAULT NULL,
    `last_name` VARCHAR(50) DEFAULT NULL,
    `email` VARCHAR(255) NOT NULL UNIQUE,
    `password` VARCHAR(255) NOT NULL,
    `role` ENUM('user', 'admin') DEFAULT 'user',
    `profile_pic` VARCHAR(255) DEFAULT NULL,
    `is_verified` TINYINT(1) DEFAULT 0,
    `token` VARCHAR(255) DEFAULT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Categories Table
CREATE TABLE IF NOT EXISTS `categories` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(100) NOT NULL,
    `slug` VARCHAR(100) NOT NULL UNIQUE,
    `icon` VARCHAR(50) DEFAULT 'bi-list',
    `description` TEXT,
    `parent_id` INT DEFAULT NULL,
    FOREIGN KEY (`parent_id`) REFERENCES `categories`(`id`) ON DELETE CASCADE
);

-- Locations Table
CREATE TABLE IF NOT EXISTS `locations` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(100) NOT NULL,
    `slug` VARCHAR(100) NOT NULL UNIQUE,
    `type` ENUM('country', 'state', 'city') NOT NULL,
    `parent_id` INT DEFAULT NULL,
    FOREIGN KEY (`parent_id`) REFERENCES `locations`(`id`) ON DELETE CASCADE
);

-- Plans Table
CREATE TABLE IF NOT EXISTS `plans` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(50) NOT NULL,
    `price` DECIMAL(10, 2) NOT NULL,
    `duration_days` INT NOT NULL,
    `features` TEXT,
    `type` ENUM('free', 'premium', 'business') NOT NULL
);

-- Businesses Table
CREATE TABLE IF NOT EXISTS `businesses` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT NOT NULL,
    `name` VARCHAR(255) NOT NULL,
    `tagline` VARCHAR(255) DEFAULT NULL,
    `slug` VARCHAR(255) NOT NULL UNIQUE,
    `logo` VARCHAR(255) DEFAULT NULL,
    `banner` VARCHAR(255) DEFAULT NULL,
    `description` TEXT NOT NULL,
    `phone` VARCHAR(20),
    `email` VARCHAR(255),
    `website` VARCHAR(255),
    `personal_website` VARCHAR(255) DEFAULT NULL,
    `address` TEXT,
    `country` VARCHAR(100),
    `state` VARCHAR(100),
    `city` VARCHAR(100),
    `zip_code` VARCHAR(20),
    `social_links` TEXT,
    `business_hours` TEXT DEFAULT NULL,
    `amenities` TEXT DEFAULT NULL,
    `video_url` VARCHAR(255) DEFAULT NULL,
    `seo_title` VARCHAR(255) DEFAULT NULL,
    `seo_description` TEXT,
    `country_id` INT,
    `state_id` INT,
    `city_id` INT,
    `lat` DECIMAL(10, 8),
    `lng` DECIMAL(11, 8),
    `category_id` INT NOT NULL,
    `plan_id` INT DEFAULT 1,
    `status` ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
    `views` INT DEFAULT 0,
    `trust_score` VARCHAR(50) DEFAULT 'A+',
    `is_featured` TINYINT(1) DEFAULT 0,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`category_id`) REFERENCES `categories`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`plan_id`) REFERENCES `plans`(`id`) ON DELETE SET NULL,
    FOREIGN KEY (`country_id`) REFERENCES `locations`(`id`) ON DELETE SET NULL,
    FOREIGN KEY (`state_id`) REFERENCES `locations`(`id`) ON DELETE SET NULL,
    FOREIGN KEY (`city_id`) REFERENCES `locations`(`id`) ON DELETE SET NULL
);

-- Business Gallery Table
CREATE TABLE IF NOT EXISTS `business_gallery` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `business_id` INT NOT NULL,
    `image` VARCHAR(255) NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`business_id`) REFERENCES `businesses`(`id`) ON DELETE CASCADE
);

-- Reviews Table
CREATE TABLE IF NOT EXISTS `reviews` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `business_id` INT NOT NULL,
    `user_id` INT NOT NULL,
    `rating` INT CHECK (`rating` >= 1 AND `rating` <= 5),
    `comment` TEXT,
    `status` ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`business_id`) REFERENCES `businesses`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
);

-- Subscriptions Table
CREATE TABLE IF NOT EXISTS `subscriptions` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT NOT NULL,
    `business_id` INT NOT NULL,
    `plan_id` INT NOT NULL,
    `start_date` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `end_date` TIMESTAMP NOT NULL,
    `status` ENUM('active', 'expired', 'cancelled') DEFAULT 'active',
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`business_id`) REFERENCES `businesses`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`plan_id`) REFERENCES `plans`(`id`) ON DELETE CASCADE
);

-- Payments Table
CREATE TABLE IF NOT EXISTS `payments` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `subscription_id` INT NOT NULL,
    `user_id` INT NOT NULL,
    `amount` DECIMAL(10, 2) NOT NULL,
    `currency` VARCHAR(10) DEFAULT 'USD',
    `transaction_id` VARCHAR(255) NOT NULL UNIQUE,
    `status` ENUM('success', 'failed', 'pending') DEFAULT 'pending',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`subscription_id`) REFERENCES `subscriptions`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
);

-- Blog Posts Table
CREATE TABLE IF NOT EXISTS `blog_posts` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `title` VARCHAR(255) NOT NULL,
    `slug` VARCHAR(255) NOT NULL UNIQUE,
    `content` TEXT NOT NULL,
    `image` VARCHAR(255) DEFAULT NULL,
    `category_id` INT DEFAULT NULL,
    `author_id` INT NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`author_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
);

-- Messages Table
CREATE TABLE IF NOT EXISTS `messages` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `sender_id` INT NOT NULL,
    `receiver_id` INT NOT NULL,
    `business_id` INT NOT NULL,
    `message` TEXT NOT NULL,
    `is_read` TINYINT(1) DEFAULT 0,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`sender_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`receiver_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`business_id`) REFERENCES `businesses`(`id`) ON DELETE CASCADE
);

-- Bookmarks Table
CREATE TABLE IF NOT EXISTS `bookmarks` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT NOT NULL,
    `business_id` INT NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`business_id`) REFERENCES `businesses`(`id`) ON DELETE CASCADE,
    UNIQUE KEY `user_business` (`user_id`, `business_id`)
);

-- Dummy Data
-- Insert Plans
INSERT INTO `plans` (`name`, `price`, `duration_days`, `features`, `type`) VALUES
('Free', 0.00, 365, 'Basic Directory Listing, User Reviews, Standard Support', 'free'),
('Premium', 29.99, 30, 'Featured Verified Badge, Promotional Video Embeds, Direct Messaging, Advanced Contact Access, No Competitor Ads, Priority Search Placement', 'premium'),
('Business', 99.99, 365, 'All Premium Features, Homepage Presence, Custom SEO Meta Tags, Maximum Visibility, VIP Dedicated Support', 'business');

-- Insert Dummy Categories
INSERT INTO `categories` (`name`, `slug`, `icon`) VALUES
('Auto Services', 'auto-services', 'bi-car-front'),
('Beauty & Spa', 'beauty-spa', 'bi-flower1'),
('Education', 'education', 'bi-mortarboard'),
('Food & Drink', 'food-drink', 'bi-cup-hot'),
('Health & Medical', 'health-medical', 'bi-hospital'),
('Hotels & Travel', 'hotels-travel', 'bi-building'),
('Real Estate', 'real-estate', 'bi-house-heart'),
('Shopping', 'shopping', 'bi-cart4');

-- Insert Countries
INSERT INTO `locations` (`name`, `type`, `slug`, `parent_id`) VALUES
('Afghanistan', 'country', 'afghanistan', NULL),
('Albania', 'country', 'albania', NULL),
('Algeria', 'country', 'algeria', NULL),
('Andorra', 'country', 'andorra', NULL),
('Angola', 'country', 'angola', NULL),
('Antigua and Barbuda', 'country', 'antigua-and-barbuda', NULL),
('Argentina', 'country', 'argentina', NULL),
('Armenia', 'country', 'armenia', NULL),
('Australia', 'country', 'australia', NULL),
('Austria', 'country', 'austria', NULL),
('Azerbaijan', 'country', 'azerbaijan', NULL),
('Bahamas', 'country', 'bahamas', NULL),
('Bahrain', 'country', 'bahrain', NULL),
('Bangladesh', 'country', 'bangladesh', NULL),
('Barbados', 'country', 'barbados', NULL),
('Belarus', 'country', 'belarus', NULL),
('Belgium', 'country', 'belgium', NULL),
('Belize', 'country', 'belize', NULL),
('Benin', 'country', 'benin', NULL),
('Bhutan', 'country', 'bhutan', NULL),
('Bolivia', 'country', 'bolivia', NULL),
('Bosnia and Herzegovina', 'country', 'bosnia-and-herzegovina', NULL),
('Botswana', 'country', 'botswana', NULL),
('Brazil', 'country', 'brazil', NULL),
('Brunei', 'country', 'brunei', NULL),
('Bulgaria', 'country', 'bulgaria', NULL),
('Burkina Faso', 'country', 'burkina-faso', NULL),
('Burundi', 'country', 'burundi', NULL),
('Cabo Verde', 'country', 'cabo-verde', NULL),
('Cambodia', 'country', 'cambodia', NULL),
('Cameroon', 'country', 'cameroon', NULL),
('Canada', 'country', 'canada', NULL),
('Central African Republic', 'country', 'central-african-republic', NULL),
('Chad', 'country', 'chad', NULL),
('Chile', 'country', 'chile', NULL),
('China', 'country', 'china', NULL),
('Colombia', 'country', 'colombia', NULL),
('Comoros', 'country', 'comoros', NULL),
('Congo', 'country', 'congo', NULL),
('Costa Rica', 'country', 'costa-rica', NULL),
('Croatia', 'country', 'croatia', NULL),
('Cuba', 'country', 'cuba', NULL),
('Cyprus', 'country', 'cyprus', NULL),
('Czechia', 'country', 'czechia', NULL),
('Denmark', 'country', 'denmark', NULL),
('Djibouti', 'country', 'djibouti', NULL),
('Dominica', 'country', 'dominica', NULL),
('Dominican Republic', 'country', 'dominican-republic', NULL),
('Ecuador', 'country', 'ecuador', NULL),
('Egypt', 'country', 'egypt', NULL),
('El Salvador', 'country', 'el-salvador', NULL),
('Equatorial Guinea', 'country', 'equatorial-guinea', NULL),
('Eritrea', 'country', 'eritrea', NULL),
('Estonia', 'country', 'estonia', NULL),
('Eswatini', 'country', 'eswatini', NULL),
('Ethiopia', 'country', 'ethiopia', NULL),
('Fiji', 'country', 'fiji', NULL),
('Finland', 'country', 'finland', NULL),
('France', 'country', 'france', NULL),
('Gabon', 'country', 'gabon', NULL),
('Gambia', 'country', 'gambia', NULL),
('Georgia', 'country', 'georgia', NULL),
('Germany', 'country', 'germany', NULL),
('Ghana', 'country', 'ghana', NULL),
('Greece', 'country', 'greece', NULL),
('Grenada', 'country', 'grenada', NULL),
('Guatemala', 'country', 'guatemala', NULL),
('Guinea', 'country', 'guinea', NULL),
('Guinea-Bissau', 'country', 'guinea-bissau', NULL),
('Guyana', 'country', 'guyana', NULL),
('Haiti', 'country', 'haiti', NULL),
('Honduras', 'country', 'honduras', NULL),
('Hungary', 'country', 'hungary', NULL),
('Iceland', 'country', 'iceland', NULL),
('Indonesia', 'country', 'indonesia', NULL),
('Iran', 'country', 'iran', NULL),
('Iraq', 'country', 'iraq', NULL),
('Ireland', 'country', 'ireland', NULL),
('Israel', 'country', 'israel', NULL),
('Italy', 'country', 'italy', NULL),
('Jamaica', 'country', 'jamaica', NULL),
('Japan', 'country', 'japan', NULL),
('Jordan', 'country', 'jordan', NULL),
('Kazakhstan', 'country', 'kazakhstan', NULL),
('Kenya', 'country', 'kenya', NULL),
('Kiribati', 'country', 'kiribati', NULL),
('Korea, North', 'country', 'korea-north', NULL),
('Korea, South', 'country', 'korea-south', NULL),
('Kuwait', 'country', 'kuwait', NULL),
('Kyrgyzstan', 'country', 'kyrgyzstan', NULL),
('Laos', 'country', 'laos', NULL),
('Latvia', 'country', 'latvia', NULL),
('Lebanon', 'country', 'lebanon', NULL),
('Lesotho', 'country', 'lesotho', NULL),
('Liberia', 'country', 'liberia', NULL),
('Libya', 'country', 'libya', NULL),
('Liechtenstein', 'country', 'liechtenstein', NULL),
('Lithuania', 'country', 'lithuania', NULL),
('Luxembourg', 'country', 'luxembourg', NULL),
('Madagascar', 'country', 'madagascar', NULL),
('Malawi', 'country', 'malawi', NULL),
('Malaysia', 'country', 'malaysia', NULL),
('Maldives', 'country', 'maldives', NULL),
('Mali', 'country', 'mali', NULL),
('Malta', 'country', 'malta', NULL),
('Marshall Islands', 'country', 'marshall-islands', NULL),
('Mauritania', 'country', 'mauritania', NULL),
('Mauritius', 'country', 'mauritius', NULL),
('Mexico', 'country', 'mexico', NULL),
('Micronesia', 'country', 'micronesia', NULL),
('Moldova', 'country', 'moldova', NULL),
('Monaco', 'country', 'monaco', NULL),
('Mongolia', 'country', 'mongolia', NULL),
('Montenegro', 'country', 'montenegro', NULL),
('Morocco', 'country', 'morocco', NULL),
('Mozambique', 'country', 'mozambique', NULL),
('Myanmar', 'country', 'myanmar', NULL),
('Namibia', 'country', 'namibia', NULL),
('Nauru', 'country', 'nauru', NULL),
('Nepal', 'country', 'nepal', NULL),
('Netherlands', 'country', 'netherlands', NULL),
('New Zealand', 'country', 'new-zealand', NULL),
('Nicaragua', 'country', 'nicaragua', NULL),
('Niger', 'country', 'niger', NULL),
('Nigeria', 'country', 'nigeria', NULL),
('North Macedonia', 'country', 'north-macedonia', NULL),
('Norway', 'country', 'norway', NULL),
('Oman', 'country', 'oman', NULL),
('Pakistan', 'country', 'pakistan', NULL),
('Palau', 'country', 'palau', NULL),
('Palestine', 'country', 'palestine', NULL),
('Panama', 'country', 'panama', NULL),
('Papua New Guinea', 'country', 'papua-new-guinea', NULL),
('Paraguay', 'country', 'paraguay', NULL),
('Peru', 'country', 'peru', NULL),
('Philippines', 'country', 'philippines', NULL),
('Poland', 'country', 'poland', NULL),
('Portugal', 'country', 'portugal', NULL),
('Qatar', 'country', 'qatar', NULL),
('Romania', 'country', 'romania', NULL),
('Russia', 'country', 'russia', NULL),
('Rwanda', 'country', 'rwanda', NULL),
('Saint Kitts and Nevis', 'country', 'saint-kitts-and-nevis', NULL),
('Saint Lucia', 'country', 'saint-lucia', NULL),
('Saint Vincent and the Grenadines', 'country', 'saint-vincent-and-the-grenadines', NULL),
('Samoa', 'country', 'samoa', NULL),
('San Marino', 'country', 'san-marino', NULL),
('Sao Tome and Principe', 'country', 'sao-tome-and-principe', NULL),
('Saudi Arabia', 'country', 'saudi-arabia', NULL),
('Senegal', 'country', 'senegal', NULL),
('Serbia', 'country', 'serbia', NULL),
('Seychelles', 'country', 'seychelles', NULL),
('Sierra Leone', 'country', 'sierra-leone', NULL),
('Singapore', 'country', 'singapore', NULL),
('Slovakia', 'country', 'slovakia', NULL),
('Slovenia', 'country', 'slovenia', NULL),
('Solomon Islands', 'country', 'solomon-islands', NULL),
('Somalia', 'country', 'somalia', NULL),
('South Africa', 'country', 'south-africa', NULL),
('South Sudan', 'country', 'south-sudan', NULL),
('Spain', 'country', 'spain', NULL),
('Sri Lanka', 'country', 'sri-lanka', NULL),
('Sudan', 'country', 'sudan', NULL),
('Suriname', 'country', 'suriname', NULL),
('Sweden', 'country', 'sweden', NULL),
('Switzerland', 'country', 'switzerland', NULL),
('Syria', 'country', 'syria', NULL),
('Taiwan', 'country', 'taiwan', NULL),
('Tajikistan', 'country', 'tajikistan', NULL),
('Tanzania', 'country', 'tanzania', NULL),
('Thailand', 'country', 'thailand', NULL),
('Timor-Leste', 'country', 'timor-leste', NULL),
('Togo', 'country', 'togo', NULL),
('Tonga', 'country', 'tonga', NULL),
('Trinidad and Tobago', 'country', 'trinidad-and-tobago', NULL),
('Tunisia', 'country', 'tunisia', NULL),
('Turkey', 'country', 'turkey', NULL),
('Turkmenistan', 'country', 'turkmenistan', NULL),
('Tuvalu', 'country', 'tuvalu', NULL),
('Uganda', 'country', 'uganda', NULL),
('Ukraine', 'country', 'ukraine', NULL),
('United Arab Emirates', 'country', 'united-arab-emirates', NULL),
('United Kingdom', 'country', 'united-kingdom', NULL),
('United States', 'country', 'united-states', NULL),
('Uruguay', 'country', 'uruguay', NULL),
('Uzbekistan', 'country', 'uzbekistan', NULL),
('Vanuatu', 'country', 'vanuatu', NULL),
('Vatican City', 'country', 'vatican-city', NULL),
('Venezuela', 'country', 'venezuela', NULL),
('Vietnam', 'country', 'vietnam', NULL),
('Yemen', 'country', 'yemen', NULL),
('Zambia', 'country', 'zambia', NULL),
('Zimbabwe', 'country', 'zimbabwe', NULL);

-- Settings Table
CREATE TABLE IF NOT EXISTS `settings` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `setting_key` VARCHAR(100) NOT NULL UNIQUE,
    `setting_value` TEXT,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Page SEO Table
CREATE TABLE IF NOT EXISTS `page_seo` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `page_name` VARCHAR(100) NOT NULL UNIQUE,
    `meta_title` VARCHAR(255),
    `meta_description` TEXT,
    `meta_keywords` TEXT,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Analytics Table
CREATE TABLE IF NOT EXISTS `analytics` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `business_id` INT,
    `action_type` VARCHAR(50),
    `ip_address` VARCHAR(45),
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`business_id`) REFERENCES `businesses`(`id`) ON DELETE CASCADE
);

-- Audit Logs Table
CREATE TABLE IF NOT EXISTS `audit_logs` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `admin_id` INT,
    `action` VARCHAR(255),
    `details` TEXT,
    `ip_address` VARCHAR(45),
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`admin_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
);

-- Insert Default Settings
INSERT INTO `settings` (`setting_key`, `setting_value`) VALUES
('site_title', 'GoBizMart - Premium Global Business Directory'),
('site_description', 'Connect with premier enterprises and professionals worldwide on GoBizMart.'),
('site_keywords', 'business directory, local services, global trade, enterprise search'),
('site_logo', NULL),
('site_favicon', NULL),
('admin_email', 'admin@gobizmart.com'),
('header_scripts', '');

-- Insert Default SEO for Pages
INSERT INTO `page_seo` (`page_name`, `meta_title`, `meta_description`, `meta_keywords`) VALUES
('index.php', 'GoBizMart | The World\'s Most Trusted Business Directory', 'Explore 10,000+ handpicked premium business listings and connect with decision-makers globally.', 'business directory, premium listings, global biz'),
('search.php', 'Search Businesses | GoBizMart', 'Find the best businesses and service providers near you or globally.', 'search business, local service search'),
('categories.php', 'Business Categories | GoBizMart', 'Browse businesses by industry categories including Health, Real Estate, and more.', 'business categories, industry list'),
('login.php', 'Login | GoBizMart', 'Access your GoBizMart account to manage your listings.', 'login, business account'),
('register.php', 'Join GoBizMart | Register Your Business', 'Create an account and start listing your business today.', 'register business, add listing');

