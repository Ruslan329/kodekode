-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Хост: 127.0.0.1:3306
-- Время создания: Дек 23 2026 г., 20:15
-- Версия сервера: 5.6.51
-- Версия PHP: 7.2.34

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `test123`
--

-- --------------------------------------------------------

--
-- Структура таблицы `catigories`
--

CREATE TABLE `catigories` (
  `id` int(11) NOT NULL,
  `name` varchar(30) DEFAULT NULL,
  `author` varchar(30) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Дамп данных таблицы `catigories`
--

INSERT INTO `catigories` (`id`, `name`, `author`) VALUES
(1, '', 'Vinemitaren'),
(4, '111', 'Vinemitaren'),
(5, '111', 'Vinemitaren'),
(6, 'СОБАКИ', 'ruslan'),
(7, 'ПТИЦЫ', 'ruslan'),
(8, 'тесты', 'test1243'),
(9, 'дерево', 'test13'),
(10, 'металлы', 'test13'),
(11, 'Подтверждено', 'rrr1234'),
(12, 'Не Подтверждено', 'rrr1234'),
(13, 'Подтверждено', 'rrr1234'),
(14, 'rrrrrr123123', 'ruslan');

-- --------------------------------------------------------

--
-- Структура таблицы `dialog`
--

CREATE TABLE `dialog` (
  `id` int(11) NOT NULL,
  `time` varchar(30) DEFAULT NULL,
  `contactpersonip` varchar(30) DEFAULT NULL,
  `status` varchar(30) DEFAULT NULL,
  `login` varchar(30) DEFAULT NULL,
  `contactpersonid` varchar(30) DEFAULT NULL,
  `date` varchar(30) DEFAULT NULL,
  `text` varchar(30) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Структура таблицы `dialogs`
--

CREATE TABLE `dialogs` (
  `id` int(11) NOT NULL,
  `login` varchar(30) DEFAULT NULL,
  `contactpersonip` varchar(30) DEFAULT NULL,
  `contactpersonid` varchar(30) DEFAULT NULL,
  `date` varchar(30) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Структура таблицы `hovers`
--

CREATE TABLE `hovers` (
  `id` int(11) NOT NULL,
  `login` varchar(30) DEFAULT NULL,
  `contactpersonip` varchar(30) DEFAULT NULL,
  `contactpersonid` varchar(30) DEFAULT NULL,
  `date` varchar(30) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Структура таблицы `infosettingsuser`
--

CREATE TABLE `infosettingsuser` (
  `id` int(11) NOT NULL,
  `login` varchar(30) DEFAULT NULL,
  `style` varchar(30) DEFAULT NULL,
  `oflineslogan` varchar(30) DEFAULT NULL,
  `onlineofline` varchar(30) DEFAULT NULL,
  `slogan` varchar(90) DEFAULT NULL,
  `settings` varchar(30) DEFAULT NULL,
  `autohello` varchar(30) DEFAULT NULL,
  `autoinfo` varchar(90) DEFAULT NULL,
  `foto` varchar(30) DEFAULT NULL,
  `name` varchar(30) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Структура таблицы `Loginadministrator`
--

CREATE TABLE `Loginadministrator` (
  `id` int(11) NOT NULL,
  `login` varchar(30) DEFAULT NULL,
  `pass` varchar(30) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Дамп данных таблицы `Loginadministrator`
--

INSERT INTO `Loginadministrator` (`id`, `login`, `pass`) VALUES
(1, 'Vinemitaren', '12345abc');

-- --------------------------------------------------------

--
-- Структура таблицы `menu`
--

CREATE TABLE `menu` (
  `id` int(11) NOT NULL,
  `name` varchar(30) DEFAULT NULL,
  `location` varchar(30) DEFAULT NULL,
  `author` varchar(30) DEFAULT NULL,
  `categories` varchar(30) DEFAULT NULL,
  `pages` varchar(30) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Дамп данных таблицы `menu`
--

INSERT INTO `menu` (`id`, `name`, `location`, `author`, `categories`, `pages`) VALUES
(1, '12113', 'top', 'Vinemitaren', ' ', ' '),
(2, '111', '', 'ruslan', ' ', ' '),
(3, 'меню 1', 'right', 'ruslan', ' ', ' '),
(4, 'TEST', 'top', 'ruslan', ' ', ' '),
(5, 'TEST2', 'right', 'ruslan', ' ', ' '),
(9, '31231', 'top', 'ruslan', ' ', ' '),
(10, 'test3.right', 'right', 'ruslan', ' ', ' '),
(11, '31231 top', 'top', 'ruslan', ' ', ' '),
(12, '123123 right', 'right', 'ruslan', ' ', ' '),
(13, '123123 right', 'right', '', ' ', ' ');

-- --------------------------------------------------------

--
-- Структура таблицы `messages`
--

CREATE TABLE `messages` (
  `id` int(11) NOT NULL,
  `login` varchar(30) DEFAULT NULL,
  `theme` varchar(30) DEFAULT NULL,
  `text` text,
  `status` varchar(30) DEFAULT NULL,
  `date` varchar(30) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Дамп данных таблицы `messages`
--

INSERT INTO `messages` (`id`, `login`, `theme`, `text`, `status`, `date`) VALUES
(2, 'ruslan', '111', '111', 'AdminReaded', 'Mon, 16 Feb 26 16:44:26 +0300'),
(3, 'ruslan', '111', '341231231', 'AdminReaded', 'Fri, 03 Apr 26 11:53:43 +0300'),
(5, 'ruslan', '222', '12312312', 'AdminReaded', 'Fri, 08 May 26 20:57:22 +0300'),
(8, 'ruslan', '222', '123123', 'AdminReaded', 'Fri, 08 May 26 21:06:25 +0300'),
(9, 'ruslan', '222', 'ответ', 'AdminReaded', 'Mon, 01 Jun 26 19:11:13 +0300'),
(10, 'ruslan', '111', 'ответ', 'AdminReaded', 'Mon, 01 Jun 26 19:11:39 +0300'),
(11, 'ruslan', 'какая то проблема', 'объяснение', 'AdminReaded', 'Mon, 01 Jun 26 19:13:06 +0300'),
(12, 'ruslan', '111', 'ответ', 'AdminReaded', 'Mon, 01 Jun 26 19:13:13 +0300'),
(13, 'ruslan', '111', 'ырыврыврврв', 'AdminReaded', 'Mon, 01 Jun 26 19:13:27 +0300'),
(14, 'ruslan', 'какая то проблема', 'объяснение', 'AdminReaded', 'Mon, 01 Jun 26 19:13:31 +0300'),
(15, 'ruslan', 'тема2', '131231', 'AdminReaded', 'Tue, 02 Jun 26 20:40:21 +0300'),
(16, 'ruslan', 'тема2', '131231', 'AdminReaded', 'Tue, 02 Jun 26 20:40:56 +0300'),
(17, 'ruslan', 'еще одна проблема', 'суперюзер объясняет проблему админу', 'AdminReaded', 'Mon, 08 Jun 26 12:32:40 +0300'),
(18, 'ruslan', '111 1111', '123123213', 'AdminUnread', 'Mon, 07 Sep 26 16:26:06 +0300'),
(19, 'ruslan', '111 1111', '312231 123213', 'UserReaded', 'Mon, 07 Sep 26 16:26:23 +0300'),
(20, 'ruslan', '111 1111', '54342532 243234 2142342', 'UserReaded', 'Mon, 07 Sep 26 16:50:26 +0300'),
(21, 'ruslan', '111 1111', '123', 'UserReaded', 'Mon, 07 Sep 26 16:50:48 +0300'),
(22, 'ruslan', '111 1111', '-09 piojdlkah 092312', 'UserReaded', 'Mon, 07 Sep 26 16:50:54 +0300'),
(23, 'ruslan', 'sdassda adasd', '3213121312', 'AdminUnread', 'Mon, 07 Sep 26 16:51:24 +0300'),
(24, 'ruslan', '111 1111', '-09 piojdlkah 092312', 'UserReaded', 'Mon, 07 Sep 26 16:51:27 +0300'),
(25, 'ruslan', 'sdassda adasd', '13123 12312 saS', 'UserReaded', 'Mon, 07 Sep 26 16:51:32 +0300'),
(26, 'ruslan', 'sdassda adasd', '3213121312', 'AdminUnread', 'Mon, 07 Sep 26 16:51:35 +0300'),
(27, 'ruslan', 'sdassda adasd', 'd ntedsfd', 'UserReaded', 'Mon, 07 Sep 26 17:37:32 +0300'),
(28, 'ruslan', 'sdfsdfsdf', 'sfdsfdfsdsfd', 'AdminUnread', 'Sun, 20 Dec 26 19:02:11 +0300');

-- --------------------------------------------------------

--
-- Структура таблицы `pages`
--

CREATE TABLE `pages` (
  `id` int(254) NOT NULL,
  `name` varchar(30) DEFAULT NULL,
  `date` varchar(30) DEFAULT NULL,
  `text` text,
  `title` text,
  `titleSecond` text,
  `titleThird` text,
  `keywords` varchar(30) DEFAULT NULL,
  `description` varchar(30) DEFAULT NULL,
  `author` varchar(30) DEFAULT NULL,
  `authorName` text,
  `category` varchar(30) DEFAULT NULL,
  `main` varchar(11) DEFAULT NULL,
  `style` varchar(30) NOT NULL,
  `confirmStatus` varchar(255) NOT NULL DEFAULT 'nonVerifed',
  `titleimg` text,
  `headimg` text
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Дамп данных таблицы `pages`
--

INSERT INTO `pages` (`id`, `name`, `date`, `text`, `title`, `titleSecond`, `titleThird`, `keywords`, `description`, `author`, `authorName`, `category`, `main`, `style`, `confirmStatus`, `titleimg`, `headimg`) VALUES
(89, '123122322', 'Thu, 26 Nov 26 21:12:59 +0300', '<p>57657645756576</p><p>Some initial <strong>bold</strong> text</p><p>123122322123122322123122322</p>', '123122322', '123122322', '123122322', '123122322', '123122322', 'ruslan', '123122322123122322', 'null', '', 'specialist', 'nonVerifed', 'template/pageImages/img_1795716763.jpeg', ' '),
(90, '213123', 'Fri, 27 Nov 26 20:31:30 +0300', '<p>57657645756576</p><p>Some initial <strong>bold</strong> text</p><p>123312132132123</p>', '123132', '312312', '123123', '123312312', '132312312', 'ruslan', '132123132', 'null', '', 'specialist', 'nonVerifed', 'template/pageImages/img_1795800686.jpeg', ' '),
(91, '21312312', 'Fri, 27 Nov 26 20:32:43 +0300', '<p><br></p><p>57657645756576</p><p>Some initial <strong>bold</strong> text</p><p>2131231221312312213123122131334342312</p><p><br></p>', '21312312433443', '21312312', '21312312', '', '21312312143432243', 'ruslan', '2131231221312312', 'null', '', 'specialist', 'nonVerifed', 'template/pageImages/img_1795800761.jpeg', ' '),
(92, '2433333333', 'Fri, 27 Nov 26 20:34:18 +0300', '<p>57657645756576</p><p>Some initial <strong>bold</strong> text</p><p>24333333332433333333</p>', '2433333333', '2433333333', '2433333333', '2424333333333333333', '2433333333', 'ruslan', '24333333332433333333', 'null', '', 'specialist', 'nonVerifed', '', ' '),
(93, '2433333333', 'Fri, 27 Nov 26 20:34:40 +0300', '<p>57657645756576</p><p>Some initial <strong>bold</strong> text</p><p>24333333332433333333</p>', '2433333333', '2433333333', '2433333333', '2424333333333333333', '2433333333', 'ruslan', '24333333332433333333', 'null', '', 'specialist', 'nonVerifed', '', ' '),
(94, '3123123123', 'Fri, 27 Nov 26 20:34:54 +0300', '<p>57657645756576</p><p>Some initial <strong>bold</strong> text312312312331231231233123123123</p><p><br></p>', '3123123123', '3123123123', '3123123123', '', '3123123123', 'ruslan', '31231231233123123123', 'null', '', 'specialist', 'nonVerifed', '', ' '),
(95, '3123123123', 'Fri, 27 Nov 26 20:34:58 +0300', '<p>57657645756576</p><p>Some initial <strong>bold</strong> text312312312331231231233123123123</p><p><br></p>', '3123123123', '3123123123', '3123123123', '', '3123123123', 'ruslan', '31231231233123123123', 'null', '', 'specialist', 'nonVerifed', '', ' '),
(96, '1342343', 'Fri, 27 Nov 26 20:41:02 +0300', '<p>57657645756576</p><p>Some initial <strong>bold</strong> text</p><p>234234234234</p>', '4234423234', '432342432423', '3421234234234', '234234423432', '234234342', 'ruslan', '243324432234', 'null', '', 'specialist', 'nonVerifed', '', ' '),
(97, '1342343', 'Fri, 27 Nov 26 20:44:20 +0300', '<p>57657645756576</p><p>Some initial <strong>bold</strong> text</p><p>234234234234</p>', '4234423234', '432342432423', '3421234234234', '234234423432', '234234342', 'ruslan', '243324432234', 'null', '', 'specialist', 'nonVerifed', '', ' '),
(98, '321321312312', 'Fri, 27 Nov 26 20:45:01 +0300', '<p>57657645756576</p><p>Some initial <strong>bold</strong> text321321312312321321312312</p><p><br></p>', '321321312312', '321321312312', '321321312312', '321321312312', '321321312312', 'ruslan', '321321312312', 'null', '', 'specialist', 'nonVerifed', '', ' '),
(117, '41231231', 'Sun, 29 Nov 26 21:13:58 +0300', '<p>adasd aaasddadasasdasdadsasdads  aafdsads</p>', '23552434123', '25231325', '142253523', '345456t543', '1235673454536', 'ruslan', '2534524765415264', 'null', '', 'specialist', 'nonVerifed', '', ' '),
(119, '41231231', 'Sun, 29 Nov 26 21:16:01 +0300', '<p>adasd aaasddadasasdasdadsasdads  aafdsads</p>', '23552434123', '25231325', '142253523', '345456t543', '1235673454536', 'ruslan', '2534524765415264', 'null', '', 'specialist', 'nonVerifed', '', ' '),
(120, '4123123122', 'Sun, 29 Nov 26 21:16:45 +0300', '<p>adfff asd aaasddadasasdasdadsasdads  aafdsads</p>', '23552434123', '25231325', '142253523', '345456t543', '1235673454536', 'ruslan', '2534524765415264', 'null', '', 'specialist', 'nonVerifed', '', ' '),
(121, '123132123', 'Thu, 03 Dec 26 21:07:47 +0300', '<p>12312  </p><p>123 312</p><p>123312</p><p>312357657645756576213123123</p>', '123231123', '123213213', '123123', '12312312', '3123', 'ruslan', '123213', 'null', '', 'specialist', 'nonVerifed', 'template/pageImages/img_1796321253.jpeg', ' '),
(122, '21213213', 'Thu, 03 Dec 26 21:51:57 +0300', '<p>57657645756576</p><p>Some initial <strong>bold</strong> text</p><p>213333333</p>', '21132123', '123231123', '1232331212', '132123123', '123123123', 'ruslan', '123231213', 'null', '', 'specialist', 'nonVerifed', 'template/pageImages/img_1796323905.jpeg', ' '),
(123, '31232113', 'Thu, 03 Dec 26 21:55:08 +0300', '<p>57657645756576</p><p>Some initial <strong>bold</strong> text3123211331232113</p><p><br></p>', '31232113', '31232113', '31232113', '31232113', '31232113', 'ruslan', '31232113', 'null', '', 'specialist', 'nonVerifed', 'template/pageImages/img_1796324098.jpeg', ' '),
(124, 'wt5423245', 'Fri, 04 Dec 26 20:49:05 +0300', '', '213213321123', '123132', '123123', '12123123', '213213123', 'ruslan', '123123213', 'null', '', 'specialist', 'nonVerifed', 'template/pageImages/img_1796406427.jpeg', ' '),
(125, 'esdfdfsdfs', 'Sun, 20 Dec 26 21:13:13 +0300', '', 'dsfsdfdsf', 'sdfsdfsdf', 'sdfsdfsfd', 'sdffdssfd', 'sdfsdfsdf', 'ruslan', 'sdfsdfsfd', 'null', '', 'specialist', 'nonVerifed', 'fdssdfsfd', ' '),
(126, 'fdaasdfasdf', 'Sun, 20 Dec 26 21:14:10 +0300', '', 'asdsdaASD', 'ASDASDASD', 'ADSADS', 'ADSASDDSA', 'ADSADSASD', 'ruslan', 'ADSASDASDADS', 'null', '', 'specialist', 'nonVerifed', 'ASDDASADS', ' '),
(127, 'fdaasdfasdf', 'Sun, 20 Dec 26 21:14:11 +0300', '', 'asdsdaASD', 'ASDASDASD', 'ADSADS', 'ADSASDDSA', 'ADSADSASD', 'ruslan', 'ADSASDASDADS', 'null', '', 'specialist', 'nonVerifed', 'ASDDASADS', ' '),
(128, '123123213', 'Sun, 20 Dec 26 21:21:47 +0300', '', '123321123', '41324124132', '42142422ё1', '42124124', '1241241', 'ruslan', '24124124', 'null', '', 'specialist', 'nonVerifed', '', ' '),
(129, '123123213', 'Sun, 20 Dec 26 21:21:49 +0300', '', '123321123', '41324124132', '42142422ё1', '42124124', '1241241', 'ruslan', '24124124', 'null', '', 'specialist', 'nonVerifed', '', ' '),
(130, 'aasdasdsad', 'Sun, 20 Dec 26 21:24:33 +0300', '', 'aasdasdsad', 'aasdasdsad', 'aasdasdsaasdasdsad', 'aasdasdsad', 'aasdasdsad', 'ruslan', 'aasdasdsad', 'null', '', 'specialist', 'nonVerifed', '', ' '),
(131, 'aasdasdsad', 'Sun, 20 Dec 26 21:24:33 +0300', '', 'aasdasdsad', 'aasdasdsad', 'aasdasdsaasdasdsad', 'aasdasdsad', 'aasdasdsad', 'ruslan', 'aasdasdsad', 'null', '', 'specialist', 'nonVerifed', '', ' '),
(132, 'aasdasdsad', 'Sun, 20 Dec 26 21:24:49 +0300', '', 'aasdasdsad', 'aasdasdsad', 'aasdasdsaasdasdsad', 'aasdasdsad', 'aasdasdsad', 'ruslan', 'aasdasdsad', 'null', '', 'specialist', 'nonVerifed', '', ' '),
(133, 'aasdasdsad', 'Sun, 20 Dec 26 21:24:50 +0300', '', 'aasdasdsad', 'aasdasdsad', 'aasdasdsaasdasdsad', 'aasdasdsad', 'aasdasdsad', 'ruslan', 'aasdasdsad', 'null', '', 'specialist', 'nonVerifed', '', ' '),
(134, 'ghjghjghj', 'Sun, 20 Dec 26 21:29:16 +0300', '', 'ghjghjghj', 'ghjghjghj', 'ghjghjghj', 'ghjghjghj', 'ghjghjghj', 'ruslan', 'ghjghjghj', 'null', '', 'specialist', 'nonVerifed', '', ' '),
(135, 'ghjghjghj', 'Sun, 20 Dec 26 21:29:17 +0300', '', 'ghjghjghj', 'ghjghjghj', 'ghjghjghj', 'ghjghjghj', 'ghjghjghj', 'ruslan', 'ghjghjghj', 'null', '', 'specialist', 'nonVerifed', '', ' '),
(136, 'sadasd', 'Mon, 21 Dec 26 20:07:55 +0300', '', 'saasdasdd', 'asdasd', 'sdaasdasd', 'asasd', 'asdadsasd', 'ruslan', 'sdaasdsad', 'null', '', 'specialist', 'nonVerifed', '', ' '),
(137, 'sadasd', 'Mon, 21 Dec 26 20:07:56 +0300', '', 'saasdasdd', 'asdasd', 'sdaasdasd', 'asasd', 'asdadsasd', 'ruslan', 'sdaasdsad', 'null', '', 'specialist', 'nonVerifed', '', ' '),
(138, ',mnmn,mn,m', 'Mon, 21 Dec 26 20:09:18 +0300', '', ',mnmn,mn,m', ',mnmn,mn,m', ',mnmn,mn,m', ',mnmn,mn,m', ',mnmn,mn,m', 'ruslan', ',m,mnmn,mn,mnmn,mn,m', 'null', '', 'specialist', 'nonVerifed', '', ' '),
(139, ',mnmn,mn,m', 'Mon, 21 Dec 26 20:09:19 +0300', '', ',mnmn,mn,m', ',mnmn,mn,m', ',mnmn,mn,m', ',mnmn,mn,m', ',mnmn,mn,m', 'ruslan', ',m,mnmn,mn,mnmn,mn,m', 'null', '', 'specialist', 'nonVerifed', '', ' '),
(140, 'asdasdasd', 'sdaasd', 'adsasddasasd', 'asddasdsaasddas', 'adsasdasddasasd', 'sdaasdsdadasdas', 'sasddas', 'dsGFHDS', 'ASDDFHAFSJDG', 'asdsadasddas', NULL, NULL, '', 'nonVerifed', 'hgfdfghgf', 'tfghgfhdfhfdshj'),
(141, 'asdasdasd', 'sdaasd', 'adsasddasasd', 'asddasdsaasddas', 'adsasdasddasasd', 'sdaasdsdadasdas', 'sasddas', 'dsGFHDS', 'ASDDFHAFSJDG', 'asdsadasddas', NULL, NULL, '', 'nonVerifed', 'hgfdfghgf', 'tfghgfhdfhfdshj'),
(142, '55435433435', 'Mon, 21 Dec 26 20:53:27 +0300', '', '55435433435', '55435433435', '55435433435', '55435433435', '55435433435', 'ruslan', '55435433435', 'null', '', 'specialist', 'nonVerifed', '', ' '),
(143, '55435433435', 'Mon, 21 Dec 26 20:53:28 +0300', '', '55435433435', '55435433435', '55435433435', '55435433435', '55435433435', 'ruslan', '55435433435', 'null', '', 'specialist', 'nonVerifed', '', ' '),
(144, 'dfgd', 'Mon, 21 Dec 26 20:53:58 +0300', '', 'fgd', 'fgd', 'fgdf', 'gdfdfg', 'fddfgfdgfg', 'ruslan', 'fdfdgdfg', 'null', '', 'specialist', 'nonVerifed', '', ' '),
(145, 'dfgd', 'Mon, 21 Dec 26 20:53:59 +0300', '', 'fgd', 'fgd', 'fgdf', 'gdfdfg', 'fddfgfdgfg', 'ruslan', 'fdfdgdfg', 'null', '', 'specialist', 'nonVerifed', '', ' '),
(146, 'dfgd', 'Mon, 21 Dec 26 21:26:03 +0300', '', 'fgd', 'fgd', 'fgdf', 'gdfdfg', 'fddfgfdgfg', 'ruslan', 'fdfdgdfg', 'null', '', 'specialist', 'nonVerifed', '', ' '),
(147, 'dfgd', 'Mon, 21 Dec 26 21:26:04 +0300', '', 'fgd', 'fgd', 'fgdf', 'gdfdfg', 'fddfgfdgfg', 'ruslan', 'fdfdgdfg', 'null', '', 'specialist', 'nonVerifed', '', ' '),
(148, 'dfgd', 'Mon, 21 Dec 26 21:26:27 +0300', '', 'fgd', 'fgd', 'fgdf', 'gdfdfg', 'fddfgfdgfg', 'ruslan', 'fdfdgdfg', 'null', '', 'specialist', 'nonVerifed', '', ' '),
(149, 'dfgd', 'Mon, 21 Dec 26 21:26:28 +0300', '', 'fgd', 'fgd', 'fgdf', 'gdfdfg', 'fddfgfdgfg', 'ruslan', 'fdfdgdfg', 'null', '', 'specialist', 'nonVerifed', '', ' '),
(150, '', 'Mon, 21 Dec 26 21:28:43 +0300', '', '', '', '', '', '', 'ruslan', '', 'null', '', 'specialist', 'nonVerifed', '', ' '),
(151, '', 'Mon, 21 Dec 26 21:28:43 +0300', '', '', '', '', '', '', 'ruslan', '', 'null', '', 'specialist', 'nonVerifed', '', ' '),
(152, 'sdasad', 'Mon, 21 Dec 26 21:28:52 +0300', '', 'saasd', 'asdas', 'asdsad', 'sadasdasd', 'sadsad', 'ruslan', 'sadsad', 'null', '', 'specialist', 'nonVerifed', '', ' '),
(153, 'sdasad', 'Mon, 21 Dec 26 21:28:52 +0300', '', 'saasd', 'asdas', 'asdsad', 'sadasdasd', 'sadsad', 'ruslan', 'sadsad', 'null', '', 'specialist', 'nonVerifed', '', ' '),
(154, 'sdasad', 'Mon, 21 Dec 26 21:28:53 +0300', '', 'saasd', 'asdas', 'asdsad', 'sadasdasd', 'sadsad', 'ruslan', 'sadsad', 'null', '', 'specialist', 'nonVerifed', '', ' '),
(155, 'sdasad', 'Mon, 21 Dec 26 21:28:53 +0300', '', 'saasd', 'asdas', 'asdsad', 'sadasdasd', 'sadsad', 'ruslan', 'sadsad', 'null', '', 'specialist', 'nonVerifed', '', ' '),
(156, 'sdasad', 'Mon, 21 Dec 26 21:28:55 +0300', '', 'saasd', 'asdas', 'asdsad', 'sadasdasd', 'sadsad', 'ruslan', 'sadsad', 'null', '', 'specialist', 'nonVerifed', '', ' '),
(157, 'sdasad', 'Mon, 21 Dec 26 21:28:55 +0300', '', 'saasd', 'asdas', 'asdsad', 'sadasdasd', 'sadsad', 'ruslan', 'sadsad', 'null', '', 'specialist', 'nonVerifed', '', ' '),
(158, 'sdasad', 'Mon, 21 Dec 26 21:28:55 +0300', '', 'saasd', 'asdas', 'asdsad', 'sadasdasd', 'sadsad', 'ruslan', 'sadsad', 'null', '', 'specialist', 'nonVerifed', '', ' '),
(159, 'sdasad', 'Mon, 21 Dec 26 21:28:55 +0300', '', 'saasd', 'asdas', 'asdsad', 'sadasdasd', 'sadsad', 'ruslan', 'sadsad', 'null', '', 'specialist', 'nonVerifed', '', ' '),
(160, 'sdasad', 'Mon, 21 Dec 26 21:28:55 +0300', '', 'saasd', 'asdas', 'asdsad', 'sadasdasd', 'sadsad', 'ruslan', 'sadsad', 'null', '', 'specialist', 'nonVerifed', '', ' '),
(161, 'sdasad', 'Mon, 21 Dec 26 21:28:55 +0300', '', 'saasd', 'asdas', 'asdsad', 'sadasdasd', 'sadsad', 'ruslan', 'sadsad', 'null', '', 'specialist', 'nonVerifed', '', ' '),
(162, 'sdasad', 'Mon, 21 Dec 26 21:29:21 +0300', '', 'saasd', 'asdas', 'asdsad', 'sadasdasd', 'sadsad', 'ruslan', 'sadsad', 'null', '', 'specialist', 'nonVerifed', '', ' '),
(163, 'sdasad', 'Mon, 21 Dec 26 21:29:21 +0300', '', 'saasd', 'asdas', 'asdsad', 'sadasdasd', 'sadsad', 'ruslan', 'sadsad', 'null', '', 'specialist', 'nonVerifed', '', ' '),
(164, 'sdasad', 'Mon, 21 Dec 26 21:29:21 +0300', '', 'saasd', 'asdas', 'asdsad', 'sadasdasd', 'sadsad', 'ruslan', 'sadsad', 'null', '', 'specialist', 'nonVerifed', '', ' '),
(165, 'sdasad', 'Mon, 21 Dec 26 21:29:21 +0300', '', 'saasd', 'asdas', 'asdsad', 'sadasdasd', 'sadsad', 'ruslan', 'sadsad', 'null', '', 'specialist', 'nonVerifed', '', ' '),
(166, 'sdasad', 'Mon, 21 Dec 26 21:29:22 +0300', '', 'saasd', 'asdas', 'asdsad', 'sadasdasd', 'sadsad', 'ruslan', 'sadsad', 'null', '', 'specialist', 'nonVerifed', '', ' '),
(167, 'sdasad', 'Mon, 21 Dec 26 21:29:22 +0300', '', 'saasd', 'asdas', 'asdsad', 'sadasdasd', 'sadsad', 'ruslan', 'sadsad', 'null', '', 'specialist', 'nonVerifed', '', ' '),
(168, 'sdasad', 'Mon, 21 Dec 26 21:29:22 +0300', '', 'saasd', 'asdas', 'asdsad', 'sadasdasd', 'sadsad', 'ruslan', 'sadsad', 'null', '', 'specialist', 'nonVerifed', '', ' '),
(169, 'sdasad', 'Mon, 21 Dec 26 21:29:22 +0300', '', 'saasd', 'asdas', 'asdsad', 'sadasdasd', 'sadsad', 'ruslan', 'sadsad', 'null', '', 'specialist', 'nonVerifed', '', ' '),
(170, 'sdasadfdssdf', 'Mon, 21 Dec 26 21:29:31 +0300', '', 'saasddfsfd', 'asdasfssfd', 'asdsad', 'sadasdasd', 'sadsad', 'ruslan', 'sadsad', 'null', '', 'specialist', 'nonVerifed', '', ' '),
(171, 'sdasadfdssdf', 'Mon, 21 Dec 26 21:29:31 +0300', '', 'saasddfsfd', 'asdasfssfd', 'asdsad', 'sadasdasd', 'sadsad', 'ruslan', 'sadsad', 'null', '', 'specialist', 'nonVerifed', '', ' '),
(172, 'sdasadfdssdf', 'Mon, 21 Dec 26 21:31:35 +0300', '', 'saasddfsfd', 'asdasfssfd', 'asdsad', 'sadasdasd', 'sadsad', 'ruslan', 'sadsad', 'null', '', 'specialist', 'nonVerifed', '', ' '),
(173, 'sdasadfdssdf', 'Mon, 21 Dec 26 21:31:35 +0300', '', 'saasddfsfd', 'asdasfssfd', 'asdsad', 'sadasdasd', 'sadsad', 'ruslan', 'sadsad', 'null', '', 'specialist', 'nonVerifed', '', ' '),
(174, 'sdasadfdssdf', 'Mon, 21 Dec 26 21:31:37 +0300', '', 'saasddfsfd', 'asdasfssfd', 'asdsad', 'sadasdasd', 'sadsad', 'ruslan', 'sadsad', 'null', '', 'specialist', 'nonVerifed', '', ' '),
(175, 'sdasadfdssdf', 'Mon, 21 Dec 26 21:31:37 +0300', '', 'saasddfsfd', 'asdasfssfd', 'asdsad', 'sadasdasd', 'sadsad', 'ruslan', 'sadsad', 'null', '', 'specialist', 'nonVerifed', '', ' '),
(176, 'sdasadfdssdf', 'Mon, 21 Dec 26 21:35:27 +0300', '', 'saasddfsfd', 'asdasfssfd', 'asdsad', 'sadasdasd', 'sadsad', 'ruslan', 'sadsad', 'null', '', 'specialist', 'nonVerifed', '', ' '),
(177, 'sdasadfdssdf', 'Mon, 21 Dec 26 21:35:27 +0300', '', 'saasddfsfd', 'asdasfssfd', 'asdsad', 'sadasdasd', 'sadsad', 'ruslan', 'sadsad', 'null', '', 'specialist', 'nonVerifed', '', ' '),
(178, 'fsd', 'Mon, 21 Dec 26 21:35:59 +0300', '<p>57657645756576</p><p>Some initial <strong>bold</strong> text</p><p>sssassaas</p>', 'fdasfsdsfd', 'sfd', 'sdfsfd', 'dsffds', 'dfsfds', 'ruslan', 'dfsdfsfsdsfd', 'null', '', 'specialist', 'nonVerifed', '', ' '),
(179, 'fsd', 'Mon, 21 Dec 26 21:35:59 +0300', '<p>57657645756576</p><p>Some initial <strong>bold</strong> text</p><p>sssassaas</p>', 'fdasfsdsfd', 'sfd', 'sdfsfd', 'dsffds', 'dfsfds', 'ruslan', 'dfsdfsfsdsfd', 'null', '', 'specialist', 'nonVerifed', '', ' ');

-- --------------------------------------------------------

--
-- Структура таблицы `settings`
--

CREATE TABLE `settings` (
  `id` int(11) NOT NULL,
  `user` varchar(50) NOT NULL,
  `style` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Дамп данных таблицы `settings`
--

INSERT INTO `settings` (`id`, `user`, `style`) VALUES
(1, 'ruslan', 'right'),
(2, 'test1243', 'top');

-- --------------------------------------------------------

--
-- Структура таблицы `Users`
--

CREATE TABLE `Users` (
  `id` int(11) NOT NULL,
  `login` varchar(30) DEFAULT NULL,
  `name` varchar(100) DEFAULT NULL,
  `surname` varchar(100) DEFAULT NULL,
  `fathername` varchar(100) DEFAULT NULL,
  `phone` varchar(100) DEFAULT NULL,
  `photo` varchar(100) DEFAULT NULL,
  `typeactivit` varchar(100) DEFAULT NULL,
  `title` varchar(30) DEFAULT NULL,
  `pass` varchar(30) DEFAULT NULL,
  `datetime` varchar(30) DEFAULT NULL,
  `email` varchar(40) DEFAULT NULL,
  `descr` varchar(400) DEFAULT NULL,
  `confirmStatus` varchar(255) NOT NULL,
  `hidden` varchar(2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Дамп данных таблицы `Users`
--

INSERT INTO `Users` (`id`, `login`, `name`, `surname`, `fathername`, `phone`, `photo`, `typeactivit`, `title`, `pass`, `datetime`, `email`, `descr`, `confirmStatus`, `hidden`) VALUES
(1, 'Vinemitaren', 'Руслан', 'Точиев', 'Султанович', '1234567890', '', 'Перевозка грузов', 'adsadad', '12345abc', '29.12.2025 19:07:20', 'nezabitporol228@gmail.com', NULL, '', ''),
(3, 'test1243', 'test1243', 'test1243', 'test1243', 'test1243', '', 'Здесь в.д', 'test1243', 'test1243', '10.02.2026 22:03:29', 'test1243', NULL, '', ''),
(4, 'test111', 'test111', 'test111', 'test111', 'test111', '', 'Перевозка грузов', 'test111', 'test111', '12.02.2026 16:21:47', 'test111', NULL, '', ''),
(8, 'ruslan1', 'Руслан111', 'Точиев', 'Султанович', '1234567890', '', 'Здесь в.д', 'adsadad', '12345abc', '14.01.2026 18:59:46', 'nezabitporol228@gmail.com', '', 'nonVerifed', ''),
(12, 'ruslan1', 'Руслан', 'Точиев1', 'Султанович', '1234567890', '', 'Здесь в.д', 'adsadad', '12345abc', '14.01.2026 18:59:46', 'nezabitporol228@gmail.com', '', 'nonVerifed', ''),
(13, 'ruslan', 'Руслан', 'Точиев', 'Султанович1', '1234567890', '', 'Здесь в.д', 'adsadad', '12345abc', '14.01.2026 18:59:46', 'nezabitporol228@gmail.com', '', 'verifed', 'n'),
(14, 'vanek40000', 'иван', 'иванов', 'иванович', '1111111111', '', 'Здесь в.д', 'ivan', 'ivan123', '19.03.2026 21:33:29', 'ivan@mail.ru', ' ', 'verifed', ''),
(15, 'dima40000', 'dima', 'dima', 'dima', '1231231231321', '', 'Перевозка грузов', 'dima', 'dima123', '19.03.2026 21:34:04', 'dima@mail.ru', ' ', 'verifed', ''),
(16, 'test13', 'Руслан', 'Точиев', 'Султанович', '1234567890', '', 'Здесь в.д', 'adsadad', 'test13', '18.06.2026 18:06:20', 'nezabitporol228@gmail.com', ' ', 'verifed', ''),
(17, 'rrr1234', 'Руслан', 'Точиев', 'Султанович', '1234567890', '', 'Аренда', 'adsadad', 'rrr1234', '19.06.2026 18:07:06', 'nezabitporol228@gmail.com', ' ', 'verifed', ''),
(18, 'ruslan1', 'Руслан', 'Точиев', 'Султанович1', '1234567890', '', 'Здесь в.д', 'adsadad', '12345abc', '14.01.2026 18:59:46', 'nezabitporol228@gmail.com', '', 'nonVerifed', NULL),
(19, 'ruslan1', 'Руслан', 'Точиев1231', 'Султанович1', '1234567890', '', 'Здесь в.д', 'adsadad', '12345abc', '14.01.2026 18:59:46', 'nezabitporol228@gmail.com', '', 'nonVerifed', NULL),
(20, 'ruslan1', 'Руслан12312', 'Точиев', 'Султанович1', '1234567890', '', 'Здесь в.д', 'adsadad', '12345abc', '14.01.2026 18:59:46', 'nezabitporol228@gmail.com', '', 'nonVerifed', NULL),
(21, 'ruslan1', 'Руслан', 'Точиев', 'Султанович1', '1234567890', '', 'Здесь в.д', 'adsadad', '12345abc', '14.01.2026 18:59:46', 'nezabitporol228@gmail.com', '123123123', 'nonVerifed', NULL),
(22, 'ruslan1', 'Руслан', 'Точиев', 'Султанович1321313', '1234567890', '', 'Здесь в.д', 'adsadad', '12345abc', '14.01.2026 18:59:46', 'nezabitporol228@gmail.com', '', 'nonVerifed', NULL),
(23, 'ruslan1', 'Руслан123123', 'Точиев', 'Султанович1', '1234567890', '', 'Здесь в.д', 'adsadad', '12345abc', '14.01.2026 18:59:46', 'nezabitporol228@gmail.com', '', 'nonVerifed', NULL),
(24, 'ruslan1', 'Руслан', 'Точиев', 'Султанович1213123', '1234567890', '', 'Здесь в.д', 'adsadad', '12345abc', '14.01.2026 18:59:46', 'nezabitporol228@gmail.com', '', 'nonVerifed', NULL),
(25, 'ruslan1', 'Руслан', 'Точиев', 'Султанович112312', '1234567890', '', 'Здесь в.д', 'adsadad', '12345abc', '14.01.2026 18:59:46', 'nezabitporol228@gmail.com', '', 'nonVerifed', NULL);

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `catigories`
--
ALTER TABLE `catigories`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `dialog`
--
ALTER TABLE `dialog`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `dialogs`
--
ALTER TABLE `dialogs`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `hovers`
--
ALTER TABLE `hovers`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `infosettingsuser`
--
ALTER TABLE `infosettingsuser`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `Loginadministrator`
--
ALTER TABLE `Loginadministrator`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `menu`
--
ALTER TABLE `menu`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `pages`
--
ALTER TABLE `pages`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `Users`
--
ALTER TABLE `Users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `catigories`
--
ALTER TABLE `catigories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT для таблицы `dialog`
--
ALTER TABLE `dialog`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT для таблицы `dialogs`
--
ALTER TABLE `dialogs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT для таблицы `hovers`
--
ALTER TABLE `hovers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT для таблицы `infosettingsuser`
--
ALTER TABLE `infosettingsuser`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT для таблицы `Loginadministrator`
--
ALTER TABLE `Loginadministrator`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT для таблицы `menu`
--
ALTER TABLE `menu`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT для таблицы `messages`
--
ALTER TABLE `messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT для таблицы `pages`
--
ALTER TABLE `pages`
  MODIFY `id` int(254) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=180;

--
-- AUTO_INCREMENT для таблицы `settings`
--
ALTER TABLE `settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT для таблицы `Users`
--
ALTER TABLE `Users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
