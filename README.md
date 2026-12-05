# Odmiana imion dla Mautica 5 i 6

Mautic zna imię odbiorcy tylko w mianowniku. Wpiszesz w mailu „Cześć {contactfield=firstname}” i wyjdzie „Cześć Anna”, a po polsku mówimy „Cześć Anno”. Ten plugin dokłada tokeny, które podają imię w potrzebnym przypadku, więc w newsletterze może stać „Droga Kasiu”, „mamy coś dla Piotra” albo „porozmawiaj z Agnieszką”.

Tokeny działają w treści maila, w temacie, w wersji tekstowej i na stronach docelowych. Imiona odmienia sam kod pluginu, więc nic nie wychodzi do zewnętrznych usług. Plugin powstał na potrzeby newslettera Fundacji FEER, ale przyda się każdemu, kto pisze z Mautica po polsku.

![Wynik tokenów dla przykładowych imion i przykładowy mail](docs/odmiana-tokeny.png)

## Tokeny

| Token                             | Przypadek                    | Przykład                |
| --------------------------------- | ---------------------------- | ----------------------- |
| `{polish_firstname_genitive}`     | dopełniacz (kogo? czego?)    | dla Anny, dla Piotra    |
| `{polish_firstname_dative}`       | celownik (komu? czemu?)      | Annie, Piotrowi         |
| `{polish_firstname_accusative}`   | biernik (kogo? co?)          | widzę Annę, Piotra      |
| `{polish_firstname_instrumental}` | narzędnik (z kim? z czym?)   | z Anną, z Piotrem       |
| `{polish_firstname_locative}`     | miejscownik (o kim? o czym?) | o Annie, o Piotrze      |
| `{polish_firstname_vocative}`     | wołacz                       | Anno!, Piotrze!, Kasiu! |

Tokeny są widoczne w podpowiedziach edytora maili i stron. Mautic podmienia je przy wysyłce i w podglądzie maila w przeglądarce. Na stronie docelowej imię pochodzi z kontaktu rozpoznanego przez Mautica (np. po kliknięciu linku z maila), a u anonimowego gościa token daje pusty ciąg. Zwykłe `{contactfield=firstname}` działa dalej. Plugin nie używa zapisu `{contactfield=firstname|…}`, bo Mautic traktuje część po `|` jako wartość domyślną.

Przykład: `Droga {polish_firstname_vocative}, mamy coś dla {polish_firstname_genitive}.` przy imieniu „kasia” daje „Droga Kasiu, mamy coś dla Kasi.”

Gdy imienia brak albo zawiera cyfry lub inne znaki niebędące literami, token daje pusty ciąg. Wysyłka nigdy się nie przerywa. Przy pustym imieniu `Cześć {polish_firstname_vocative}!` da „Cześć !”, więc tokenów najlepiej używać w wysyłkach do segmentów z wypełnionym imieniem.

## Jak odmienia

- **Płeć** rozpoznaje po końcówce. Imiona na `-a` są żeńskie, z wyjątkami męskimi (Kuba, Barnaba, Bonawentura, Kosma, Jarema, Zawisza…).
- **Żeńskie na -a:** dopełniacz `-y` po twardych (Anny), `-i` po k, g, l (Moniki, Olgi, Oli), `-ii`/`-ji` dla `-ia`/`-ja` (Julii, Alicji), a po samogłosce `-i` (Maja → Mai). Celownik i miejscownik z obocznościami (Marcie, Magdzie, Barbarze, Monice, Oldze). Wołacz `-o` (Anno), a dla zdrobnień `-u` (Kasiu, Zosiu, Olu).
- **Żeńskie bez -a** (Ines, Carmen, Naomi, Nicole) zostają nieodmienione.
- **Męskie na spółgłoskę:** ruchome `e` (Marek → Marka, Paweł → Pawła, Kacper → Kacpra), `x` → `ks` (Alex → Aleksa), miękkie (Staś → Stasia). Wołacz `-e`/`-u` (Piotrze, Tomku).
- **Męskie na -a** odmieniają się jak żeńskie (Kuby, Kubie, Kubę, Kubą, Kubo).
- **Męskie na -o:** Mieszko → Mieszka, z rozszerzeniem tematu Bruno → Brunona, Hugo → Hugona.
- **Męskie na -i, -y, -e** odmieniają się jak przymiotnik (Jerzego, Antoniemu, Dantem).
- **Obce:** apostrof tylko przy niemej końcówce w piśmie (Mike → Mike’a, George → George’a, Harry → Harry’ego). Kevin → Kevina i Charlie → Charliego bez apostrofu. Jessica → Jessiki.
- **Wielkość liter:** `anna` i `ANNA` dają „Anno”. Zapis mieszany (McDonald) zostaje. Imiona złożone odmienia częściami (Anna Maria → Anno Mario, Anna-Maria → Anny-Marii).

## Własne wyjątki

W `config/local.php` Mautica:

```php
'polish_declension_exceptions' => [
    'Zdzich' => ['wolacz' => 'Zdzichu', 'dopelniacz' => 'Zdzicha'],
    'Nel'    => ['Neli', 'Neli', 'Nel', 'Nel', 'Neli', 'Nelu'], // D, C, B, N, Msc, W
],
```

Klucze przypadków mogą być polskie (`dopelniacz`, `celownik`, `biernik`, `narzednik`, `miejscownik`, `wolacz`) albo angielskie (`genitive`…). Lista bez kluczy oznacza kolejność D, C, B, N, Msc, W. Przypadki, których nie podasz, liczą się z reguł. Po zmianie wyczyść cache Mautica.

## Instalacja

Mautic 5 albo 6, PHP 8.1 lub nowszy:

```bash
cd /ścieżka/do/mautica/plugins
git clone https://github.com/ziemowit-gil/mautic-polish-declension.git MauticPolishDeclensionBundle
cd ..
php bin/console cache:clear
php bin/console mautic:plugins:reload
```

Na marketing.feer.org.pl (MyDevil s89) katalog `plugins` jest w `~/domains/marketing.feer.org.pl/public_html`, a konsola to `~/mautic/bin/console`. Plugin pojawi się w Ustawienia → Pluginy jako „Odmiana imion (polska deklinacja)”. Nie wymaga konfiguracji.

Instalacja na marketing.feer.org.pl (5.12.2026):

![Instalacja: git clone, cache:clear, mautic:plugins:reload, mautic:feer:clear-cache](docs/instalacja.png)

## Testy

```bash
cd Tests && composer install && vendor/bin/phpunit
```

Testy nie potrzebują Mautica. Obejmują ponad 60 imion we wszystkich przypadkach, rozpoznawanie płci, wielkość liter, imiona złożone, puste i błędne wartości, własne wyjątki oraz podmianę tokenów w treści.

## Licencja

GPL-3.0-or-later. Autor: Ziemowit Gil <ziemowit.gil@gmail.com>.
