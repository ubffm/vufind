# FiddkEdm

Generische EDM-Basis (Europeana Data Model) für VuFind 11.1.0.

Das Modul kapselt Record-Driver, XML-/XPath-Verarbeitung, Datumsformatierung, Staff View und die EDM-`RecordDataFormatter`-Spezifikationen ohne Abhängigkeiten auf `FiddkEntities`, `Fiddk` oder `FiddkApi`.

## Enthaltene Komponenten

- **Record-Driver & Traits (`src/FiddkEdm/RecordDriver/`):**
  - `SolrDefault` (erweitert `\VuFind\RecordDriver\SolrDefault` um `EdmReaderTrait` und `getIntermediates()`)
  - `SolrEdm` (erweitert `SolrDefault` um `EdmBasicTrait`: EDM-Metadaten, Titel-/Event-/Werkverknüpfungen, GND-IDs, `getYear()`)
  - `Feature\EdmReaderTrait`, `Feature\EdmBasicTrait`, `Feature\EdmRecord`
- **RecordTab (`src/FiddkEdm/RecordTab/`):**
  - `StaffViewEdm` (Alias `staffviewedm`)
- **RecordDataFormatter (`src/FiddkEdm/RecordDataFormatter/Specs/`):**
  - `Edm` (`core`, `ResourceRelated`, `SeeAlso`)
  - `EdmDefaultRecordDelegator` (Delegator auf `\VuFind\RecordDataFormatter\Specs\DefaultRecord::class`)

## Abhängigkeiten & Betrieb

- **Benötigt:** VuFind 11.1 Core (keine Abhängigkeiten auf `FiddkEntities`, `Fiddk` oder `FiddkApi`).
- **Isolierter Betrieb möglich:** `VUFIND_LOCAL_MODULES=FiddkEdm`. Optionale Backend-/Route-Abfragen (`getEventDate()`, `getTitleIfExists()`, `link-event.phtml`, `link-work.phtml`) fallen ohne `FiddkEntities` kontrolliert ab.
- **Konfiguration:**
  - PSR-4-Autoloading in `composer.local.json` (`FiddkEdm\\`)
  - Optional `EDM.internal_resource_pattern` (Standard: `#^https?://(www\.)?performing-arts\.eu/#`)
  - Tab-Zuordnung in `local/config/vufind/RecordTabs.ini` unter `[FiddkEdm\RecordDriver\SolrEdm]`

Weiterführende Architektur-, Installations- und Rollback-Hinweise siehe [`module/Fiddk/docs/README.md`](../Fiddk/docs/README.md).
