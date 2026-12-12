# KochamDzieci
Mega important Project for Ms. Klekot lesson about preschool

## Dziennik – jak uruchomić (XAMPP)
Dziennik działa na PHP i MySQL, więc trzeba go otwierać przez XAMPP, a nie dwuklikiem na pliku.

1. Zainstaluj XAMPP i w XAMPP Control Panel włącz **Apache** i **MySQL**.
2. Wejdź na http://localhost/phpmyadmin → **Importuj** → wybierz `baza/przedszkole.sql` → **Wykonaj**.
3. Podepnij folder projektu pod XAMPP (raz, w PowerShell):
   `cmd /c mklink /J C:\xampp\htdocs\KochamDzieci C:\Users\TWOJA_NAZWA\Desktop\KochamDzieci`
4. Otwórz http://localhost/KochamDzieci/Index/Index.html i kliknij **Dziennik**.

Konta testowe (hasło do wszystkich: `haslo123`):
- rodzic: `olena.kowalenko@example.com` (dwoje dzieci: Sofija i Maksym)
- nauczyciel: `anna.melnyk@example.com` (grupa Słoneczka)
- pozostałe konta są w `baza/przedszkole.sql`

Rodzic widzi tylko swoje dzieci, nauczyciel widzi całą swoją grupę i zapisuje obecności.
