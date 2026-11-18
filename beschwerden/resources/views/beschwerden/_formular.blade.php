{{-- Partial: gemeinsame Felder für „Erfassen“ und „Bearbeiten“ – eingebunden mit @include
     → Handbuch 11.3 „Partials und Slots“ --}}
<fieldset class="mb-4">
    <legend class="h5">Anliegen</legend>
    <x-form.input name="betreff" label="Betreff" :value="$beschwerde->betreff" required maxlength="200" />
    <x-form.textarea name="beschreibung" label="Beschreibung" :value="$beschwerde->beschreibung" required
                     hilfe="Was ist passiert? Mindestens 10 Zeichen." />
    <x-form.input name="ort" label="Ort" :value="$beschwerde->ort" hilfe="Straße und Hausnummer oder Ortsbeschreibung" />
    <div class="row">
        <div class="col-md-6">
            <x-form.select name="kategorie_id" label="Kategorie" :optionen="$kategorien" :value="$beschwerde->kategorie_id" required
                           hilfe="Die Kategorie bestimmt Fachbereich und Frist." />
        </div>
        <div class="col-md-3">
            <x-form.select name="eingangskanal" label="Eingangskanal" :optionen="$kanaele" :value="$beschwerde->eingangskanal" required />
        </div>
        <div class="col-md-3">
            <x-form.select name="prioritaet" label="Priorität" :optionen="$prioritaeten" :value="$beschwerde->prioritaet ?? 'normal'" :leer="false" required />
        </div>
    </div>
</fieldset>

<fieldset class="mb-4">
    <legend class="h5">Beschwerdeführende Person <span class="fw-normal fs-6">(freiwillig)</span></legend>
    <div class="row">
        <div class="col-md-4"><x-form.input name="buerger_name" label="Name" :value="$beschwerde->buerger_name" autocomplete="name" /></div>
        <div class="col-md-4"><x-form.input name="buerger_email" label="E-Mail-Adresse" type="email" :value="$beschwerde->buerger_email" autocomplete="email" /></div>
        <div class="col-md-4"><x-form.input name="buerger_telefon" label="Telefon" type="tel" :value="$beschwerde->buerger_telefon" autocomplete="tel" /></div>
    </div>
    <x-form.checkbox name="rueckmeldung_erwuenscht" label="Rückmeldung zum Ergebnis erwünscht" :checked="$beschwerde->rueckmeldung_erwuenscht" />
</fieldset>

<p class="small text-body-secondary"><span aria-hidden="true">*</span> Pflichtfeld</p>
