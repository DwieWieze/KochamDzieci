-- Baza danych dziennika Przedszkola nr 6767
-- Import: phpMyAdmin -> Importuj -> wybierz ten plik -> Wykonaj
-- Hasło do wszystkich kont testowych: haslo123

DROP DATABASE IF EXISTS przedszkole;
CREATE DATABASE przedszkole CHARACTER SET utf8mb4 COLLATE utf8mb4_polish_ci;
USE przedszkole;

-- Konta: rodzice i nauczyciele
CREATE TABLE uzytkownicy (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(100) NOT NULL UNIQUE,
    haslo VARCHAR(255) NOT NULL,
    imie VARCHAR(50) NOT NULL,
    imie_wolacz VARCHAR(50) NOT NULL,
    nazwisko VARCHAR(50) NOT NULL,
    telefon VARCHAR(20),
    rola ENUM('rodzic', 'nauczyciel') NOT NULL
);

-- Grupy przedszkolne, każda ma jednego wychowawcę
CREATE TABLE grupy (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nazwa VARCHAR(50) NOT NULL,
    sala VARCHAR(20) NOT NULL,
    wiek VARCHAR(20) NOT NULL,
    id_nauczyciela INT,
    FOREIGN KEY (id_nauczyciela) REFERENCES uzytkownicy(id)
);

-- Dzieci, każde w jednej grupie i z jednym kontem rodzica
CREATE TABLE dzieci (
    id INT AUTO_INCREMENT PRIMARY KEY,
    imie VARCHAR(50) NOT NULL,
    nazwisko VARCHAR(50) NOT NULL,
    data_urodzenia DATE NOT NULL,
    id_grupy INT NOT NULL,
    id_rodzica INT NOT NULL,
    alergie VARCHAR(255),
    kto_odbiera VARCHAR(50) NOT NULL,
    godzina_odbioru TIME NOT NULL,
    FOREIGN KEY (id_grupy) REFERENCES grupy(id),
    FOREIGN KEY (id_rodzica) REFERENCES uzytkownicy(id)
);

-- Obecności: jeden wpis na dziecko na dzień
CREATE TABLE obecnosci (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_dziecka INT NOT NULL,
    data DATE NOT NULL,
    status ENUM('obecny', 'nieobecny') NOT NULL,
    godzina_przyjscia TIME,
    powod VARCHAR(255),
    UNIQUE (id_dziecka, data),
    FOREIGN KEY (id_dziecka) REFERENCES dzieci(id) ON DELETE CASCADE
);

-- Nauczyciele (id 1-3) i rodzice (id 4-15)
INSERT INTO uzytkownicy (id, email, haslo, imie, imie_wolacz, nazwisko, telefon, rola) VALUES
(1, 'anna.melnyk@example.com', '$6$H1j1d48qx6dE8o25$6QYpDd/PVn6lGcMT9aGKCWlwvICez4yipWZZ36AXcuUCecVx6u1trC4RTXhmWetdrvR5UBThDVK67ZNoRq3CH/', 'Anna', 'Anno', 'Melnyk', '+380 67 111 22 01', 'nauczyciel'),
(2, 'iryna.bondarenko@example.com', '$6$xOI7wM8IIw.MGRk4$lIajyudKqsZOJVYlNXRmyn7honfo7GrWIrtt063pRRuIbb1tjWgWT0gqthlQSsW5LtuRaz7m5/6/sMDGRIPKd1', 'Iryna', 'Iryno', 'Bondarenko', '+380 67 111 22 02', 'nauczyciel'),
(3, 'natalia.tkaczuk@example.com', '$6$a/ymKcafonyic.wk$ExzUJrVYkiNO.IhhgluIHUTq7yh4Gssf1aqbRDUrO4YPSIMYxP/u4F71/0Q94D88vMasmo35Q1iZ2h/lMyymr/', 'Natalia', 'Natalio', 'Tkaczuk', '+380 67 111 22 03', 'nauczyciel'),
(4, 'olena.kowalenko@example.com', '$6$Ys.aa/TayEiCZRPs$dEOFcmF./yPWuYAGWo1Ys1AEyl3dUrLXCrKMGFFjCtTkVY86sUkdoT1w/g.hTkQYWyLwoZBFLEEB56UyHCppM1', 'Ołena', 'Ołeno', 'Kowalenko', '+380 50 200 10 04', 'rodzic'),
(5, 'andrij.szewczenko@example.com', '$6$IvCNhmP09FImnBx4$PZ6Yv0ZDZzukVxheKzkzniA0TTKoQdEvKoA1iFh7uiDtKELwE0Dgi7eEfdQGvyOoZd5STHuTxgLBzpY2lVvVG0', 'Andrij', 'Andriju', 'Szewczenko', '+380 50 200 10 05', 'rodzic'),
(6, 'oksana.bojko@example.com', '$6$ZetAzh1tRmyOh4WK$plLReLVGSYJG7qymSwdYTgscpPSro4//dk/JTY./8qsA781KiJ8c5z44RohYXr7KuMTQkkXw9t3nl5LJH3S4q1', 'Oksana', 'Oksano', 'Bojko', '+380 50 200 10 06', 'rodzic'),
(7, 'dmytro.kowalczuk@example.com', '$6$GNf1HRgVT7HsadHq$llvTIuElz.tXkqNeGvaemHmIvV1i/UNM.Rm1y81E9dS0ilTTxxHddMQYEUd5EK9tVl7afP9X5cnu4yaxVivyp1', 'Dmytro', 'Dmytrze', 'Kowalczuk', '+380 50 200 10 07', 'rodzic'),
(8, 'tetiana.lysenko@example.com', '$6$WnubJDPLMubVcKIb$eDaboavSpcBMFHvj6larnyO66Fmd5pHv.pT8oMewdzoTuo1CJX9efy7fJEkLNUwSAn3dlYbrY31g542dY9Xbj/', 'Tetiana', 'Tetiano', 'Łysenko', '+380 50 200 10 08', 'rodzic'),
(9, 'mykola.marczenko@example.com', '$6$1zu2NKAd/FPep2rj$Ww3bTHEn8pzoHENSSnc15ahA7G3Tu.bUwweE4kjrQgLfSpsceqeGPSKjyjypwYTlWVevjRY7T7I2hB.y6w8hM/', 'Mykoła', 'Mykoło', 'Marczenko', '+380 50 200 10 09', 'rodzic'),
(10, 'switlana.tkaczenko@example.com', '$6$.Ekq3xFpB5Xom/yS$xU1Pb25t/C7YLxoC.Wtm26YvZDt1hOIQCDlwIE.7q3K.tcZWJ5fqHZdzrL4G9m19Xn9tjpquRFctY.uvG6KJx1', 'Switłana', 'Switłano', 'Tkaczenko', '+380 50 200 10 10', 'rodzic'),
(11, 'petro.sawczenko@example.com', '$6$G5IlVylzXQ3wgrY0$aAstsVpvq/uqNPpO8nrmw/a4p61OTjxP4uMYw2IiRjgi3CA73KSBp2o.bix0yaj.SETZ5eR.xDUOqv7FQj315/', 'Petro', 'Petrze', 'Sawczenko', '+380 50 200 10 11', 'rodzic'),
(12, 'julia.rudenko@example.com', '$6$TkM6SKzmsuyjw..G$d3tUBWNlEafJoRM3YmWUCNjgWz.CmWMC7GT7xkLxnx8gjrJt4s7kbDqTeucUxMbFrFTXhmCKl4mCTMWbdWLo50', 'Julia', 'Julio', 'Rudenko', '+380 50 200 10 12', 'rodzic'),
(13, 'wiktoria.moroz@example.com', '$6$xFMBqvMycKx9nMxb$00lleW2AqFqhwK.z1VOI.FxX047ZrF.3iYCw7OATVVzchydAmC7pooYxJoLKbggyPEFPILQ/qiHkVbKRbFHJj1', 'Wiktoria', 'Wiktorio', 'Moroz', '+380 50 200 10 13', 'rodzic'),
(14, 'oleksandr.krawczenko@example.com', '$6$lc8MKaaeeSnmZ8Kw$7ktAVdyUcIBovZS9pxVNXs9EnGPTc.mcQBa.wk9uQ5fNXcjw2lvrnxO6jXHcht7pgqCwL0V5.4vwyjDvkVFmD.', 'Ołeksandr', 'Ołeksandrze', 'Krawczenko', '+380 50 200 10 14', 'rodzic'),
(15, 'marija.poliszczuk@example.com', '$6$izNwOSsD7bN4fPuC$8.2aYNTwRmd1.fAnDRWxIPMZNOWYGLyljl33XKLY7KiXfHhfyoLJURM54RtaFP0AMiTQloWwjjU2S95.OLdia0', 'Marija', 'Marijo', 'Połiszczuk', '+380 50 200 10 15', 'rodzic');

INSERT INTO grupy (id, nazwa, sala, wiek, id_nauczyciela) VALUES
(1, 'Słoneczka', 'Sala 2', '3-4 lata', 1),
(2, 'Biedronki', 'Sala 3', '4-5 lat', 2),
(3, 'Motylki', 'Sala 5', '5-6 lat', 3);

INSERT INTO dzieci (id, imie, nazwisko, data_urodzenia, id_grupy, id_rodzica, alergie, kto_odbiera, godzina_odbioru) VALUES
(1, 'Sofija', 'Kowalenko', '2022-05-14', 1, 4, NULL, 'mama', '16:30'),
(2, 'Iwan', 'Szewczenko', '2022-03-02', 1, 5, NULL, 'tata', '15:30'),
(3, 'Daryna', 'Bojko', '2022-09-21', 1, 6, 'Orzechy', 'mama', '16:00'),
(4, 'Artem', 'Kowalczuk', '2022-01-11', 1, 7, NULL, 'babcia', '15:00'),
(5, 'Anastazja', 'Łysenko', '2022-07-30', 1, 8, 'Mleko', 'mama', '16:30'),
(6, 'Bohdan', 'Marczenko', '2022-11-05', 1, 9, NULL, 'tata', '17:00'),
(7, 'Kateryna', 'Tkaczenko', '2021-04-18', 2, 10, NULL, 'mama', '16:00'),
(8, 'Markijan', 'Sawczenko', '2021-02-27', 2, 11, 'Jaja', 'tata', '16:30'),
(9, 'Wiktoria', 'Rudenko', '2021-08-09', 2, 12, NULL, 'mama', '15:30'),
(10, 'Taras', 'Moroz', '2021-06-15', 2, 13, NULL, 'dziadek', '15:00'),
(11, 'Zlata', 'Krawczenko', '2021-10-03', 2, 14, NULL, 'tata', '16:30'),
(12, 'Ołeh', 'Połiszczuk', '2021-12-20', 2, 15, 'Gluten', 'mama', '17:00'),
(13, 'Maksym', 'Kowalenko', '2020-08-12', 3, 4, NULL, 'mama', '16:30'),
(14, 'Solomija', 'Szewczenko', '2020-03-07', 3, 5, NULL, 'tata', '15:30'),
(15, 'Danyło', 'Rudenko', '2020-05-25', 3, 12, NULL, 'mama', '15:30'),
(16, 'Mila', 'Moroz', '2020-01-30', 3, 13, 'Gluten', 'dziadek', '15:00'),
(17, 'Jarosław', 'Łysenko', '2020-11-11', 3, 8, NULL, 'mama', '16:30'),
(18, 'Ewa', 'Krawczenko', '2020-07-04', 3, 14, 'Truskawki', 'tata', '16:30');

-- Obecności z grudnia 2026 (dni robocze 1-11 grudnia), wszyscy obecni
INSERT INTO obecnosci (id_dziecka, data, status, godzina_przyjscia) SELECT id, '2026-12-01', 'obecny', '08:05' FROM dzieci;
INSERT INTO obecnosci (id_dziecka, data, status, godzina_przyjscia) SELECT id, '2026-12-02', 'obecny', '07:58' FROM dzieci;
INSERT INTO obecnosci (id_dziecka, data, status, godzina_przyjscia) SELECT id, '2026-12-03', 'obecny', '08:10' FROM dzieci;
INSERT INTO obecnosci (id_dziecka, data, status, godzina_przyjscia) SELECT id, '2026-12-04', 'obecny', '08:02' FROM dzieci;
INSERT INTO obecnosci (id_dziecka, data, status, godzina_przyjscia) SELECT id, '2026-12-07', 'obecny', '08:15' FROM dzieci;
INSERT INTO obecnosci (id_dziecka, data, status, godzina_przyjscia) SELECT id, '2026-12-08', 'obecny', '08:12' FROM dzieci;
INSERT INTO obecnosci (id_dziecka, data, status, godzina_przyjscia) SELECT id, '2026-12-09', 'obecny', '07:55' FROM dzieci;
INSERT INTO obecnosci (id_dziecka, data, status, godzina_przyjscia) SELECT id, '2026-12-10', 'obecny', '08:07' FROM dzieci;
INSERT INTO obecnosci (id_dziecka, data, status, godzina_przyjscia) SELECT id, '2026-12-11', 'obecny', '08:01' FROM dzieci;

-- Kilka nieobecności
UPDATE obecnosci SET status = 'nieobecny', godzina_przyjscia = NULL, powod = 'Przeziębienie' WHERE id_dziecka = 3 AND data IN ('2026-12-07', '2026-12-08');
UPDATE obecnosci SET status = 'nieobecny', godzina_przyjscia = NULL, powod = 'Wizyta u lekarza' WHERE id_dziecka = 10 AND data = '2026-12-03';
UPDATE obecnosci SET status = 'nieobecny', godzina_przyjscia = NULL, powod = 'Choroba' WHERE id_dziecka = 16 AND data IN ('2026-12-09', '2026-12-10', '2026-12-11');
UPDATE obecnosci SET status = 'nieobecny', godzina_przyjscia = NULL, powod = 'Wyjazd rodzinny' WHERE id_dziecka = 13 AND data = '2026-12-04';

-- Nieobecność zgłoszona przez rodzica na przyszły tydzień
INSERT INTO obecnosci (id_dziecka, data, status, powod) VALUES
(4, '2026-12-14', 'nieobecny', 'Sprawy rodzinne'),
(4, '2026-12-15', 'nieobecny', 'Sprawy rodzinne');
