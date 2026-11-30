CREATE DATABASE IF NOT EXISTS gamezone
CHARACTER SET utf8mb4 COLLATE utf8mb4_polish_ci;
USE gamezone;

CREATE TABLE IF NOT EXISTS gry (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    tytul VARCHAR(120) NOT NULL,
    gatunek VARCHAR(40) NOT NULL,
    platforma VARCHAR(60) NOT NULL,
    rok SMALLINT UNSIGNED NOT NULL,
    ocena DECIMAL(3,1) NOT NULL DEFAULT 0.0,
    opis VARCHAR(1000) DEFAULT NULL,
    data_dodania TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO gry (tytul, gatunek, platforma, rok, ocena, opis) VALUES
('Cyberpunk 2077', 'RPG', 'PC / PlayStation 5', 2020, 9.0, 'Futurystyczna gra RPG osadzona w Night City.'),
('The Witcher 3: Wild Hunt', 'RPG', 'PC / Xbox / PlayStation', 2015, 9.8, 'Przygody Geralta z Rivii w rozbudowanym świecie fantasy.'),
('Forza Horizon 5', 'Wyścigowa', 'PC / Xbox', 2021, 8.7, 'Dynamiczna gra wyścigowa w otwartym świecie Meksyku.'),
('Minecraft', 'Przygodowa', 'PC / Konsole', 2011, 9.2, 'Kreatywna gra o budowaniu i eksplorowaniu świata.'),
('Hogwarts Legacy', 'Przygodowa', 'PC / PlayStation 5', 2023, 8.4, 'Przygoda w magicznym świecie inspirowanym uniwersum czarodziejów.');
