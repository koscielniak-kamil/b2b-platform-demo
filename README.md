## Wymagania do uruchomienia

- PHP 8.3+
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
