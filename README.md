# Beschwerdeverwaltung · Laravel-Intensivschulung

Referenzprojekt zur Laravel-Intensivschulung „Fachanwendungen mit PHP, Laravel und PostgreSQL“
(Konitzer Training, Dezember 2026). Eine Kommune – die fiktive *Stadt Musterstadt* – erfasst Beschwerden
von Bürgerinnen und Bürgern, verteilt sie an Fachbereiche und schließt sie nachvollziehbar ab.

Das Handbuch zur Schulung erklärt jeden Schritt; Kommentare im Code verweisen darauf
(z. B. `→ Handbuch 6.3 „Relationen“`).

## Inhalt

| Ordner / Datei | Inhalt |
|---|---|
| `beschwerden/` | die Laravel-Anwendung (Laravel 13, PHP 8.4, PostgreSQL 17) |
| `Uebungen.md` | Übungen Ü1–Ü19 je Seminartag, jeweils in Basis- und Vertiefungsstufe |
| `CHANGELOG.md` | Änderungen je Version |
| `.gitlab-ci.yml` | Pipeline: Codestil, statische Analyse, Tests, Docker-Image |
| `php-kern/` | kleine PHP-Skripte für den ersten Vormittag (Typen, Arrays, Klassen, Composer) |
| `docker/` | Images und Startdaten für PHP/Apache, PostgreSQL, MariaDB (Altsystem), OpenLDAP und das Produktions-Image |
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

Anmelden mit `s.berger` (Sachbearbeitung Tiefbau), `m.yilmaz` (Sachbearbeitung Ordnungsamt) oder
`k.hoffmann` (Leitung), Kennwort jeweils `schulung`. Mit `AUTH_PROVIDER=ldap` in der `.env` läuft die
Anmeldung gegen das OpenLDAP aus `compose.yaml` – dieselben drei Konten.

Weitere Befehle:

```bash
php artisan bestand:importieren      # Altdaten aus MariaDB übernehmen
php artisan queue:work               # Hintergrund-Jobs (große Excel-Exporte) abarbeiten
php artisan api:token k.hoffmann     # API-Token für die REST-API erzeugen
./vendor/bin/pint                    # Code formatieren
./vendor/bin/phpstan analyse         # statische Analyse (Larastan)
```

Statt `php artisan serve` geht auch der Apache-Container: `docker compose up -d app`, dann
<http://localhost:8080> (im Container `composer install` und `php artisan migrate --seed` ausführen:
`docker compose exec app …`).

Die Kennwörter in `compose.yaml` und `.env.example` sind Platzhalter für die lokale Schulungsumgebung.

## Stände je Seminartag

Jeder Seminartag endet mit einem Git-Tag. Wer den Anschluss verloren hat, wechselt auf den Stand des Vortags:

```bash
git checkout tag2
```

| Tag | Stand |
|---|---|
| `tag1` | PHP-Kern, Routing, Controller, Blade-Layout, Bootstrap über Vite |
| `tag2` | Migrationen, Eloquent-Modelle, Enums, Seeder und Factories, Collections, erste PHPUnit-Tests |
| `tag3` | Service mit DTO, Trait, Bestandsdatenbank MariaDB und Import, Blade-Komponenten, Eingabemasken, Statuswechsel |
| `tag4` | Tabelle mit Filter, Suche, Sortierung, Paginierung; Barrierefreiheit; Excel-Export (Queue); LDAP; Rollen und Policies |
| `tag5` | REST-API mit Sanctum, Feature-Tests, Larastan, GitLab-Pipeline, Produktions-Image |
| `v1.0` | Stand zum Seminarende: `tag5` plus deutsche Seitennavigation, realistischere Beispieldaten und Unterlagen |
