<?php
include '../baza/sesja.php';
$strona = 'mojdzien';

if ($rodzic) {
    // Dzisiejsza obecność wybranego dziecka
    $wynik = mysqli_query($polaczenie, "SELECT * FROM obecnosci WHERE id_dziecka = " . $dziecko['id'] . " AND data = '$dzis'");
    $obecnosc = mysqli_fetch_assoc($wynik);
} else {
    // Ile dzieci z grupy jest dziś obecnych, a ile nie
    $wynik = mysqli_query($polaczenie, "SELECT obecnosci.status FROM obecnosci
        JOIN dzieci ON dzieci.id = obecnosci.id_dziecka
        WHERE dzieci.id_grupy = " . $grupa['id'] . " AND obecnosci.data = '$dzis'");
    $obecne = 0;
    $nieobecne = 0;
    while ($wiersz = mysqli_fetch_assoc($wynik)) {
        if ($wiersz['status'] == 'obecny') {
            $obecne++;
        } else {
            $nieobecne++;
        }
    }
    $bez_wpisu = count($dzieci) - $obecne - $nieobecne;
}
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dziennik - Mój dzień</title>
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
            <span class="pokazowa">Wersja pokazowa</span>
            <span><?php echo e($uzytkownik['imie'] . ' ' . $uzytkownik['nazwisko']); ?> · <?php echo $rodzic ? 'Rodzic' : 'Nauczyciel'; ?></span>
            <a href="../DziennikLogowanie/wyloguj.php">Wyloguj</a>
        </nav>
    </header>
    <div class="panel">
<?php include '../baza/menu.php'; ?>
        <main>
            <div class="powitanie">
                <div>
                    <h1>Dzień dobry, <?php echo e($uzytkownik['imie_wolacz']); ?>!</h1>
<?php if ($rodzic) { ?>
                    <span>Zobacz, jak <?php echo e($dziecko['imie']); ?> spędza dzień w przedszkolu.</span>
<?php } else { ?>
                    <span>Tak wygląda dzisiejszy dzień grupy <?php echo e($grupa['nazwa']); ?>.</span>
<?php } ?>
                </div>
                <div class="data">
                    <p><?php echo $dni_tygodnia[date('N')]; ?></p>
                    <span><?php echo $dzis_tekst; ?></span>
                </div>
            </div>
<?php if ($rodzic) { ?>
            <div class="connector podsumowanie">
<?php if (!$obecnosc) { ?>
                <div>
                    <p>Obecność</p>
                    <h2>Brak wpisu</h2>
                    <span>Wychowawca jeszcze nie zapisał obecności</span>
                </div>
<?php } else if ($obecnosc['status'] == 'obecny') { ?>
                <div class="zielona">
                    <p>Obecność</p>
                    <h2>W przedszkolu</h2>
                    <span>Przyjście o <?php echo substr($obecnosc['godzina_przyjscia'], 0, 5); ?></span>
                </div>
<?php } else { ?>
                <div>
                    <p>Obecność</p>
                    <h2>Nieobecność</h2>
                    <span><?php echo $obecnosc['powod'] ? e($obecnosc['powod']) : 'Zgłoszona nieobecność'; ?></span>
                </div>
<?php } ?>
                <div>
                    <p>Samopoczucie</p>
                    <h2>Dobry humor</h2>
                    <span>Chętnie bawi się z grupą</span>
                </div>
                <div>
                    <p>Odbiór dziecka</p>
                    <h2>Do <?php echo substr($dziecko['godzina_odbioru'], 0, 5); ?></h2>
                    <span>Odbiera <?php echo e($dziecko['kto_odbiera']); ?></span>
                </div>
            </div>
<?php } else { ?>
            <div class="connector podsumowanie">
                <div class="zielona">
                    <p>Obecne dzieci</p>
                    <h2><?php echo $obecne; ?> z <?php echo count($dzieci); ?></h2>
                    <span>Zapisane w dzienniku</span>
                </div>
                <div>
                    <p>Nieobecne</p>
                    <h2><?php echo $nieobecne; ?></h2>
                    <span>Zgłoszone przez rodziców lub wpisane</span>
                </div>
                <div>
                    <p>Bez wpisu</p>
                    <h2><?php echo $bez_wpisu; ?></h2>
                    <span>Uzupełnij w zakładce Obecności</span>
                </div>
            </div>
<?php } ?>
            <div class="connector">
                <div class="left">
                    <div class="plan">
                        <h2>Małe przygody dzisiaj</h2>
                        <div class="connector">
                            <p>08:00</p>
                            <div>
                                <h3>Dzień dobry!</h3>
                                <span>Swobodna zabawa i śniadanie</span>
                            </div>
                            <span class="status">Za nami</span>
                        </div>
                        <div class="connector">
                            <p>09:00</p>
                            <div>
                                <h3>Zimowa pracownia</h3>
                                <span>Tworzymy śnieżynki z papieru</span>
                            </div>
                            <span class="status teraz">Teraz</span>
                        </div>
                        <div class="connector">
                            <p>11:00</p>
                            <div>
                                <h3>Ruch i natura</h3>
                                <span>Spacer i obserwowanie zimy</span>
                            </div>
                            <span class="status">Przed nami</span>
                        </div>
                        <div class="connector">
                            <p>13:00</p>
                            <div>
                                <h3>Chwila odpoczynku</h3>
                                <span>Bajka, relaks i spokojne zabawy</span>
                            </div>
                            <span class="status">Przed nami</span>
                        </div>
                    </div>
                    <div class="ogloszenie">
                        <p>WARTO PAMIĘTAĆ · 11 GRUDNIA</p>
                        <h2>Piątek pachnący piernikami</h2>
                        <span>W piątek wspólnie pieczemy pierniki. Prosimy o przyniesienie podpisanego fartuszka dla dziecka.</span>
                    </div>
                </div>
                <div class="right">
                    <div class="talerz">
                        <h2>Dziś na talerzu</h2>
                        <div>
                            <p>08:30 · Śniadanie</p>
                            <span>Owsianka z jabłkiem</span>
                        </div>
                        <div>
                            <p>12:00 · Obiad</p>
                            <span>Zupa dyniowa, pulpeciki z ryżem</span>
                        </div>
                        <div>
                            <p>14:30 · Podwieczorek</p>
                            <span>Jogurt naturalny i gruszka</span>
                        </div>
                        <a href="../DziennikJadlospis/Jadlospis.php">Szczegóły i alergeny -&gt;</a>
                    </div>
                    <div class="kontakt">
                        <h2>Jesteśmy w kontakcie</h2>
<?php if ($rodzic) { ?>
                        <span>Masz pytanie o dzień dziecka? Napisz do wychowawczyni grupy <?php echo e($dziecko['grupa']); ?>.</span>
                        <a href="../DziennikWiadomosci/Wiadomosci.php" class="Przycisk">Napisz wiadomość -&gt;</a>
<?php } else { ?>
                        <span>Rodzice mogą mieć pytania o dzień w grupie <?php echo e($grupa['nazwa']); ?>. Sprawdź nowe wiadomości.</span>
                        <a href="../DziennikWiadomosci/Wiadomosci.php" class="Przycisk">Przejdź do wiadomości -&gt;</a>
<?php } ?>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
