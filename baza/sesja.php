<?php
// Dołączany na górze każdej strony dziennika.
// Sprawdza, czy ktoś jest zalogowany, i pobiera jego dane z bazy.
session_start();

if (!isset($_SESSION['id_uzytkownika'])) {
    header('Location: ../DziennikLogowanie/Logowanie.php');
    exit;
}

include '../baza/polaczenie.php';
date_default_timezone_set('Europe/Kyiv');

$id_uzytkownika = (int)$_SESSION['id_uzytkownika'];
$wynik = mysqli_query($polaczenie, "SELECT * FROM uzytkownicy WHERE id = $id_uzytkownika");
$uzytkownik = mysqli_fetch_assoc($wynik);

if (!$uzytkownik) {
    session_destroy();
    header('Location: ../DziennikLogowanie/Logowanie.php');
    exit;
}

$rodzic = $uzytkownik['rola'] == 'rodzic';

if ($rodzic) {
    // Rodzic widzi tylko swoje dzieci
    $wynik = mysqli_query($polaczenie, "SELECT dzieci.*, grupy.nazwa AS grupa
        FROM dzieci JOIN grupy ON grupy.id = dzieci.id_grupy
        WHERE dzieci.id_rodzica = $id_uzytkownika ORDER BY dzieci.data_urodzenia DESC");
    $dzieci = mysqli_fetch_all($wynik, MYSQLI_ASSOC);

    if (count($dzieci) == 0) {
        die('Do tego konta nie jest przypisane żadne dziecko.');
    }

    // Które dziecko pokazać: z adresu (?dziecko=13), z sesji albo pierwsze.
    // Szukamy tylko wśród dzieci tego rodzica, więc cudzego dziecka nie da się otworzyć.
    if (isset($_GET['dziecko'])) {
        $_SESSION['dziecko'] = (int)$_GET['dziecko'];
    }
    $dziecko = $dzieci[0];
    if (isset($_SESSION['dziecko'])) {
        foreach ($dzieci as $d) {
            if ($d['id'] == $_SESSION['dziecko']) {
                $dziecko = $d;
            }
        }
    }
} else {
    // Nauczyciel widzi swoją grupę i wszystkie dzieci w niej
    $wynik = mysqli_query($polaczenie, "SELECT * FROM grupy WHERE id_nauczyciela = $id_uzytkownika");
    $grupa = mysqli_fetch_assoc($wynik);

    if (!$grupa) {
        die('To konto nauczyciela nie ma przypisanej grupy.');
    }

    $wynik = mysqli_query($polaczenie, "SELECT * FROM dzieci WHERE id_grupy = " . $grupa['id'] . " ORDER BY nazwisko, imie");
    $dzieci = mysqli_fetch_all($wynik, MYSQLI_ASSOC);
}

// Daty po polsku
$dni_tygodnia = ['', 'PONIEDZIAŁEK', 'WTOREK', 'ŚRODA', 'CZWARTEK', 'PIĄTEK', 'SOBOTA', 'NIEDZIELA'];
$miesiace = ['', 'stycznia', 'lutego', 'marca', 'kwietnia', 'maja', 'czerwca', 'lipca', 'sierpnia', 'września', 'października', 'listopada', 'grudnia'];
$miesiace_nazwy = ['', 'Styczeń', 'Luty', 'Marzec', 'Kwiecień', 'Maj', 'Czerwiec', 'Lipiec', 'Sierpień', 'Wrzesień', 'Październik', 'Listopad', 'Grudzień'];
$dzis = date('Y-m-d');
$dzis_tekst = date('j') . ' ' . $miesiace[date('n')] . ' ' . date('Y');

// Wiek dziecka, np. "4 lata" albo "5 lat"
function wiek($data_urodzenia)
{
    $lata = date_diff(date_create($data_urodzenia), date_create('today'))->y;
    if ($lata >= 2 && $lata <= 4) {
        return $lata . ' lata';
    }
    return $lata . ' lat';
}

// Skrót, żeby nie pisać za każdym razem htmlspecialchars
function e($tekst)
{
    return htmlspecialchars($tekst ?? '');
}
