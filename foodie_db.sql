-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 01, 2026 at 08:58 AM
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
-- Database: `foodie_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `food_id` int(11) NOT NULL,
  `quantity` int(11) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `feedback`
--

CREATE TABLE `feedback` (
  `id` int(11) NOT NULL,
  `user_name` varchar(100) DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `food_items`
--

CREATE TABLE `food_items` (
  `id` int(11) NOT NULL,
  `name` varchar(150) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `image` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `stock` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `food_items`
--

INSERT INTO `food_items` (`id`, `name`, `price`, `image`, `created_at`, `stock`) VALUES
(1, 'Hyderabadi Mutton Biryani', 300.00, 'https://vismaifood.com/storage/app/uploads/public/980/eb9/ed6/thumb__1200_0_0_0_auto.jpg', '2026-05-25 07:17:54', 29),
(2, 'Cheese Burger', 150.00, 'https://imagesvs.oneindia.com/webp/img/2025/09/cheeseburger_1756949480980-1200x675.jpg', '2026-05-25 07:17:54', 30),
(3, 'BBQ Chicken Pizza', 250.00, 'https://hips.hearstapps.com/hmg-prod/images/bbq-pizza-318-1547837614.jpg?crop=1.00xw:0.752xh;0,0.147xh&resize=640:*', '2026-05-25 07:17:54', 30),
(4, 'Tiffins - Benne Masala Dosa', 80.00, 'https://www.neehees.com/wp-content/uploads/2025/12/Butter-Meets-Batter_-Why-Benne-Dosa-Tastes-So-Different-from-Regular-Dosa.webp', '2026-05-25 07:17:54', 30),
(5, '2 Scoops Ice Cream(Any Flavour)', 70.00, 'https://www.ktchnrebel.com/wp-content/smush-webp/2026/03/Various_coloured_ice_cream_shutterstock_1678666684.jpg.webp', '2026-05-25 07:17:54', 30),
(6, 'Butter Naan(Roti)', 40.00, 'https://i.ytimg.com/vi/H3tW-UFSojU/hq720.jpg', '2026-05-25 07:17:54', 30),
(7, 'Paneer Butter Masala(Curry)', 180.00, 'https://celloindia.co.in/cdn/shop/articles/09e4acfe3778136b196f0202b45f49d5_60e19218-7883-44c2-987f-76a01e6f3606_394x.jpg?v=1739959151', '2026-05-25 07:17:54', 30),
(8, 'Chicken Shawarma', 200.00, 'https://insanelygoodrecipes.com/wp-content/uploads/2024/07/Chicken-Shawarma-3-480x270.jpg', '2026-05-25 07:17:54', 29),
(9, 'South Indian Meals(Veg)', 150.00, 'https://media.assettype.com/homegrown/import/book/kuhwlbayxs-1533040300.jpg?w=1200&h=675&auto=format%2Ccompress&fit=max&enlarge=true', '2026-05-25 07:17:54', 30),
(10, 'North Indian Thali/Meals(Veg)', 200.00, 'https://static.vecteezy.com/system/resources/thumbnails/048/815/860/small/delicious-indian-thali-featuring-diverse-dishes-served-on-a-traditional-metal-platter-free-photo.jpeg', '2026-05-25 07:17:54', 30),
(11, 'Desserts - Gulab Jamun(2Pcs)', 60.00, 'https://spicemantra.kz/wp-content/uploads/2024/10/gulab-jamun-1.png', '2026-05-25 07:17:54', 29),
(12, 'Cool Drinks(500 ml)', 50.00, 'https://static.vecteezy.com/system/resources/thumbnails/040/174/391/small/ai-generated-pictures-of-delicious-and-beautiful-drinks-photo.jpg', '2026-05-25 07:17:54', 30),
(13, 'South Indian Meals(Non-Veg)', 250.00, 'https://b.zmtcdn.com/data/pictures/1/21526121/cf8072951603110ba6ef61ae968273bd.jpg?fit=around|960:500&crop=960:500;*,*', '2026-05-25 07:17:54', 30),
(14, 'Veg Momos', 180.00, 'https://5.imimg.com/data5/SELLER/Default/2025/12/566396729/TH/GT/XP/159827874/veg-momos-500x500.jpg', '2026-05-25 07:17:54', 30),
(15, 'North Indian Thali/Meals(Non Veg)', 250.00, 'https://img.magnific.com/free-photo/grilled-beef-taco-flatbread-with-guacamole-generated-by-ai_188544-39855.jpg?semt=ais_hybrid&w=740&q=80', '2026-05-25 07:17:54', 30),
(16, 'Salad', 120.00, 'https://www.tasteofhome.com/wp-content/uploads/2018/01/Festive-Tossed-Salad-with-Feta_EXPS_HCA21_21630_B01_29_7b.jpg', '2026-05-25 07:17:54', 30),
(17, 'Creamy Cheese Pasta', 200.00, 'https://i.ytimg.com/vi/59MLBKCOiMs/hq720.jpg', '2026-05-25 07:17:54', 30),
(18, 'Samosa', 30.00, 'https://img.freepik.com/premium-photo/setchum-horiyat-samosa-with-green-red-chutney_961875-391379.jpg?semt=ais_hybrid&w=740&q=80', '2026-05-25 07:17:54', 30),
(19, 'Desserts - Assorted Indian Sweets', 200.00, 'https://tiimg.tistatic.com/fp/1/008/566/sweets-405.jpg', '2026-05-25 07:17:54', 30),
(20, 'Desserts - Chocolate piece cake', 80.00, 'https://static.vecteezy.com/system/resources/previews/058/208/681/non_2x/a-piece-of-cake-with-chocolate-frosting-and-berries-free-png.png', '2026-05-25 07:17:54', 30),
(21, 'Margherita Pizza', 120.00, 'https://static.vecteezy.com/system/resources/previews/068/978/403/non_2x/classic-margherita-pizza-with-melted-mozzarella-fresh-basil-and-rich-tomato-sauce-served-on-wooden-board-perfect-for-sharing-and-enjoying-photo.jpeg', '2026-05-25 07:17:54', 30),
(22, 'Tiffins - Masala Dosa', 70.00, 'https://www.yummyfoodrecipes.com/resources/picture/org/Karnataka-Style-Masala-Dosa.jpg', '2026-05-25 07:17:54', 30),
(23, 'Tiffins - Idly(3) Vada(1)', 50.00, 'https://www.shutterstock.com/image-photo/idli-vada-sambar-sambhar-called-260nw-2478952869.jpg', '2026-05-25 07:17:54', 30),
(24, 'Milkshakes(Any Flavour)', 100.00, 'https://www.biggerbolderbaking.com/wp-content/uploads/2015/05/BBB71-Homemade-Ice-Cream-Milkshakes-Thumbnail-v.1.jpg', '2026-05-25 07:17:54', 30),
(25, 'Tandoori Chicken', 250.00, 'https://www.kitchensanctuary.com/wp-content/uploads/2025/07/Tandoori-Chicken-Square-FS.jpg', '2026-05-25 07:17:54', 30),
(26, 'Veg Biryani', 280.00, 'https://t3.ftcdn.net/jpg/08/20/09/82/360_F_820098215_2qzEzzDTRg699Tc9dELKK5MIgEhHW3Ek.jpg', '2026-05-25 07:17:54', 30),
(27, 'Paneer Tikka', 250.00, 'https://carveyourcraving.com/wp-content/uploads/2021/10/paneer-tikka-skewers.jpg', '2026-05-25 07:17:54', 30),
(28, 'Grilled Veg Sandwich', 100.00, 'https://wiproappliances.com/cdn/shop/articles/Veg_grilled_cheese_sandwich_92583fb2-2448-4063-b283-ede233477cbc.jpg?v=1764831676', '2026-05-25 07:17:54', 30),
(29, 'French Fries', 150.00, 'https://images.themodernproper.com/production/posts/2022/Homemade-French-Fries_8.jpg?w=1200&h=1200&q=60&fm=jpg&fit=crop&dm=1662474181&s=15046582e76b761a200998df2dcad0fd', '2026-05-25 07:17:54', 30),
(30, 'Chicken Burger', 200.00, 'https://cdn.shopify.com/s/files/1/0091/0593/2324/files/Crispy_Chicken_Burger.jpg?v=1738966274', '2026-05-25 07:17:54', 30),
(31, 'Chicken Biryani', 300.00, 'https://authenticroyal.com/wp-content/uploads/2024/05/How-to-Make-Chicken-Biryani-Video.jpg', '2026-05-25 07:17:54', 30),
(32, 'Spicy paneer pizza', 250.00, 'https://cdn.uengage.io/uploads/59252/image-158651-1744185271.jpeg', '2026-05-25 07:17:54', 30),
(33, 'Chicken Nuggets', 200.00, 'https://static.toiimg.com/thumb/83114901.cms?imgsize=1443171&width=800&height=800', '2026-05-25 07:17:54', 30),
(34, 'Paneer Biryani', 300.00, 'https://www.foodiaq.com/wp-content/uploads/2024/10/Paneer-Makhani-Biryani.jpg', '2026-05-25 07:17:54', 30),
(35, 'Mushroom Biryani', 300.00, 'https://images.tv9telugu.com/wp-content/uploads/2024/07/mushroom-biryani.jpg', '2026-05-25 07:17:54', 30),
(36, 'Cold Coffee', 120.00, 'https://static.vecteezy.com/system/resources/thumbnails/034/221/893/small/pumpkin-spice-latte-iced-coffee-background-generative-ai-photo.jpg', '2026-05-25 07:17:54', 30),
(37, 'Veg Spring Roll', 180.00, 'https://newspanda.in/5/Blogs/7th-may-nncwch.png', '2026-05-25 07:17:54', 30),
(38, 'Desserts - Donuts', 100.00, 'https://i0.wp.com/simplybeautifuleating.com/wp-content/uploads/2024/04/8DDC2C3A-2627-44AB-A3AB-D2DB356BA7A62015-06-02_17-58-00_010-2023-11-09T15_19_31.176-1.jpeg?resize=1290%2C1613&ssl=1', '2026-05-25 07:17:54', 30),
(39, 'Veg Noodles', 90.00, 'https://bitesofindiaevan.com/wp-content/uploads/2024/11/veg-schezwan-hakka-noodles.png', '2026-05-25 07:17:54', 30),
(40, 'Tomato Soup', 150.00, 'https://www.indianhealthyrecipes.com/wp-content/uploads/2022/11/tomato-soup-recipe-500x375.jpg', '2026-05-25 07:17:54', 30),
(41, 'Tiffins - Poori(3Pcs)', 60.00, 'https://www.restoranjaipurmahal.com/uploads/custom-images/Gallery-2024-10-04-07-14-10-2436.jpg', '2026-05-25 07:17:54', 30),
(42, 'Tiffins - Idiyappam', 80.00, 'https://i.ytimg.com/vi/o2a2U8J_L1o/maxresdefault.jpg', '2026-05-25 07:17:54', 30),
(43, 'Tiffins - Parotta', 80.00, 'https://media.istockphoto.com/id/1205482203/photo/kerala-parotta-popularly-known-as-paratha-or-porotta-is-a-delicacy-from-the-state-of-kerala.jpg?s=612x612&w=0&k=20&c=Yv6GQkzNErLM7NUA4q6S27FnFMT7yuC6RSCij5e2m0Y=\r\n', '2026-05-25 07:17:54', 30),
(44, 'Tiffins - Sambar Vada', 60.00, 'https://rakskitchen.net/wp-content/uploads/2015/09/21612188425_9e99fe4c53_z.jpg', '2026-05-25 07:17:54', 30),
(45, 'Potato Sticks(2Pcs)', 100.00, 'https://i.ytimg.com/vi/vkZktBIwolU/sddefault.jpg', '2026-05-25 07:17:54', 30),
(46, 'Mixed Veg Curry(Kurma)', 60.00, 'https://cakeworkorange.com/wp-content/uploads/2021/01/IP-Veg-Kurma.jpg', '2026-05-25 10:19:32', 30),
(47, 'Non-Veg Chicken Curry', 90.00, 'https://www.licious.in/blog/wp-content/uploads/2020/12/Chicken-Curry-recipe-750x750.jpg', '2026-05-25 10:19:32', 30),
(48, 'Non-Veg Mutton Curry', 100.00, 'https://www.licious.in/blog/wp-content/uploads/2023/02/shutterstock_2205168763-750x508.jpg', '2026-05-25 10:19:32', 30),
(49, 'Non-Veg Prawns Curry', 150.00, 'https://i.ytimg.com/vi/aAy3nW9SiPA/maxresdefault.jpg', '2026-05-25 10:19:32', 30),
(50, 'Non-Veg Fish Curry', 130.00, 'https://vismaifood.com/storage/app/uploads/public/daa/96d/7bc/thumb__1200_0_0_0_auto.jpg', '2026-05-25 10:19:32', 30),
(51, 'Palak Paneer(Curry)', 130.00, 'https://www.chefajaychopra.com/assets/img/recipe/1-1666433552palakpaneer1webp.webp', '2026-05-25 10:29:27', 30),
(52, 'Egg Curry(Curry)', 80.00, 'https://www.whiskaffair.com/wp-content/uploads/2020/04/Kerala-Style-Egg-Curry-2-1-1200x1800.jpg', '2026-05-25 10:29:27', 30),
(53, 'Tandoori Roti', 30.00, 'https://whatscooking.org.in/admin/uploads/product/54162Plain%20Roti%20(JPEG).jpg', '2026-05-25 10:29:27', 30),
(54, 'Rumali Roti', 20.00, 'https://img-cdn.publive.online/fit-in/1200x675/sanjeev-kapoor/media/post_banners/e596742cfb5ec75cc8dbfed50f6cf4bd79f8d508e76f44f1392fcbbdb7a97b9f.jpg', '2026-05-25 10:29:27', 30),
(55, 'Fish Fry', 120.00, 'https://i0.wp.com/callusytl.in/wp-content/uploads/2025/07/fish-fry.jpeg?fit=675%2C675&ssl=1', '2026-05-25 10:47:44', 30),
(56, 'Gobi Manchurian', 90.00, 'https://rainbowplantlife.com/wp-content/uploads/2022/02/Gobi-Manchurian-cover-photo-on-white-tile-1-of-1.jpg', '2026-05-25 10:47:44', 30),
(57, 'Chicken 65', 120.00, 'https://blogger.googleusercontent.com/img/b/R29vZ2xl/AVvXsEj_oV5C_1PijJpzmG8BvW1M7QYThQBvWl_GCYJE7VkZP7ITPVOTPsmhtjnzgmf5rI7Z0PCwTSVMehV6W71vN3_oqtnQrVLV8KzwAo_gnKyBQFx4v-RO3adf7aZZOyBmDrG_r_4yx7Nw3BYv/w1200-h630-p-k-no-nu/IMG_1471.JPG', '2026-05-25 10:47:44', 30),
(58, 'Fish Biryani', 300.00, 'https://cdn.fishry.com/product/FISH-BIRYANI-1-4f47efc-chickentikkainn.jpg', '2026-05-25 10:47:44', 30),
(59, 'Prawns Biryani', 320.00, 'https://png.pngtree.com/png-clipart/20240927/original/pngtree-cheese-prawn-biryani-png-image_16106670.png', '2026-05-25 10:47:44', 30),
(60, 'Egg Biryani', 290.00, 'https://media.istockphoto.com/id/651110156/photo/egg-biryani-served-with-yogurt-dip-on-a-clay-pot-selective-focus.jpg?s=612x612&w=0&k=20&c=ElJdGWDqulk9OtBQeFHNRvNckbhArSOJR7K17vMMtFc=', '2026-05-25 10:47:44', 30),
(61, 'Mushroom Curry', 120.00, 'https://www.thelastfoodblog.com/wp-content/uploads/2017/09/mushroom-curry-1.jpg', '2026-05-25 11:03:02', 30),
(62, 'Lemon Rice', 110.00, 'https://www.cookwithmanali.com/wp-content/uploads/2016/01/South-Indian-Lemon-Rice-Recipe-500x500.jpg', '2026-05-25 11:03:02', 30),
(63, 'Curd Rice', 100.00, 'https://www.indianveggiedelight.com/wp-content/uploads/2022/08/curd-rice-featured.jpg', '2026-05-25 11:03:02', 30),
(64, 'Chapathi', 15.00, 'https://i0.wp.com/ukonlinefoods.com/wp-content/uploads/2023/10/Chapati.jpg?fit=494%2C410&ssl=1', '2026-05-25 11:03:02', 30),
(65, 'Tomato Rice', 110.00, 'https://assets.bonappetit.com/photos/5f315fa5459e181dafb1c526/1:1/w_2560%2Cc_limit/HLY-FMC-Tomato-Rice-16x9.jpg', '2026-05-25 11:03:02', 30),
(66, 'Sambar Rice', 100.00, 'https://t4.ftcdn.net/jpg/04/97/27/31/360_F_497273126_pikW8XumWHbIQyQwU1wJkUIBCP4GOLMP.jpg', '2026-05-25 11:03:02', 30),
(67, 'White Rice', 60.00, 'https://img.taste.com.au/afuH24ol/w1200-h900-cfill-q80/taste/2025/10/fluffy-steamed-white-rice-with-chicken-218137-1.jpg', '2026-05-25 11:03:02', 30),
(68, 'Dal Makhani', 120.00, 'https://www.funfoodfrolic.com/wp-content/uploads/2023/04/Dal-Makhani-Blog-500x500.jpg', '2026-05-25 11:10:43', 30),
(69, 'Brinjal Curry', 90.00, 'https://myfoodstory.com/wp-content/uploads/2022/08/Stuffed-Brinjal-Curry-6.jpg', '2026-05-25 11:30:11', 30),
(70, 'Chana Masala(Curry)', 120.00, 'https://images.immediate.co.uk/production/volatile/sites/30/2020/08/chana-masala-fb809bc.jpg', '2026-05-25 11:30:11', 30),
(71, 'Corn Chaat', 60.00, 'https://static.toiimg.com/thumb/90217108.cms?imgsize=1619184&width=800&height=800', '2026-05-25 11:30:11', 30),
(72, 'Mutton Kebab', 200.00, 'https://www.awesomecuisine.com/wp-content/uploads/2009/10/Mutton-Seekh-Kebab.jpg', '2026-05-25 11:30:11', 30);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `total` decimal(10,2) NOT NULL,
  `status` varchar(50) NOT NULL DEFAULT 'Order Placed',
  `latitude` decimal(10,8) DEFAULT NULL,
  `longitude` decimal(11,8) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `payment_method` varchar(50) NOT NULL DEFAULT 'Cash on Delivery',
  `payment_status` varchar(50) NOT NULL DEFAULT 'Pending',
  `is_manual` tinyint(1) DEFAULT 0,
  `user_order_no` int(11) DEFAULT NULL,
  `preparing_at` timestamp NULL DEFAULT NULL,
  `out_for_delivery_at` timestamp NULL DEFAULT NULL,
  `delivered_at` timestamp NULL DEFAULT NULL,
  `order_type` varchar(20) DEFAULT 'Food',
  `delivery_boy_id` int(11) DEFAULT NULL,
  `payment_updated_at` timestamp NULL DEFAULT NULL,
  `discount_percent` int(11) DEFAULT 0,
  `discount_amount` decimal(10,2) DEFAULT 0.00,
  `discount` decimal(10,2) DEFAULT 0.00,
  `final_total` decimal(10,2) DEFAULT 0.00,
  `address` text DEFAULT NULL,
  `address_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `total`, `status`, `latitude`, `longitude`, `created_at`, `payment_method`, `payment_status`, `is_manual`, `user_order_no`, `preparing_at`, `out_for_delivery_at`, `delivered_at`, `order_type`, `delivery_boy_id`, `payment_updated_at`, `discount_percent`, `discount_amount`, `discount`, `final_total`, `address`, `address_id`) VALUES
(1, 1, 270.00, 'Delivered', NULL, NULL, '2026-06-01 05:58:49', 'ONLINE', 'Paid', 0, NULL, '2026-06-01 06:09:28', '2026-06-01 06:09:35', '2026-06-01 06:09:40', 'Food', NULL, NULL, 0, 0.00, 0.00, 270.00, NULL, 6),
(2, 1, 545.00, 'Delivered', NULL, NULL, '2026-06-01 06:12:21', 'ONLINE', 'Paid', 0, NULL, '2026-06-01 06:13:26', '2026-06-01 06:13:35', '2026-06-01 06:13:42', 'Food', NULL, NULL, 10, 54.50, 54.50, 490.00, NULL, 7),
(3, 1, 880.00, 'Delivered', NULL, NULL, '2026-06-01 06:15:06', 'COD', 'Paid', 0, NULL, '2026-06-01 06:15:45', '2026-06-01 06:16:05', '2026-06-01 06:16:07', 'Food', NULL, NULL, 10, 88.00, 88.00, 792.00, NULL, 6),
(4, 2, 560.00, 'Delivered', NULL, NULL, '2026-06-01 06:28:06', 'ONLINE', 'Paid', 0, NULL, '2026-06-01 06:51:15', '2026-06-01 06:51:19', '2026-06-01 06:51:25', 'Food', NULL, NULL, 10, 56.00, 56.00, 504.00, NULL, 8);

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `food_id` int(11) NOT NULL,
  `food_name` varchar(255) NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `food_id`, `food_name`, `quantity`, `price`, `created_at`) VALUES
(1, 1, 44, 'Tiffins - Sambar Vada', 1, 60.00, '2026-06-01 05:58:49'),
(2, 1, 53, 'Tandoori Roti', 1, 30.00, '2026-06-01 05:58:49'),
(3, 1, 68, 'Dal Makhani', 1, 120.00, '2026-06-01 05:58:49'),
(4, 1, 6, 'Butter Naan(Roti)', 1, 40.00, '2026-06-01 05:58:49'),
(5, 1, 54, 'Rumali Roti', 1, 20.00, '2026-06-01 05:58:49'),
(6, 2, 23, 'Tiffins - Idly(3) Vada(1)', 1, 50.00, '2026-06-01 06:12:21'),
(7, 2, 41, 'Tiffins - Poori(3Pcs)', 2, 60.00, '2026-06-01 06:12:21'),
(8, 2, 42, 'Tiffins - Idiyappam', 1, 80.00, '2026-06-01 06:12:21'),
(9, 2, 44, 'Tiffins - Sambar Vada', 1, 60.00, '2026-06-01 06:12:21'),
(10, 2, 43, 'Tiffins - Parotta', 1, 80.00, '2026-06-01 06:12:21'),
(11, 2, 64, 'Chapathi', 1, 15.00, '2026-06-01 06:12:21'),
(12, 2, 61, 'Mushroom Curry', 1, 120.00, '2026-06-01 06:12:21'),
(13, 2, 54, 'Rumali Roti', 1, 20.00, '2026-06-01 06:12:21'),
(14, 3, 4, 'Tiffins - Benne Masala Dosa', 1, 80.00, '2026-06-01 06:15:06'),
(15, 3, 34, 'Paneer Biryani', 1, 300.00, '2026-06-01 06:15:06'),
(16, 3, 40, 'Tomato Soup', 1, 150.00, '2026-06-01 06:15:06'),
(17, 3, 62, 'Lemon Rice', 1, 110.00, '2026-06-01 06:15:06'),
(18, 3, 68, 'Dal Makhani', 1, 120.00, '2026-06-01 06:15:06'),
(19, 3, 53, 'Tandoori Roti', 4, 30.00, '2026-06-01 06:15:06'),
(20, 4, 1, 'Hyderabadi Mutton Biryani', 1, 300.00, '2026-06-01 06:28:06'),
(21, 4, 8, 'Chicken Shawarma', 1, 200.00, '2026-06-01 06:28:06'),
(22, 4, 11, 'Desserts - Gulab Jamun(2Pcs)', 1, 60.00, '2026-06-01 06:28:06');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `password` varchar(255) NOT NULL,
  `address` text DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `state` varchar(100) DEFAULT NULL,
  `pincode` varchar(20) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `phone`, `password`, `address`, `city`, `state`, `pincode`, `created_at`) VALUES
(1, 'Pavi', 'pavi12@gmail.com', '6549873210', '$2y$10$lwAmsB0G5xiHOrjaEipuSuwsgK2AVtQf3lKxwZl3Dt79us4npz9yG', '', 'Hyderabad', 'Telangana', '500007', '2026-05-29 11:33:07'),
(2, 'Mouni', 'mouni123@gmail.com', '7539518246', '$2y$10$EPaPksKA.fe7wUrKVlITUOGnL9C7Hw1OkwysKCfeH3x9iU6AXqe.q', '', 'Hyderabad', 'Telangana', '500004', '2026-05-29 11:34:14');

-- --------------------------------------------------------

--
-- Table structure for table `user_addresses`
--

CREATE TABLE `user_addresses` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `label` varchar(50) NOT NULL,
  `address` text NOT NULL,
  `latitude` decimal(10,8) DEFAULT NULL,
  `longitude` decimal(11,8) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_addresses`
--

INSERT INTO `user_addresses` (`id`, `user_id`, `label`, `address`, `latitude`, `longitude`, `created_at`) VALUES
(6, 1, 'Home', '12, Shivam Road, Amberpet, Hyderabad', NULL, NULL, '2026-06-01 05:55:39'),
(7, 1, 'Work', 'NSTI W, Shivam Road, Hyderabad', NULL, NULL, '2026-06-01 05:56:05'),
(8, 2, 'Home', '14, Vidyanagar, Hyderabad', NULL, NULL, '2026-06-01 06:27:50');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `food_id` (`food_id`);

--
-- Indexes for table `feedback`
--
ALTER TABLE `feedback`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `food_items`
--
ALTER TABLE `food_items`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_created_at` (`created_at`),
  ADD KEY `idx_user_id` (`user_id`),
  ADD KEY `fk_address` (`address_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `food_id` (`food_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `phone` (`phone`);

--
-- Indexes for table `user_addresses`
--
ALTER TABLE `user_addresses`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=171;

--
-- AUTO_INCREMENT for table `feedback`
--
ALTER TABLE `feedback`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `food_items`
--
ALTER TABLE `food_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=73;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `user_addresses`
--
ALTER TABLE `user_addresses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `cart`
--
ALTER TABLE `cart`
  ADD CONSTRAINT `cart_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `cart_ibfk_2` FOREIGN KEY (`food_id`) REFERENCES `food_items` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `fk_address` FOREIGN KEY (`address_id`) REFERENCES `user_addresses` (`id`),
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`food_id`) REFERENCES `food_items` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
