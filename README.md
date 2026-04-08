## Architektura i Decyzje Projektowe

- **Domain-Driven Design (Lite)**: Aplikacja została podzielona na domeny `Orders`, `Products`, `Users` aby odseparować logikę biznesową od architektury.
- **Pragmatyczne podejście**: Zdecydowałem się na modele Eloquenta wewnątrz domen, aby w pełni wykorzystać możliwości frameworka przy jednoczesnym zachowaniu czystości biznesowej.
- **DTOs & Value objects & Enums**: Wykorzystanie obiektów wartości i enumeracji do reprezentowania stałych i złożonych typów danych, co poprawia czytelność i utrzymanie kodu.
- **Action Classes**: Logika procesów jest zawarta w pojedynczych klasach, co ułatwi odnajdywanie się w kodzie oraz jego testowanie.

## Co można dodać/ulepszyć w przyszłości
- Dopisanie testów jednostkowych
- Obsługa powiadomień emailowych dla klientów i adminów sklepu
- Zaimplementowanie systemu ról i uprawnień dla klientów oraz adminów sklepu
- Wprowadzenie event sourcingu w celu zachowania historii zmian w systemie dla np produktów i zamówień

## Wymagania
- Composer

## Uruchomienie aplikacji

1. Pobierz kod źródłowy z repozytorium.
2. Skopiuj plik .env `cp .env.example .env`
3. Zainstaluj niezbędne paczki `composer install --dev`
4. Uruchom środowisko `./vendor/bin/sail up`
5. Uruchom migracje `./vendor/bin/sail artisan migrate`
6. Wygeneruj klucz aplikacji `./vendor/bin/sail artisan key:generate`

## Uruchomienie testów

1. Skopiuj plik .env `cp .env.example .env.testing`
2. Wewnątrz skopiowanego pliku w pkt.1 zmień nazwę bazy danych `DB_DATABASE=testing` oraz nazwe środowiska `APP_ENV=testing`
2. Uruchom migracje dla bazy testowej `./vendor/bin/sail artisan migrate --env=testing`
3. Wygeneruj klucz aplikacji dla środowiska testowego `./vendor/bin/sail artisan key:generate --env=testing`
3. Uruchom testy `./vendor/bin/sail artisan test`
