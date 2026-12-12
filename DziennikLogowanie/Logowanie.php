<?php
session_start();

// Kto jest już zalogowany, od razu idzie do dziennika
if (isset($_SESSION['id_uzytkownika'])) {
    header('Location: ../DziennikMojDzien/MojDzien.php');
    exit;
}

$blad = '';
$email = '';

if (isset($_POST['email'])) {
    include '../baza/polaczenie.php';

    $email = trim($_POST['email']);
    $haslo = $_POST['haslo'] ?? '';

    // Zapytanie przygotowane, żeby nikt nie wpisał kodu SQL w pole e-mail
    $zapytanie = mysqli_prepare($polaczenie, "SELECT id, haslo FROM uzytkownicy WHERE email = ?");
    mysqli_stmt_bind_param($zapytanie, 's', $email);
    mysqli_stmt_execute($zapytanie);
    $uzytkownik = mysqli_fetch_assoc(mysqli_stmt_get_result($zapytanie));

    if ($uzytkownik && password_verify($haslo, $uzytkownik['haslo'])) {
        session_regenerate_id(true);
        $_SESSION['id_uzytkownika'] = $uzytkownik['id'];
        header('Location: ../DziennikMojDzien/MojDzien.php');
        exit;
    }

    $blad = 'Nieprawidłowy e-mail lub hasło.';
}
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dziennik - Logowanie</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <div class="logo">
            <h2>Przedszkole nr 6767</h2>
            <span>DZIENNIK ELEKTRONICZNY</span>
        </div>
        <span class="pokazowa">Wersja pokazowa</span>
    </header>
    <main>
        <div class="connector">
            <div class="left">
                <div>
                    <p>DLA RODZICÓW</p>
                    <h1>Blisko tego, co<br>ważne każdego dnia.</h1>
                    <span>Zaglądaj do przedszkolnego świata swojego dziecka — w jednym, spokojnym miejscu.</span>
                </div>
                <div class="pod_reka">
                    <h3>Wszystko pod ręką</h3>
                    <span>Plan dnia, wiadomości i najważniejsze informacje z przedszkola.</span>
                    <p>MAŁE KROKI, RAZEM.</p>
                </div>
            </div>
            <div class="right">
                <h1>Witaj ponownie!</h1>
                <span>Zaloguj się do dziennika rodzica.</span>
                <form action="Logowanie.php" method="post">
                    <label for="email">Adres e-mail</label>
                    <input type="email" id="email" name="email" placeholder="Wpisz adres e-mail" value="<?php echo htmlspecialchars($email); ?>" required>
                    <label for="haslo">Hasło</label>
                    <input type="password" id="haslo" name="haslo" placeholder="Wpisz hasło" required>
<?php if ($blad != '') { ?>
                    <p class="blad"><?php echo $blad; ?></p>
<?php } ?>
                    <button type="submit" class="Przycisk">Zaloguj się -&gt;</button>
                </form>
                <div class="pokazowe_konta">
                    <h4>Wersja pokazowa</h4>
                    <span>Rodzic: olena.kowalenko@example.com<br>Nauczyciel: anna.melnyk@example.com · hasło: haslo123</span>
                </div>
            </div>
        </div>
    </main>
</body>
</html>
