# FiddkEntities

Entitätsmodelle, -suchen, Backends und Authority-Integrationen für VuFind 11.1.0 (Personen, Körperschaften, Ereignisse und Werke).

## Abhängigkeiten

- **Benötigt:** VuFind 11.1 Core, `FiddkEdm` (`SolrEdm`, `EdmReaderTrait`) sowie `ubtue/vufind-beacon-finder` (`BEACONFinderInterface` in `SolrAuthDefault`).
- **Unabhängig von:** `Fiddk` und `FiddkApi`.

## Enthaltene Komponenten

- **Record-Driver (`src/FiddkEntities/RecordDriver/`):**
  - `SolrAuthDefault` (erweitert `\VuFind\RecordDriver\SolrAuthDefault`, nutzt `FiddkEdm\RecordDriver\Feature\EdmReaderTrait` und implementiert `BEACONFinderInterface`)
  - `SolrPerson`, `SolrCorporation`, `SolrEvent` (erweitern `SolrAuthDefault`)
  - `SolrWork` (erweitert `FiddkEdm\RecordDriver\SolrEdm`)
- **Backends, Suche & Autocomplete (`src/FiddkEntities/Search/`, `Autocomplete/`):**
  - Backend-Factories `SolrPersonBackendFactory`, `SolrCorporationBackendFactory`, `SolrEventBackendFactory`, `SolrWorkBackendFactory`
  - `Options`, `Params`, `Results` für `SolrAuthority`, `SolrPerson`, `SolrCorporation`, `SolrEvent`, `SolrWork` (inkl. Alias `\VuFind\Search\SolrAuth\Params::class`)
  - Autocomplete-Plugins `solrperson`, `solrcorporation`, `solrevent`, `solrwork`
- **Controller & Routen (`src/FiddkEntities/Controller/`, `config/module.config.php`):**
  - `AgentController` (Person mit Fallback auf Körperschaft), `EventController`, `WorkController`, `*SearchController`
  - Routen: `agentrecord`, `solrpersonrecord`, `solrcorporationrecord`, `eventrecord`, `gndeventrecord`, `solreventrecord`, `workrecord`, `solrworkrecord` sowie zugehörige Such-/Facetten-Routen
- **Externe Anbindungen & Recommendations:**
  - `Connection\Lobid`, `Connection\Wikipedia`, `Recommend\AuthorityInfo` (`authorityinfo`)
- **RecordDataFormatter (`src/FiddkEntities/RecordDataFormatter/Specs/`):**
  - `Person`, `Corporation`, `Event`, `Work` (`AbstractEntitySpecs`) und `EntitiesDefaultRecordDelegator`

## Konfiguration & Voraussetzungen

- **Ladereihenfolge:** `VUFIND_LOCAL_MODULES=FiddkEdm,FiddkEntities` (bzw. `FiddkEdm,FiddkEntities,Fiddk,FiddkApi` im Portalbetrieb).
- **INI-Dateien:** `person.ini`, `corporation.ini`, `event.ini`, `work.ini` sowie `[FiddkEntities\RecordDriver\SolrAuthDefault]` in `local/config/vufind/RecordTabs.ini`.
- **Solr-Kerne:** passende Indexe/Kerne für `SolrPerson`, `SolrCorporation`, `SolrEvent` (`authority`) und `SolrWork` (`biblio`).

Weiterführende Architektur-, Installations- und Rollback-Hinweise siehe [`module/Fiddk/docs/README.md`](../Fiddk/docs/README.md).
