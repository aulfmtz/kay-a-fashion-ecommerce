-- phpMyAdmin SQL Dump (Fixed for KAY-A Fashion E-Commerce)
-- Database: `shopping`

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

CREATE DATABASE IF NOT EXISTS `shopping` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `shopping`;

SET FOREIGN_KEY_CHECKS = 0;

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

DROP TABLE IF EXISTS `cart`;
CREATE TABLE `cart` (
  `cartID` int(11) NOT NULL,
  `userID` int(11) DEFAULT NULL,
  `productID` int(11) DEFAULT NULL,
  `quantity` int(11) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `category`
--

DROP TABLE IF EXISTS `category`;
CREATE TABLE `category` (
  `categoryID` int(11) NOT NULL,
  `category_name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `category` (`categoryID`, `category_name`) VALUES
(1, 'Women'),
(2, 'Men'),
(3, 'Accessories');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_resets_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1),
(4, '2019_12_14_000001_create_personal_access_tokens_table', 1);

-- --------------------------------------------------------

--
-- Table structure for table `order`
--

DROP TABLE IF EXISTS `order`;
CREATE TABLE `order` (
  `orderID` int(11) NOT NULL,
  `userID` int(11) DEFAULT NULL,
  `order_date` date DEFAULT NULL,
  `status` varchar(50) DEFAULT NULL,
  `total_amount` decimal(10,2) DEFAULT NULL,
  `shipping_address` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

DROP TABLE IF EXISTS `order_items`;
CREATE TABLE `order_items` (
  `orderItemID` int(11) NOT NULL,
  `orderID` int(11) NOT NULL,
  `productID` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

DROP TABLE IF EXISTS `password_resets`;
CREATE TABLE `password_resets` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `password_resets` (`email`, `token`, `created_at`) VALUES
('cat@gmail.com', '$2y$10$aHQAGuQPLXf84XmBi0bWNuRW2AHuX4ELmEC27GsjAasXc6Fx8SKNS', '2025-11-27 22:38:34'),
('katrina.grace.kwok@gmail.com', '$2y$10$o1Vl5YiDLOfTcdgSOlec0uLdPkX.Ih4jcAruFbcPUq9oCcgxCS7D2', '2025-11-27 22:39:59');

-- --------------------------------------------------------

--
-- Table structure for table `payment`
--

DROP TABLE IF EXISTS `payment`;
CREATE TABLE `payment` (
  `paymentID` int(11) NOT NULL,
  `orderID` int(11) DEFAULT NULL,
  `amount` decimal(10,2) DEFAULT NULL,
  `pay_date` date DEFAULT NULL,
  `pay_method` varchar(50) DEFAULT NULL,
  `status` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

DROP TABLE IF EXISTS `personal_access_tokens`;
CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `product`
--

DROP TABLE IF EXISTS `product`;
CREATE TABLE `product` (
  `productID` int(11) NOT NULL,
  `categoryID` int(11) DEFAULT NULL,
  `product_name` varchar(100) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `description` text DEFAULT NULL,
  `stock_quantity` int(11) DEFAULT 0,
  `size` varchar(50) DEFAULT NULL,
  `color` varchar(50) DEFAULT NULL,
  `image_url` varchar(255) DEFAULT NULL,
  `subCategoryID` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `product` (`productID`, `categoryID`, `product_name`, `price`, `description`, `stock_quantity`, `size`, `color`, `image_url`, `subCategoryID`) VALUES
(1, 1, 'Wrap Sleeveless Top', 119999.00, 'Dark blue sleeveless top with wrap design', 20, 'M', 'Navy', 'img/women/blue_sleeve_top.jpg', 1),
(2, 1, 'Cream Wrap Pants', 229150.00, 'Cream wrap-style pants with tie waist', 15, 'L', 'Beige', 'img/women/silk_pants.jpg', 2),
(3, 1, 'White Wide-Leg Trousers', 339000.00, 'Flowy wide-leg white trousers', 10, 'M', 'White', 'img/women/pants_model.jpg', 2),
(4, 1, 'Black Lace Top', 779999.00, 'Asymmetric black lace top', 8, 'M', 'Black', 'img/women/black_kebaya.jpg', 1),
(5, 1, 'Wide Dark Jeans', 229899.00, 'Dark blue wide-leg jeans', 25, 'L', 'Navy', 'img/women/jeans.jpg', 2),
(6, 1, 'Ribbon Styled Top', 99150.00, 'Beige long-sleeve top with ribbon details', 30, 'M', 'Beige', 'img/women/cute.jpg', 2),
(7, 1, 'Everyday T-Shirt', 89999.00, 'Simple classic white shirt', 25, 'M', 'White', 'img/women/kemeja.JPG', 1),
(8, 1, 'Bow Blouse', 119150.00, 'Brown soft blouse with bow sleeves', 18, 'M', 'Brown', 'img/women/blouse_coklat.jpg', 1),
(9, 2, 'Choco Polo Shirt', 219150.00, 'Chocolate polo for men', 20, 'L', 'Brown', 'img/men/choc-polo.jpg', 2),
(10, 2, 'Choco Zip-Up Jacket', 439999.00, 'Chocolate zipper jacket', 15, 'L', 'Brown', 'img/men/choc-zipper.jpg', 3),
(11, 2, 'Summer Shirt', 119150.00, 'Light white summer shirt', 25, 'M', 'White', 'img/men/model-white-short.jpg', 1),
(12, 2, 'Lightblue Stripes Shirt', 199999.00, 'Soft blue shirt for casual wear', 30, 'L', 'Blue', 'img/men/lightblue-shirt.jpg', 1),
(13, 2, 'Everday Basic Shirt', 99150.00, 'Tosca thin shirt', 22, 'M', 'Tosca', 'img/men/tosca-thin.jpg', 2),
(14, 2, 'White-Red Shirt', 229110.00, 'White shirt with red accents', 18, 'M', 'White-Red', 'img/men/white-red.jpg', 1),
(15, 2, 'Beige Stripes Shirt', 339150.00, 'Light choco casual shirt', 10, 'L', 'Choco', 'img/men/lightchoc-shirt.jpg', 2),
(16, 3, 'Clover Bracelet', 339150.00, 'Elegant clover bracelet', 15, '-', 'Gold', 'img/accessories/clover-braceket.JPG', 11),
(17, 3, 'Flower Earrings', 99150.00, 'Beautiful flower earrings', 25, '-', 'White', 'img/accessories/flower-earrings.JPG', 15),
(18, 3, 'Gold Chain Belt', 119000.00, 'Stylish gold belt', 20, '-', 'Gold', 'img/accessories/gold-belt.JPG', 15),
(19, 3, 'Leopard Glasses', 449150.00, 'Trendy clear glasses', 18, '-', 'Transparent', 'img/accessories/glasses.JPG', 12),
(20, 3, 'Vintage Watch', 669000.00, 'Classic vintage watch', 12, '-', 'Brown', 'img/accessories/vintage-watch.JPG', 13),
(21, 3, 'Black Shiny Mary Janes Shoes', 320000.00, 'Shiny black Mary Janes shoes', 18, '38', 'Black', 'img/accessories/black_shiny_mary_janes_shoes.jpg', 15),
(22, 2, 'Green Brown Vest', 190000.00, 'Green and brown casual vest', 20, 'L', 'Green-Brown', 'img/men/green_brown_vest.jpg', 9),
(23, 3, 'Classic Hand Bag', 339150.00, 'White classic handbag', 10, '-', 'White', 'img/accessories/white-handbag.JPG', 14),
(24, 1, 'Cream Off Shoulder Elegant Tight Short Dress', 339000.00, 'Elegant cream off-shoulder dress', 12, 'M', 'Cream', 'img/women/cream_off_shoulder_elegant_tight_short_dress.jpg', 16),
(25, 1, 'Black Short Sleeve Crop Ed Bolero Cardigan', 299000.00, 'Simple black cropped cardigan with short sleeves', 20, 'M', 'Black', 'img/women/black_short_sleeve_cropped_bolero_cardigan.jpg', 1),
(26, 1, 'Ribbon Pattern Navy Crop Shirt', 185000.00, 'Navy crop shirt with ribbon pattern', 20, 'M', 'Navy', 'img/women/ribbon_patterned_navy_crop_shirt.jpg', 1),
(27, 1, 'Victorian Simple Gothic Long Skirt', 345000.00, 'Victorian style long skirt', 11, 'M', 'Cream', 'img/women/victorian_simple_gothic_white_long_skirt.jpg', 3),
(28, 1, 'White Formal Long Shirt', 99900.00, 'White formal long shirt, waist-tight', 15, 'M', 'White', 'img/women/white_formal_long_shirt.JPG', 1),
(29, 1, 'Yellow Summer Off Shoulder Dress', 289000.00, 'Yellow summer off-shoulder short dress', 18, 'M', 'Yellow', 'img/women/yellow_summer_off_shoulder_short_dress.jpg', 16),
(30, 2, 'Stars In Rib T-Shirt', 179000.00, 'Army green t-shirt with stars graphic', 30, 'M', 'Green', 'img/men/army_green_stars_in_rib_tshirt.jpg', 8),
(31, 1, 'Pink Tight Party Dress', 365000.00, 'Pink tight party dress', 14, 'S', 'Pink', 'img/women/pink_tight_party_dress.jpg', 16),
(32, 2, 'Cream Two Piece Neck Sweatshirt', 180000.00, 'Cream 2-piece style neck sweatshirt', 20, 'M', 'Cream', 'img/men/cream_2_piece_neck_sweatshirt.jpg', 7),
(33, 2, 'Smolder Blue Flannel Shirt', 99000.00, 'Blue flannel shirt', 20, 'L', 'Blue/Brown', 'img/men/smolder_blue_flannel_shirt.jpg', 7),
(34, 2, 'Colorful Stripes Short Sleeve Shirt', 199000.00, 'Short sleeve shirt with colorful stripes', 25, 'M', 'Multi', 'img/men/colorful_stripes_short_sleeve_shirt.jpg', 7),
(36, 3, 'Soft Army Green Beret', 130000.00, 'Soft army green beret hat', 25, '-', 'Green', 'img/accessories/soft_army_green_beret.jpg', 15),
(37, 3, 'Double Layered Chain Belt Accesories', 25000.00, 'Double layered chain belt accessory', 22, '-', 'Silver', 'img/accessories/double_layered_chain_belt_accesories.jpg', 15),
(38, 3, 'Silver Star Necklace', 100500.99, 'Silver star necklace', 100, '-', 'Silver', 'img/accessories/silver_star_necklace.jpg', 10),
(39, 3, 'Army Green Beret', 168599.90, 'Soft fluffy army green beret', 13, '-', 'Army Green', 'img/accessories/soft_army_green_beret.jpg', 15),
(40, 3, 'Vintage Slim Gold Sunglasses', 190900.90, '2000s vintage slim gold frame sunglasses', 2, '-', 'Gold', 'img/accessories/vintage_slim_gold_sunglasses.jpg', 12),
(41, 3, 'Y2K Chunky Star Sneakers', 1000900.00, 'y2k chunky tall star with laces sneakers', 15, 'M', 'Black', 'img/accessories/y2k_chunky_star_laced_sneakers.jpg', 15),
(42, 3, 'Faux Fur Aviator Hat', 890500.00, 'Warm faux fur aviator hat', 5, '-', 'Navy', 'img/accessories/warm_fauz_fur_aviator_hat.jpg', 15),
(43, 3, 'Vintage Stainless Watch', 1200500.00, 'vintage stainless steel luxury watch', 1, '-', 'Silver', 'img/accessories/vintage_stainless_steel_luxury_watch.jpg', 13),
(44, 3, 'Special Red Sneakers', 67900.00, 'Washed red high special sneakers', 1, 'L', 'Red', 'img/accessories/washed_red_high_sneakers.jpg', 15),
(45, 3, 'White Sports Sneakers', 909900.00, 'White sneakers for sports specifically running', 23, 'M', 'White', 'img/accessories/white_running_sneakers.jpg', 15),
(48, 3, 'Black Leather Gloves', 180000.00, 'Black leather gloves', 20, '-', 'Black', 'img/accessories/black_leather_gloves.jpg', 15),
(139, 1, 'Black Simple Midi Pleated Skirt', 299000.00, 'Simple black midi pleated skirt', 20, 'M', 'Black', 'img/women/black_simple_midi_pleated_skirt.jpg', 3),
(140, 1, 'Blue Sleeve Top', 159000.00, 'Blue long sleeve top', 25, 'M', 'Blue', 'img/women/blue_sleeve_top.jpg', 1),
(141, 1, 'Brown Pleated Long Skirt', 350000.00, 'Elegant brown pleated long skirt', 10, 'L', 'Brown', 'img/women/brown_pleated_long_skirt.jpg', 3),
(142, 1, 'Coquette Denim Ruffled Skirt', 319000.00, 'Blue denim ruffled mini skirt', 14, 'S', 'Blue', 'img/women/coquette_denim_ruffled_skirt.jpg', 3),
(144, 1, 'Cream Oversized Jacket', 450000.00, 'Oversized cream jacket', 10, 'L', 'Cream', 'img/women/cream_oversized_jacket.jpg', 1),
(145, 1, 'Crimson Red Tight Ruffled Short Dress', 399000.00, 'Crimson red ruffled short dress', 12, 'S', 'Red', 'img/women/crimson_red_tight_ruffled_short_dress.jpg', 16),
(146, 1, 'Cute Grey Ribbon Ruffled Short Dress', 289000.00, 'Cute grey ruffled short dress with ribbon', 15, 'M', 'Grey', 'img/women/cute_grey_ribbon_ruffled_short_dress.jpg', 16),
(147, 1, 'Dark Maroon Long Blazer', 499000.00, 'Dark maroon long blazer', 9, 'L', 'Maroon', 'img/women/dark_maroon_long_blazer.jpg', 1),
(148, 1, 'Denim Oversized Jacket', 375000.00, 'Oversized dark denim jacket', 11, 'L', 'Dark Blue', 'img/women/denim_oversized_jacket.jpg', 1),
(149, 1, 'Gold Silk Long Tight Skirt', 450000.00, 'Gold silk long tight skirt', 8, 'M', 'Gold', 'img/women/gold_silk_long_tight_skirt.jpg', 3),
(150, 1, 'Gothic Lace Open Front Flared Sleeve Vest', 229000.00, 'Gothic lace open front vest', 16, 'M', 'Black', 'img/women/gothic_lace_open_front_flared_sleeve_vest.jpg', 1),
(151, 1, 'Grey Cozy Sweatpants', 199000.00, 'Grey sweatpants', 25, 'L', 'Grey', 'img/women/grey_cozy_sweatpants.jpg', 2),
(152, 1, 'Grey Ribbon Knitted Oversized Cardigan', 310000.00, 'Oversized grey knitted cardigan with ribbon', 13, 'M', 'Grey', 'img/women/grey_ribbon_knitted_oversized_cardigan.jpg', 1),
(153, 1, 'Grey Short Sleeve Knitted Turtle Neck', 179000.00, 'Grey short sleeve knitted turtle neck top', 28, 'S', 'Grey', 'img/women/grey_short_sleeve_knitted_turtle_neck.jpg', 1),
(154, 1, 'Leg Bow Baggy Jeans', 320000.00, 'Baggy jeans with leg bow details', 18, 'L', 'Blue', 'img/women/leg_bow_baggy_jeans.jpg', 2),
(155, 1, 'Light Grey Pleated Shorts', 199000.00, 'Light grey pleated shorts', 25, 'M', 'Grey', 'img/women/light_grey_pleated_shorts.jpg', 2),
(156, 1, 'Light Grey Simple Shorts', 155000.00, 'Light simple shorts', 30, 'S', 'Grey', 'img/women/light_grey_simple_shorts.jpg', 2),
(157, 1, 'Maroon Silk Long Sleeve Shirt', 275000.00, 'Maroon silk long sleeve shirt', 17, 'M', 'Maroon', 'img/women/maroon_silk_long_sleeve_shirt.jpg', 1),
(158, 1, 'Navy Blue Tank Top', 129000.00, 'Navy blue basic tank top', 35, 'S', 'Navy', 'img/women/navy_blue_tank_top.jpg', 1),
(159, 1, 'Navy Button Up Knitted Oversized Cardigan', 389000.00, 'Oversized navy button up knitted cardigan', 10, 'L', 'Navy', 'img/women/navy_button_up_knitted_oversized_cardigan.jpg', 1),
(160, 1, 'One Suit Navy Collared Tight Dress', 399000.00, 'Navy collared tight dress', 12, 'M', 'Navy', 'img/women/one_suit_navy_collared_tight_dress.jpg', 16),
(163, 1, 'Star Pattern Denim Pants', 320000.00, 'Denim pants with star pattern', 15, 'L', 'Blue', 'img/women/star_pattern_denim_pants.jpg', 2),
(164, 1, 'Summer Sapphire Blue White Batik Shirt', 239000.00, 'Summer shirt with sapphire blue and white batik pattern', 18, 'M', 'Blue-White', 'img/women/summer_sapphire_blue_white_batik_shirt.jpg', 1),
(165, 1, 'Taupe Crop Knitted Shirt', 185000.00, 'Cropped knitted shirt in taupe color', 30, 'S', 'Taupe', 'img/women/taupe_crop_knitted_shirt.jpg', 1),
(168, 1, 'White Loose Knitted Cardigan', 225000.00, 'Loose white knitted cardigan', 22, 'M', 'White', 'img/women/white_loose_knitted_cardigan.jpg', 1),
(169, 1, 'White Steampunk Simple Long Skirt', 315000.00, 'White loose long skirt', 13, 'M', 'White', 'img/women/white_steampunk_simple_long_skirt.jpg', 3),
(170, 1, 'Wide Leg Cream Pants', 260000.00, 'Wide-leg pants in cream color', 20, 'L', 'Cream', 'img/women/wide_leg_cream_pants.jpg', 2),
(171, 1, 'Wide Leg Grey Pants', 260000.00, 'Wide-leg pants in grey color', 20, 'L', 'Grey', 'img/women/wide_leg_grey_pants.jpg', 2),
(173, 1, 'Black Leather Short Skirt', 249000.00, 'Black faux leather short skirt', 15, 'M', 'Black', 'img/women/black_leather_short_skirt.jpg', 3),
(176, 2, 'Black Denim Oversized Jacket', 399000.00, 'Black oversized denim jacket', 15, 'L', 'Black', 'img/men/black_denim_oversized_jacket.jpg', 9),
(177, 2, 'Blue White Brooklyn Collared Sweatshirt', 350000.00, 'Blue and white collared sweatshirt', 18, 'M', 'Blue-White', 'img/men/blue_white_brooklyn_collared_sweatshirt.jpg', 7),
(179, 2, 'Brown Wide Shorts', 210000.00, 'Brown wide shorts', 25, 'L', 'Brown', 'img/men/brown_wide_shorts.jpg', 8),
(180, 2, 'Business Formal Blazer', 499000.00, 'Black business formal blazer', 10, 'L', 'Black', 'img/men/business_formal_blazer.jpg', 9),
(181, 2, 'Colorful Stripes Retro Polo Shirt', 240000.00, 'Retro polo shirt with colorful stripes', 28, 'M', 'Multi', 'img/men/colorful_stripes_retro_polo_shirt.jpg', 7),
(183, 2, 'Cozy Flannel Pajama Pants', 199000.00, 'Cozy flannel pajama pants', 30, 'L', 'Plaid', 'img/men/cozy_flannel_pajama_pants.jpg', 8),
(185, 2, 'Dark Blue Denim Long Pants', 310000.00, 'Dark blue denim long pants', 20, 'L', 'Dark Blue', 'img/men/dark_blue_denim_long_pants.jpg', 8),
(186, 2, 'Dark Denim Short Pants', 225000.00, 'Dark denim short pants', 25, 'L', 'Dark Blue', 'img/men/dark_denim_short_pants.jpg', 8),
(187, 2, 'Fleece Newyork Neck Sweatshirt', 275000.00, 'Black fleece Newyork sweatshirt', 18, 'M', 'Black', 'img/men/fleece_newyork_neck_sweatshirt.jpg', 7),
(189, 2, 'Grey Baseball Jersey', 299000.00, 'Grey baseball jersey', 15, 'L', 'Grey', 'img/men/grey_baseball_jersey.jpg', 9),
(190, 2, 'Long Brown Simple Pants', 250000.00, 'Long brown simple pants', 25, 'M', 'Brown', 'img/men/long_brown_simple_pants.jpg', 8),
(192, 2, 'Simple White Button Up Shirt', 165000.00, 'Simple long sleeve white shirt', 35, 'M', 'White', 'img/men/simple_white_button_up_shirt.jpg', 7),
(194, 2, 'Summer Cream Stripes Shirt', 199000.00, 'Cream striped summer shirt', 28, 'M', 'Cream', 'img/men/summer_cream_stripes_shirt.jpg', 7),
(196, 2, 'Two Piece Loose Retro Plaid Jacket', 450000.00, 'Loose retro plaid jacket (two-piece set)', 10, 'L', 'White/Black', 'img/men/two_piece_loose_retro_plaid_jacket.jpg', 9),
(197, 2, 'White Blue Striped Neck Sweatshirt', 299000.00, 'White and blue striped neck sweatshirt', 20, 'M', 'White-Blue', 'img/men/white_blue_striped_neck_sweatshirt.jpg', 7),
(199, 2, 'Army Green Bomber Jacket', 389000.00, 'Army green bomber jacket', 15, 'L', 'Green', 'img/men/army_green_bomber_jacket.jpg', 9),
(200, 2, 'Blue Bear Loose Tshirt', 149000.00, 'Loose blue t-shirt with bear graphic', 30, 'L', 'Blue', 'img/men/blue_bear_loose_tshirt.jpg', 8),
(201, 2, 'Red Blue Jacket Bomber', 375000.00, 'Red and blue bomber jacket', 18, 'M', 'Red/Blue', 'img/men/red_blue_jacket_bomber.jpg', 9),
(202, 3, 'Baseball Hip Hop Cap', 120000.00, 'Black baseball cap style hip hop', 40, '-', 'Black', 'img/accessories/baseball_hip_hop_cap.jpg', 15),
(203, 3, 'Black Chunky Cleat Sole Loafers', 390000.00, 'Black chunky sole loafers', 15, '40', 'Black', 'img/accessories/black_chunky_cleat_sole_loafers.jpg', 15),
(204, 3, 'Black Frame Simple Glasses', 150000.00, 'Simple black frame glasses', 35, '-', 'Black', 'img/accessories/black_frame_simple_glasses.jpg', 12),
(205, 3, 'Black Leather Boots', 450000.00, 'Black leather ankle boots', 12, '41', 'Black', 'img/accessories/black_leather_boots.jpg', 15),
(207, 3, 'Black Leather With Ribbons Big Handbag', 350000.00, 'Big black leather handbag with ribbon detail', 10, '-', 'Black', 'img/accessories/black_leather_with_ribbons_big_handbag.jpg', 14),
(209, 3, 'Brown Leather Watch', 480000.00, 'Classic brown leather watch', 15, '-', 'Brown', 'img/accessories/brown_leather_watch.jpg', 13),
(210, 3, 'Brown Stars Gold Belt', 199000.00, 'Brown leather belt with gold star accents', 25, '-', 'Brown-Gold', 'img/accessories/brown_stars_gold_belt.jpg', 15),
(212, 3, 'Colorful Vintage Stones Bracelet', 150000.00, 'Vintage bracelet with colorful stones', 30, '-', 'Multi', 'img/accessories/colorful_vintage_stones_bracelet.jpg', 11),
(215, 3, 'Gold Layered Heart Necklace', 210000.00, 'Gold layered necklace with heart pendant', 20, '-', 'Gold', 'img/accessories/gold_layered_heart_necklace.jpg', 10),
(216, 3, 'Gold Vintage Wide Sunglasses', 225000.00, 'Vintage wide gold sunglasses', 28, '-', 'Gold/Black', 'img/accessories/gold_vintage_wide_sunglasses.jpg', 12),
(219, 3, 'Navy Running Sneakers', 350000.00, 'Navy blue running sneakers', 18, '42', 'Navy', 'img/accessories/navy_running_sneakers.jpg', 15),
(220, 3, 'Silver Cross Necklace', 190000.00, 'Silver cross pendant necklace', 25, '-', 'Silver', 'img/accessories/silver_cross_necklace.jpg', 10),
(222, 3, 'Simple Black Necktie', 90000.00, 'Simple black necktie', 30, '-', 'Black', 'img/accessories/simple_black_necktie.jpg', 15),
(224, 3, 'Star Black White Sneakers', 380000.00, 'Black and white sneakers with star motif', 15, '39', 'Black-White', 'img/accessories/star_black_white_sneakers.jpg', 15),
(225, 3, 'White Chunky Sneakers', 1299900.00, 'White simple and cute chunky sneakers', 9, 'S', 'White', 'img/accessories/white_simple_chunky_sneakers.jpg', 15),
(226, 3, 'Vintage Gold Luxury Watch', 690000.00, 'Classic vintage gold luxury watch', 12, '-', 'Gold', 'img/accessories/vintage_gold_luxury_watch.jpg', 13);

-- --------------------------------------------------------

--
-- Table structure for table `shipping`
--

DROP TABLE IF EXISTS `shipping`;
CREATE TABLE `shipping` (
  `shippingID` int(11) NOT NULL,
  `orderID` int(11) DEFAULT NULL,
  `tracking_number` varchar(100) DEFAULT NULL,
  `carrier` varchar(100) DEFAULT NULL,
  `shipping_cost` decimal(10,2) DEFAULT 0.00,
  `status` varchar(50) DEFAULT NULL,
  `estimated_delivery` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sub_category`
--

DROP TABLE IF EXISTS `sub_category`;
CREATE TABLE `sub_category` (
  `subCategoryID` int(11) NOT NULL,
  `categoryID` int(11) DEFAULT NULL,
  `subCategory_name` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `sub_category` (`subCategoryID`, `categoryID`, `subCategory_name`) VALUES
(1, 1, 'Baju'),
(2, 1, 'Celana'),
(3, 1, 'Rok'),
(7, 2, 'Kemeja'),
(8, 2, 'Kaos'),
(9, 2, 'Jaket'),
(10, 3, 'Kalung'),
(11, 3, 'Gelang'),
(12, 3, 'Kacamata'),
(13, 3, 'Jam Tangan'),
(14, 3, 'Tas'),
(15, 3, 'Aksesori Lainnya'),
(16, 1, 'Dress');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

DROP TABLE IF EXISTS `user`;
CREATE TABLE `user` (
  `userID` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(50) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `address` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `user` (`userID`, `username`, `password`, `email`, `phone`, `address`, `created_at`, `updated_at`, `remember_token`) VALUES
(7, 'Admin KayA', '$2y$10$ajUw9D67Fszf2OAnCR16WujJViAZuICVRd2eOlI/n0iBnfTNp4y8q', 'admin@kaya.com', '08888888888', 'Jln. Jatinangor no 123', '2025-11-27 22:07:33', '2025-11-27 22:07:33', '5QhZsTQjR0misACyniD6UwflM3HX73wfG4mAb1PlRw13o86oILQbNG5e8ocA'),
(8, 'Cat K', '$2y$10$Wii9v.wrSId/RYo2KbYEKORO/DYR9FfvqUODibZnFUfA4Tnb55hI.', 'cat@gmail.com', '08123456789', 'Jl Medan', '2025-11-27 22:17:17', '2025-11-27 22:17:17', NULL),
(9, 'Kat K', '$2y$10$9KaENU5lWEY7au0R2sToKOd/1yR7FPnQ/cFQEdJXPmt2kl0AlbzIa', 'katrina.grace.kwok@gmail.com', '08888888888', 'Jl Medannnn', '2025-11-27 22:39:45', '2025-11-27 22:39:45', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `wishlist`
--

DROP TABLE IF EXISTS `wishlist`;
CREATE TABLE `wishlist` (
  `wishlistID` int(11) NOT NULL,
  `userID` int(11) DEFAULT NULL,
  `productID` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

ALTER TABLE `cart`
  ADD PRIMARY KEY (`cartID`),
  ADD KEY `fk_cart_user` (`userID`),
  ADD KEY `fk_cart_product` (`productID`);

ALTER TABLE `category`
  ADD PRIMARY KEY (`categoryID`);

ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

ALTER TABLE `order`
  ADD PRIMARY KEY (`orderID`),
  ADD KEY `fk_order_user` (`userID`);

ALTER TABLE `order_items`
  ADD PRIMARY KEY (`orderItemID`),
  ADD KEY `fk_orderitems_order` (`orderID`),
  ADD KEY `fk_orderitems_product` (`productID`);

ALTER TABLE `password_resets`
  ADD PRIMARY KEY (`email`);

ALTER TABLE `payment`
  ADD PRIMARY KEY (`paymentID`),
  ADD KEY `fk_payment_order` (`orderID`);

ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

ALTER TABLE `product`
  ADD PRIMARY KEY (`productID`),
  ADD KEY `fk_product_category` (`categoryID`),
  ADD KEY `fk_product_subcategory` (`subCategoryID`);

ALTER TABLE `shipping`
  ADD PRIMARY KEY (`shippingID`),
  ADD KEY `fk_shipping_order` (`orderID`);

ALTER TABLE `sub_category`
  ADD PRIMARY KEY (`subCategoryID`),
  ADD KEY `fk_subcategory_category` (`categoryID`);

ALTER TABLE `user`
  ADD PRIMARY KEY (`userID`),
  ADD UNIQUE KEY `user_email_unique` (`email`);

ALTER TABLE `wishlist`
  ADD PRIMARY KEY (`wishlistID`),
  ADD KEY `fk_wishlist_user` (`userID`),
  ADD KEY `fk_wishlist_product` (`productID`);

--
-- AUTO_INCREMENT for dumped tables
--

ALTER TABLE `cart`
  MODIFY `cartID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

ALTER TABLE `category`
  MODIFY `categoryID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

ALTER TABLE `order`
  MODIFY `orderID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

ALTER TABLE `order_items`
  MODIFY `orderItemID` int(11) NOT NULL AUTO_INCREMENT;

ALTER TABLE `payment`
  MODIFY `paymentID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

ALTER TABLE `product`
  MODIFY `productID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=229;

ALTER TABLE `shipping`
  MODIFY `shippingID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

ALTER TABLE `sub_category`
  MODIFY `subCategoryID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

ALTER TABLE `user`
  MODIFY `userID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

ALTER TABLE `wishlist`
  MODIFY `wishlistID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

ALTER TABLE `cart`
  ADD CONSTRAINT `fk_cart_product` FOREIGN KEY (`productID`) REFERENCES `product` (`productID`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_cart_user` FOREIGN KEY (`userID`) REFERENCES `user` (`userID`) ON DELETE CASCADE ON UPDATE CASCADE;

ALTER TABLE `order`
  ADD CONSTRAINT `fk_order_user` FOREIGN KEY (`userID`) REFERENCES `user` (`userID`) ON DELETE CASCADE ON UPDATE CASCADE;

ALTER TABLE `order_items`
  ADD CONSTRAINT `fk_orderitems_order` FOREIGN KEY (`orderID`) REFERENCES `order` (`orderID`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_orderitems_product` FOREIGN KEY (`productID`) REFERENCES `product` (`productID`) ON DELETE CASCADE ON UPDATE CASCADE;

ALTER TABLE `payment`
  ADD CONSTRAINT `fk_payment_order` FOREIGN KEY (`orderID`) REFERENCES `order` (`orderID`) ON DELETE CASCADE ON UPDATE CASCADE;

ALTER TABLE `product`
  ADD CONSTRAINT `fk_product_category` FOREIGN KEY (`categoryID`) REFERENCES `category` (`categoryID`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_product_subcategory` FOREIGN KEY (`subCategoryID`) REFERENCES `sub_category` (`subCategoryID`) ON DELETE SET NULL ON UPDATE CASCADE;

ALTER TABLE `shipping`
  ADD CONSTRAINT `fk_shipping_order` FOREIGN KEY (`orderID`) REFERENCES `order` (`orderID`) ON DELETE CASCADE ON UPDATE CASCADE;

ALTER TABLE `sub_category`
  ADD CONSTRAINT `fk_subcategory_category` FOREIGN KEY (`categoryID`) REFERENCES `category` (`categoryID`) ON DELETE SET NULL ON UPDATE CASCADE;

ALTER TABLE `wishlist`
  ADD CONSTRAINT `fk_wishlist_product` FOREIGN KEY (`productID`) REFERENCES `product` (`productID`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_wishlist_user` FOREIGN KEY (`userID`) REFERENCES `user` (`userID`) ON DELETE CASCADE ON UPDATE CASCADE;

SET FOREIGN_KEY_CHECKS = 1;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
