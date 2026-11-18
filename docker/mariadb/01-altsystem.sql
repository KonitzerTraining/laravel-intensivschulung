-- Schema des Altsystems (JavaFX-Anwendung) – bewusst „gewachsen“:
-- Großbuchstaben, Abkürzungen, Statuscodes statt Klartext, keine Zeitstempel-Spalten.
-- → Handbuch 10.3 „Legacy-Schemata auf Eloquent abbilden“

CREATE TABLE BESCHW_ALT (
    LFD_NR      INT          NOT NULL PRIMARY KEY,
    EINGANG     DATE         NOT NULL,
    BETREFF     VARCHAR(120) NOT NULL,
    TEXT_LANG   TEXT,
    AMT_KZ      CHAR(2)      NOT NULL,   -- Kürzel des Fachbereichs: 66, 32, 67, 70, 10
    KAT_TXT     VARCHAR(60)  NOT NULL,   -- Kategorie als Freitext
    STAT        CHAR(1)      NOT NULL,   -- O = offen, E = erledigt, A = abgelehnt
    MELDER      VARCHAR(150)             -- Name, leer bei anonymer Meldung
) DEFAULT CHARSET = utf8mb4;

INSERT INTO BESCHW_ALT VALUES
 (1001, '2025-03-04', 'Schlagloch Bahnhofstraße 12', 'Tiefes Loch vor der Einfahrt, Gefahr für Radfahrer.', '66', 'Straßenschaden', 'E', 'Petra Lange'),
 (1002, '2025-03-10', 'Laterne Parkweg dunkel', 'Seit einer Woche kein Licht auf dem Fußweg.', '66', 'Straßenbeleuchtung', 'E', NULL),
 (1003, '2025-05-21', 'Lärm Gaststätte am Markt', 'Musik bis 2 Uhr nachts am Wochenende.', '32', 'Lärm', 'A', 'Jens Albrecht'),
 (1004, '2025-06-02', 'Müll am Glascontainer', 'Säcke neben den Containern Lindenplatz.', '70', 'Illegale Ablagerung', 'E', 'Aylin Demir'),
 (1005, '2025-08-15', 'Schaukel kaputt', 'Kette der Schaukel am Spielplatz Rosenhof gerissen.', '67', 'Spielplatz', 'O', 'Thomas Weber'),
 (1006, '2025-09-30', 'Wartezeit Bürgerbüro', 'Über zwei Stunden Wartezeit trotz Termin.', '10', 'Wartezeit', 'O', NULL),
 (1007, '2025-10-11', 'Ast hängt über Gehweg', 'Großer abgebrochener Ast in der Eichenallee.', '67', 'Baumpflege', 'O', 'Sabine Krüger'),
 (1008, '2025-11-03', 'Tonne nicht geleert', 'Biotonne Gartenstraße 5 zum dritten Mal vergessen.', '70', 'Müllabfuhr', 'E', 'Karl Busch');
