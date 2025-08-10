-- phpMyAdmin SQL Dump
-- version 4.8.4
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Sep 02, 2023 at 09:10 AM
-- Server version: 5.7.24
-- PHP Version: 7.2.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `fbdb`
--

-- --------------------------------------------------------

--
-- Table structure for table `addtocarts`
--

DROP TABLE IF EXISTS `addtocarts`;
CREATE TABLE IF NOT EXISTS `addtocarts` (
  `cartId` int(5) NOT NULL AUTO_INCREMENT,
  `proId` int(5) NOT NULL,
  `userId` int(5) NOT NULL,
  `qty` int(5) NOT NULL,
  PRIMARY KEY (`cartId`)
) ENGINE=InnoDB AUTO_INCREMENT=129 DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `addtocarts`
--

INSERT INTO `addtocarts` (`cartId`, `proId`, `userId`, `qty`) VALUES
(4, 25, 2, 5),
(5, 28, 2, 1),
(8, 26, 2, 1),
(9, 26, 2, 1),
(11, 26, 2, 1),
(12, 26, 2, 1),
(13, 26, 2, 1),
(14, 26, 2, 1),
(15, 26, 2, 1),
(16, 26, 2, 1),
(17, 26, 2, 1),
(18, 26, 2, 1),
(19, 26, 2, 1),
(20, 26, 2, 1),
(21, 26, 2, 1),
(22, 26, 2, 1),
(23, 26, 2, 1),
(24, 26, 2, 1),
(26, 17, 2, 1),
(29, 17, 2, 1),
(30, 17, 2, 1),
(31, 9, 2, 1),
(32, 9, 2, 1),
(33, 9, 2, 1),
(34, 9, 2, 1),
(35, 9, 2, 1),
(36, 9, 2, 1),
(37, 9, 2, 1),
(38, 9, 2, 1),
(39, 9, 2, 1),
(40, 9, 2, 1),
(41, 9, 2, 1),
(42, 9, 2, 1),
(58, 9, 2, 1),
(59, 9, 2, 1),
(60, 9, 2, 1),
(61, 22, 2, 1),
(62, 13, 2, 4),
(70, 16, 5, 15),
(102, 10, 5, 1),
(103, 13, 5, 1),
(106, 10, 2, 1),
(107, 14, 2, 1),
(128, 6, 6, 1);

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

DROP TABLE IF EXISTS `admins`;
CREATE TABLE IF NOT EXISTS `admins` (
  `adminId` int(5) NOT NULL AUTO_INCREMENT,
  `adminName` varchar(50) NOT NULL,
  `emailId` varchar(50) NOT NULL,
  `adminPass` varchar(10) NOT NULL,
  PRIMARY KEY (`adminId`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`adminId`, `adminName`, `emailId`, `adminPass`) VALUES
(1, 'Admin', 'admin@gmail.com', 'admin');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

DROP TABLE IF EXISTS `categories`;
CREATE TABLE IF NOT EXISTS `categories` (
  `catId` int(5) NOT NULL AUTO_INCREMENT,
  `catName` varchar(50) NOT NULL,
  PRIMARY KEY (`catId`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`catId`, `catName`) VALUES
(1, 'Fruits'),
(2, 'Vegetables');

-- --------------------------------------------------------

--
-- Table structure for table `orderitems`
--

DROP TABLE IF EXISTS `orderitems`;
CREATE TABLE IF NOT EXISTS `orderitems` (
  `odrId` int(11) NOT NULL,
  `proId` int(11) NOT NULL,
  `qty` int(11) NOT NULL,
  `price` int(11) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `orderitems`
--

INSERT INTO `orderitems` (`odrId`, `proId`, `qty`, `price`) VALUES
(1, 3, 3, 35),
(2, 6, 8, 180),
(2, 15, 1, 122),
(3, 14, 49, 1022),
(3, 15, 13, 122),
(4, 9, 1, 1500),
(4, 9, 1, 1500),
(4, 3, 1, 35),
(4, 6, 1, 180),
(5, 1, 1, 175),
(5, 2, 7, 130),
(5, 6, 2, 180),
(5, 4, 1, 33);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

DROP TABLE IF EXISTS `orders`;
CREATE TABLE IF NOT EXISTS `orders` (
  `odrId` int(5) NOT NULL AUTO_INCREMENT,
  `userId` int(5) NOT NULL,
  `odrAddress` mediumtext NOT NULL,
  `odrDate` date NOT NULL,
  `grandTotal` int(5) NOT NULL,
  `status` int(1) NOT NULL DEFAULT '0',
  PRIMARY KEY (`odrId`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`odrId`, `userId`, `odrAddress`, `odrDate`, `grandTotal`, `status`) VALUES
(1, 6, 'Chamunda park society limbdi', '2023-08-31', 95, 1),
(2, 6, 'botadplk oifopsdifopsd i ', '2023-08-31', 1406, 0),
(3, 4, 'limbdi', '2023-09-02', 46498, 1),
(4, 9, 'limbdi', '2023-09-02', 2894, 1),
(5, 6, 'botadplk oifopsdifopsd i ', '2023-09-02', 1330, 0);

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

DROP TABLE IF EXISTS `products`;
CREATE TABLE IF NOT EXISTS `products` (
  `proId` int(5) NOT NULL AUTO_INCREMENT,
  `proName` varchar(50) NOT NULL,
  `proImage` varchar(50) DEFAULT NULL,
  `proDesc` mediumtext NOT NULL,
  `proPrice` int(5) NOT NULL,
  `proWeight` int(5) NOT NULL,
  `catId` int(5) NOT NULL,
  PRIMARY KEY (`proId`)
) ENGINE=InnoDB AUTO_INCREMENT=22 DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`proId`, `proName`, `proImage`, `proDesc`, `proPrice`, `proWeight`, `catId`) VALUES
(1, 'Orange ', 'orange.png', 'Oranges are a favourite snack for many people. They can be eaten out-of-hand or used as a garnish. Besides orange juices, which are very popular worldwide, there are many other culinary uses of oranges. Oranges can be made into jams, marmalades, and preserves with the addition of sugar. They may also be used in salads, desserts, ice creams, sorbets, and savoury dishes. So, go ahead, buy Orange Imported 1 kg online now!', 175, 1, 1),
(2, 'Pineapple ', 'pineapple.png', 'Pineapples have a tough rind made up of hexagonal units and a fibrous, juicy flesh which may be yellow to white in color. Pineapple fruit is commonly eaten fresh or it may be cooked in a variety of dishes. Pineapple may also be canned or used to produce juice. Buy Pineapple 1 kg  online now.\r\n', 130, 1, 1),
(3, 'Watermelon ', 'watermelon.png', 'This summer, get creative with your Watermelon! While cutting the Watermelon into thick slices and serving it with salt is the standard way to eat Watermelon, but there are plenty of other options for getting creative with this sweet and hydrating fruit. Try a refreshing and unexpected pairing like Watermelon and salty feta cheese in a salad. Make some chilled soup using fresh Watermelon or pick up a frozen smoothie to keep you cool. So, go ahead, buy Watermelon 1 kg online now!', 35, 1, 1),
(4, 'Musk Melon', 'musk-melon.png', 'Musk Melon has ribbed, netted, or smooth skin. Its outer skin is usually off-white or yellow in the shade while it is peach in colour from the inside and has many seeds in between. It has a sweet, musky taste and high sugar content that lingers on the tongue for a long time. Fully ripen Musk Melon offers a juicy, smooth, and sweet taste. It also has a high water content, which makes you feel full after having the fruit. So go ahead and buy Musk Melon 1 kg today', 33, 1, 1),
(5, 'Mosambi ', 'mosambi.png', 'The Sweet Lime or Mosambi is a tropical citrus fruit native to India. Mosambi is a round citrus fruit with finely-textured skins that are yellowish-orange in colour, just like their pulp. It has a delightful fragrance and delicately sweet taste. Its bright green and smooth skin and knobbly shape are the most recognizable characteristics of this fruit. Mosambi can be used to add a sweet citrusy flavour to salads, soups, curries, seafood stews and more. Ideal for making drinks, cakes, puddings and desserts, cakes, jams and jellies, pies and ice creams. They can also be eaten as a snack - just peel and enjoy. So, go ahead, buy Mosambi 1 kg online now!', 42, 1, 1),
(6, 'Pomegranate ', 'pomegranate1.png', 'Pomegranates belongs to the Berry family and has an upper skin thats thick and inedible. However, the tiny, juicy seeds inside are the ones that are edible and delicious. Buy Pomegranate 1 kg online now.', 180, 1, 1),
(7, 'Kiwi', 'kiwi.png', 'Kiwis are an extremely versatile fruit. On their own they make an excellent addition to your breakfast, not to mention that they very healthy for you! For a treat, top your kiwi with whipped cream and chopped nuts for a tasty dessert thats sure to please friends and family. Kiwi is also the perfect base for smoothies; just throw in some yogurt, fruit chunks, some honey, and some ice cubes for some delicious refreshment! So, go ahead, buy Kiwi 1 kg online now!', 200, 1, 1),
(8, 'Banana ', 'banana1.png', 'The banana may be a simple fruit, but its surprisingly versatile. The process of eating a banana is relatively simple. Buy it, peel it, and eat it- but there so much more to it than that! You can eat a banana in your cereal, or you can turn it into a smoothie. You can even grill, fry, or freeze it to create fun and delicious dishes. So, go ahead, buy Banana 1 kg online now.', 45, 1, 1),
(9, 'Blueberry Premium', 'blueberry.png', 'Blueberries are fantastically sweet in taste with a subtle hint of tanginess. The exciting bluish-purple-colored berries grow on shrubs in bunches. Blueberries are a rich source of Vitamin K and are known to be a Superfood. These berries receive their blue color from the powerful phytochemicals called Anthocyanin which make an excellent antioxidant. Rich Source of Vitamin K, Source of Vitamin C, Naturally free from Sodium, Naturally free from Fat. Store fruits in the refrigerator. So, go ahead, buy Blueberry Premium 1 kg online now. ', 1500, 1, 1),
(10, 'Pear Green', 'pears-green.png', 'Pear is excessively sweet fruit. Apart from Vitamin C, Pears are also known to be rich in Thiamin, Folate, Fiber, Potassium and Calcium. Buy Pear Green 1 kgonline now.', 90, 1, 1),
(11, 'Custard Apple', 'custard-apple.png', 'Custard apples have a somewhat deceiving name for this fruit that is not actually an apple at all, but instead a tropical tree fruit that has a sweet, creamy flesh that used in many recipes. While their sweet, creamy flesh can be eaten raw, custard apples also lend themselves well to baking and cooking. You can also use custard apples as a substitute for regular varieties of apples in your favourite recipes. So, go ahead, buy Custard Apple 1 kg online now!', 149, 1, 1),
(12, 'Dragonfruit', 'dragon-fruit.png', 'Dragon Fruit is a tropical fruit that has become popular because of its appealing look and nutrition. It originates from Mexico and Central America and is now grown worldwide. It is also known as Pitaya, Pitahaya and Strawberry Pear in different regions. It is rich in Proteins, Fiber, Magnesium, Calories, Vitamin C, Iron and Carbs. It also contains different types of Antioxidants like Betalains, Hydroxycinnamates and Flavonoids. Buy Dragonfruit per pc (Approx 280 g - 450 g) online now', 170, 1, 1),
(13, 'Apple', 'apple.png', 'Apples are delicious, nutritious, and fun to eat. Eat one for a satisfying snack when your in a hurry and eating on the go. You can add them to your cereal in the morning for a tasty crunch, or eat them after school or at work with a ploughman cheese and pickle sandwich. You can cook apples in a variety of ways, from baked in a crumble to making an apple pie. So, go ahead, buy Apple Indian 1 kg online now!', 199, 1, 1),
(14, 'Cherry Red', 'cherry.png', 'Red Cherries are excessively sweet, pleasingly tangy, and juicy. They offer a rich flavour that leaves a refreshing after-taste. They are heart-shaped and vibrantly deep maroon. They are firm on the outside and luscious on the inside.Red Cherries are a quintessential dessert ingredient and a healthy snacking choice. They are one of the most demanded and loved Cherries across the globe. They are a source of Vitamin C & Vitamin D. So, go ahead, buy Cherry Red 1 kg online now!', 1022, 1, 1),
(15, 'Grapes Red', 'grapes.png', 'Grapes Red Globe are moderately sweet and offer a subtle tang. They are plump, crunchy, juicy, and flavourful. Their pinkish-red to deep red wine coloured skin is attractive and crisp, while the flesh is firm. They are incredibly fleshy and seeded. Red Globe Grapes are one of the most satisfying table grape varieties. They are rich in Vitamin C & Vitamin D. They are consumed fresh, dried for raisins, and also used for juicing. So, go ahead, buy Grapes Red 1 kg online now!', 122, 1, 1),
(16, 'Papaya ', 'papaya.png', 'Papaya offers a sweet taste, great aroma and a melon-like flavour. It has a greenish-yellow rind that turns into complete yellow to yellow-orange when ripe. The flesh is vibrant orange to deep red, filled with tiny black inedible seeds. The fruit is oval to cylindrical. Papaya is very delicious and highly nutritious. It is a rich source of Vitamin A, Vitamin C and Vitamin D. It is also high in Folate and Selenium.', 59, 1, 1),
(17, 'Plum', 'plum.png', 'Plums offer a sweet taste, firm flesh, a very juicy texture and an exceptional flavour. Their skin is thin and shiny. They are strikingly red on the outside and lighter red to yellow on the inside. Plums are excellent for eating fresh out of hand. Red Plums contain many health essential nutrients. They are a source of Vitamin D and Vitamin K.', 300, 1, 1),
(18, 'Guava', 'guava.png', 'Guava offers a mild sweet taste with moderate acid. It has a sweet musky aroma with tropical notes of papaya, passion fruit, melon, and ripe pear. The outer skin of the Guava is light green to pale yellow, shiny and pebbled.Guava is a wholesome fruit broadly available in three varieties, pink to red-flesh, white flesh and yellow flesh. Guava Taiwan is a premium grade Guava from Maharashtra. It is indeed a delicious and nutritious variety that is a rich source of Vitamin C, Vitamin A & Dietary Fibre. It can be relished when ripe as well as in a slightly unripe stage too.', 65, 1, 1),
(19, 'Mango', 'demoimg.png', 'This is a mango', 60, 1, 1),
(21, 'Potato', 'potato-small.png', 'sdjlfo', 565, 1, 1);

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

DROP TABLE IF EXISTS `reviews`;
CREATE TABLE IF NOT EXISTS `reviews` (
  `reviewId` int(5) NOT NULL AUTO_INCREMENT,
  `proId` int(5) NOT NULL,
  `comment` mediumtext NOT NULL,
  `reviewDate` date NOT NULL,
  `userId` int(5) NOT NULL,
  PRIMARY KEY (`reviewId`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `reviews`
--

INSERT INTO `reviews` (`reviewId`, `proId`, `comment`, `reviewDate`, `userId`) VALUES
(1, 1, 'Banana is a very best for health', '2020-05-06', 1),
(2, 2, 'Ginger is a very best for health', '2000-06-18', 2),
(3, 3, 'This is a comment', '1999-12-15', 3);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `userId` int(5) NOT NULL AUTO_INCREMENT,
  `name` varchar(50) NOT NULL,
  `dob` date NOT NULL,
  `gender` varchar(50) NOT NULL,
  `mobileNo` bigint(15) NOT NULL,
  `address` mediumtext NOT NULL,
  `pass` varchar(10) NOT NULL,
  `emailId` varchar(50) NOT NULL,
  PRIMARY KEY (`userId`),
  UNIQUE KEY `mobileNo` (`mobileNo`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`userId`, `name`, `dob`, `gender`, `mobileNo`, `address`, `pass`, `emailId`) VALUES
(2, 'Chauhan yash', '2004-08-24', 'Male', 8156060143, 'limbdi', '123', 'yash@gmail.com'),
(3, 'Nikul Hirani', '2004-09-20', 'Male', 8153882575, 'limbdi', '123', 'nikul@gmail.com'),
(4, 'Vishal Hirani', '2005-07-30', 'Male', 9624076250, 'limbdi', '123', 'vishal@gmail.com'),
(5, 'Mitali Kathakiya', '2002-06-06', 'Female', 6353088888, 'Botad', '123', 'mitali@gmail.com'),
(6, 'DHURV KATHAKIYA ', '2006-04-11', 'Male', 77777758744, 'botadplk oifopsdifopsd i ', '123', 'dhurv@gmail.com'),
(8, 'kartik Dabhi', '5003-07-07', 'Male', 7777777777, 'limbdi', '123', 'kartik@gmail.com'),
(9, 'Koshiya Nitin G.', '2005-06-05', 'Male', 6532451250, 'limbdi', 'nitin', 'nitin@gmail.com'),
(11, 'devang', '2008-05-19', 'Male', 777776853, 'Limbi', 'devang', 'devang@gmail.com'),
(13, 'Makwana Dhrumil', '2006-05-25', 'Male', 7777775455, 'Limbdi', '', 'dhrumil@gmail.com');

-- --------------------------------------------------------

--
-- Table structure for table `wishlists`
--

DROP TABLE IF EXISTS `wishlists`;
CREATE TABLE IF NOT EXISTS `wishlists` (
  `wishlistId` int(5) NOT NULL AUTO_INCREMENT,
  `userId` int(5) NOT NULL,
  `proId` int(5) NOT NULL,
  PRIMARY KEY (`wishlistId`)
) ENGINE=MyISAM AUTO_INCREMENT=25 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `wishlists`
--

INSERT INTO `wishlists` (`wishlistId`, `userId`, `proId`) VALUES
(7, 6, 25),
(8, 6, 25),
(9, 6, 15),
(10, 4, 10),
(21, 6, 6),
(15, 2, 13),
(16, 2, 14),
(19, 2, 1),
(20, 2, 15);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
