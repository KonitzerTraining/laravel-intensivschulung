<?php

// Deutsche Fehlermeldungen der Validierung (APP_LOCALE=de)
// :attribute wird durch den Feldnamen aus 'attributes' unten ersetzt
// → Handbuch 12.3 „Fehlermeldungen und alte Eingaben“

return [
    'accepted' => ':attribute muss akzeptiert werden.',
    'boolean' => ':attribute muss ja oder nein sein.',
    'date' => ':attribute muss ein gültiges Datum sein.',
    'email' => ':attribute muss eine gültige E-Mail-Adresse sein.',
    'enum' => 'Der gewählte Wert für :attribute ist ungültig.',
    'exists' => 'Der gewählte Wert für :attribute ist ungültig.',
    'in' => 'Der gewählte Wert für :attribute ist ungültig.',
    'integer' => ':attribute muss eine ganze Zahl sein.',
    'max' => [
        'numeric' => ':attribute darf nicht größer als :max sein.',
        'string' => ':attribute darf höchstens :max Zeichen haben.',
        'file' => ':attribute darf höchstens :max Kilobyte groß sein.',
        'array' => ':attribute darf höchstens :max Einträge haben.',
    ],
    'min' => [
        'numeric' => ':attribute muss mindestens :min sein.',
        'string' => ':attribute muss mindestens :min Zeichen haben.',
        'file' => ':attribute muss mindestens :min Kilobyte groß sein.',
        'array' => ':attribute muss mindestens :min Einträge haben.',
    ],
    'required' => 'Bitte füllen Sie das Feld „:attribute“ aus.',
    'required_if' => 'Bitte füllen Sie „:attribute“ aus, wenn :other „:value“ ist.',
    'required_if_accepted' => 'Bitte füllen Sie „:attribute“ aus, wenn :other gewählt ist.',
    'required_with' => 'Bitte füllen Sie „:attribute“ aus, wenn :values angegeben ist.',
    'string' => ':attribute muss ein Text sein.',
    'unique' => ':attribute ist bereits vergeben.',

    // Feldnamen, wie sie in Meldungen erscheinen sollen
    'attributes' => [
        'betreff' => 'Betreff',
        'beschreibung' => 'Beschreibung',
        'ort' => 'Ort',
        'kategorie_id' => 'Kategorie',
        'eingangskanal' => 'Eingangskanal',
        'prioritaet' => 'Priorität',
        'buerger_name' => 'Name',
        'buerger_email' => 'E-Mail-Adresse',
        'buerger_telefon' => 'Telefon',
        'rueckmeldung_erwuenscht' => 'Rückmeldung erwünscht',
        'status' => 'Status',
        'bemerkung' => 'Bemerkung',
        'email' => 'E-Mail-Adresse',
        'password' => 'Kennwort',
        'benutzername' => 'Benutzername',
    ],
];
