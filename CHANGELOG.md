# Changelog

Alle wichtigen Änderungen am Referenzprojekt. Versionen folgen den Git-Tags.

## [1.0] – 2026-11-18

Stand zum Seminar „Laravel-Intensivschulung“ (14.–18.12.2026).

### Enthalten

- **Tag 1** (`tag1`): PHP-Kern-Beispiele (`php-kern/`), Docker-Umgebung mit Apache, PostgreSQL 17, MariaDB 11 und OpenLDAP,
  Laravel 13 mit Routing, Controllern, Blade-Layout und Bootstrap 5 über Vite (ohne CDN, ohne externe Schriften).
- **Tag 2** (`tag2`): Migrationen mit PostgreSQL-Sequenz, CHECK-Constraints und `jsonb`; Modelle Fachbereich, Kategorie,
  Beschwerde, Statuswechsel mit Relationen und Enum-Casts; Seeder für die Stadt Musterstadt; Kennzahlen mit Collections;
  Unit- und Datenbanktests.
- **Tag 3** (`tag3`): `BeschwerdeService` mit DTO `NeueBeschwerde` und Transaktionen, Trait `HatAktenzeichen`,
  abstrakter `Importer`, Anbindung der MariaDB-Bestandsdatenbank und Befehl `bestand:importieren`,
  Blade-Komponenten für barrierefreie Formulare, Form Requests mit deutschen Meldungen, Master-Detail-Ansicht mit Statusverlauf.
- **Tag 4** (`tag4`): Tabelle mit Suche, Filtern, Sortierung (`aria-sort`) und Paginierung; Excel-Export mit Laravel Excel,
  große Exporte als Queue-Job; Anmeldung lokal oder per LDAP (LdapRecord) mit Übernahme von Rolle und Fachbereich;
  `BeschwerdePolicy`, Gate `exportieren`, Sicherheits-Header, Begrenzung der Anmeldeversuche.
- **Tag 5** (`tag5`): REST-API `/api/v1/beschwerden` mit API-Resources und Sanctum-Tokens (Fähigkeiten lesen/schreiben),
  Befehl `api:token`, Feature-Tests für Masken und API, Larastan Stufe 5, GitLab-Pipeline, Produktions-Dockerfile.
- Übungsblatt `Uebungen.md` (Ü1–Ü19, Basis und Vertiefung).
- Nach `tag5`: deutsche Texte für Seitennavigation und JSON-Fehlerzusammenfassung (`lang/de.json`),
  Beispieldaten mit passenden Betreffen und deutschen Beschreibungen je Kategorie.
- Code-Kommentare verweisen auf das Handbuch „Laravel-Intensivschulung“ Version 1.0 (`→ Handbuch 6.3 „Relationen“`).

### Technik

Laravel 13.43, PHP 8.4, PostgreSQL 17, MariaDB 11, Bootstrap 5.3, PHPUnit 12, Laravel Excel 4, LdapRecord 4, Sanctum 4, Larastan 3.
