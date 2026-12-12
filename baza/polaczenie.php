<?php
try {
    $polaczenie = mysqli_connect('localhost', 'root', '', 'przedszkole');
} catch (Exception $blad) {
    die('Brak połączenia z bazą danych. Włącz MySQL w XAMPP i zaimportuj plik baza/przedszkole.sql.');
}
mysqli_set_charset($polaczenie, 'utf8mb4');
