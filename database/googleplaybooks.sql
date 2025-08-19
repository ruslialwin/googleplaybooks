-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 24, 2022 at 05:58 PM
-- Server version: 10.4.21-MariaDB
-- PHP Version: 8.0.11

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `googleplaybooks`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `username` varchar(30) NOT NULL,
  `email` varchar(50) NOT NULL,
  `password` varchar(32) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `username`, `email`, `password`) VALUES
(1, 'admin', 'admin@googleplaybooks.com', 'fcea920f7412b5da7be0cf42b8c93759');

-- --------------------------------------------------------

--
-- Table structure for table `buku`
--

CREATE TABLE `buku` (
  `id` int(11) NOT NULL,
  `genre_id` int(11) NOT NULL,
  `publisher_id` int(11) NOT NULL,
  `judul` text NOT NULL,
  `penulis` varchar(100) NOT NULL,
  `tanggal_terbit` datetime NOT NULL DEFAULT current_timestamp(),
  `deskripsi` text NOT NULL,
  `jumlah_halaman` int(11) NOT NULL,
  `bahasa` varchar(50) NOT NULL,
  `harga` int(11) NOT NULL,
  `gambar_cover` varchar(100) NOT NULL,
  `book_content` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `buku`
--

INSERT INTO `buku` (`id`, `genre_id`, `publisher_id`, `judul`, `penulis`, `tanggal_terbit`, `deskripsi`, `jumlah_halaman`, `bahasa`, `harga`, `gambar_cover`, `book_content`) VALUES
(1, 2, 1, 'Batman 66 Meets John Steed & Emma Peel', 'Ian Edginton', '2022-05-10 18:37:15', '<p>It&Otilde;s the greatest international crossover of the &Otilde;60s that never happened-until now! Batman and Robin, the Dynamic Duo of Gotham City, fighting side by side with England&Otilde;s avenging spy partners-Jonathan Steed and Emma Peel! When Bruce Wayne and his fetching new British business associate find themselves caught up in Catwoman&Otilde;s caper to steal England&Otilde;s White Star diamond, Batman is nowhere to be found-but in the Caped Crusader&Otilde;s absence, gentleman spy Jonathan Steed and his intrepid assistant Mrs. Peel are good enough to stop by and trap the thief! But it turns out that Catwoman wasn&Otilde;t working alone. Gotham City soon finds itself under attack by Steed and Peel&Otilde;s mechanical enemies, the Cybernauts-aided and abetted by Batman&Otilde;s aristocratic antagonist, Lord Ffogg! With the White Star still in danger, the crime-fighting quartet has no choice but to rush across the pond and dive headlong into danger. But will the prowess of this transatlantic team-up be enough to save the world from an army of rampaging robots? The characters from the classic TV shows Batman and The Avengers finally combine forces in this august adventure of Anglophile action-with a Bat-twist!-from writer Ian Edginton (BATMAN) and artist Matthew Dow Smith (ADVENTURES OF SUPERMAN)!</p>\r\n', 144, 'English', 95544, 'book1653390835.jpg', 'content1653405685.pdf'),
(3, 2, 2, 'Star Wars Omnibus: Clone Wars Vol. 1 ? The Republic Goes To War', 'John Ostrander', '2022-05-11 17:40:02', '<p>Collects Star Wars: Republic (1998) #49-54, 61, 63, 67, Star Wars: Jedi - Mace Windu, Star Wars: Jedi - Shaak Ti, Star Wars: Jedi - Aayla Secura, Star Wars: Jedi - Count Dooku. The Clone Wars explode across the galaxy! From the stormy seas of Kamino to the rocky hills of Devaron, the battle lines have been drawn, and the Jedi Knights who were once protectors of the peace must become generals, leading the clone armies of the Republic to war! These are the stories that were published immediately after the release of Attack of the Clones, featuring Jedi heroes Obi-Wan Kenobi, Anakin Skywalker, Mace Windu, and Quinlan Vos.</p>\r\n', 427, 'English', 223209, 'book1652265602.jpg', 'content1653403600.pdf'),
(4, 2, 3, 'Conan: Membongkar Kedok Black Organization', 'Tania Yamada', '2022-05-14 18:57:37', '<p>Conan getol memburu Komplotan Jubah Hitam atau Black Organization demi ingin mencari penawar obat APTX 4869. Obat yang membuatnya mengecil. Tak bisa dihindarkan, pencarian Conan berubah menjadi aksi saling kejar. Balck Organization juga mengincar Conan. Kelompok mafia yang dikomandani Gin itu menguber Conan yang tak lain adalah Shinichi Kudou. Gin dan kawan-kawan tak ingin obat APTX diketahui oleh pihak lain. Apalagi sampai bocor ke agen rahasia dan polisi. Masing-masing kubu, baik Conan maupun Black Organization saling berseteru ibarat kucing dan anjing. Black Organization selalu lihai dalam melancarkan kejahatan dengan melakukan penyamaran. Tak heran apabila perselisihan Conan versus Black Organization seolah tak pernah mengenal kata final. Terlebih lagi, hingga kini Conan masih bertanya-tanya siapakah sebenarnya big bos Black Organization.</p>\r\n\r\n<p>Buku&nbsp;ini secara khusus menguak rahasia Black Organization dan teka-teki siapa sebenarnya pemimpin BO yang disebut-sebut sebagai orang dekat Conan.</p>\r\n\r\n<p><em>Buku persembahan penerbit GalangPress Group</em></p>\r\n', 132, 'Indonesia', 17760, 'book1652529457.jpg', 'content1653403530.pdf'),
(5, 2, 1, 'Komik Horor Nusantara: Setan Urban', 'Bae Dong-sun', '2022-05-14 19:51:05', '<p>Yakin, kamu aman dari ganggungan setan? Kalau sudah baca cerita-cerita ini, dijamin kamu akan sulit memejamkan mata! Setiap daerah di Indonesia punya tokoh cerita horonya sendiri. Misalnya, suanggi makhluk gaib penganut ilmu hitam di Papua, wew gombel penculik anak di Jawa, dan jurig bonge penunggu rel di daerah Sunda yang bisa membuat kita tuli saat melintasinya. Wujudnya pun macam-macam, mulai dari wanita, anak kecil api, kucing, kepala melayang dengan organ tubuh berseliweran, kepala menggelinding, dan sebagainnya. Kisah-kisah setan ini beredar dari satu generasi ke generasi selanjutnya. Semuannya digambarkan lengkap di buku ini. setelah membaca kisah ini, kamu akan sadar di mana pun kamu berada, kamu tidak akan pernah sendiri&hellip; Dan, kelak jika kamu bertemu mereka, kamu akan tahu siapa namanya&hellip; 20 komik dalam Komik Horor Nusantara: Setan Urban menceritakan sebagian dari berbagai kisah horror legendaries di Indonesia. Nantikan seri-seri berikutnya dengan tokoh-tokoh yang berbeda.</p>\r\n', 144, 'Indonesia', 51750, 'book1652533101.jpg', 'content1653403479.pdf'),
(6, 1, 3, 'Buku Pintar Microsoft Office 2007 & 2010: Word - Excel - PowerPoint', 'Jarot S.', '2022-05-15 12:33:54', '<p>Untuk urusan mengetik, membuat laporan berupa angka, membuat presentasi, tidak terlepas dari peran aplikasi perkantoran, Microsoft Office salah satunya. Kita bisa menggunakan Microsoft Office Word, Excel, dan PowerPoint. Ketiga aplikasi ini digunakan hampir oleh setiap orang. Penggunaannya yang sangat mudah, juga menyajikan banyak fitur yang menawan dan meringankan pekerjaan.<br />\r\n<br />\r\nDi buku ini menjelaskan cara menggunakan Ms. Word, Excel, dan PowerPoint untuk pengguna Microsoft Office 2007 maupun 2010. Baca buku ini dan temukan betapa mudahnya bekerja dengan Microsoft Office.</p>\r\n\r\n<p>&nbsp;</p>\r\n\r\n<p><em>-MediaKita-</em></p>\r\n\r\n<p>#serba10ribu</p>\r\n', 336, 'Indonesia', 11100, 'book1652592834.jpg', 'content1653403412.pdf'),
(7, 1, 3, 'Troubleshooting', 'Tri Rachmadi, S.Kom', '2022-05-15 14:11:28', '<p>Troubleshooting hardware biasanya ditandai dengan komputer tidak dapat menyala, monitor mati dan lain sebagainya.</p>\r\n\r\n<p>Sedangkan troubleshooting software ditandai dengan lambatnya kinerja komputer dan lain-lain.</p>\r\n\r\n<p>Meski tidak menutup kemungnkinan juga gejala-gejala lambatnya komputer terjadi tidak hanya pada software tetapi juga troubleshooting hardware..</p>\r\n', 56, 'Indonesia', 50033, 'book1652598688.jpg', 'content1653403453.pdf'),
(8, 1, 4, 'A Common-Sense Guide to Data Structures and Algorithms, Second Edition: Edition 2', 'Jay Wengrow', '2022-05-15 14:16:25', '<p>Algorithms and data structures are much more than abstract concepts. Mastering them enables you to write code that runs faster and more efficiently, which is particularly important for today&acirc;&euro;&trade;s web and mobile apps. Take a practical approach to data structures and algorithms, with techniques and real-world scenarios that you can use in your daily production code, with examples in JavaScript, Python, and Ruby. This new and revised second edition features new chapters on recursion, dynamic programming, and using Big O in your daily work.</p>\r\n\r\n<p>Use Big O notation to measure and articulate the efficiency of your code, and modify your algorithm to make it faster. Find out how your choice of arrays, linked lists, and hash tables can dramatically affect the code you write. Use recursion to solve tricky problems and create algorithms that run exponentially faster than the alternatives. Dig into advanced data structures such as binary trees and graphs to help scale specialized applications such as social networks and mapping software. You&acirc;&euro;&trade;ll even encounter a single keyword that can give your code a turbo boost. Practice your new skills with exercises in every chapter, along with detailed solutions.</p>\r\n\r\n<p>Use these techniques today to make your code faster and more scalable.</p>\r\n', 508, 'English', 586491, 'book1652598985.jpg', 'content1653403366.pdf'),
(9, 1, 4, 'HTML, CSS & JavaScript in easy steps', 'Mike McGrath', '2022-05-15 14:19:16', '<p><strong>Everything you need to get to grips with HTML, CSS and JavaScript &ndash; the three coding languages that are used to create modern web pages &ndash; all in easy steps!</strong></p>\r\n\r\n<p><strong>HTML, CSS &amp; JavaScript in easy steps</strong> instructs the reader on each of the three coding languages that are used to create modern web pages; HyperText Markup Language (HTML) tags are used to control the structure of web page content, Cascading Style Sheets (CSS) rules are used to determine how web page content appears, and JavaScript functions are used to provide web page interactivity.</p>\r\n\r\n<p><strong>HTML, CSS &amp; JavaScript in easy steps</strong> contains examples and screenshots that illustrate each feature of all three coding languages. You&#39;ll learn how to create web pages to display text, images, lists, tables, hyperlinks, forms, audio, and video. Each chapter builds your knowledge so by the end of the book you&#39;ll have gained a sound understanding of HTML markup, CSS rules and JavaScript functions.</p>\r\n\r\n<p><strong>HTML, CSS &amp; JavaScript in easy steps</strong> has an easy-to-follow style that will appeal to anyone who wants to create great functional web pages. It will appeal to programmers who want to quickly add web page coding to their skills set, and to the student who is studying website design at school or college, and to those seeking a career in web development.</p>\r\n\r\n<p><strong>Table of Contents:</strong></p>\r\n\r\n<ol>\r\n	<li><strong>&nbsp;Get Started in HTML</strong></li>\r\n	<li>&nbsp;Manage Page Content</li>\r\n	<li>&nbsp;Insert Hyperlinks</li>\r\n	<li>&nbsp;Arrange Page Sections</li>\r\n	<li>&nbsp;Write Lists and Tables</li>\r\n	<li>&nbsp;Embed Media Content</li>\r\n	<li>&nbsp;Create Input Forms</li>\r\n	<li><strong>&nbsp;Get Started in CSS</strong></li>\r\n	<li>&nbsp;Manage the Box Model</li>\r\n	<li>&nbsp;Manipulate Text Styles</li>\r\n	<li>&nbsp;Organize Tables and Lists</li>\r\n	<li>&nbsp;Generate Effects</li>\r\n	<li>&nbsp;Control the Web Page</li>\r\n	<li>&nbsp;Design with Grids</li>\r\n	<li><strong>&nbsp;Get Started in JavaScript</strong></li>\r\n	<li>&nbsp;Perform Useful Operations</li>\r\n	<li>&nbsp;Manage the Script Flow</li>\r\n	<li>&nbsp;Use Script Objects</li>\r\n	<li>&nbsp;Control Numbers and Strings</li>\r\n	<li>&nbsp;Address the Window Object</li>\r\n	<li>&nbsp;Interact with the Document</li>\r\n</ol>\r\n', 480, 'English', 366502, 'book1652599156.jpg', 'content1653402742.pdf'),
(10, 3, 5, 'Book Lovers', 'Emily Henry', '2022-05-15 14:26:59', '<p><strong>&ldquo;One of my favorite authors.&rdquo;&mdash;Colleen Hoover<br />\r\n<br />\r\n<strong>An insightful, delightful, instant #1 <em>New York Times</em> bestseller from the&nbsp;author of <em>Beach Read</em> and <em>People We Meet on Vacation</em>.</strong><br />\r\n<br />\r\nNamed a Most Anticipated Book of 2022 by Oprah Daily ∙ Today ∙ <em>Parade</em> ∙ <em>Marie Claire</em> ∙ Bustle ∙ PopSugar ∙ Katie Couric Media ∙ Book Bub ∙ SheReads ∙ Medium ∙ <em>The Washington Post</em> ∙&nbsp;and more!</strong><br />\r\n<br />\r\n<em>One summer. Two rivals. A plot twist they didn&#39;t see coming...</em><br />\r\n<br />\r\nNora Stephens&#39; life is books&mdash;she&rsquo;s read them all&mdash;and she is <em>not</em> that type of heroine. Not the plucky one, not the laidback dream girl, and especially not the sweetheart. In fact, the only people Nora <em>is</em> a heroine for are her clients, for whom she lands enormous deals as a cutthroat literary agent, and her beloved little sister Libby.<br />\r\n<br />\r\nWhich is why she agrees to go to Sunshine Falls, North Carolina for the month of August when Libby begs her for a sisters&rsquo; trip away&mdash;with visions of a small town transformation for Nora, who she&rsquo;s convinced needs to become the heroine in her own story. But instead of picnics in meadows, or run-ins with a handsome country doctor or bulging-forearmed bartender, Nora keeps bumping into Charlie Lastra, a bookish brooding editor from back in the city. It would be a meet-cute if not for the fact that they&rsquo;ve met many times and it&rsquo;s never been cute.<br />\r\n<br />\r\nIf Nora knows she&rsquo;s not an ideal heroine, Charlie knows he&rsquo;s nobody&rsquo;s hero, but as they are thrown together again and again&mdash;in a series of coincidences no editor worth their salt would allow&mdash;what they discover might just unravel the carefully crafted stories they&rsquo;ve written about themselves.</p>\r\n', 400, 'English', 146512, 'book1652599619.jpg', 'content1653403259.pdf'),
(11, 3, 5, 'People We Meet on Vacation', 'Emily Henry', '2022-05-15 14:29:21', '<p><strong><strong>From the</strong> <strong>#1</strong> <strong><em>New York Times</em> bestselling author of</strong> <strong><em>Book Lovers</em> and</strong> <strong><em>Beach Read</em> comes</strong> <strong>a sparkling novel that will leave you with the warm, hazy afterglow usually reserved for the best vacations.</strong></strong><br />\r\n<br />\r\n<em>Two best friends. Ten summer trips. One last chance to fall in love.</em><br />\r\n<br />\r\nPoppy and Alex. Alex and Poppy. They have nothing in common. She&rsquo;s a wild child; he wears khakis. She has insatiable wanderlust; he prefers to stay home with a book. And somehow, ever since a fateful car share home from college many years ago, they are the very best of friends. For most of the year they live far apart&mdash;she&rsquo;s in New York City, and he&rsquo;s in their small hometown&mdash;but every summer, for a decade, they have taken one glorious week of vacation together.<br />\r\n&nbsp;<br />\r\nUntil two years ago, when they ruined everything. They haven&#39;t spoken since.<br />\r\n&nbsp;<br />\r\nPoppy has everything she should want, but she&rsquo;s stuck in a rut. When someone asks when she was last truly happy, she knows, without a doubt, it was on that ill-fated, final trip with Alex. And so, she decides to convince her best friend to take one more vacation together&mdash;lay everything on the table, make it all right. Miraculously, he agrees.<br />\r\n&nbsp;<br />\r\nNow she has a week to fix everything. If only she can get around the one big truth that has always stood quietly in the middle of their seemingly perfect relationship. What could possibly go wrong?<br />\r\n<br />\r\n<br />\r\n<strong>Named a Most Anticipated Book of 2021 by <em>Newsweek</em> ∙ <em>Oprah Magazine</em> ∙ The Skimm<strong><strong><strong><strong><strong> <strong><strong><strong>∙</strong></strong></strong></strong></strong></strong></strong></strong> <em>Marie Claire</em> <strong><em><em>∙</em> Parade</em></strong> ∙ <em>The Wall Street Journal</em><strong><strong> <strong><strong><strong><strong><strong>∙ <strong><em>Chicago Tribune <strong>∙</strong> </em></strong></strong></strong></strong></strong></strong></strong></strong><em>PopSugar&nbsp;∙&nbsp;BookPage</em> <strong><em>∙</em> BookBub</strong> ∙ Betches <strong>∙ SheReads <strong>∙ Good Housekeeping <strong><strong><strong>∙</strong></strong></strong></strong></strong> BuzzFeed<strong> <strong><strong><strong><strong><strong>∙</strong></strong></strong></strong></strong></strong> <strong>Business Insider<strong> <strong><strong><strong><strong><strong>∙</strong></strong></strong></strong></strong></strong></strong> Real Simple<strong><strong> <strong><strong><strong><strong><strong>∙</strong></strong></strong></strong></strong></strong></strong> Frolic<strong><strong> <strong><strong><strong><strong><strong>∙</strong></strong></strong></strong></strong></strong></strong> and more!</strong></p>\r\n', 384, 'English', 145612, 'book1652599761.jpg', 'content1653402876.pdf'),
(12, 3, 5, 'Beach Read', 'Emily Henry', '2022-05-15 14:31:14', '<p><strong><strong>FROM THE #1 <em>NEW YORK TIMES</em> BESTSELLING AUTHOR OF <em>PEOPLE WE MEET ON VACATION </em>AND<em> BOOK LOVERS</em>!<br />\r\n<br />\r\nA romance writer who no longer believes in love and a literary writer stuck in a rut engage in a summer-long challenge that may just upend everything they believe about happily ever afters.</strong></strong><br />\r\n<br />\r\nAugustus Everett is an acclaimed author of literary fiction. January Andrews writes bestselling romance. When she pens a happily ever after, he kills off his entire cast.<br />\r\n<br />\r\nThey&rsquo;re polar opposites.<br />\r\n<br />\r\nIn fact, the only thing they have in common is that for the next three months, they&#39;re living in neighboring beach houses, broke, and bogged down with writer&#39;s block.<br />\r\n<br />\r\nUntil, one hazy evening, one thing leads to another and they strike a deal designed to force them out of their creative ruts: Augustus will spend the summer writing something happy, and January will pen the next Great American Novel. She&rsquo;ll take him on field trips worthy of any rom-com montage, and he&rsquo;ll take her to interview surviving members of a backwoods death cult (obviously). Everyone will finish a book and no one will fall in love. Really.</p>\r\n', 384, 'English', 131846, 'book1652599874.jpg', 'content1653403000.pdf'),
(14, 2, 2, 'Marvel Comics: The Untold Story', 'Sean Howe', '2022-05-15 14:39:07', '<p>The defining, behind-the-scenes chronicle of one of the most extraordinary, beloved, and dominant pop cultural entities in America&rsquo;s history -- Marvel Comics &ndash; and the outsized personalities who made Marvel including Martin Goodman, Stan Lee, and Jack Kirby.&nbsp;&nbsp;</p>\r\n\r\n<p>&ldquo;Sean Howe&rsquo;s history of Marvel makes a compulsively readable, riotous and heartbreaking version of my favorite story, that of how a bunch of weirdoes changed the world&hellip;That it&rsquo;s all true is just frosting on the cake.&rdquo;&nbsp; &mdash;Jonathan Lethem</p>\r\n\r\n<p>For the first time,&nbsp;Marvel Comics&nbsp;tells the stories of the men who made Marvel: Martin Goodman, the self-made publisher who forayed into comics after a get-rich-quick tip in 1939, Stan Lee, the energetic editor who would shepherd the company through thick and thin for decades and Jack Kirby, the WWII veteran who would co-create Captain America in 1940 and, twenty years later, developed with Lee the bulk of the company&rsquo;s marquee characters in a three-year frenzy. Incorporating more than one hundred original interviews with those who worked behind the scenes at Marvel over a seventy-year-span,&nbsp;Marvel Comics&nbsp;packs anecdotes and analysis into a gripping narrative of how a small group of people on the cusp of failure created one of the most&nbsp;enduring pop cultural forces in contemporary America.</p>\r\n', 496, 'English', 175844, 'book1652600347.jpg', 'content1653403097.pdf'),
(15, 3, 6, 'Chasing You', 'CLARISA YANI', '2022-05-15 14:42:24', '<p>Mengejarnya ... ternyata butuh perjuangan yang teramat besar.&nbsp;</p>\r\n\r\n<p>&nbsp;</p>\r\n\r\n<p>Mengapa ia harus terlahir jauh terlambat dari lelaki itu?</p>\r\n\r\n<p>&nbsp;</p>\r\n\r\n<p>Mengapa ia jatuh cinta pada lelaki 12 tahun lebih tua darinya?</p>\r\n\r\n<p>&nbsp;</p>\r\n\r\n<p>Dan mengapa ia tidak bisa berhenti mencintainya, padahal jelas-jelas dia tidak akan pernah memiliki rasa yang sama terhadapnya. Perempuan yang lebih dewasa lah yang selalu berhasil mengikat dia. Bukan gadis 18 tahun seperti dirinya yang masih berseragam SMA.&nbsp;</p>\r\n\r\n<p>&nbsp;</p>\r\n\r\n<p>Lantas, siapa yang harus disalahkan dengan rasa ini? Ia hanya tidak bisa berhenti. Sungguh. Kamu tidak bisa memilih dengan siapa kamu jatuh cinta, bukan?&nbsp;</p>\r\n\r\n<p>&nbsp;</p>\r\n\r\n<p>&nbsp;</p>\r\n\r\n<p>&quot;Kamu tidak akan pernah tahu rasanya jatuh cinta sendirian.&quot; Allea Devgan Danishwara</p>\r\n', 889, 'Indonesia', 76235, 'book1652600544.jpg', 'content1653405715.pdf'),
(16, 3, 6, 'Convincing You', 'CLARISA YANI', '2022-05-15 14:43:48', '<p>Sekarang, biarkan aku yang berjuang untuk mempertahankan kita.</p>\r\n\r\n<p>&nbsp;</p>\r\n\r\n<p>~Extended Chapter of Chasing You~</p>\r\n', 313, 'Indonesia', 67432, 'book1652775056.jpg', 'content1653405833.pdf'),
(17, 1, 4, 'Think Like a Programmer: An Introduction to Creative Problem Solving', 'V. Anton Spraul', '2022-05-22 00:21:13', '<p>The real challenge of programming isn&#39;t learning a language&#39;s syntax&mdash;it&#39;s learning to creatively solve problems so you can build something great. In this one-of-a-kind text, author V. Anton Spraul breaks down the ways that programmers solve problems and teaches you what other introductory books often ignore: how to Think Like a Programmer. Each chapter tackles a single programming concept, like classes, pointers, and recursion, and open-ended exercises throughout challenge you to apply your knowledge.</p>\r\n\r\n<p>You&#39;ll also learn how to:<br />\r\n&ndash;Split problems into discrete components to make them easier to solve<br />\r\n&ndash;Make the most of code reuse with functions, classes, and libraries<br />\r\n&ndash;Pick the perfect data structure for a particular job<br />\r\n&ndash;Master more advanced programming tools like recursion and dynamic memory<br />\r\n&ndash;Organize your thoughts and develop strategies to tackle particular types of problems</p>\r\n\r\n<p>Although the book&#39;s examples are written in C++, the creative problem-solving concepts they illustrate go beyond any particular language; in fact, they often reach outside the realm of computer science. As the most skillful programmers know, writing great code is a creative art&mdash;and the first step in creating your masterpiece is learning to Think Like a Programmer.</p>\r\n', 256, 'English', 307838, 'book1653153673.jpg', 'content1653403054.pdf'),
(18, 2, 1, 'DC Comics novels - Harley Quinn: Mad Love', 'Paul Dini', '2022-05-22 10:58:54', '<p><strong>The definitive story of Harley Quinn by her co-creator, Paul Dini, and Pat Cadigan, revealing the secrets of her history even as she seeks to kill Batman.</strong><br />\r\nWhen she was only seven years old, Harleen Quinzel witnessed her father being beaten up by thugs, and then arrested by the police. That night she ran away to the safest place she could think of: Coney Island amusement park. But there, pursued into the Funhouse by the men who brutalised her father, she beheld unimaginable horrors.<br />\r\nYears later, Harleen has put her past behind her, and used her intelligence and ambition to escape her childhood of poverty with a career in psychiatry. Assigned to her first position at Arkham Hospital, she will discover, deep in the asylum, something dangerous and alluring, something quite unlike anything else she has ever known before: The Joker. Because why would you settle for love, when you could have MAD LOVE?<br />\r\nFrom the moment that Harleen finds a rose on her desk, to the moment she dons her harlequin hat, this is the definitive story that chronicles the obsession, the burning desire, the manic laughter, and the birth of one of the most controversial and popular comic book supervillains ever created: Harley Quinn.</p>\r\n', 288, 'English', 89636, 'book1653191934.jpg', 'content1653402786.pdf'),
(19, 3, 6, 'Bad Romance', 'Equita Millianda', '2022-05-22 11:02:49', '<p>Nathaniel Adriano Wirasetya adalah seorang cowok yang hobi banget bikin rusuh seantero sekolah. Mulai dari hal sepele kayak telat, bikin kerusuhan, sampai tawuran. Parah? Banget. Tapi statusnya sebagai cucu pemilik yayasan seolah bikin semua peraturan menguap gitu aja kalau udah menyangkut nama Nathan. Katya jengah dengan kelakuan sok berkuasa dan sok gantengnya Nathan. Sampai akhirnya Katya berani melawan, tapi justru malah membuat Nathan semakin menjadi-jadi. Sampai pada satu hari, hari dimana mereka memutuskan untuk membuat sebuah perjanjian paling laknat sepanjang masa. Dan semuanya berawal dari sana.</p>\r\n\r\n<p>[Mizan Publishing, Pastel Books, Novel, Remaja, Best Seller, Wattpad, Romance, Fiksi, Indonesia]</p>\r\n', 376, 'Indonesia', 41500, 'book1653192169.jpg', 'content1653402076.pdf'),
(20, 1, 4, 'Computers and Technology', 'RD king', '2022-05-22 11:08:27', '<p>In this guide, you&#39;ll learn which computer skills are necessary to serve your sweet spot small business clients.<br />\r\n<br />\r\nYou will learn everything you need to know about:<br />\r\n<br />\r\nComputer Backup<br />\r\nComputer Repairs<br />\r\nData-Recovery: What You Need<br />\r\nElectronics Stores<br />\r\nExternal Hard Disk Drive<br />\r\nHow To Build a PC<br />\r\niPhone Downloads<br />\r\nMalware Or Spyware<br />\r\nOnline Backup</p>\r\n', 39, 'English', 20525, 'book1653192507.jpg', 'content1653402678.pdf'),
(24, 2, 3, 'Sonic: Tangle & Whisper #0', 'Ian Flynn', '2022-05-24 18:21:47', '<p>Fan-favorites Tangle the Lemur and Whisper the Wolf take the spotlight in this special preview for their upcoming mini-series adventure! Check out a sneak peek of their next adventure as two of the newest and already most beloved Sonic characters team-up! Also includes a recap of Season 1!</p>\r\n', 14, 'English', 0, 'book1653391307.jpg', 'content1653391307.pdf'),
(25, 2, 3, 'Sonic the Hedgehog 30th Anniversary Special FCBD 2021', 'Gale Galligan', '2022-05-24 18:25:27', '<p>Celebrating 30 years of the world&#39;s fastest hedgehog! There&#39;s no telling how Sonic will react when he sees the results of Amy Rose&#39;s new hobby&mdash;she&#39;s been making tell-all comics about her adventures with Sonic, Miles &quot;Tails&quot; Prower, and their friends! Plus, fun extras to catch readers up on Sonic&#39;s ongoing adventures, on the road to issue 50!</p>\r\n', 32, 'English', 0, 'book1653391527.jpg', 'content1653391527.pdf'),
(26, 1, 4, 'Python Programming: An Introduction to Computer Science', 'John M. Zelle, Ph.D.', '2022-05-24 18:31:16', '<p>This book contains the introduction to computer science including how to write simple program, computing with numbers, strings, graphics programming, graphical objects, functions and program structures, control structures, simulation and design, algorithm, object-oriented design using python programming.</p>\r\n', 261, 'English', 0, 'book1653401620.jpg', 'content1653391876.pdf'),
(27, 1, 4, 'Web Design with HTML and CSS', 'Jeremy Osborn, Smith', '2022-05-24 18:36:40', '<p>Creating effective website requires an understanding of design principles. The <em>Web Design with HTML and CSS Digital Classroom</em> provides the information you need to design, develop, publish, and maintain websites. Whether you are just starting out in the field of web design, or are experienced with design tools like Dreamweaver or Expression Web, you&rsquo;ll find this book helpful at explaining the underlying concepts for organizing, creating, and delivering web content effectively using best practices!</p>\r\n', 307, 'English', 0, 'book1653392200.png', 'content1653392200.pdf'),
(28, 3, 5, 'Pride and Prejudice', 'Jane Austen', '2022-05-24 18:40:22', '<p>Austen&#39;s finest comedy of manners portrays life in the genteel rural society of the early 1800s, and tells of the initial misunderstandings (and mutual enlightenment) between lively and quick witted Elizabeth Bennet and the haughty Mr. Darcy.</p>\r\n', 311, 'English', 0, 'book1653392422.jpg', 'content1653392422.pdf'),
(29, 3, 6, 'Love for a Deaf Rebel-Schizophrenia on Bowen Island', 'Derrick King', '2022-05-24 18:44:18', '<p>Love for a Deaf Rebel is the true story of a tumultuous romance. With pathos and nostalgia, the author recounts his roller-coaster ride with Pearl, a vivacious deaf maverick, who, unknown to him, had paranoid schizophrenia. We follow their encounters through actual notes written before Derrick learns sign language; we go on their motorcycle ride to Mexico and Guatemala; we watch as the happy couple moves to Bowen Island, a British Columbia community with just three paved roads. Pearl and the author marry and build their dream home and hobby farm. They encounter one obstacle after another while building their life together as Pearl&rsquo;s perception of reality&mdash;and, crucially, their perception of each other&mdash;begins to change. The author learns what it means to be deaf, what it means to struggle with mental health, and what it means to love such a woman unconditionally&mdash;the ecstasy and the agony.</p>\r\n', 196, 'English', 0, 'book1653392658.jpg', 'content1653392658.pdf');

-- --------------------------------------------------------

--
-- Table structure for table `genre`
--

CREATE TABLE `genre` (
  `id` int(11) NOT NULL,
  `genre` varchar(35) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `genre`
--

INSERT INTO `genre` (`id`, `genre`) VALUES
(1, 'Computers & technology'),
(2, 'Comics'),
(3, 'Romance');

-- --------------------------------------------------------

--
-- Table structure for table `pengguna`
--

CREATE TABLE `pengguna` (
  `id` int(11) NOT NULL,
  `username` varchar(30) NOT NULL,
  `email` varchar(50) NOT NULL,
  `password` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `pengguna`
--

INSERT INTO `pengguna` (`id`, `username`, `email`, `password`) VALUES
(1, 'Albert', 'albert@gmail.com', 'fcea920f7412b5da7be0cf42b8c93759'),
(2, 'Alwin', 'alwin@gmail.com', 'fcea920f7412b5da7be0cf42b8c93759'),
(3, 'ade', 'ade@gmail.com', 'fcea920f7412b5da7be0cf42b8c93759'),
(4, 'Abigail', 'abigail@gmail.com', 'fcea920f7412b5da7be0cf42b8c93759'),
(5, 'Ferdy', 'ferdy@gmail.com', 'fcea920f7412b5da7be0cf42b8c93759'),
(6, 'Nabilah', 'nabilah@gmail.com', 'fcea920f7412b5da7be0cf42b8c93759'),
(7, 'user', 'user@gmail.com', 'fcea920f7412b5da7be0cf42b8c93759');

-- --------------------------------------------------------

--
-- Table structure for table `publisher`
--

CREATE TABLE `publisher` (
  `id` int(11) NOT NULL,
  `nama_lengkap` varchar(50) NOT NULL,
  `username` varchar(30) NOT NULL,
  `email` varchar(50) NOT NULL,
  `password` varchar(32) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `publisher`
--

INSERT INTO `publisher` (`id`, `nama_lengkap`, `username`, `email`, `password`) VALUES
(1, 'DC Comics', 'DComics', 'dcomics@gmail.com', 'fcea920f7412b5da7be0cf42b8c93759'),
(2, 'Marvel Entertainment', 'MarvelEnt', 'marvelent@gmail.com', 'fcea920f7412b5da7be0cf42b8c93759'),
(3, 'Galangpress Publisher', 'GPublisher', 'galpress@gmail.com', 'fcea920f7412b5da7be0cf42b8c93759'),
(4, 'Pragmatic Bookshelf', 'PragmaBook', 'pmtbook@gmail.com', 'fcea920f7412b5da7be0cf42b8c93759'),
(5, 'Penguin', 'Peng', 'penguin@gmail.com', 'fcea920f7412b5da7be0cf42b8c93759'),
(6, 'LovRinz Publishing', 'LovRinz', 'lrpublishing@gmail.com', 'fcea920f7412b5da7be0cf42b8c93759');

-- --------------------------------------------------------

--
-- Table structure for table `review`
--

CREATE TABLE `review` (
  `id` int(11) NOT NULL,
  `pengguna_id` int(11) NOT NULL,
  `buku_id` int(11) NOT NULL,
  `rating` int(1) NOT NULL,
  `komentar` text NOT NULL,
  `tanggal` int(11) NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `review`
--

INSERT INTO `review` (`id`, `pengguna_id`, `buku_id`, `rating`, `komentar`, `tanggal`) VALUES
(14, 5, 4, 4, 'alur ceritanya bagus', 1653025590),
(15, 3, 4, 3, 'Bagus ceritanya..seru', 1653030602),
(16, 6, 4, 4, 'Ceritanya menarik dan bagus!', 1653034436),
(19, 1, 6, 4, 'cukup bermanfaat untuk memperdalam ilmu', 1653035767),
(28, 2, 6, 5, 'Buku nya bagus untuk yang pemula maupun yang sudah mahir,harganya juga terjangkau', 1653100371),
(29, 4, 6, 5, 'Lengkap dan mudah dibawa kemana mana', 1653193823);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `buku`
--
ALTER TABLE `buku`
  ADD PRIMARY KEY (`id`),
  ADD KEY `buku_ibfk_1` (`genre_id`),
  ADD KEY `buku_ibfk_2` (`publisher_id`);

--
-- Indexes for table `genre`
--
ALTER TABLE `genre`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pengguna`
--
ALTER TABLE `pengguna`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `publisher`
--
ALTER TABLE `publisher`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `review`
--
ALTER TABLE `review`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pengguna_id` (`pengguna_id`),
  ADD KEY `buku_id` (`buku_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `buku`
--
ALTER TABLE `buku`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `genre`
--
ALTER TABLE `genre`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `pengguna`
--
ALTER TABLE `pengguna`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `publisher`
--
ALTER TABLE `publisher`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `review`
--
ALTER TABLE `review`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `buku`
--
ALTER TABLE `buku`
  ADD CONSTRAINT `buku_ibfk_1` FOREIGN KEY (`genre_id`) REFERENCES `genre` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `buku_ibfk_2` FOREIGN KEY (`publisher_id`) REFERENCES `publisher` (`id`) ON UPDATE CASCADE;

--
-- Constraints for table `review`
--
ALTER TABLE `review`
  ADD CONSTRAINT `review_ibfk_1` FOREIGN KEY (`pengguna_id`) REFERENCES `pengguna` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `review_ibfk_2` FOREIGN KEY (`buku_id`) REFERENCES `buku` (`id`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
