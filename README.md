# FALRA! – falmászóterem weboldal

Laravel-alapú, Herdben futtatható weboldalváz: nyitóoldal, órarend és adatbázisba mentett foglalási űrlap.

## Herd indítás

1. Herdben válaszd a **Link** lehetőséget ehhez a mappához: `C:\Users\nagym\Documents\Codex\2026-12-07\csinald\climbing-gym`.
2. A mappában futtasd: `composer install`.
3. Futtasd: `php artisan key:generate`.
4. Hozd létre a `database/database.sqlite` fájlt, majd futtasd: `php artisan migrate`.
5. Nyisd meg a Herd által adott `.test` címet.

Az alapértelmezett adatbázis SQLite. MySQL-hez a `.env` fájl `DB_` értékeit kell átírni, majd újra futtatni a migrációt.

## Fontos fájlok

- Oldalak: `resources/views/`
- Stílus: `public/css/app.css`
- Foglalási mentés: `app/Http/Controllers/BookingController.php`
- Adatbázis-séma: `database/migrations/2026_12_07_000000_create_bookings_table.php`
"# Falmaszas-weboldal" 
