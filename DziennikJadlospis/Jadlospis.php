<?php
include '../baza/sesja.php';
$strona = 'jadlospis';
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dziennik - Jadłospis</title>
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
                    <h1>Jadłospis i alergeny</h1>
                    <span>Posiłki grupy <?php echo e($rodzic ? $dziecko['grupa'] : $grupa['nazwa']); ?>: godziny, składniki i alergeny.</span>
                </div>
                <div class="data">
                    <p><?php echo $dni_tygodnia[date('N')]; ?></p>
                    <span><?php echo $dzis_tekst; ?></span>
                </div>
            </div>
            <div class="connector">
                <div class="left posilki">
                    <h2>Posiłki dnia</h2>
                    <div class="posilek">
                        <div class="pora">
                            <span class="godzina">08:30</span>
                            <p>Śniadanie</p>
                        </div>
                        <h3>Owsianka z jabłkiem</h3>
                        <div class="skladniki">
                            <span><b>Składniki:</b> Płatki owsiane, mleko, jabłko i cynamon.</span>
                        </div>
                        <div class="alergeny">
                            <p>Alergeny:</p>
                            <span class="plakietka">Mleko</span>
                            <span class="plakietka">Zboża z glutenem (owies)</span>
                        </div>
                    </div>
                    <div class="posilek">
                        <div class="pora">
                            <span class="godzina">12:00</span>
                            <p>Obiad</p>
                        </div>
                        <h3>Zupa dyniowa, pulpeciki z ryżem</h3>
                        <div class="skladniki">
                            <span><b>Zupa dyniowa:</b> Dynia, ziemniaki, marchew i śmietanka.</span>
                            <span><b>Pulpeciki z ryżem:</b> Mięso z indyka, jaja, bułka tarta pszenna i ryż.</span>
                        </div>
                        <div class="alergeny">
                            <p>Alergeny:</p>
                            <span class="plakietka">Mleko</span>
                            <span class="plakietka">Jaja</span>
                            <span class="plakietka">Zboża z glutenem (pszenica)</span>
                        </div>
                    </div>
                    <div class="posilek">
                        <div class="pora">
                            <span class="godzina">14:30</span>
                            <p>Podwieczorek</p>
                        </div>
                        <h3>Jogurt naturalny i gruszka</h3>
                        <div class="skladniki">
                            <span><b>Składniki:</b> Jogurt naturalny z mleka krowiego i świeża gruszka.</span>
                        </div>
                        <div class="alergeny">
                            <p>Alergeny:</p>
                            <span class="plakietka">Mleko</span>
                        </div>
                    </div>
                </div>
                <div class="right">
                    <div class="zestawienie">
                        <div>
                            <h2>Alergeny w menu</h2>
                            <span>Zobacz, w których potrawach występują.</span>
                        </div>
                        <div class="linia"></div>
                        <div>
                            <p>Mleko</p>
                            <span>Owsianka, zupa dyniowa i jogurt naturalny.</span>
                        </div>
                        <div class="linia"></div>
                        <div>
                            <p>Jaja</p>
                            <span>Pulpeciki z indyka.</span>
                        </div>
                        <div class="linia"></div>
                        <div>
                            <p>Zboża z glutenem</p>
                            <span>Owies w owsiance i pszenica w bułce tartej w pulpecikach.</span>
                        </div>
                    </div>
                    <div class="uwaga">
                        <p>WERSJA POKAZOWA</p>
                        <h2>Potwierdź skład w przedszkolu</h2>
                        <span>Składniki i alergeny na tym ekranie są przykładowe. Jeśli dziecko ma alergię, potwierdź aktualny skład i ryzyko kontaktu z alergenami z przedszkolem.</span>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
