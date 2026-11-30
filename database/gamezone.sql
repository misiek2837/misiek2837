CREATE DATABASE IF NOT EXISTS gamezone
CHARACTER SET utf8mb4 COLLATE utf8mb4_polish_ci;
USE gamezone;

CREATE TABLE IF NOT EXISTS gry (
  `id` int(10) UNSIGNED NOT NULL,
  `tytul` varchar(120) NOT NULL,
  `gatunek` varchar(40) NOT NULL,
  `platforma` varchar(60) NOT NULL,
  `rok` smallint(5) UNSIGNED NOT NULL,
  `ocena` decimal(3,1) NOT NULL DEFAULT 0.0,
  `opis` varchar(1000) DEFAULT NULL,
  `data_dodania` timestamp NOT NULL DEFAULT current_timestamp(),
  `zdjecie` varchar(255) DEFAULT NULL
);

INSERT INTO `gry` (`id`, `tytul`, `gatunek`, `platforma`, `rok`, `ocena`, `opis`, `data_dodania`, `zdjecie`) VALUES
(1, 'Cyberpunk 2077', 'RPG', 'PC / PlayStation 5', 2020, 9.0, 'Futurystyczna gra RPG osadzona w Night City.', '2026-11-30 16:14:53', 'c8a58be7a794e68350d01aeaceaa580a.jpg'),
(2, 'The Witcher 3: Wild Hunt', 'RPG', 'PC / Xbox / PlayStation', 2015, 9.8, 'Przygody Geralta z Rivii w rozbudowanym świecie fantasy.', '2026-11-30 16:14:53', '08fa25b939525cc762dc054ce98bb512.jpg'),
(3, 'Forza Horizon 5', 'Wyścigowa', 'PC / Xbox', 2021, 8.7, 'Dynamiczna gra wyścigowa w otwartym świecie Meksyku.', '2026-11-30 16:14:53', 'e10b50f318b8ee9d52cb071b3ca88c2d.webp'),
(5, 'Hogwarts Legacy', 'Przygodowa', 'PC / PlayStation 5', 2023, 8.4, 'Przygoda w magicznym świecie inspirowanym uniwersum czarodziejów.', '2026-11-30 16:14:53', '7bca2816090c45617965d021b0fb9efd.png'),
(6, 'Manhunt', 'Akcja', 'PC', 2006, 10.0, '', '2026-11-30 16:31:09', '6dc864d79cb27009dc0338eddef7470f.jpg'),
(8, 'Among Us', 'Strategia', 'PC / Konsole', 2018, 6.7, '', '2026-11-30 16:50:02', 'fdf369f8fe8af47d71f5a68bdd2e7013.gif');
