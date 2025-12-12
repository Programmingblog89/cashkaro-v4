-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 13, 2025 at 07:45 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.1.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `cashkaro_clone`
--

-- --------------------------------------------------------

--
-- Table structure for table `banners`
--

CREATE TABLE `banners` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `subtitle` varchar(255) DEFAULT NULL,
  `image` varchar(255) NOT NULL,
  `link_url` varchar(500) DEFAULT NULL,
  `link_type` enum('store','category','offer','external') DEFAULT 'external',
  `link_id` int(11) DEFAULT NULL,
  `position` enum('home_top','home_middle','sidebar','popup') DEFAULT 'home_top',
  `display_order` int(11) DEFAULT 0,
  `start_date` datetime DEFAULT NULL,
  `end_date` datetime DEFAULT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `icon` varchar(255) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `parent_id` int(11) DEFAULT NULL,
  `display_order` int(11) DEFAULT 0,
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `slug`, `description`, `icon`, `image`, `parent_id`, `display_order`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Electronics', 'electronics', 'Mobiles, Laptops, and more', 'fa-mobile', '690dad9bf2ead_1762504091.png', 0, 1, 'active', '2025-10-31 05:34:49', '2025-11-07 08:28:11'),
(2, 'Fashion', 'fashion', 'Clothing, Shoes, and Accessories', 'fa-tshirt', '690dadbd2d43e_1762504125.png', 0, 2, 'active', '2025-10-31 05:34:49', '2025-11-07 08:28:45'),
(3, 'Home & Kitchen', 'home-kitchen', 'Home Appliances and Kitchen items', 'fa-home', '690dadd8b19b3_1762504152.png', 0, 3, 'active', '2025-10-31 05:34:49', '2025-11-07 08:29:12'),
(4, 'Beauty & Grooming', 'beauty-grooming', 'Beauty Products and Grooming', 'fa-spray-can', '690dadfa52757_1762504186.png', 0, 4, 'active', '2025-10-31 05:34:49', '2025-11-07 08:29:46'),
(5, 'Mobiles', 'mobiles', 'Smartphones and Accessories', 'fa-mobile-alt', '690dae1942ef9_1762504217.png', 0, 5, 'active', '2025-10-31 05:34:49', '2025-11-07 08:30:17'),
(6, 'Credit Cards', 'credit-cards', 'Best Credit Card Offers', 'fa-credit-card', '690dae390a092_1762504249.gif', 0, 6, 'active', '2025-10-31 05:34:49', '2025-11-07 08:30:49'),
(7, 'Flights & Hotels', 'flights-hotels', 'Travel Bookings', 'fa-plane', '690dae6644b6e_1762504294.png', 0, 7, 'active', '2025-10-31 05:34:49', '2025-11-07 08:31:34'),
(8, 'Food & Grocery', 'food-grocery', 'Food Delivery and Grocery', 'fa-shopping-basket', '690dae7e24b50_1762504318.png', 0, 8, 'active', '2025-10-31 05:34:49', '2025-11-07 08:31:58');

-- --------------------------------------------------------

--
-- Table structure for table `clicks`
--

CREATE TABLE `clicks` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `store_id` int(11) NOT NULL,
  `offer_id` int(11) DEFAULT NULL,
  `product_id` int(11) DEFAULT NULL,
  `click_type` enum('store','offer','product') DEFAULT 'store',
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `referrer` varchar(500) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `clicks`
--

INSERT INTO `clicks` (`id`, `user_id`, `store_id`, `offer_id`, `product_id`, `click_type`, `ip_address`, `user_agent`, `referrer`, `created_at`) VALUES
(1, NULL, 4, NULL, NULL, 'store', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:144.0) Gecko/20100101 Firefox/144.0', NULL, '2025-11-06 05:32:37'),
(2, NULL, 1, NULL, NULL, 'store', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:144.0) Gecko/20100101 Firefox/144.0', 'http://localhost/cashkaro/', '2025-11-06 05:46:04'),
(3, 1, 4, NULL, NULL, 'store', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:144.0) Gecko/20100101 Firefox/144.0', 'http://localhost/cashkaro/', '2025-11-07 04:59:46'),
(4, 1, 4, NULL, NULL, 'store', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:144.0) Gecko/20100101 Firefox/144.0', 'http://localhost/cashkaro/', '2025-11-07 05:12:45'),
(5, 1, 2, 1, NULL, 'offer', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:144.0) Gecko/20100101 Firefox/144.0', 'http://localhost/cashkaro/', '2025-11-07 09:56:16'),
(6, 1, 2, 1, NULL, 'offer', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:144.0) Gecko/20100101 Firefox/144.0', 'http://localhost/cashkaro/', '2025-11-07 10:03:09'),
(7, 1, 2, 1, NULL, 'offer', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:144.0) Gecko/20100101 Firefox/144.0', 'http://localhost/cashkaro/', '2025-11-07 10:03:21'),
(8, 1, 2, 3, NULL, 'offer', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:144.0) Gecko/20100101 Firefox/144.0', 'http://localhost/cashkaro/', '2025-11-08 12:48:42'),
(9, 1, 1, NULL, NULL, 'store', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:144.0) Gecko/20100101 Firefox/144.0', 'http://localhost/cashkaro/store/amazon', '2025-11-12 03:23:32'),
(10, 1, 1, 2, NULL, 'offer', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:144.0) Gecko/20100101 Firefox/144.0', 'http://localhost/cashkaro/offer/2', '2025-11-12 10:30:34'),
(11, 2, 1, 2, NULL, 'offer', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'http://localhost/cashkaro/store/amazon', '2025-11-12 14:16:09'),
(12, 2, 1, 2, NULL, 'offer', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'http://localhost/cashkaro/store/amazon', '2025-11-12 14:43:31');

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `type` enum('cashback','offer','withdrawal','general') DEFAULT 'general',
  `link` varchar(500) DEFAULT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `offers`
--

CREATE TABLE `offers` (
  `id` int(11) NOT NULL,
  `store_id` int(11) NOT NULL,
  `title` varchar(500) NOT NULL,
  `description` text DEFAULT NULL,
  `offer_type` enum('deal','coupon','cashback','flash') DEFAULT 'deal',
  `coupon_code` varchar(100) DEFAULT NULL,
  `discount_text` varchar(255) DEFAULT NULL,
  `offer_image` varchar(255) DEFAULT NULL,
  `cashback_amount` decimal(10,2) DEFAULT 0.00,
  `cashback_percentage` decimal(5,2) DEFAULT 0.00,
  `terms_conditions` text DEFAULT NULL,
  `start_date` datetime DEFAULT NULL,
  `end_date` datetime DEFAULT NULL,
  `is_featured` tinyint(1) DEFAULT 0,
  `is_exclusive` tinyint(1) DEFAULT 0,
  `click_count` int(11) DEFAULT 0,
  `view_count` int(11) DEFAULT NULL,
  `conversion_count` int(11) DEFAULT 0,
  `status` enum('active','inactive','expired') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `offers`
--

INSERT INTO `offers` (`id`, `store_id`, `title`, `description`, `offer_type`, `coupon_code`, `discount_text`, `offer_image`, `cashback_amount`, `cashback_percentage`, `terms_conditions`, `start_date`, `end_date`, `is_featured`, `is_exclusive`, `click_count`, `view_count`, `conversion_count`, `status`, `created_at`, `updated_at`) VALUES
(1, 2, 'Get best deals', '<div class=\"product_more_details prod_more_custom md:px-8 lg:px-40 mb-10 seoStatic\">\r\n<p><strong>Renew or Get Times Prime for Just ₹1!</strong></p>\r\n<ul>\r\n<li>Yes, you read that right &mdash; Times Prime Membership, usually priced at ₹1,299, is now yours for just ₹1 with this exclusive offer!</li>\r\n<li>This deal is valid for new and existing users &mdash; everyone can grab it!</li>\r\n</ul>\r\n<p><strong>What You Get &ndash; Premium Subscriptions Included:</strong></p>\r\n<ul>\r\n<li>Zee5 or SonyLiv or SunNxt + 12 OTTs via Watcho</li>\r\n<li>SonyLiv - 6 Months</li>\r\n<li>Tinder 1 Month</li>\r\n<li>Spotify Premium 4 Months</li>\r\n<li>Cricbuzz Plus 6 Months</li>\r\n<li>Discovery+ 3 Months</li>\r\n<li>Swiggy One 6 Months, Uber One for 1 Month</li>\r\n<li>Apollo 247, Netmeds, EazyDiner</li>\r\n<li>Lenskart Gold Max 1 Year</li>\r\n<li>ET Prime, Moneycontrol Pro, TOI+</li>\r\n<li>Plus more exclusive offers on Flipkart and Myntra!</li>\r\n</ul>\r\n<p><strong>Deal Breakdown:</strong></p>\r\n<ul>\r\n<li>Actual Price: ₹1,299</li>\r\n<li>Flat ₹500 Off with Code: TIMES500</li>\r\n<li>Price after coupon discount: ₹799</li>\r\n<li>Get 3 Amazon vouchers worth ₹300 in total &ndash; ₹100 each</li>\r\n<li>Flat ₹100 Instant Cashback Assured via Scratch Card on your first-ever payment made via MobiKwik UPI on payment above ₹300</li>\r\n<li>Flat ₹398 CashKaro Cashback on this deal</li>\r\n<li>Final Price: Just ₹1</li>\r\n</ul>\r\n<p><strong>How to Redeem Amazon Vouchers:</strong></p>\r\n<ul>\r\n<li>Web: Log in to Times Prime Search Amazon Redeem 3 x Rs 100 Vouchers</li>\r\n<li>App: Open Times Prime App Explore Search Amazon Claim Vouchers</li>\r\n</ul>\r\n<p><strong>Important Information</strong></p>\r\n<ul>\r\n<li>Cashback is applicable for the Premium pack variant only.</li>\r\n<li>Offer valid for all users &mdash; new, existing, and renewing members.</li>\r\n<li>Cashback is not applicable if no coupon code, or any coupon code other than the specified one, is used.</li>\r\n<li>Coupon Code TIMES500 is mandatory to avail discount and Cashback.</li>\r\n</ul>\r\n<p><strong>CashKaro Cashback Details</strong></p>\r\n<ul>\r\n<li>Tracking Time: 5 Minutes</li>\r\n<li>Confirmation Timeline: 15 Days</li>\r\n<li>Cashback on Times Prime App Plans: Not Applicable</li>\r\n</ul>\r\n<p><strong>How to Grab This Offer</strong></p>\r\n<ul>\r\n<li>Click the Orange Button &amp; Visit Times Prime.</li>\r\n<li>Purchase Times Prime Annual Subscription.</li>\r\n<li>Cashback will be credited to your CashKaro account.</li>\r\n</ul>\r\n</div>', 'deal', 'SAVE20', 'Flat 20% Off', '690dcaca37315_1762511562.png', 100.00, 6.00, 'Hi everyone. accept this', '2025-11-07 03:45:00', '2025-11-27 04:07:00', 1, 1, 3, NULL, 0, 'active', '2025-11-07 09:55:47', '2025-11-12 09:46:04'),
(2, 1, 'Take this offers', '<div class=\"product_more_details prod_more_custom md:px-8 lg:px-40 mb-10 seoStatic\">\r\n<p><strong>Rigo: Upto 60% Off on Sweatshirts &amp; Hoodies + Flat 32% CashKaro Cashback!</strong></p>\r\n<ul>\r\n<li>Shop Rigos trendy collection of Sweatshirts and Hoodies with Up to 60% Off and get an additional Flat 32% CashKaro Cashback.</li>\r\n</ul>\r\n<p><strong>Deal Highlights</strong></p>\r\n<ul>\r\n<li>Upto 60% Off on Sweatshirts &amp; Hoodies</li>\r\n<li>Flat 32% CashKaro Cashback</li>\r\n<li>Wide range of chic, comfortable, and versatile styles for every occasion</li>\r\n<li>Perfect for casual outings, brunch looks, or evening events</li>\r\n</ul>\r\n<p><strong>Why Choose Rigo?</strong></p>\r\n<ul>\r\n<li>Modern, fashion-forward designs with flattering silhouettes</li>\r\n<li>Soft and breathable fabrics for all-day comfort</li>\r\n<li>Sustainable and ethically produced</li>\r\n<li>New styles updated regularly to keep your wardrobe fresh</li>\r\n</ul>\r\n<p><strong>Price Comparison</strong></p>\r\n<ul>\r\n<li>Rigo: Effective net price ₹449&ndash;₹899 approx</li>\r\n<li>H&amp;M, ONLY, Forever 21: Typically ₹1,499&ndash;₹2,499 for similar styles</li>\r\n<li>Dress Berry: Around ₹1,499&ndash;₹1,999 for comparable dresses and jumpsuits</li>\r\n</ul>\r\n<p><strong>CashKaro Cashback Related</strong></p>\r\n<ul>\r\n<li>Tracking Time: 5 Minutes</li>\r\n<li>Confirmation Timeline: 35 Days</li>\r\n<li>Cashback is calculated on Order amount excluding what is paid via wallet, credits or gift vouchers</li>\r\n</ul>\r\n<p><strong>How to get this Offer</strong></p>\r\n<ul>\r\n<li>Click on the Orange Button and Visit Rigo</li>\r\n<li>Shop there as you normally do</li>\r\n<li>CashKaro Cashback will be added to your CashKaro account</li>\r\n</ul>\r\n</div>', 'flash', 'SAVE20', 'Flat 20% Off', '690dca8a0f99d_1762511498.png', 10.00, 2.50, 'Hi everyone kaise ho', '2025-11-07 03:45:00', '2025-11-26 04:54:00', 1, 1, 15, NULL, 0, 'active', '2025-11-07 10:12:47', '2025-11-12 14:45:02'),
(3, 2, 'Livspace Home: Buy 6 Piece Towel Set 100% Cotton', '<div class=\"product_more_details prod_more_custom md:px-8 lg:px-40 mb-10 seoStatic\">\r\n<p><strong>Livspace Home: Buy Everyday Essentials Kitchen Linen Set Set of 20 Worth ₹2799 at Just ₹1050!</strong></p>\r\n<ul>\r\n<li>Transform your kitchen with Livspace Homes premium 20-piece Linen Set, now at an unbeatable net price after discounts and cashback.</li>\r\n</ul>\r\n<p><strong>Deal Highlights</strong></p>\r\n<ul>\r\n<li>Product: Everyday Essentials Kitchen Linen Set Set of 20</li>\r\n<li>Actual Price: ₹2799</li>\r\n<li>Coupon Discount: Flat 25% Off with code : DELIGHT25</li>\r\n<li>Price After Coupon Discount: ₹2099</li>\r\n<li>Flat 50% CashKaro Cashback</li>\r\n<li>Final Price After Cashback: ₹1050</li>\r\n</ul>\r\n<p><strong>Why Choose Livspace Kitchen Linen Set?</strong></p>\r\n<ul>\r\n<li>Complete 20-piece set for every day</li>\r\n<li>Made with durable, soft, and absorbent materials for long-lasting performance</li>\r\n<li>Stylish designs ideal for modern kitchens</li>\r\n<li>Machine washable and easy to maintain</li>\r\n</ul>\r\n<p><strong>Price Comparison</strong></p>\r\n<ul>\r\n<li>Livspace Home Kitchen Linen Set: Final Price ₹1050</li>\r\n<li>Similar multi-piece kitchen linen combos: ₹1500&ndash;₹2500 approx</li>\r\n<li>Branded kitchen linens Home Centre, IKEA: ₹1200&ndash;₹3000 approx</li>\r\n</ul>\r\n<p><strong>Important Information</strong></p>\r\n<ul>\r\n<li>Cashback is calculated on order amount excluding what is paid via Wallet, Credits, Gift Vouchers, or other charges</li>\r\n</ul>\r\n<p><strong>CashKaro Cashback Details</strong></p>\r\n<ul>\r\n<li>Tracking Time: 5 minutes</li>\r\n<li>Confirmation Timeline: 55 days</li>\r\n</ul>\r\n<p><strong>How to Grab This Deal</strong></p>\r\n<ul>\r\n<li>Click the Orange Button to visit the Livspace Home website via CashKaro</li>\r\n<li>Shop as you normally do</li>\r\n<li>Cashback will be credited to your CashKaro account</li>\r\n</ul>\r\n</div>', 'flash', 'DELIGHT25', 'Flat 50% CashKaro Cashback', '690f14425aace_1762595906.png', 769.00, 5.00, 'Not available', '2025-11-08 04:54:00', '2025-11-27 05:45:00', 1, 1, 2, NULL, 0, 'active', '2025-11-08 09:58:26', '2025-11-12 11:32:11'),
(4, 13, 'Earn Flat Rs 1600 CashKaro Rewards on SBI IRCTC Rupay Credit Card Activation', '<div class=\"product_more_details prod_more_custom md:px-8 lg:px-40 mb-10 seoStatic\">\r\n<p><strong>What Makes This Card Stand Out?</strong></p>\r\n<ul>\r\n<li>Get 10X Reward Points on online spends with exclusive partners: (Apollo 24x7,BookMyShow,Cleartrip,Dominos,IGP,Myntra,Netmeds,Yatra), Earn 5X Reward Points on all other online spends and Earn 1 Reward Point per ₹100 on all other spends</li>\r\n<li>Receive an Amazon gift card worth ₹500 upon payment of the Joining fee (₹499 + GST)</li>\r\n<li>Convert purchases of ₹2,500+ into EMIs within 30 days</li>\r\n<li>Get e-vouchers worth ₹2,000 each (from Cleartrip or Yatra) on reaching Annual online spending milestones of ₹1 lakh and ₹2 lakh</li>\r\n<li>1% fuel surcharge waiver on transactions of ₹500- ₹3,000 (max ₹100 per month)</li>\r\n<li>Joining Fee: ₹499 + GST</li>\r\n<li>Annual Fee: ₹499 + GST, waived upon spending ₹1,00,000 in the preceding year</li>\r\n</ul>\r\n<p><strong>Eligibilty Criteria</strong></p>\r\n<ul>\r\n<li>Age: 21 to 65 years</li>\r\n<li>Employment: Both salaried and self-employed individuals are eligible</li>\r\n<li>Income: Minimum monthly income of Rs 25,000</li>\r\n<li>Self-Employed: Minimum income as filed in ITR Rs.4,80,000 lac/year</li>\r\n<li>Credit Score: Minimum credit score of 720+</li>\r\n<li>New-to-Credit: Allowed for salaried &amp; self-employed both</li>\r\n</ul>\r\n<p><strong>Fees &amp; Charges</strong></p>\r\n<ul>\r\n<li>Joining Fee: Rs.499 + GST</li>\r\n<li>Annual Fee: Rs.499 + GST, from second year onwards. Renewal Fee reversed if annual spends for last year &gt;= Rs. 1,00,000</li>\r\n</ul>\r\n<p><strong>Important Information</strong></p>\r\n<ul>\r\n<li>If you were/are using any SBI Credit card, you are not eligible for the Rewards</li>\r\n<li>Please use Aadhaar linked mobile number to fill the application</li>\r\n<li>Minimum transaction of Rs.100 is required within 30 days to activate the card else Rewards will be cancelled</li>\r\n<li>If you apply for a different card upon redirecting, you will be eligible for the rewards rates applicable on the card applied</li>\r\n<li>If your Rewards do not track, raise a Missing Rewards Ticket within 30 Days from the application date</li>\r\n<li>Rewards can only be redeemed as Amazon Pay Balance</li>\r\n<li>Tracking Time: 72Hrs after the Application ID Generation</li>\r\n<li>Confirmation Timeline: Within 75 Days of Card Activation</li>\r\n</ul>\r\n<p><strong>Documents Needed</strong></p>\r\n<ul>\r\n<li>ID Proof: PAN Card/Form 60</li>\r\n<li>Address Proof: Aadhaar, Passport, or utility bills</li>\r\n<li>Income Proof: Bank statements or salary slips</li>\r\n<li>Photograph: Recent passport-sized photo</li>\r\n</ul>\r\n<p><strong>Steps to Apply</strong></p>\r\n<ul>\r\n<li>Click on the Orange button</li>\r\n<li>You will be redirected to the SBI Bank Credit Cards page</li>\r\n<li>Complete the application in the same session</li>\r\n</ul>\r\n</div>', 'flash', '', '', '690f153326ecb_1762596147.png', 0.00, 0.00, 'No available', '2025-11-08 04:54:00', '2025-11-26 04:45:00', 1, 1, 5, NULL, 0, 'active', '2025-11-08 10:02:27', '2025-11-12 14:38:31'),
(5, 2, 'Clove Oral Care', '<div class=\"product_more_details prod_more_custom md:px-8 lg:px-40 mb-10 seoStatic\">\r\n<p><strong>Ounce Organics: Upto 40% Off + Extra 10% Off + Flat 75% CashKaro Cashback</strong></p>\r\n<ul>\r\n<li>Products Are 100% Plant-powered, With No Animal Testing Or Animal-derived Ingredients</li>\r\n</ul>\r\n<p><strong>About the Offer</strong></p>\r\n<ul>\r\n<li>Ounce Organics: Upto 40% Off + Extra 10% Off + Flat 75% CashKaro Cashback</li>\r\n<li>Upto 40% Off: Sitewide discount on all products, including skin, hair, wellness, and personal care.</li>\r\n<li>Extra 10% Off: Use code CK10 at checkout for an additional 10% off</li>\r\n<li>Flat 75% CashKaro Cashback</li>\r\n</ul>\r\n<p><strong>Why should you choose Ounce Organics</strong></p>\r\n<ul>\r\n<li>Ounce Organics products are formulated with pure, organic, and ethically sourced ingredients</li>\r\n<li>The skincare range is dermatologically tested and suitable for all skin types</li>\r\n</ul>\r\n<p><strong>About Ounce Organics</strong></p>\r\n<ul>\r\n<li>Ounce Organics combines natures finest botanicals with cutting-edge science to deliver effective, sustainable, and cruelty-free skincare products</li>\r\n<li>The brand\'s formulations are free from harmful chemicals like sulfates, silicones, and parabens.</li>\r\n</ul>\r\n<p><strong>CashKaro Cashback Details</strong></p>\r\n<ul>\r\n<li>Tracking Time: Within 5 minutes</li>\r\n<li>Confirmation Timeline: 35 Days</li>\r\n</ul>\r\n<p><strong>How to Grab This Deal</strong></p>\r\n<ul>\r\n<li>Click the Orange Button to visit Ounce Organics via CashKaro</li>\r\n<li>Shop as you normally do</li>\r\n<li>Cashback will be tracked and credited to your CashKaro account</li>\r\n</ul>\r\n</div>', 'flash', 'SAVE20', 'Flat 20% Off', '691021a444e8c_1762664868.png', 30.00, 5.00, 'Hi everyone', '2025-11-09 04:55:00', '2025-11-28 04:54:00', 1, 1, 4, NULL, 0, 'active', '2025-11-09 05:07:48', '2025-11-12 12:56:17');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(500) NOT NULL,
  `slug` varchar(500) NOT NULL,
  `description` text DEFAULT NULL,
  `short_description` varchar(500) DEFAULT NULL,
  `main_image` varchar(255) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT 0.00,
  `original_price` decimal(10,2) DEFAULT 0.00,
  `discount_percentage` decimal(5,2) DEFAULT 0.00,
  `coupon_code` varchar(100) DEFAULT NULL,
  `coupon_description` varchar(500) DEFAULT NULL,
  `product_url` varchar(1000) DEFAULT NULL,
  `asin` varchar(100) DEFAULT NULL,
  `model_number` varchar(100) DEFAULT NULL,
  `brand` varchar(255) DEFAULT NULL,
  `manufacturer` varchar(255) DEFAULT NULL,
  `specifications` text DEFAULT NULL,
  `is_featured` tinyint(1) DEFAULT 0,
  `is_trending` tinyint(1) DEFAULT 0,
  `is_bestseller` tinyint(1) DEFAULT 0,
  `click_count` int(11) DEFAULT 0,
  `conversion_count` int(11) DEFAULT 0,
  `rating` decimal(3,2) DEFAULT 0.00,
  `reviews_count` int(11) DEFAULT 0,
  `status` enum('active','inactive','out_of_stock') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `slug`, `description`, `short_description`, `main_image`, `price`, `original_price`, `discount_percentage`, `coupon_code`, `coupon_description`, `product_url`, `asin`, `model_number`, `brand`, `manufacturer`, `specifications`, `is_featured`, `is_trending`, `is_bestseller`, `click_count`, `conversion_count`, `rating`, `reviews_count`, `status`, `created_at`, `updated_at`) VALUES
(1, 'MuscleBlaze Biozyme Performance Whey, Labdoor USA Certified, Chocolate Hazelnut', 'muscleblaze-biozyme-performance-whey-labdoor-usa-certified-chocolate-hazelnut', '<article class=\"max-w-full px-4 pt-6 pb-6 md:py-8 md:px-10 lg:px-[64px]\">\r\n<p class=\"text-ck-text-inactive text-[10px] md:text-sm font-semibold md:font-medium md:leading-5 mb-4\">CashKaro.com, as a Cashback &amp; Coupons website, ensures you get the best price on MuscleBlaze Biozyme Performance Whey, Labdoor USA Certified, Chocolate Hazelnut in India. How? When you shop at Flipkart by clicking out from CashKaro.com we are paid commission for this sale and we pass this to you as Cashback. On the MuscleBlaze Biozyme Performance Whey, Labdoor USA Certified, Chocolate Hazelnut we offer up to 47.08% Cashback. See Cashback rates above for the exact Cashback amount.</p>\r\n<p class=\"text-ck-text-inactive text-[10px] md:text-sm font-semibold md:font-medium md:leading-5 mb-4\">Hence, by using CashKaro, you get an Extra Cashback Discount on top of the best available price, hence the lowest price for the MuscleBlaze Biozyme Performance Whey, Labdoor USA Certified, Chocolate Hazelnut. In addition, where applicable we also compare prices across various leading online shopping sites.</p>\r\n<p class=\"text-ck-text-inactive text-[10px] md:text-sm font-semibold md:font-medium md:leading-5 mb-4\">The latest price of the MuscleBlaze Biozyme Performance Whey, Labdoor USA Certified, Chocolate Hazelnut is ₹2,242 and was obtained on today</p>\r\n<p class=\"text-ck-text-inactive text-[10px] md:text-sm font-semibold md:font-medium md:leading-5 mb-4\">The MuscleBlaze Biozyme Performance Whey, Labdoor USA Certified, Chocolate Hazelnut is available on Flipkart Map CB3 C200Amazon KindleMuscleblaze. Remember to check our Cashback rates to get the best price. Our Cashback rates are applicable regardless of the mode of payment, whether it is by credit/debit card, net banking or cash-on-delivery.</p>\r\n<p class=\"text-ck-text-inactive text-[10px] md:text-sm font-semibold md:font-medium md:leading-5 mb-4\">The price is valid in all major cities of India including Delhi, Bangalore, Mumbai, Hyderabad, Chennai and Pune. Please check the specific e-commerce website for T&amp;Cs and buying terms.</p>\r\n<p class=\"text-ck-text-inactive text-[10px] md:text-sm font-semibold md:font-medium md:leading-5 mb-4\">Other Coupon or Price Comparison sites DO NOT give you any Cashback. Hence, always come to CashKaro.com before you shop!</p>\r\n</article>', 'CashKaro.com, as a Cashback & Coupons website, ensures you get the best price on MuscleBlaze Biozyme Performance Whey, Labdoor USA Certified, Chocolate Hazelnut in India. How? When you shop at Flipkart by clicking out from CashKaro.com we are paid commission for this sale and we pass this to you as Cashback.', '6910a8e3802d4_1762699491.jpg', 2500.00, 2600.00, 10.00, 'SAVE20', 'Get 20% on this products', 'https://www.amazon.in/MuscleBlaze-Performance-Certified-Chocolate-servings/dp/B0BPCR7K7F?utf-8=undefined&tag=cashkacom-21&ascsubtag=CHKR20251109A392181235&th=1', 'B0BPCR7K7F', 'NUT7239-06', 'Amazon, Flipkart', 'Sapiens Labs', '<article id=\"secSpecifications\" class=\"max-w-full px-4 md:px-10 lg:px-[64px]\">\r\n<div id=\"title_section_lblSpecificationHead_3620\" class=\"flex items-center justify-start  pt-6 md:pt-8\">\r\n<h2 id=\"sub_title_lblSpecificationHead_2827\" class=\"text-ck-text-black text-[15px] md:text-base font-semibold md:font-extrabold pb-4\" style=\"color: initial;\">Specifications</h2>\r\n</div>\r\n<div class=\"w-full\">\r\n<div class=\"fl fw product_specifications_main\">\r\n<div class=\"fl fw product_specifications_d\">\r\n<p>Technical Details</p>\r\n<ul class=\"fw clearfix\">\r\n<li class=\"fl\">Manufacturer</li>\r\n<li class=\"fl\">Sapiens Labs</li>\r\n</ul>\r\n<ul class=\"fw clearfix\">\r\n<li class=\"fl\">Country of Origin</li>\r\n<li class=\"fl\">India</li>\r\n</ul>\r\n<ul class=\"fw clearfix\">\r\n<li class=\"fl\">Item model number</li>\r\n<li class=\"fl\">NUT7239-06</li>\r\n</ul>\r\n<ul class=\"fw clearfix\">\r\n<li class=\"fl\">Product Dimensions</li>\r\n<li class=\"fl\">14.5 x 14.5 x 25.9 cm; 998 Grams</li>\r\n</ul>\r\n<ul class=\"fw clearfix\">\r\n<li class=\"fl\">ASIN</li>\r\n<li class=\"fl\">B0BPCR7K7F</li>\r\n</ul>\r\n<ul class=\"fw clearfix\">\r\n<li class=\"fl\">Manufacturer</li>\r\n<li class=\"fl\">Sapiens Labs, Sapiens Labs, Village Dhana-Bagbania, P.O.Manpura, Tehsil Nalagarh, Solan (Himanchal Pradesh)-174101</li>\r\n</ul>\r\n<ul class=\"fw clearfix\">\r\n<li class=\"fl\">Packer</li>\r\n<li class=\"fl\">Sapiens Labs, Village Dhana-Bagbania, P.O.Manpura, Tehsil Nalagarh, Solan (Himanchal Pradesh)-174101</li>\r\n</ul>\r\n<ul class=\"fw clearfix\">\r\n<li class=\"fl\">Item Weight</li>\r\n<li class=\"fl\">998 g</li>\r\n</ul>\r\n<ul class=\"fw clearfix\">\r\n<li class=\"fl\">Item Dimensions LxWxH</li>\r\n<li class=\"fl\">14.5 x 14.5 x 25.9 Centimeters</li>\r\n</ul>\r\n<ul class=\"fw clearfix\">\r\n<li class=\"fl\">Net Quantity</li>\r\n<li class=\"fl\">1000.0 gram</li>\r\n</ul>\r\n<ul class=\"fw clearfix\">\r\n<li class=\"fl\">Generic Name</li>\r\n<li class=\"fl\">Biozyme Performance Whey Protein</li>\r\n</ul>\r\n</div>\r\n</div>\r\n</div>\r\n</article>', 1, 1, 1, 33, 0, 4.00, 15, 'active', '2025-11-09 14:44:51', '2025-11-12 14:43:43');

-- --------------------------------------------------------

--
-- Table structure for table `product_categories`
--

CREATE TABLE `product_categories` (
  `id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `product_categories`
--

INSERT INTO `product_categories` (`id`, `product_id`, `category_id`, `created_at`) VALUES
(1, 1, 8, '2025-11-09 14:44:51');

-- --------------------------------------------------------

--
-- Table structure for table `product_images`
--

CREATE TABLE `product_images` (
  `id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `image_url` varchar(255) NOT NULL,
  `display_order` int(11) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `product_images`
--

INSERT INTO `product_images` (`id`, `product_id`, `image_url`, `display_order`, `is_active`, `created_at`) VALUES
(1, 1, '6910a8e3893a9_1762699491.jpg', 0, 1, '2025-11-09 14:44:51'),
(2, 1, '6910a8e38d17f_1762699491.jpg', 1, 1, '2025-11-09 14:44:51');

-- --------------------------------------------------------

--
-- Table structure for table `product_stores`
--

CREATE TABLE `product_stores` (
  `id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `store_id` int(11) NOT NULL,
  `store_price` decimal(10,2) DEFAULT 0.00,
  `store_original_price` decimal(10,2) DEFAULT 0.00,
  `store_discount_percentage` decimal(5,2) DEFAULT 0.00,
  `store_cashback` decimal(10,2) DEFAULT 0.00,
  `store_cashback_percentage` decimal(5,2) DEFAULT 0.00,
  `store_url` varchar(1000) DEFAULT NULL,
  `store_coupon_code` varchar(100) DEFAULT NULL,
  `is_primary` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `product_stores`
--

INSERT INTO `product_stores` (`id`, `product_id`, `store_id`, `store_price`, `store_original_price`, `store_discount_percentage`, `store_cashback`, `store_cashback_percentage`, `store_url`, `store_coupon_code`, `is_primary`, `created_at`) VALUES
(1, 1, 2, 2194.00, 2242.00, 5.00, 49.00, 5.00, 'https://cashkaro.com', 'SAVE10', 0, '2025-11-09 14:44:51'),
(2, 1, 1, 2579.00, 2579.00, 0.00, 0.00, 0.00, 'https://www.amazon.in/', '', 0, '2025-11-09 14:44:51');

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` int(11) NOT NULL,
  `setting_key` varchar(100) NOT NULL,
  `setting_value` text DEFAULT NULL,
  `setting_type` varchar(50) DEFAULT 'string',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`id`, `setting_key`, `setting_value`, `setting_type`, `created_at`, `updated_at`) VALUES
(1, 'site_name', 'CashKaro Clone', 'string', '2025-10-31 05:34:49', '2025-10-31 05:34:49'),
(2, 'site_email', 'support@cashkaro.com', 'string', '2025-10-31 05:34:49', '2025-10-31 05:34:49'),
(3, 'site_phone', '+91-1234567890', 'string', '2025-10-31 05:34:49', '2025-10-31 05:34:49'),
(4, 'min_withdrawal_amount', '500', 'number', '2025-10-31 05:34:49', '2025-10-31 05:34:49'),
(5, 'cashback_pending_days', '45', 'number', '2025-10-31 05:34:49', '2025-10-31 05:34:49'),
(6, 'referral_bonus', '100', 'number', '2025-10-31 05:34:49', '2025-10-31 05:34:49');

-- --------------------------------------------------------

--
-- Table structure for table `similar_products`
--

CREATE TABLE `similar_products` (
  `id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `similar_product_id` int(11) NOT NULL,
  `display_order` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `stores`
--

CREATE TABLE `stores` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `card_image` varchar(255) DEFAULT NULL,
  `website_url` varchar(500) NOT NULL,
  `affiliate_url` varchar(500) DEFAULT NULL,
  `cashback_text` varchar(255) DEFAULT NULL,
  `cashback_percentage` decimal(5,2) DEFAULT 0.00,
  `is_featured` tinyint(1) DEFAULT 0,
  `is_popular` tinyint(1) DEFAULT 0,
  `is_top` tinyint(1) DEFAULT 0,
  `display_order` int(11) DEFAULT 0,
  `status` enum('active','inactive') DEFAULT 'active',
  `sale_label` varchar(100) DEFAULT NULL,
  `is_product_display` tinyint(1) DEFAULT NULL,
  `is_product_display_txt` varchar(250) DEFAULT NULL,
  `category_id` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `stores`
--

INSERT INTO `stores` (`id`, `name`, `slug`, `description`, `logo`, `card_image`, `website_url`, `affiliate_url`, `cashback_text`, `cashback_percentage`, `is_featured`, `is_popular`, `is_top`, `display_order`, `status`, `sale_label`, `is_product_display`, `is_product_display_txt`, `category_id`, `created_at`, `updated_at`) VALUES
(1, 'Amazon', 'amazon', 'World\'s largest online retailer', '690d811d1a9fa_1762492701.png', '690d8c26f2a18_1762495526.png', 'https://www.amazon.in', '', 'Upto 2.50% Rewards', 2.50, 1, 1, 1, 2, 'active', 'Upto 80% Off', NULL, NULL, 1, '2025-10-31 05:34:49', '2025-11-12 03:23:32'),
(2, 'Flipkart', 'flipkart', 'India\'s leading e-commerce platform', '690d94c58d61a_1762497733.png', '690d94c58d7d1_1762497733.png', 'https://www.flipkart.com', '', 'Upto 7% Cashback', 7.00, 1, 1, 1, 0, 'active', '50-90% Off', NULL, NULL, 1, '2025-10-31 05:34:49', '2025-11-07 06:42:13'),
(4, 'AJIO', 'ajio', 'Fashion and lifestyle store', '690d8f28e8f71_1762496296.png', '690d8f28e91ff_1762496296.png', 'https://www.ajio.com', '', 'Upto 8% Cashback', 8.00, 1, 1, 1, 3, 'active', 'Sale Live Now', NULL, NULL, 2, '2025-10-31 05:34:49', '2025-11-07 06:18:16'),
(5, 'HP Store', 'hp-store', 'Official HP Products Store', '6914495ae6c42_1762937178.png', NULL, 'https://www.hp.com', '', 'Upto 3.50% Cashback', 3.50, 1, 0, 0, 0, 'active', 'Upto 25% Off', 1, 'Best Products at HP Store', 1, '2025-10-31 05:34:49', '2025-11-12 08:46:18'),
(6, 'The Derma Co', 'the-derma-co', 'Dermatology Products', 'dermaco-logo.png', NULL, 'https://thedermaco.com', NULL, 'Upto 20% Cashback', 20.00, 1, 0, 0, 0, 'active', 'Upto 35% Off', NULL, NULL, 4, '2025-10-31 05:34:49', '2025-10-31 05:34:49'),
(7, 'Reliance Digital', 'reliance-digital', 'Electronics Store', '690d967ba34ce_1762498171.png', '690d967ba3788_1762498171.png', 'https://www.reliancedigital.in', '', 'Upto 3% Cashback', 3.00, 1, 1, 1, 8, 'active', 'Sale Live Now', NULL, NULL, 1, '2025-10-31 05:34:49', '2025-11-07 06:50:07'),
(8, 'JioMart', 'jiomart', 'Online Grocery Shopping', '690d954160950_1762497857.png', '690d954160dbb_1762497857.png', 'https://www.jiomart.com', '', 'Upto 8% Cashback', 8.00, 1, 1, 1, 4, 'active', 'Sale Live Now', NULL, NULL, 8, '2025-10-31 05:34:49', '2025-11-07 06:44:36'),
(9, 'STRCH', 'strch', 'Activewear and Fitness', 'strch-logo.png', NULL, 'https://www.strch.in', NULL, 'Flat 75% Cashback', 75.00, 0, 0, 0, 0, 'active', 'Flat 40% Off', NULL, NULL, 2, '2025-10-31 05:34:49', '2025-10-31 05:34:49'),
(10, 'Truemeds', 'truemeds', 'Online Pharmacy', 'truemeds-logo.png', NULL, 'https://www.truemeds.in', NULL, 'Upto ₹370 Cashback', 0.00, 1, 0, 0, 0, 'active', '25% Off Code', NULL, NULL, 4, '2025-10-31 05:34:49', '2025-10-31 05:34:49'),
(11, 'Caffeine', 'caffeine', 'Haircare Products', 'caffeine-logo.png', NULL, 'https://www.mcaffeine.com', NULL, 'Flat 15% Cashback', 15.00, 0, 0, 0, 0, 'active', 'B2G3', NULL, NULL, 4, '2025-10-31 05:34:49', '2025-10-31 05:34:49'),
(12, 'Federal Bank', 'federal-bank', 'Banking Services', 'federal-bank-logo.png', NULL, 'https://www.federalbank.co.in', NULL, 'Flat ₹550 Rewards', 0.00, 1, 0, 0, 0, 'active', 'Best Travel Card', NULL, NULL, 6, '2025-10-31 05:34:49', '2025-10-31 05:34:49'),
(13, 'HDFC Bank', 'hdfc-bank', 'Banking Services', 'hdfc-logo.png', NULL, 'https://www.hdfcbank.com', NULL, 'Flat ₹1,200 Rewards', 0.00, 0, 0, 0, 0, 'active', 'Lifetime Free', NULL, NULL, 6, '2025-10-31 05:34:49', '2025-10-31 05:34:49'),
(15, 'Myta', 'myta', 'Hi everyone', '690d89471dcf5_1762494791.png', '690d89471df20_1762494791.png', 'https://www.myntra.com/', '', 'Up to 5%', 2.50, 1, 1, 1, 10, 'active', 'SALE', NULL, NULL, 2, '2025-11-07 05:53:11', '2025-11-07 05:53:11');

-- --------------------------------------------------------

--
-- Table structure for table `store_banners`
--

CREATE TABLE `store_banners` (
  `id` int(11) NOT NULL,
  `store_id` int(11) NOT NULL,
  `banner_image` varchar(255) NOT NULL,
  `display_order` int(11) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `store_banners`
--

INSERT INTO `store_banners` (`id`, `store_id`, `banner_image`, `display_order`, `is_active`, `created_at`) VALUES
(2, 1, '690cb22137a5f_1762439713.jpeg', 0, 1, '2025-11-06 14:35:13'),
(3, 1, '690cb23722f86_1762439735.jpeg', 0, 1, '2025-11-06 14:35:35'),
(4, 1, '690cb248d038f_1762439752.jpeg', 0, 1, '2025-11-06 14:35:52'),
(5, 1, '690cb248d0fc8_1762439752.jpeg', 1, 1, '2025-11-06 14:35:52'),
(8, 15, '690d89471f437_1762494791.jpg', 0, 1, '2025-11-07 05:53:11'),
(9, 15, '690d89472192f_1762494791.png', 1, 1, '2025-11-07 05:53:11');

-- --------------------------------------------------------

--
-- Table structure for table `transactions`
--

CREATE TABLE `transactions` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `store_id` int(11) NOT NULL,
  `offer_id` int(11) DEFAULT NULL,
  `order_id` varchar(255) DEFAULT NULL,
  `order_amount` decimal(10,2) DEFAULT 0.00,
  `cashback_amount` decimal(10,2) DEFAULT 0.00,
  `cashback_status` enum('pending','confirmed','cancelled','paid') DEFAULT 'pending',
  `transaction_date` datetime DEFAULT NULL,
  `confirmation_date` datetime DEFAULT NULL,
  `payment_date` datetime DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `role` enum('user','admin','designer') DEFAULT 'user',
  `profile_image` varchar(255) DEFAULT NULL,
  `status` enum('active','inactive','blocked') DEFAULT 'active',
  `email_verified` tinyint(1) DEFAULT 0,
  `verification_token` varchar(255) DEFAULT NULL,
  `reset_token` varchar(255) DEFAULT NULL,
  `reset_token_expiry` datetime DEFAULT NULL,
  `total_cashback_earned` decimal(10,2) DEFAULT 0.00,
  `total_cashback_redeemed` decimal(10,2) DEFAULT 0.00,
  `wallet_balance` decimal(10,2) DEFAULT 0.00,
  `referral_code` varchar(50) DEFAULT NULL,
  `referred_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `phone`, `role`, `profile_image`, `status`, `email_verified`, `verification_token`, `reset_token`, `reset_token_expiry`, `total_cashback_earned`, `total_cashback_redeemed`, `wallet_balance`, `referral_code`, `referred_by`, `created_at`, `updated_at`) VALUES
(1, 'Admin', 'admin@cashkaro.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', NULL, 'admin', NULL, 'active', 1, NULL, NULL, NULL, 0.00, 0.00, 0.00, NULL, NULL, '2025-10-31 05:34:49', '2025-10-31 05:34:49'),
(2, 'Rajendra singh', 'rajendra@gmail.com', '$2y$10$PPvemXJZ9oHNbito5nUuTudz4YxGYUgYKhQuugaXuMhBcctG.ApNK', '', 'user', NULL, 'active', 0, NULL, NULL, NULL, 0.00, 0.00, 0.00, 'CKBEF18FCA', NULL, '2025-11-12 13:12:56', '2025-11-12 13:12:56');

-- --------------------------------------------------------

--
-- Table structure for table `withdrawals`
--

CREATE TABLE `withdrawals` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `payment_method` enum('bank_transfer','paytm','upi','paypal') DEFAULT 'bank_transfer',
  `payment_details` text DEFAULT NULL,
  `status` enum('pending','processing','completed','rejected') DEFAULT 'pending',
  `processed_by` int(11) DEFAULT NULL,
  `processed_at` datetime DEFAULT NULL,
  `remarks` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `banners`
--
ALTER TABLE `banners`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`),
  ADD KEY `parent_id` (`parent_id`);

--
-- Indexes for table `clicks`
--
ALTER TABLE `clicks`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `store_id` (`store_id`),
  ADD KEY `offer_id` (`offer_id`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `offers`
--
ALTER TABLE `offers`
  ADD PRIMARY KEY (`id`),
  ADD KEY `store_id` (`store_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`),
  ADD KEY `status` (`status`),
  ADD KEY `is_featured` (`is_featured`),
  ADD KEY `brand` (`brand`);

--
-- Indexes for table `product_categories`
--
ALTER TABLE `product_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `product_category_unique` (`product_id`,`category_id`),
  ADD KEY `product_id` (`product_id`),
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `product_images`
--
ALTER TABLE `product_images`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `product_stores`
--
ALTER TABLE `product_stores`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `product_store_unique` (`product_id`,`store_id`),
  ADD KEY `product_id` (`product_id`),
  ADD KEY `store_id` (`store_id`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `setting_key` (`setting_key`);

--
-- Indexes for table `similar_products`
--
ALTER TABLE `similar_products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_id` (`product_id`),
  ADD KEY `similar_product_id` (`similar_product_id`);

--
-- Indexes for table `stores`
--
ALTER TABLE `stores`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`),
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `store_banners`
--
ALTER TABLE `store_banners`
  ADD PRIMARY KEY (`id`),
  ADD KEY `store_id` (`store_id`);

--
-- Indexes for table `transactions`
--
ALTER TABLE `transactions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `store_id` (`store_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `referral_code` (`referral_code`),
  ADD KEY `referred_by` (`referred_by`);

--
-- Indexes for table `withdrawals`
--
ALTER TABLE `withdrawals`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `banners`
--
ALTER TABLE `banners`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `clicks`
--
ALTER TABLE `clicks`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `offers`
--
ALTER TABLE `offers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `product_categories`
--
ALTER TABLE `product_categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `product_images`
--
ALTER TABLE `product_images`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `product_stores`
--
ALTER TABLE `product_stores`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `similar_products`
--
ALTER TABLE `similar_products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `stores`
--
ALTER TABLE `stores`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `store_banners`
--
ALTER TABLE `store_banners`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `transactions`
--
ALTER TABLE `transactions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `withdrawals`
--
ALTER TABLE `withdrawals`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `clicks`
--
ALTER TABLE `clicks`
  ADD CONSTRAINT `clicks_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `clicks_ibfk_2` FOREIGN KEY (`store_id`) REFERENCES `stores` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `clicks_ibfk_3` FOREIGN KEY (`offer_id`) REFERENCES `offers` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `notifications_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `offers`
--
ALTER TABLE `offers`
  ADD CONSTRAINT `offers_ibfk_1` FOREIGN KEY (`store_id`) REFERENCES `stores` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `product_categories`
--
ALTER TABLE `product_categories`
  ADD CONSTRAINT `product_categories_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `product_categories_ibfk_2` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `product_images`
--
ALTER TABLE `product_images`
  ADD CONSTRAINT `product_images_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `product_stores`
--
ALTER TABLE `product_stores`
  ADD CONSTRAINT `product_stores_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `product_stores_ibfk_2` FOREIGN KEY (`store_id`) REFERENCES `stores` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `similar_products`
--
ALTER TABLE `similar_products`
  ADD CONSTRAINT `similar_products_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `similar_products_ibfk_2` FOREIGN KEY (`similar_product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `stores`
--
ALTER TABLE `stores`
  ADD CONSTRAINT `stores_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `store_banners`
--
ALTER TABLE `store_banners`
  ADD CONSTRAINT `store_banners_ibfk_1` FOREIGN KEY (`store_id`) REFERENCES `stores` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `transactions`
--
ALTER TABLE `transactions`
  ADD CONSTRAINT `transactions_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `transactions_ibfk_2` FOREIGN KEY (`store_id`) REFERENCES `stores` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `withdrawals`
--
ALTER TABLE `withdrawals`
  ADD CONSTRAINT `withdrawals_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
