# Beschwerdeverwaltung · Laravel-Intensivschulung

Referenzprojekt zur Laravel-Intensivschulung „Fachanwendungen mit PHP, Laravel und PostgreSQL“
(Konitzer Training, Dezember 2026). Eine Kommune – die fiktive *Stadt Musterstadt* – erfasst Beschwerden
von Bürgerinnen und Bürgern, verteilt sie an Fachbereiche und schließt sie nachvollziehbar ab.

Das Handbuch zur Schulung erklärt jeden Schritt; Kommentare im Code verweisen darauf
(z. B. `→ Handbuch 6.3 „Relationen“`).

## Inhalt

| Ordner | Inhalt |
|---|---|
| `beschwerden/` | die Laravel-Anwendung (Laravel 13, PHP 8.4, PostgreSQL 17) |
| `php-kern/` | kleine PHP-Skripte für den ersten Vormittag (Typen, Arrays, Klassen, Composer) |
| `docker/` | Images und Startdaten für PHP/Apache, PostgreSQL, MariaDB (Altsystem) und OpenLDAP |
| `compose.yaml` | startet die ganze Umgebung |

## Schnellstart

```bash
docker compose up -d                 # PostgreSQL (5433), MariaDB (3307), LDAP (3389), Apache (8080)
cd beschwerden
cp .env.example .env
composer install
npm install && npm run build
php artisan key:generate
php artisan migrate --seed
php artisan serve                    # http://localhost:8000
php artisan test                     # alle Tests
```

Die Kennwörter in `compose.yaml` und `.env.example` sind Platzhalter für die lokale Schulungsumgebung.

## Stände je Seminartag

Jeder Seminartag endet mit einem Git-Tag. Wer den Anschluss verloren hat, wechselt auf den Stand des Vortags:

```bash
git checkout tag2
```

| Tag | Stand |
|---|---|
| `tag1` | PHP-Kern, Routing, Controller, Blade-Layout, Bootstrap über Vite |
