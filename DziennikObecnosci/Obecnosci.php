<?php
include '../baza/sesja.php';
$strona = 'obecnosci';
$komunikat = '';

if ($rodzic) {
    // Rodzic zgłasza nieobecność dziecka (od - do)
    if (isset($_POST['od'])) {
        $od = strtotime($_POST['od']);
        $do = strtotime($_POST['do']);
        $powod = trim($_POST['powod']);

        if (!$od || !$do || $do < $od) {
            $komunikat = 'Sprawdź daty: „Do” nie może być wcześniej niż „Od”.';
        } else if ($od < strtotime($dzis)) {
            $komunikat = 'Nieobecność można zgłosić od dzisiaj.';
        } else if ($do - $od > 31 * 24 * 60 * 60) {
            $komunikat = 'Jednorazowo można zgłosić najwyżej miesiąc.';
        } else {
            $zapytanie = mysqli_prepare($polaczenie, "INSERT INTO obecnosci (id_dziecka, data, status, powod)
                VALUES (?, ?, 'nieobecny', ?)
                ON DUPLICATE KEY UPDATE status = 'nieobecny', godzina_przyjscia = NULL, powod = ?");
            // Zapisujemy każdy dzień roboczy z zakresu
            for ($dzien = $od; $dzien <= $do; $dzien = strtotime('+1 day', $dzien)) {
                if (date('N', $dzien) < 6) {
                    $data = date('Y-m-d', $dzien);
                    mysqli_stmt_bind_param($zapytanie, 'isss', $dziecko['id'], $data, $powod, $powod);
                    mysqli_stmt_execute($zapytanie);
                }
            }
            $komunikat = 'Nieobecność zgłoszona. Wychowawca zobaczy ją w dzienniku.';
        }
    }

    // Który miesiąc pokazać: z adresu (?m=2026-11) albo bieżący
    $pierwszy_dzien = false;
    if (isset($_GET['m'])) {
        $pierwszy_dzien = strtotime($_GET['m'] . '-01');
    }
    if (!$pierwszy_dzien) {
        $pierwszy_dzien = strtotime(date('Y-m-01'));
    }
    $rok = (int)date('Y', $pierwszy_dzien);
    $miesiac = (int)date('n', $pierwszy_dzien);
    $poprzedni = date('Y-m', strtotime('-1 month', $pierwszy_dzien));
    $nastepny = date('Y-m', strtotime('+1 month', $pierwszy_dzien));
    $ten_miesiac = date('Y-m', $pierwszy_dzien) == date('Y-m');

    // Dzisiejszy wpis dziecka
    $wynik = mysqli_query($polaczenie, "SELECT * FROM obecnosci WHERE id_dziecka = " . $dziecko['id'] . " AND data = '$dzis'");
    $dzisiaj = mysqli_fetch_assoc($wynik);

    // Wpisy dziecka z wybranego miesiąca
    $wynik = mysqli_query($polaczenie, "SELECT * FROM obecnosci WHERE id_dziecka = " . $dziecko['id'] . "
        AND YEAR(data) = $rok AND MONTH(data) = $miesiac");
    $wpisy = [];
    $dni_obecne = 0;
    $dni_nieobecne = 0;
    while ($wiersz = mysqli_fetch_assoc($wynik)) {
        $wpisy[date('j', strtotime($wiersz['data']))] = $wiersz;
        if ($wiersz['status'] == 'obecny') {
            $dni_obecne++;
        } else if ($wiersz['data'] <= $dzis) {
            $dni_nieobecne++;
        }
    }
} else {
    // Nauczyciel zapisuje obecności całej grupy na dziś
    if (isset($_POST['status'])) {
        $zapytanie = mysqli_prepare($polaczenie, "INSERT INTO obecnosci (id_dziecka, data, status, godzina_przyjscia)
            VALUES (?, ?, ?, ?)
            ON DUPLICATE KEY UPDATE status = ?, godzina_przyjscia = ?");
        // Bierzemy tylko dzieci z grupy tego nauczyciela
        foreach ($dzieci as $d) {
            $status = $_POST['status'][$d['id']] ?? '';
            if ($status != 'obecny' && $status != 'nieobecny') {
                continue;
            }
            $godzina = $_POST['godzina'][$d['id']] ?? '';
            if ($status == 'nieobecny' || $godzina == '') {
                $godzina = null;
            }
            mysqli_stmt_bind_param($zapytanie, 'isssss', $d['id'], $dzis, $status, $godzina, $status, $godzina);
            mysqli_stmt_execute($zapytanie);
        }
        $komunikat = 'Obecności zapisane.';
    }

    // Dzisiejsze wpisy dzieci z grupy
    $wynik = mysqli_query($polaczenie, "SELECT obecnosci.* FROM obecnosci
        JOIN dzieci ON dzieci.id = obecnosci.id_dziecka
        WHERE dzieci.id_grupy = " . $grupa['id'] . " AND obecnosci.data = '$dzis'");
    $wpisy = [];
    $obecne = 0;
    $nieobecne = 0;
    while ($wiersz = mysqli_fetch_assoc($wynik)) {
        $wpisy[$wiersz['id_dziecka']] = $wiersz;
        if ($wiersz['status'] == 'obecny') {
            $obecne++;
        } else {
            $nieobecne++;
        }
    }

    // Nieobecności zgłoszone na dziś i na kolejne dni
    $wynik = mysqli_query($polaczenie, "SELECT dzieci.imie, dzieci.nazwisko, obecnosci.data, obecnosci.powod FROM obecnosci
        JOIN dzieci ON dzieci.id = obecnosci.id_dziecka
        WHERE dzieci.id_grupy = " . $grupa['id'] . " AND obecnosci.status = 'nieobecny' AND obecnosci.data >= '$dzis'
        ORDER BY obecnosci.data, dzieci.nazwisko");
    $zgloszenia = mysqli_fetch_all($wynik, MYSQLI_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dziennik - Obecności</title>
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
<?php if ($rodzic) { ?>
            <div class="powitanie">
                <div>
                    <h1>Każdy dzień ma znaczenie</h1>
                    <span>Obecności i planowane nieobecności: <?php echo e($dziecko['imie'] . ' ' . $dziecko['nazwisko']); ?> — w jednym miejscu.</span>
                </div>
            </div>
            <div class="connector liczby">
                <div class="zielona">
                    <h2><?php echo sprintf('%02d', $dni_obecne); ?></h2>
                    <span>dni obecności</span>
                </div>
                <div>
                    <h2><?php echo sprintf('%02d', $dni_nieobecne); ?></h2>
                    <span>dni nieobecności</span>
                </div>
                <div>
                    <h2><?php echo ($dzisiaj && $dzisiaj['godzina_przyjscia']) ? substr($dzisiaj['godzina_przyjscia'], 0, 5) : '--:--'; ?></h2>
                    <span>dzisiejsze przyjście</span>
                </div>
            </div>
            <div class="connector">
                <div class="left">
                    <div class="kalendarz">
                        <div class="naglowek">
                            <h2><?php echo $miesiace_nazwy[$miesiac] . ' ' . $rok; ?></h2>
                            <div class="strzalki">
                                <a href="?m=<?php echo $poprzedni; ?>">&lt;-</a>
                                <a href="Obecnosci.php">Dzisiaj</a>
                                <a href="?m=<?php echo $nastepny; ?>">-&gt;</a>
                            </div>
                        </div>
                        <div class="connector dni">
                            <p>Pon</p>
                            <p>Wt</p>
                            <p>Śr</p>
                            <p>Czw</p>
                            <p>Pt</p>
                            <p>Sob</p>
                            <p>Ndz</p>
                        </div>
                        <div class="connector">
<?php
// Puste pola przed pierwszym dniem miesiąca
$pierwszy = date('N', mktime(0, 0, 0, $miesiac, 1, $rok));
for ($i = 1; $i < $pierwszy; $i++) {
    echo '                            <div class="pusty"></div>' . "\n";
}
// Dni miesiąca, po niedzieli nowy wiersz
$ile_dni = date('t', mktime(0, 0, 0, $miesiac, 1, $rok));
for ($dzien = 1; $dzien <= $ile_dni; $dzien++) {
    $dzien_tygodnia = date('N', mktime(0, 0, 0, $miesiac, $dzien, $rok));
    $klasa = '';
    if ($dzien_tygodnia >= 6) {
        $klasa = 'weekend';
    }
    if (isset($wpisy[$dzien])) {
        $klasa = $wpisy[$dzien]['status'];
    }
    if ($ten_miesiac && $dzien == date('j')) {
        $klasa = 'dzisiaj';
    }
    echo '                            <div class="' . $klasa . '">' . $dzien . '</div>' . "\n";
    if ($dzien_tygodnia == 7 && $dzien < $ile_dni) {
        echo '                        </div>' . "\n" . '                        <div class="connector">' . "\n";
    }
}
?>
                        </div>
                        <span class="legenda">Zieleń: obecność · Brzoskwinia: nieobecność · Żółty: dziś</span>
                    </div>
                    <div class="dzis">
                        <h2>Dzisiaj, <?php echo date('j') . ' ' . $miesiace[date('n')]; ?></h2>
<?php if (!$dzisiaj) { ?>
                        <p>Wychowawca jeszcze nie zapisał dzisiejszej obecności</p>
<?php } else if ($dzisiaj['status'] == 'obecny') { ?>
                        <p><span><?php echo substr($dzisiaj['godzina_przyjscia'], 0, 5); ?></span> Przyjście zarejestrowane przez wychowawcę</p>
<?php } else { ?>
                        <p>Nieobecność<?php if ($dzisiaj['powod']) echo ' · ' . e($dzisiaj['powod']); ?></p>
<?php } ?>
                        <span>Odbiór planowany do <?php echo substr($dziecko['godzina_odbioru'], 0, 5); ?> · odbiera <?php echo e($dziecko['kto_odbiera']); ?></span>
                    </div>
                </div>
                <div class="right">
                    <div class="formularz">
                        <h2>Zgłoś nieobecność</h2>
                        <span>Zgłoszenie dla: <?php echo e($dziecko['imie']); ?>, grupa <?php echo e($dziecko['grupa']); ?>.</span>
                        <form action="Obecnosci.php" method="post">
                            <div class="pole">
                                <label for="od">Od</label>
                                <input type="date" id="od" name="od" value="<?php echo $dzis; ?>" required>
                            </div>
                            <div class="pole">
                                <label for="do">Do</label>
                                <input type="date" id="do" name="do" value="<?php echo $dzis; ?>" required>
                            </div>
                            <div class="pole">
                                <label for="powod">Powód · opcjonalnie</label>
                                <input type="text" id="powod" name="powod" maxlength="255" placeholder="np. Sprawy rodzinne">
                            </div>
                            <div class="uwaga">
                                <h3>Spokojnie, jesteśmy w kontakcie</h3>
                                <span>Zgłoszenie trafi do wychowawcy grupy. Soboty i niedziele są pomijane.</span>
                            </div>
<?php if ($komunikat != '') { ?>
                            <p class="komunikat"><?php echo $komunikat; ?></p>
<?php } ?>
                            <button type="submit" class="Przycisk">Zgłoś nieobecność -&gt;</button>
                        </form>
                    </div>
                </div>
            </div>
<?php } else { ?>
            <div class="powitanie">
                <div>
                    <h1>Obecności w grupie <?php echo e($grupa['nazwa']); ?></h1>
                    <span>Dzisiaj, <?php echo $dzis_tekst; ?> · zaznacz, kto jest dziś w przedszkolu.</span>
                </div>
            </div>
            <div class="connector liczby">
                <div class="zielona">
                    <h2><?php echo sprintf('%02d', $obecne); ?></h2>
                    <span>obecnych dzieci</span>
                </div>
                <div>
                    <h2><?php echo sprintf('%02d', $nieobecne); ?></h2>
                    <span>nieobecnych dzieci</span>
                </div>
                <div>
                    <h2><?php echo sprintf('%02d', count($dzieci) - $obecne - $nieobecne); ?></h2>
                    <span>bez wpisu</span>
                </div>
            </div>
            <div class="connector">
                <div class="left">
                    <form class="lista" action="Obecnosci.php" method="post">
                        <h2>Lista dzieci</h2>
<?php foreach ($dzieci as $d) { ?>
<?php
    $wpis = $wpisy[$d['id']] ?? null;
    $status = $wpis ? $wpis['status'] : '';
    $godzina = ($wpis && $wpis['godzina_przyjscia']) ? substr($wpis['godzina_przyjscia'], 0, 5) : '';
?>
                        <div class="connector wiersz">
                            <div>
                                <h3><?php echo e($d['imie'] . ' ' . $d['nazwisko']); ?></h3>
                                <span><?php echo wiek($d['data_urodzenia']); ?><?php if ($d['alergie']) echo ' · Alergia: ' . e($d['alergie']); ?></span>
                            </div>
                            <select name="status[<?php echo $d['id']; ?>]">
                                <option value=""<?php if ($status == '') echo ' selected'; ?>>Bez wpisu</option>
                                <option value="obecny"<?php if ($status == 'obecny') echo ' selected'; ?>>Obecny</option>
                                <option value="nieobecny"<?php if ($status == 'nieobecny') echo ' selected'; ?>>Nieobecny</option>
                            </select>
                            <input type="time" name="godzina[<?php echo $d['id']; ?>]" value="<?php echo $godzina; ?>">
                        </div>
<?php } ?>
<?php if ($komunikat != '') { ?>
                        <p class="komunikat"><?php echo $komunikat; ?></p>
<?php } ?>
                        <button type="submit" class="Przycisk">Zapisz obecności -&gt;</button>
                    </form>
                </div>
                <div class="right">
                    <div class="formularz">
                        <h2>Zgłoszone nieobecności</h2>
                        <span>Nieobecności od dzisiaj, zgłoszone przez rodziców.</span>
<?php if (count($zgloszenia) == 0) { ?>
                        <div class="uwaga">
                            <h3>Brak zgłoszeń</h3>
                            <span>Nikt nie zgłosił nieobecności na najbliższe dni.</span>
                        </div>
<?php } ?>
<?php foreach ($zgloszenia as $z) { ?>
                        <div class="uwaga">
                            <h3><?php echo e($z['imie'] . ' ' . $z['nazwisko']); ?></h3>
                            <span><?php echo date('d.m.Y', strtotime($z['data'])); ?><?php if ($z['powod']) echo ' · ' . e($z['powod']); ?></span>
                        </div>
<?php } ?>
                    </div>
                </div>
            </div>
<?php } ?>
        </main>
    </div>
</body>
</html>
