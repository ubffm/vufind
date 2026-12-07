# FID Darstellende Künste – Modul- & Entwickler-Dokumentation

Diese Dokumentation beschreibt die modulare Architektur, Konfiguration und Erweiterbarkeit der lokalen FIDDK-Module für VuFind 11.1.0:

- **`module/FiddkEdm`** (`FiddkEdm\`): generische EDM-Basis (Record-Driver, XML-Reader/Parser, Datumsformatierung, Staff View, EDM-`RecordDataFormatter`-Specs; siehe auch [`module/FiddkEdm/README.md`](../../FiddkEdm/README.md)). Eigenständig ohne `FiddkEntities`/`Fiddk` nutzbar.
- **`module/FiddkEntities`** (`FiddkEntities\`): Entitätsmodelle und -suchen für Personen (`SolrPerson`), Körperschaften (`SolrCorporation`), Ereignisse (`SolrEvent`) und Werke (`SolrWork`), inkl. Backend-Factories, Autocomplete, Entitäts-Controller/Routen, `Lobid`, `Wikipedia`, `AuthorityInfo` und Entitäts-`RecordDataFormatter`-Specs (siehe auch [`module/FiddkEntities/README.md`](../../FiddkEntities/README.md)). Benötigt `FiddkEdm`, aber kein `Fiddk`.
- **`module/Fiddk`** (`Fiddk\`): Portalschicht (Bootstrapper/Wagtail-Navigation, `DataProviderService`, `PortalRecordService`, Portal-Controller/Overrides, `Blender`/`Solr`-Results, `SimilarItemsCarousel`, `Statistics`, View-Helper inkl. `RecordDataFormatter`-Integration, Portal-Specs).
- **`module/FiddkApi`** (`FiddkApi\`): nachgelagertes API-Modul (`/api/v1/person*`, `corporation*`, `event*`, `work*`, `search`) über die Backend-IDs `SolrPerson`, `SolrCorporation`, `SolrEvent`, `SolrWork`.

---

## Inhalte

1. [Modul-Abhängigkeitsgraph](#1-modul-abhängigkeitsgraph)
2. [Installation, Autoloading & Ladereihenfolge](#2-installation-autoloading--ladereihenfolge)
3. [FiddkEdm – EDM-Basis](#3-fiddkedm--edm-basis)
4. [FiddkEntities – Entitäten & Authority-Anbindung](#4-fiddkentities--entitäten--authority-anbindung)
5. [Fiddk – Portal-Integration & Services](#5-fiddk--portal-integration--services)
6. [FiddkApi & Theme-Integration](#6-fiddkapi--theme-integration)
7. [Konfiguration, INI- & Solr-Voraussetzungen](#7-konfiguration-ini--solr-voraussetzungen)
8. [Erweiterungshinweise](#8-erweiterungshinweise)
9. [Rollback-Hinweise](#9-rollback-hinweise)
10. [Lizenz](#10-lizenz)

---

## 1. Modul-Abhängigkeitsgraph

```text
VuFind 11.1 Core + ubtue/vufind-beacon-finder
  ▲
  │
FiddkEdm  (keine Abhängigkeiten auf FiddkEntities, Fiddk oder FiddkApi)
  ▲
  ├── FiddkEntities  (nutzt FiddkEdm\RecordDriver\SolrEdm & EdmReaderTrait;
  │                   implementiert BEACONFinderInterface; kein Fiddk-Bezug)
  │
  └── Fiddk  (nutzt FiddkEdm-Datenstrukturen über RecordDriver-Interfaces;
              ergänzt Provider/SeeAlso über DefaultRecord-Delegator & Portal-Helper)

FiddkApi ──► nutzt Backend-IDs (SolrPerson, SolrCorporation, SolrEvent, SolrWork)
             und VuFindApi (keine direkten PHP-Klassenimporte aus Fiddk*)

themes/fiddk ──► nutzt Fiddk\View\Helper\Fiddk\* und RecordDataFormatter-Kontexte
                 (erbt bootstrap5 + Mixin beacon_finder_mixin)
```

---

## 2. Installation, Autoloading & Ladereihenfolge

### PSR-4-Registrierung (`composer.local.json`)

Da `config/application.config.php` `'use_laminas_loader' => false` setzt, erfolgt das Autoloading zentral über Composer (`composer.local.json`):

```json
"autoload": {
    "psr-4": {
        "FiddkEdm\\": [
            "module/FiddkEdm/src/FiddkEdm",
            "module/FiddkEdm"
        ],
        "FiddkEntities\\": [
            "module/FiddkEntities/src/FiddkEntities",
            "module/FiddkEntities"
        ],
        "Fiddk\\": [
            "module/Fiddk/src/Fiddk",
            "module/Fiddk"
        ],
        "FiddkApi\\": [
            "module/FiddkApi/src/FiddkApi",
            "module/FiddkApi"
        ]
    }
}
```

Nach Änderungen an `composer.local.json` Autoloader neu erzeugen:

```bash
composer dump-autoload --no-scripts
```

### Modulladereihenfolge (`VUFIND_LOCAL_MODULES`)

Verbindliche Reihenfolge für den vollständigen Portalbetrieb:

```text
VUFIND_LOCAL_MODULES=FiddkEdm,FiddkEntities,Fiddk,FiddkApi
```

Die Reihenfolge steuert insbesondere die Kette der `DelegatorFactory`-Aufrufe auf `\VuFind\RecordDataFormatter\Specs\DefaultRecord::class`:
1. `FiddkEdm\RecordDataFormatter\Specs\EdmDefaultRecordDelegator` (`core`, `ResourceRelated`, EDM-Basis für `SeeAlso`),
2. `FiddkEntities\RecordDataFormatter\Specs\EntitiesDefaultRecordDelegator` (`Person*`, `Corporation*`, `Event*`, `Work*`),
3. `Fiddk\RecordDataFormatter\Specs\PortalDefaultRecordDelegator` (`Provider` + `Availability`/`Ask Archive` in `SeeAlso`).

Unterstützte Teilkombinationen:
- Nur EDM: `VUFIND_LOCAL_MODULES=FiddkEdm`
- EDM + Entitäten ohne Portal: `VUFIND_LOCAL_MODULES=FiddkEdm,FiddkEntities`
- EDM + Portal ohne Entitäten: `VUFIND_LOCAL_MODULES=FiddkEdm,Fiddk`

Konfiguriert in `vufind-env.sh`, `local/config/docker/docker-compose.yml`, `local/config/docker/vufind/Dockerfile` und `local/config/docker/vufind/docker-vufind.conf`.

---

## 3. FiddkEdm – EDM-Basis

- **Record-Driver & Traits (`module/FiddkEdm/src/FiddkEdm/RecordDriver/`):**
  - `SolrDefault` (`\VuFind\RecordDriver\SolrDefault` + `EdmReaderTrait`, `getIntermediates()`).
  - `SolrEdm` (`SolrDefault` + `EdmBasicTrait`): Metadaten-Getter (`getGeographicsType()`, `getDatesType()`, `getExtent()`, `getCallNumber()`, `getTOC()`, `getLicenseLink()`, `getDigitalCopies()`, `getCatalogueLink()`, `getAllRecordLinks()`, `getEvents()`, `getWorks()`, `getAllSubjectHeadings()`, `getYear()`).
  - `Feature\EdmReaderTrait`: Lazy-Loading von `EdmRecord` aus `fullrecord`, `getXML('edm')`, `translateDate()`, `formatToDate()`.
  - `Feature\EdmBasicTrait`: enthält fehlertolerante Abfragen (`queryRecordId()`, `checkExistence()`, `getTitleIfExists()`, `getEventDate()`), die bei fehlendem `searchService` oder fehlendem `SolrEvent`-Backend kontrolliert auf `null`/`0` abfallen.
  - `Feature\EdmRecord`: SimpleXML-/XPath-Wrapper. Die Erkennung interner Ressourcen-URIs nutzt standardmäßig `#^https?://(www\.)?performing-arts\.eu/#` und ist über `EDM.internal_resource_pattern` (in `Record.ini` oder `config.ini`) konfigurierbar.
- **RecordTab:** `FiddkEdm\RecordTab\StaffViewEdm` (Alias `staffviewedm`, Permission `access.StaffViewTab`).
- **Specs:** `FiddkEdm\RecordDataFormatter\Specs\Edm` + `EdmDefaultRecordDelegator`.
- **Theme-Fallbacks bei isoliertem Betrieb:** `themes/fiddk/templates/RecordDriver/SolrEdm/link-event.phtml` und `link-work.phtml` fangen fehlende Entitätsrouten (`eventrecord`, `workrecord`) ab und geben den Titel ohne `FiddkEntities` als Plaintext aus.

---

## 4. FiddkEntities – Entitäten & Authority-Anbindung

- **Record-Driver (`module/FiddkEntities/src/FiddkEntities/RecordDriver/`):**
  - `SolrAuthDefault` erweitert `\VuFind\RecordDriver\SolrAuthDefault`, nutzt `\FiddkEdm\RecordDriver\Feature\EdmReaderTrait` und implementiert `\VuFindHttp\HttpServiceAwareInterface` sowie `\VuFindBEACONFinder\RecordDriver\Feature\BEACONFinderInterface` (`ubtue/vufind-beacon-finder`).
  - `SolrPerson`, `SolrCorporation`, `SolrEvent` erweitern `SolrAuthDefault`.
  - `SolrWork` erweitert `\FiddkEdm\RecordDriver\SolrEdm`.
- **Backends & Suche (`vufind.plugin_managers`):**
  - `search_backend`: `SolrPersonBackendFactory`, `SolrCorporationBackendFactory`, `SolrEventBackendFactory`, `SolrWorkBackendFactory` (nutzen `\VuFind\RecordDriver\PluginManager::getSolrRecord($data, '<Backend>', '')`).
  - `search_options`, `search_params` (`\VuFind\Search\Solr\ParamsFactory::class`), `search_results` für `solrauthority` (inkl. Override `\VuFind\Search\SolrAuth\Params::class`), `solrperson`, `solrcorporation`, `solrevent`, `solrwork`.
- **Autocomplete & Recommendations:** `SolrPerson`, `SolrCorporation`, `SolrEvent`, `SolrWork` (`autocomplete`) und `AuthorityInfo` (`recommend`).
- **Externe Anbindungen:** `Connection\Lobid` (GND-JSON), `Connection\Wikipedia` (Wikimedia-API / Bildnachweise).
- **Controller & Routen:** `AgentController` (Person mit Fallback auf Körperschaft), `EventController`, `WorkController`, `*SearchController` sowie `eventrecord`, `gndeventrecord`, `solreventrecord`, `agentrecord`, `solrpersonrecord`, `solrcorporationrecord`, `workrecord`, `solrworkrecord` und zugehörige Such-/Facetten-Routen.
- **Specs:** `Person`, `Corporation`, `Event`, `Work` (+ `AbstractEntitySpecs`, `EntitiesDefaultRecordDelegator`).

---

## 5. Fiddk – Portal-Integration & Services

- **Bootstrap & CMS:** `Fiddk\Bootstrapper` erweitert `\VuFind\Bootstrapper` und setzt über `Fiddk\Connection\Wagtail::getNav()` `navigation` im Root-ViewModel.
- **Portal-Services (`module/Fiddk/src/Fiddk/Service/`):**
  - `DataProviderService` (+ Factory): `getInstitutionLinked()`, `getMoreAboutProvider()`, `getInfoAboutProvider()`, `getDProvFromConfig()`, `findProviderCodeByMatch()` auf Basis von `[DataProvider]` in `config.ini` / `config.base.ini`.
  - `PortalRecordService` (+ Factory): `isArchiveRecord()`, `askArchive()`, `getKVKLink()` auf Basis von `SearchService` und `[KVK] excluded_institutions[]`.
- **View-Helper (`Fiddk\View\Helper\`):**
  - `Fiddk\View\Helper\Fiddk\Record` (+ `RecordFactory`): stellt Portalmethoden über `$this->record($driver)` für Templates und `RecordDataFormatter` bereit. `RecordFactory` prüft `$container->has(...)` für `DataProviderService` und `PortalRecordService`, sodass `themes/fiddk` auch ohne aktives `Fiddk`-Modul (z. B. isolierter `FiddkEdm`-Lauf) fehlerfrei instanziiert wird.
  - `Fiddk\View\Helper\Fiddk\RecordDataFormatter` (mit `\VuFind\View\Helper\Root\RecordDataFormatterFactory` in `themes/fiddk/theme.config.php`): unterstützt `recordHelperMethod` für `Portal`-Specs.
  - `LayoutClass`, `Piwik`, `RecordExists` (+ `RecordExistsFactory`).
- **Portal-Specs:** `Fiddk\RecordDataFormatter\Specs\Portal` + `PortalDefaultRecordDelegator` (`Provider` und `Availability` / `Ask Archive` in `SeeAlso`).
- **Controller, Suche, Tab & Block:**
  - Controller & Overrides: `ContentController`, `DataProviderController`, `FeedbackController`, `RecordController`, `SearchController`, `ShowcaseController`.
  - Suche: `Fiddk\Search\Solr\Results`, `Fiddk\Search\Blender\Results`.
  - RecordTab: `SimilarItemsCarousel` (+ Factory).
  - ContentBlock: `Statistics` (+ Factory).

---

## 6. FiddkApi & Theme-Integration

- **`module/FiddkApi`:** bleibt eigenständiges nachgelagertes Modul. Es benötigt die aktiven Such-Backends `SolrPerson`, `SolrCorporation`, `SolrEvent`, `SolrWork` (bereitgestellt durch `FiddkEntities`).
- **`themes/fiddk`:** erbt `bootstrap5` und das Mixin `beacon_finder_mixin`. Template-Pfade (`RecordDriver/SolrEdm/*`, `RecordDriver/SolrAuthDefault/*`, `RecordDriver/DefaultRecord/*`, `RecordTab/*`) basieren auf den kurzen Klassennamen der Treiber und bleiben modulübergreifend kompatibel.

---

## 7. Konfiguration, INI- & Solr-Voraussetzungen

- **`local/config/vufind/RecordTabs.ini`:**
  - `[FiddkEdm\RecordDriver\SolrEdm]` → `SimilarItemsCarousel`, `TOC`, `StaffViewEdm`
  - `[FiddkEntities\RecordDriver\SolrAuthDefault]` → `StaffViewEdm`
- **Suchkonfigurationen (bei aktivem `FiddkEntities`):** `person.ini`, `corporation.ini`, `event.ini`, `work.ini` (erwartet passende Solr-Kerne für die Backends `SolrPerson`, `SolrCorporation`, `SolrEvent`, `SolrWork`).
- **Portal-Konfigurationen (bei aktivem `Fiddk`):**
  - `config.base.ini` / `config.ini`: `[DataProvider]` (`<code>.label/homepage/match/facet`), `[KVK]` (`excluded_institutions[]`), `[EDM]` (`internal_resource_pattern`, optional).
  - `Blender.ini`, `BlenderMappings.yaml`, `FeedbackForms.yaml`, `export.ini` (`[ExtEdm]`).

---

## 8. Erweiterungshinweise

Neue Entität in `FiddkEntities` ergänzen:
1. **Solr-Backend:** Factory unter `FiddkEntities\Search\Factory\Solr<Entity>BackendFactory` anlegen und `$manager->getSolrRecord($data, 'Solr<Entity>', '')` zurückgeben.
2. **Options / Params / Results:** Klassen unter `FiddkEntities\Search\Solr<Entity>\*` anlegen und unter `vufind.plugin_managers.search_{options,params,results}` in `module/FiddkEntities/config/module.config.php` registrieren.
3. **Record-Driver:** Treiber unter `FiddkEntities\RecordDriver\Solr<Entity>` anlegen und unter `vufind.plugin_managers.recorddriver` registrieren.
4. **Controller & Routen:** Such-/Record-Controller in `module/FiddkEntities/config/module.config.php` sowie `$recordRoutes` / `$staticRoutes` ergänzen.
5. **Specs & Templates:** Spec-Klasse unter `FiddkEntities\RecordDataFormatter\Specs\` ergänzen, in `EntitiesDefaultRecordDelegator` einhängen und Templates unter `themes/fiddk/templates/RecordDriver/` anlegen.

---

## 9. Rollback-Hinweise

Falls auf einen früheren Stand zurückgerollt werden muss:
1. Git-Commit vor Beginn der Modularisierung wiederherstellen (`git checkout <pre-refactoring-ref> -- module/ composer.local.json local/config/ themes/fiddk/`).
2. `VUFIND_LOCAL_MODULES` in `vufind-env.sh`, `local/config/docker/*` und Laufzeitumgebung wieder auf `Fiddk,FiddkApi` setzen.
3. Composer-Autoloader und VuFind-Config-Cache neu aufbauen:
   ```bash
   composer dump-autoload --no-scripts
   rm -rf local/cache/configs/*
   ```

---

## 10. Lizenz

Alle lokalen Module stehen unter der GNU General Public License v2. Details siehe Kopfzeilen der Quelldateien.
