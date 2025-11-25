-- phpMyAdmin SQL Dump
-- version 3.2.0.1
-- http://www.phpmyadmin.net
--
-- المزود: localhost
-- أنشئ في: 15 أبريل 2025 الساعة 20:30
-- إصدارة المزود: 5.1.36
--  PHP إصدارة: 5.3.0

SET SQL_MODE="NO_AUTO_VALUE_ON_ZERO";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8 */;

--
-- قاعدة البيانات: `mystore`
--

-- --------------------------------------------------------

--
-- بنية الجدول `admin_table`
--

CREATE TABLE IF NOT EXISTS `admin_table` (
  `admin_id` int(11) NOT NULL AUTO_INCREMENT,
  `admin_name` varchar(100) NOT NULL,
  `admin_email` varchar(200) NOT NULL,
  `admin_password` varchar(255) NOT NULL,
  PRIMARY KEY (`admin_id`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 AUTO_INCREMENT=9 ;

--
-- إرجاع أو إستيراد بيانات الجدول `admin_table`
--

INSERT INTO `admin_table` (`admin_id`, `admin_name`, `admin_email`, `admin_password`) VALUES
(1, 'mmm', 'mohammeda@nn', '81dc9bdb52d04dc20036dbd8313ed055'),
(2, 'mohammed', 'mohammed@gmail.com', '1234'),
(3, 'admin', 'admin@gmail.com', '21232f297a57a5a743894a0e4a801fc3'),
(4, 'admin', 'mohammed@gmail.com', '21232f297a57a5a743894a0e4a801fc3'),
(5, 'admin', 'mohammed@gmail.com', '21232f297a57a5a743894a0e4a801fc3'),
(6, 'ali', 'ali@gmail.com', '4dd6e6f46c1a8123dd64131880cf0009'),
(7, 'a', 'a@gmail.com', '81dc9bdb52d04dc20036dbd8313ed055'),
(8, 'n', 'nohammed@gmail.com', '81dc9bdb52d04dc20036dbd8313ed055');

-- --------------------------------------------------------

--
-- بنية الجدول `brands`
--

CREATE TABLE IF NOT EXISTS `brands` (
  `brands_id` int(11) NOT NULL AUTO_INCREMENT,
  `brands_title` varchar(100) NOT NULL,
  PRIMARY KEY (`brands_id`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 AUTO_INCREMENT=12 ;

--
-- إرجاع أو إستيراد بيانات الجدول `brands`
--

INSERT INTO `brands` (`brands_id`, `brands_title`) VALUES
(3, 'موز'),
(6, 'تفاح'),
(11, 'ipone');

-- --------------------------------------------------------

--
-- بنية الجدول `cart_details`
--

CREATE TABLE IF NOT EXISTS `cart_details` (
  `product_id` int(11) NOT NULL,
  `ip_address` varchar(255) NOT NULL,
  `quantity` int(100) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

--
-- إرجاع أو إستيراد بيانات الجدول `cart_details`
--

INSERT INTO `cart_details` (`product_id`, `ip_address`, `quantity`) VALUES
(10, '127.0.0.1', 0);

-- --------------------------------------------------------

--
-- بنية الجدول `categories`
--

CREATE TABLE IF NOT EXISTS `categories` (
  `category_id` int(11) NOT NULL AUTO_INCREMENT,
  `category_title` varchar(100) NOT NULL,
  PRIMARY KEY (`category_id`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 AUTO_INCREMENT=26 ;

--
-- إرجاع أو إستيراد بيانات الجدول `categories`
--

INSERT INTO `categories` (`category_id`, `category_title`) VALUES
(25, 'الالكترونيات'),
(24, 'فواكة');

-- --------------------------------------------------------

--
-- بنية الجدول `contact_messages`
--

CREATE TABLE IF NOT EXISTS `contact_messages` (
  `contact_id` int(11) NOT NULL AUTO_INCREMENT,
  `contact_name` int(100) NOT NULL,
  `contact_email` int(100) NOT NULL,
  `message` varchar(25) NOT NULL,
  PRIMARY KEY (`contact_id`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 AUTO_INCREMENT=26 ;

--
-- إرجاع أو إستيراد بيانات الجدول `contact_messages`
--

INSERT INTO `contact_messages` (`contact_id`, `contact_name`, `contact_email`, `message`) VALUES
(1, 0, 0, 'bbb'),
(2, 0, 0, 'bbb'),
(3, 0, 0, 'bbb'),
(4, 0, 0, 'bbb'),
(5, 0, 0, 'bbb'),
(6, 0, 0, 'bbb'),
(7, 0, 0, 'bbb'),
(8, 0, 0, 'bbb'),
(9, 0, 0, 'bbb'),
(10, 0, 0, 'bbb'),
(11, 0, 0, 'bbb'),
(12, 0, 0, 'bbb'),
(13, 0, 0, 'bbb'),
(14, 0, 0, '123'),
(15, 0, 0, '123'),
(16, 0, 0, '123'),
(17, 0, 0, '123'),
(18, 0, 0, '123'),
(19, 0, 0, '123'),
(20, 0, 0, '123'),
(21, 0, 0, 'mmm'),
(22, 0, 0, 'aaa'),
(23, 0, 0, 'mm'),
(24, 0, 0, 'mm'),
(25, 0, 0, 'nnn');

-- --------------------------------------------------------

--
-- بنية الجدول `orders_pending`
--

CREATE TABLE IF NOT EXISTS `orders_pending` (
  `order-id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `invoice_number` int(255) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(255) NOT NULL,
  `order_status` varchar(255) NOT NULL,
  PRIMARY KEY (`order-id`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 AUTO_INCREMENT=10 ;

--
-- إرجاع أو إستيراد بيانات الجدول `orders_pending`
--

INSERT INTO `orders_pending` (`order-id`, `user_id`, `invoice_number`, `product_id`, `quantity`, `order_status`) VALUES
(1, 6, 834083955, 10, 1, 'pending'),
(2, 6, 646796268, 7, 1, 'pending'),
(3, 6, 1393769201, 10, 1, 'pending'),
(4, 6, 440786747, 10, 1, 'pending'),
(5, 6, 1955101743, 10, 1, 'pending'),
(6, 6, 1192942525, 10, 1, 'pending'),
(7, 6, 1121484112, 10, 1, 'pending'),
(8, 6, 583878540, 10, 1, 'pending'),
(9, 6, 779090919, 7, 1, 'pending');

-- --------------------------------------------------------

--
-- بنية الجدول `products`
--

CREATE TABLE IF NOT EXISTS `products` (
  `product_id` int(11) NOT NULL AUTO_INCREMENT,
  `product_title` varchar(100) NOT NULL,
  `product_description` varchar(255) NOT NULL,
  `product_keywords` varchar(255) NOT NULL,
  `category_id` int(11) NOT NULL,
  `brands_id` int(11) NOT NULL,
  `product_image1` varchar(255) NOT NULL,
  `product_image2` varchar(255) NOT NULL,
  `product_image3` varchar(255) NOT NULL,
  `product_price` varchar(100) NOT NULL,
  `date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `status` varchar(100) NOT NULL,
  PRIMARY KEY (`product_id`),
  UNIQUE KEY `product_id` (`product_id`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 AUTO_INCREMENT=13 ;

--
-- إرجاع أو إستيراد بيانات الجدول `products`
--

INSERT INTO `products` (`product_id`, `product_title`, `product_description`, `product_keywords`, `category_id`, `brands_id`, `product_image1`, `product_image2`, `product_image3`, `product_price`, `date`, `status`) VALUES
(10, 'تفاح', 'تفاح', 'تفاح', 24, 6, 'appile.jpg', 'appile.jpg', 'appile.jpg', '100', '2025-04-15 19:31:28', ' true'),
(7, 'phone', 'phone', '4', 25, 11, 'iphone.jpg', 'iphone.jpg', 'admin.jpg', '122', '2025-04-15 19:33:37', ' true'),
(11, 'موز', 'موز', 'موز', 24, 3, 'p.jpg', 'p.jpg', 'p.jpg', '100', '2025-04-15 19:32:13', ' true');

-- --------------------------------------------------------

--
-- بنية الجدول `user_orders`
--

CREATE TABLE IF NOT EXISTS `user_orders` (
  `order_id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `amount_due` int(255) NOT NULL,
  `invoice_number` int(255) NOT NULL,
  `total_products` int(255) NOT NULL,
  `order_date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `order_status` varchar(255) NOT NULL,
  PRIMARY KEY (`order_id`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 AUTO_INCREMENT=52 ;

--
-- إرجاع أو إستيراد بيانات الجدول `user_orders`
--

INSERT INTO `user_orders` (`order_id`, `user_id`, `amount_due`, `invoice_number`, `total_products`, `order_date`, `order_status`) VALUES
(49, 6, 100, 1121484112, 1, '2025-04-15 19:29:20', 'pending'),
(51, 6, 122, 779090919, 1, '2025-04-15 22:40:27', 'pending'),
(13, 1, 122, 1937417926, 2, '2025-04-13 19:22:18', 'Complete'),
(6, 1, 11, 915931128, 1, '2025-04-15 04:32:15', 'Complete'),
(7, 1, 11, 2137067027, 1, '2025-04-09 22:33:24', 'pending'),
(8, 1, 11, 2112747561, 1, '2025-04-10 14:42:34', 'pending'),
(9, 1, 12, 1750453372, 1, '2025-04-10 14:43:09', 'pending'),
(10, 1, 23, 1336352532, 2, '2025-04-10 14:46:10', 'pending'),
(11, 1, 400, 1366806855, 2, '2025-04-12 16:12:33', 'pending'),
(12, 1, 200, 263416347, 1, '2025-04-12 16:20:59', 'pending'),
(14, 1, 11, 1604765638, 1, '2025-04-12 19:53:23', 'pending'),
(15, 1, 11, 445301164, 1, '2025-04-12 19:55:13', 'pending'),
(16, 1, 11, 263495382, 1, '2025-04-12 20:32:14', 'pending'),
(17, 1, 133, 954183968, 2, '2025-04-12 20:34:35', 'pending'),
(26, 1, 200, 1124365360, 2, '2025-04-14 15:21:34', 'pending'),
(50, 6, 100, 583878540, 1, '2025-04-15 22:16:40', 'pending'),
(19, 1, 122, 531669189, 1, '2025-04-12 21:09:21', 'pending'),
(20, 1, 0, 2114918574, 0, '2025-04-12 21:15:02', 'pending'),
(21, 1, 622, 411024229, 2, '2025-04-13 19:20:13', 'pending'),
(22, 1, 122, 328891385, 1, '2025-04-13 19:21:39', 'pending'),
(23, 1, 0, 1894841124, 0, '2025-04-13 19:22:40', 'pending'),
(24, 1, 0, 966297874, 0, '2025-04-13 19:24:06', 'pending'),
(25, 1, 122, 1583942234, 1, '2025-04-13 19:30:47', 'pending'),
(28, 1, 100, 50218811, 1, '2025-04-14 19:04:05', 'pending'),
(29, 1, 100, 1737399146, 1, '2025-04-14 22:27:49', 'pending'),
(30, 1, 100, 1973638854, 1, '2025-04-14 22:35:12', 'pending'),
(31, 1, 100, 3416997, 1, '2025-04-14 23:08:12', 'pending'),
(32, 1, 100, 813711431, 1, '2025-04-14 23:21:57', 'pending'),
(33, 1, 100, 599891977, 1, '2025-04-14 23:40:14', 'pending'),
(34, 1, 100, 908711120, 1, '2025-04-15 01:45:30', 'pending'),
(35, 1, 100, 1286988556, 1, '2025-04-15 01:51:36', 'pending'),
(36, 1, 122, 947281707, 1, '2025-04-15 01:52:23', 'pending'),
(37, 1, 100, 2010529276, 1, '2025-04-15 01:58:10', 'pending'),
(38, 1, 100, 725330724, 1, '2025-04-15 02:17:31', 'pending'),
(39, 1, 100, 1639988001, 1, '2025-04-15 02:18:56', 'pending'),
(40, 1, 100, 314665467, 1, '2025-04-15 02:35:11', 'pending'),
(41, 1, 100, 1136626014, 1, '2025-04-15 03:53:34', 'pending'),
(42, 1, 0, 1725442396, 0, '2025-04-15 03:53:40', 'pending'),
(43, 6, 100, 834083955, 1, '2025-04-15 04:37:46', 'Complete'),
(44, 6, 122, 646796268, 1, '2025-04-15 15:22:34', 'Complete'),
(45, 6, 100, 1393769201, 1, '2025-04-15 15:27:53', 'Complete'),
(46, 6, 100, 440786747, 1, '2025-04-15 16:40:35', 'Complete'),
(47, 6, 100, 1955101743, 1, '2025-04-15 16:38:12', 'pending'),
(48, 6, 100, 1192942525, 1, '2025-04-15 16:40:10', 'Complete');

-- --------------------------------------------------------

--
-- بنية الجدول `user_payments`
--

CREATE TABLE IF NOT EXISTS `user_payments` (
  `payment_id` int(11) NOT NULL AUTO_INCREMENT,
  `order_id` int(11) NOT NULL,
  `invoice_number` int(11) NOT NULL,
  `amount` int(11) NOT NULL,
  `payment_mode` varchar(255) NOT NULL,
  `date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`payment_id`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 AUTO_INCREMENT=16 ;

--
-- إرجاع أو إستيراد بيانات الجدول `user_payments`
--

INSERT INTO `user_payments` (`payment_id`, `order_id`, `invoice_number`, `amount`, `payment_mode`, `date`) VALUES
(4, 3, 759969990, 22, 'Select payment mode', '2025-04-09 21:40:54'),
(6, 2, 1052489984, 48, 'Select payment mode', '2025-04-12 19:53:44'),
(11, 43, 834083955, 100, 'paypal', '2025-04-15 04:37:46'),
(12, 44, 646796268, 122, 'UPI', '2025-04-15 15:22:34');

-- --------------------------------------------------------

--
-- بنية الجدول `user_table`
--

CREATE TABLE IF NOT EXISTS `user_table` (
  `user_id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(100) NOT NULL,
  `user_email` varchar(100) NOT NULL,
  `user_password` varchar(255) NOT NULL,
  `user_image` varchar(255) NOT NULL,
  `user_ip` varchar(100) NOT NULL,
  `user_address` varchar(255) NOT NULL,
  `user_mobile` varchar(20) NOT NULL,
  PRIMARY KEY (`user_id`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 AUTO_INCREMENT=10 ;

--
-- إرجاع أو إستيراد بيانات الجدول `user_table`
--

INSERT INTO `user_table` (`user_id`, `username`, `user_email`, `user_password`, `user_image`, `user_ip`, `user_address`, `user_mobile`) VALUES
(6, 'mohammed', 'mohammed@gmail.coma', '81dc9bdb52d04dc20036dbd8313ed055', 'Users.jpg', '127.0.0.1', 'amran', '1234'),
(5, 'mohanned', 'mohanned12@gmail.com', '81dc9bdb52d04dc20036dbd8313ed055', 'add.jpg', '127.0.0.1', 'amran', '12341234');
