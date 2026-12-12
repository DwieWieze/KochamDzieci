<?php
include '../baza/sesja.php';
$strona = 'wiadomosci';
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dziennik - Wiadomości</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <div class="logo">
            <h2>Przedszkole nr 6767</h2>
            <span>DZIENNIK ELEKTRONICZNY</span>
        </div>
        <nav>
            <a href="../DziennikMojDzien/MojDzien.php" class="Przycisk">Dziennik</a>
            <span><?php echo e($uzytkownik['imie'] . ' ' . $uzytkownik['nazwisko']); ?> · <?php echo $rodzic ? 'Rodzic' : 'Nauczyciel'; ?></span>
            <a href="../DziennikLogowanie/wyloguj.php">Wyloguj</a>
        </nav>
    </header>
    <div class="panel">
<?php include '../baza/menu.php'; ?>
        <main>
            <div class="powitanie">
                <div>
                    <h1>Blisko, nawet w ciągu dnia</h1>
                    <span>Wiadomości od wychowawcy i ważne informacje dla rodziców.</span>
                </div>
                <a href="#" class="Przycisk">Nowa wiadomość -&gt;</a>
            </div>
            <div class="connector">
                <div class="lista">
                    <div class="zakladki">
                        <a href="#" class="wybrana">Wszystkie (4)</a>
                        <a href="#">Nowe (2)</a>
                    </div>
                    <div class="wiadomosc otwarta">
                        <p>Anna Melnyk</p>
                        <h3>Zimowa pracownia</h3>
                        <span>Sofija z radością tworzy śnieżynki.</span>
                        <span class="czas">Dziś · 09:05</span>
                    </div>
                    <div class="wiadomosc">
                        <div class="connector">
                            <p>Sekretariat</p>
                            <span class="nowa">Nowa</span>
                        </div>
                        <h3>Organizacja dyżuru</h3>
                        <span>Informacje o przerwie świątecznej.</span>
                        <span class="czas">Dziś · 08:40</span>
                    </div>
                    <div class="wiadomosc">
                        <div class="connector">
                            <p>Anna Melnyk</p>
                            <span class="nowa">Nowa</span>
                        </div>
                        <h3>Piernikowy piątek</h3>
                        <span>Prosimy o podpisany fartuszek.</span>
                        <span class="czas">Wczoraj</span>
                    </div>
                    <div class="wiadomosc">
                        <p>Sekretariat</p>
                        <h3>Witamy w dzienniku</h3>
                        <span>Najważniejsze informacje na start.</span>
                        <span class="czas">4 gru</span>
                    </div>
                    <div class="info">
                        <h4>Tylko dla rodzica i przedszkola</h4>
                        <span>Wszystkie osoby i wiadomości w tym widoku są przykładowe.</span>
                    </div>
                </div>
                <div class="rozmowa">
                    <div class="temat">
                        <h2>Zimowa pracownia</h2>
                        <span>Anna Melnyk · Wychowawczyni grupy Słoneczka</span>
                    </div>
                    <p class="dzien">DZIŚ, 8 GRUDNIA 2026</p>
                    <div class="dymek">
                        <p>Anna Melnyk · 09:05</p>
                        <span>Dzień dobry! Dziś w naszej zimowej pracowni robimy papierowe śnieżynki. Sofija chętnie dołączyła do zabawy i pomaga koleżankom przy dekoracjach.</span>
                        <span>Po zajęciach wybieramy się na krótki spacer. Prosimy, aby jutro również zabrała ciepłe rękawiczki.</span>
                        <span>Pozdrawiam serdecznie, Anna</span>
                    </div>
                    <div class="dymek moj">
                        <p>Ty · 09:12</p>
                        <span>Dziękuję za wiadomość! Rękawiczki już czekają w plecaku Sofiji.</span>
                        <p class="przeczytano">Przeczytano o 09:15</p>
                    </div>
                    <form class="odpowiedz">
                        <input type="text" placeholder="Napisz odpowiedź...">
                        <div class="connector">
                            <span>Widok demonstracyjny</span>
                            <button class="Przycisk">Wyślij -&gt;</button>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
