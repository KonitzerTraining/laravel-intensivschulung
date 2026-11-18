# Übungen · Laravel-Intensivschulung

Jede Übung hat eine **Basis**-Stufe (für alle) und eine **Vertiefung** (für Schnelle oder zum Nacharbeiten).
Die Musterlösung steckt im Git-Tag des jeweiligen Tages (`git diff tag1 tag2 -- beschwerden/app` zeigt, was dazukam).
In Klammern steht das passende Handbuchkapitel.

## Tag 1 · PHP kompakt und Einstieg in Laravel

**Ü1 Umgebung prüfen** (Kap. 1)
- Basis: `docker compose up -d`, dann `docker compose ps`. Läuft alles? Projekt mit `composer install`, `npm install`, `npm run build` einrichten, `php artisan serve` starten, Startseite aufrufen.
- Vertiefung: In PhpStorm Xdebug einrichten (Port 9003) und im `StartseiteController` einen Haltepunkt setzen.

**Ü2 PHP-Kata** (Kap. 2)
- Basis: In `php-kern/` eine Datei `05-fristen.php`: Funktion `fristEnde(string $eingang, int $tage): string` mit `strict_types`, die das Datum im Format `TT.MM.JJJJ` liefert. Ein assoziatives Array Kategorie → Tage durchlaufen und alle Fristen ausgeben.
- Vertiefung: Interface `HatFrist` mit `fristTage(): int`; zwei Klassen implementieren es; eine Funktion nimmt `HatFrist` entgegen. Per Composer/PSR-4 laden.

**Ü3 Erste Routen und Controller** (Kap. 3)
- Basis: Route `/impressum` mit eigener Controller-Methode und View; im Menü verlinken.
- Vertiefung: Route `/kategorie/{name}` mit Parameter; der Name erscheint auf der Seite. Was passiert bei `<b>Test</b>` als Name?

**Ü4 Layout und Startseite** (Kap. 4)
- Basis: Den Footer um das aktuelle Jahr ergänzen; der Name der Kommune kommt aus `config('beschwerden.kommune')` und lässt sich über die `.env` ändern.
- Vertiefung: Eine eigene Bootstrap-Farbe in `app.scss` setzen und mit `npm run dev` live prüfen.

## Tag 2 · Datenbank mit Eloquent und erste Tests

**Ü5 Migrationen** (Kap. 5)
- Basis: Migration für die Tabelle `ortsteile` (Name, Postleitzahl), Seeder mit fünf Ortsteilen, `php artisan migrate:fresh --seed`.
- Vertiefung: CHECK-Constraint, dass die Postleitzahl genau fünf Ziffern hat (PostgreSQL `~ '^[0-9]{5}$'`).

**Ü6 Modelle und Relationen** (Kap. 6)
- Basis: Modell `Ortsteil` mit `#[Table]`; Beschwerde bekommt `ortsteil_id` (nullable) und die Relation `ortsteil()`. In Tinker ausprobieren.
- Vertiefung: Scope `imOrtsteil($ortsteil)` und `withCount('beschwerden')` für eine Übersicht.

**Ü7 Collections** (Kap. 7)
- Basis: In `BeschwerdeStatistik` eine Methode `anzahlJeKanal()`, die zählt, wie viele Beschwerden je Eingangskanal eingingen (Ergebnis: Label → Anzahl).
- Vertiefung: Durchschnittliche Bearbeitungsdauer in Tagen je Fachbereich (nur abgeschlossene Beschwerden), mit `groupBy` und `avg`.

**Ü8 Modelltests** (Kap. 8)
- Basis: Test, dass eine Beschwerde mit Kategorie „Müllabfuhr“ (3 Tage) die richtige Frist bekommt.
- Vertiefung: Data Provider für `Prioritaet::label()`; Test für `anzahlJeKanal()` aus Ü7.

## Tag 3 · Fachlogik, Bestandsdaten und Masken

**Ü9 Statuswechsel als Service** (Kap. 9)
- Basis: `BeschwerdeService::zuweisen(Beschwerde $b, User $bearbeitung)` setzt `bearbeitung_id` und schreibt einen Verlaufseintrag.
- Vertiefung: DTO `Statusaenderung` (readonly) für Status, Bemerkung und Person; `statusWechseln()` nimmt es entgegen.

**Ü10 Bestandsdaten** (Kap. 10)
- Basis: `php artisan bestand:importieren` ausführen, in der Tabelle die übernommenen Beschwerden finden (Eingangskanal „Brief“).
- Vertiefung: Im Altsystem eine Spalte `PLZ` ergänzen (SQL in `docker/mariadb`), im Modell lesbar machen und beim Import in `ort` übernehmen.

**Ü11 Formular-Komponenten** (Kap. 11)
- Basis: Komponente `<x-form.date>` nach dem Muster von `<x-form.input>`.
- Vertiefung: Komponente `<x-karte titel="…">` mit Slot und benanntem Slot `fuss`.

**Ü12 Beschwerdemaske** (Kap. 12)
- Basis: Feld „Ortsteil“ (aus Ü6) als Auswahlliste in die Maske; Regel `exists`.
- Vertiefung: Eigene Validierungsregel: Betreff darf nicht nur aus Großbuchstaben bestehen.

## Tag 4 · Tabellen, Barrierefreiheit, Export und Sicherheit

**Ü13 Beschwerdeliste** (Kap. 13)
- Basis: Filter „Priorität“ ergänzen; der Filter bleibt beim Blättern erhalten.
- Vertiefung: Spalte „Kategorie“ sortierbar machen (Join oder Unterabfrage) – ohne SQL-Injection-Lücke.

**Ü14 Barrierefreiheits-Check** (Kap. 14)
- Basis: Die Maske „Beschwerde erfassen“ mit axe DevTools und Lighthouse prüfen; nur mit der Tastatur ausfüllen und absenden.
- Vertiefung: Einen gefundenen Mangel beheben (oder absichtlich einen einbauen und wiederfinden), Ergebnis im Team zeigen.

**Ü15 Export** (Kap. 15)
- Basis: Spalte „Eingangskanal“ im Excel-Export ergänzen.
- Vertiefung: `export_sofort_max` auf 5 setzen, Export anstoßen, `php artisan queue:work` starten und die Datei herunterladen.

**Ü16 Policy** (Kap. 16)
- Basis: Mit `s.berger` und `k.hoffmann` anmelden und vergleichen, was jede Person darf.
- Vertiefung: Neue Regel: Sachbearbeitung darf eine Beschwerde nur bearbeiten, wenn sie ihr zugewiesen ist (Ü9) oder noch niemandem. Test dazu.

## Tag 5 · REST-API, Qualität und Betrieb

**Ü17 Beschwerde-API** (Kap. 17)
- Basis: `php artisan api:token k.hoffmann` und die API mit `curl` oder dem HTTP-Client von PhpStorm abfragen (Liste, Detail, Anlegen).
- Vertiefung: Endpunkt `GET /api/v1/kategorien` mit eigener Resource.

**Ü18 Feature-Tests** (Kap. 18)
- Basis: Test für den Filter „Priorität“ (Ü13) in der Tabelle und in der API.
- Vertiefung: Test, dass ein Token mit nur „beschwerden:lesen“ keinen Status ändern kann.

**Ü19 Pipeline** (Kap. 19)
- Basis: `./vendor/bin/pint --test` und `./vendor/bin/phpstan analyse` lokal ausführen; absichtlich einen Fehler einbauen und die Meldung lesen.
- Vertiefung: Projekt in ein GitLab-Repository pushen und die Pipeline beobachten; Larastan auf Stufe 6 stellen und die neuen Meldungen beheben.

## Transferaufgabe (Kap. 20)

Wählen Sie eine Maske Ihrer JavaFX-Anwendung und skizzieren Sie: Tabellen und Relationen (Migrationen), Modelle,
Form Request mit Regeln, Blade-Maske, Policy, Tests. Welche Logik steckt heute im Controller der JavaFX-Anwendung
und gehört künftig in einen Service?
