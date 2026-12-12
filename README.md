# KochamDzieci
Mega important Project for Ms. Klekot lesson about preschool

## Dziennik – jak uruchomić (XAMPP)
Dziennik działa na PHP i MySQL, więc działa tylko przez XAMPP. Strona główna, formularz i potwierdzenie to zwykły HTML i otwierają się też z dysku.

1. Zainstaluj XAMPP i w XAMPP Control Panel włącz **Apache** i **MySQL** (przyciski Start).
2. Wejdź na http://localhost/phpmyadmin → **Importuj** → wybierz `baza/przedszkole.sql` → **Wykonaj**.
3. Podepnij folder projektu pod XAMPP (raz, w PowerShell):
   `cmd /c mklink /J C:\xampp\htdocs\KochamDzieci C:\Users\TWOJA_NAZWA\Desktop\KochamDzieci`
4. Otwórz stronę główną i kliknij **Dziennik** w menu.

Ważne: Apache i MySQL muszą być włączone za każdym razem, kiedy otwierasz Dziennik.

## Jak się zalogować
1. Kliknij **Dziennik** w menu strony głównej (albo wejdź na http://localhost/KochamDzieci/DziennikLogowanie/Logowanie.php).
2. Wpisz **adres e-mail** jednego z kont z tabeli niżej.
3. Wpisz **hasło**: `haslo123` (takie samo dla wszystkich kont testowych).
4. Kliknij **Zaloguj się ->**.
5. Żeby wyjść, kliknij **Wyloguj** w prawym górnym rogu.

Jeśli wpiszesz zły e-mail albo hasło, pojawi się napis „Nieprawidłowy e-mail lub hasło.”.

### Konta nauczycieli
| E-mail | Osoba | Widzi |
|---|---|---|
| `anna.melnyk@example.com` | Anna Melnyk | grupę Słoneczka |
| `iryna.bondarenko@example.com` | Iryna Bondarenko | grupę Biedronki |
| `natalia.tkaczuk@example.com` | Natalia Tkaczuk | grupę Motylki |

### Konta rodziców
| E-mail | Osoba | Dzieci (grupa) |
|---|---|---|
| `olena.kowalenko@example.com` | Ołena Kowalenko | Sofija (Słoneczka), Maksym (Motylki) |
| `andrij.szewczenko@example.com` | Andrij Szewczenko | Iwan (Słoneczka), Solomija (Motylki) |
| `oksana.bojko@example.com` | Oksana Bojko | Daryna (Słoneczka) |
| `dmytro.kowalczuk@example.com` | Dmytro Kowalczuk | Artem (Słoneczka) |
| `tetiana.lysenko@example.com` | Tetiana Łysenko | Anastazja (Słoneczka), Jarosław (Motylki) |
| `mykola.marczenko@example.com` | Mykoła Marczenko | Bohdan (Słoneczka) |
| `switlana.tkaczenko@example.com` | Switłana Tkaczenko | Kateryna (Biedronki) |
| `petro.sawczenko@example.com` | Petro Sawczenko | Markijan (Biedronki) |
| `julia.rudenko@example.com` | Julia Rudenko | Wiktoria (Biedronki), Danyło (Motylki) |
| `wiktoria.moroz@example.com` | Wiktoria Moroz | Taras (Biedronki), Mila (Motylki) |
| `oleksandr.krawczenko@example.com` | Ołeksandr Krawczenko | Zlata (Biedronki), Ewa (Motylki) |
| `marija.poliszczuk@example.com` | Marija Połiszczuk | Ołeh (Biedronki) |

## Jak działa Dziennik

### Konto rodzica
- Widzi **tylko swoje dzieci**. Cudzego dziecka nie da się otworzyć, nawet zmieniając adres strony.
- Jeśli ma kilkoro dzieci, w menu po lewej jest link **„Przełącz na: …”**.
- **Mój dzień** – czy dziecko jest dziś w przedszkolu i o której przyszło, kto je odbiera i o której.
- **Obecności** – kalendarz miesiąca (zielony: obecny, brzoskwiniowy: nieobecny, żółty: dziś), strzałki `<-` `->` zmieniają miesiąc.
- **Zgłoś nieobecność** – wybierz daty „Od” i „Do” (najwcześniej od dzisiaj), wpisz powód i kliknij przycisk. Soboty i niedziele są pomijane. Zgłoszenie od razu widzi wychowawczyni grupy.

### Konto nauczyciela
- Widzi **całą swoją grupę**: imiona, wiek i alergie dzieci.
- **Mój dzień** – ile dzieci jest dziś obecnych, nieobecnych i bez wpisu.
- **Obecności** – przy każdym dziecku wybierz „Obecny” albo „Nieobecny”, wpisz godzinę przyjścia i kliknij **Zapisz obecności ->**. Obecności zapisują się na dzisiejszy dzień.
- Po prawej widać **nieobecności zgłoszone przez rodziców** od dzisiaj.

**Wiadomości** i **Jadłospis** mają na razie stałą, przykładową treść (nie są w bazie). Kalendarz i Płatności jeszcze nie działają.

## Czy to działa dla każdego rodzica?
Tak. Każde dziecko w bazie ma przypisane konto rodzica (kolumna `id_rodzica` w tabeli `dzieci`). Po zalogowaniu Dziennik sam szuka w bazie dzieci tego rodzica i pokazuje tylko je, więc działa tak samo dla każdego konta – także dla nowych.

Ograniczenie: każde dziecko ma **jedno** konto rodzica. Drugi rodzic (np. tata) nie ma osobnego konta – loguje się na to samo.

## Jak dodać nowego rodzica i dziecko
W phpMyAdmin wybierz bazę `przedszkole` → zakładka **SQL** → wklej i kliknij **Wykonaj**:

```sql
-- nowy rodzic, hasło takie jak u innych: haslo123
INSERT INTO uzytkownicy (email, haslo, imie, imie_wolacz, nazwisko, telefon, rola)
SELECT 'jan.nowak@example.com', haslo, 'Jan', 'Janie', 'Nowak', '+380 50 000 00 00', 'rodzic' FROM uzytkownicy WHERE id = 4;

-- jego dziecko w grupie 1 (1 = Słoneczka, 2 = Biedronki, 3 = Motylki)
INSERT INTO dzieci (imie, nazwisko, data_urodzenia, id_grupy, id_rodzica, alergie, kto_odbiera, godzina_odbioru)
VALUES ('Ola', 'Nowak', '2022-04-01', 1, (SELECT id FROM uzytkownicy WHERE email = 'jan.nowak@example.com'), NULL, 'tata', '16:00');
```

Hasła w bazie są zaszyfrowane, dlatego nowe konto kopiuje zaszyfrowane hasło z konta nr 4 – czyli też ma hasło `haslo123`.
`imie_wolacz` to imię w wołaczu, potrzebne do powitania („Dzień dobry, Janie!”).

Żeby wrócić do danych z początku, zaimportuj jeszcze raz `baza/przedszkole.sql` – usuwa starą bazę i tworzy ją od nowa.
