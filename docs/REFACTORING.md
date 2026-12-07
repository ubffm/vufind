# Refactoring des VuFind-Moduls Fiddk

## Auftrag an den Coding-Agenten

Refaktoriere das bestehende Modul `Fiddk` schrittweise zu einer fachlich modularen Architektur. Priorisiere geringe Kopplung, klare Verantwortlichkeiten, VuFind-Kompatibilität und unverändertes Anwendungsverhalten. Die physische Aufteilung ist ein Mittel, kein Selbstzweck.

Arbeite mit dem vorhandenen Repository als maßgeblicher Quelle. Prüfe vor Änderungen insbesondere `composer.local.json`, die lokalen INI-/YAML-Dateien unter `local/config/vufind/`, das Begleitmodul `module/FiddkApi`, die Docker-/Apache-Konfiguration (`local/config/docker/`) sowie verfügbare Laufzeit- und Testwerkzeuge (`local/tools/`). Lies `module/Fiddk/docs/README.md` und `module/Fiddk/docs/gnd-linking.md`.

### Verifizierte Systembasis

- **VuFind-Version:** `11.1.0` (`build.xml`), **PHP `>= 8.2`** (`composer.json`), Laminas MVC / ServiceManager.
- **Aktive lokale Module (Ausgangszustand vor Refactoring):** `VUFIND_LOCAL_MODULES=Fiddk,FiddkApi` (`local/config/docker/vufind/Dockerfile`, `docker-compose.yml`, `docker-vufind.conf`; im Zielzustand aktualisiert auf `FiddkEdm,FiddkEntities,Fiddk,FiddkApi`).
- **Autoloading:** `config/application.config.php` setzt `'use_laminas_loader' => false`. PSR-4-Autoloading wird zentral über `composer.local.json` (`autoload.psr-4`) und `composer dump-autoload` gesteuert, nicht über `Module::getAutoloaderConfig()`.
- **VuFind-11.1-Erweiterungspunkte:**
  - `VuFind\ServiceManager\AbstractPluginManagerFactory` lädt Konfigurationen additiv aus `$config['vufind']['plugin_managers'][$configKey]` (u. a. `recorddriver`, `search_options`, `search_params`, `search_results`, `recorddataformatter_specs`).
  - `VuFind\RecordDataFormatter\Specs\PluginManager` und `VuFind\RecordDataFormatter\Specs\DefaultRecord` existieren nativ; das Überschreiben von `getDefault*Specs()` in einer Subklasse von `RecordDataFormatterFactory` löst in VuFind 11.1 bereits eine Deprecation-Warnung aus.
- **Tests:** In `module/Fiddk` existieren keine PHPUnit-Tests; vorhanden sind Playwright-/CSS-Vergleichsskripte unter `local/tools/`.

## Zielarchitektur

```text
module/
  FiddkEdm/       # EDM-Metadatenmodell und Verarbeitung
  FiddkEntities/  # Entitätssuche, Entitätsdriver und Relationen
  Fiddk/          # Portal und Integration
  FiddkApi/       # Bestehendes API-Modul (bleibt eigenständig nach Fiddk)
themes/
  fiddk/
```

Angestrebte Abhängigkeiten (`A -> B` bedeutet A benötigt B):

```mermaid
graph TD
  FiddkApi --> FiddkEntities
  FiddkApi --> VuFindApi
  Fiddk --> FiddkEntities
  Fiddk --> FiddkEdm
  FiddkEntities --> FiddkEdm
  FiddkEdm --> VuFind
  FiddkEntities --> VuFind
  Fiddk --> VuFind
```

- Keine Rückabhängigkeit von `FiddkEdm` auf `FiddkEntities`, `Fiddk` oder `FiddkApi`.
- Keine Abhängigkeit von `FiddkEntities` auf `Fiddk` oder `FiddkApi`.
- Keine separaten Module für Person, Corporation, Event und Work: diese Entitäten sind fachlich eng vernetzt.
- Kein zusätzliches Core-Modul ohne konkret nachgewiesenen Bedarf.
- Behalte `Fiddk` als portalspezifische Integrationsschicht und `FiddkApi` als nachgelagertes API-Modul (`VUFIND_LOCAL_MODULES=FiddkEdm,FiddkEntities,Fiddk,FiddkApi`). Die Modulnamen sind vorläufig; keine Generalisierung für hypothetische Drittprojekte erzwingen.

## Zuordnung des Bestands

Alle folgenden Klassenpfade sind relativ zu `Fiddk/src/Fiddk/` angegeben.

| Bestandteil | Ziel | Anmerkung |
|---|---|---|
| `RecordDriver/SolrEdm.php` | FiddkEdm | Erst Basisklasse und portalspezifische Funktionen entkoppeln |
| `RecordDriver/Feature/EdmRecord.php`, `EdmReaderTrait.php`, `EdmBasicTrait.php` | FiddkEdm | EDM-Verarbeitung; Methoden einzeln auf fachliche Abhängigkeiten prüfen |
| `RecordDriver/Feature/EdmAdvancedTrait.php` | Aufteilen | Generisches EDM nach FiddkEdm, Entitätsrelationen bzw. Portalservices separat |
| `RecordTab/StaffViewEdm.php` | FiddkEdm | Registrierung und Template berücksichtigen |
| `RecordDriver/SolrAuthDefault.php`, `SolrPerson.php`, `SolrCorporation.php`, `SolrEvent.php`, `SolrWork.php` | FiddkEntities | Gemeinsames Entitätenmodell |
| `Autocomplete/*`, `Search/Factory/Solr*BackendFactory.php` | FiddkEntities | Backend-IDs und Callbacks erhalten |
| `Search/SolrAuthority/`, `SolrPerson/`, `SolrCorporation/`, `SolrEvent/`, `SolrWork/` (unter Search) | FiddkEntities | Options, Params, Results |
| `Controller/AgentController.php`, `PersonSearchController.php`, `CorporationSearchController.php`, `EventController.php`, `EventSearchController.php`, `WorkController.php`, `WorkSearchController.php` | FiddkEntities | Routen und Aliase unverändert halten |
| `Connection/Lobid.php`, `Connection/Wikipedia.php`, `Recommend/AuthorityInfo.php` | FiddkEntities | Tatsächliche Nutzung und mögliche Portalannahmen prüfen |
| `Bootstrapper.php`, `Connection/Wagtail.php` | Fiddk | Portal-Integration und CMS |
| `Controller/ContentController.php`, `DataProviderController.php`, `FeedbackController.php`, `ShowcaseController.php`, `SearchController.php`, `RecordController.php` | Fiddk | Portal-Overrides |
| `ContentBlock/*`, `Search/Blender/Results.php`, `Search/Solr/Results.php` | vorerst Fiddk | Übergreifende Funktionen prüfen |
| `RecordDriver/SolrDefault.php` | Aufteilen/entkoppeln | Enthält `EdmReaderTrait` + Portal-/Provider-Methoden (`getInstitutionLinked()`, `getMoreAboutProvider()`, `getInfoAboutProvider()`, `getDProvFromConfig()`); Vererbung durch `SolrEdm` und `SolrAuthDefault` auflösen |
| `RecordTab/SimilarItemsCarousel*.php`, `View/Helper/RecordExists*.php` | vorerst Fiddk | Spätere Extraktion nur bei Bedarf |
| `View/Helper/Fiddk/*` | vorerst Fiddk | Formatter-Spezifikationen fachlich in VuFind-11.1-`Specs` zerlegen |
| `ContentBlock/PluginManager.php` | Entfernen | In `module.config.php` bereits auskommentiert und ungenutzt |
| Eigene Plugin-Manager (`RecordDriver`, `Search/Options`, `Search/Params`, `Search/Results`) | Refactoring | Durch `vufind.plugin_managers` ersetzen, nicht auf mehrere Module verteilen |
| `module/FiddkApi` (separates Modul) | FiddkApi (unverändert) | Nutzt Backend-IDs `SolrPerson`, `SolrCorporation`, `SolrEvent`, `SolrWork` (keine direkten `Fiddk\*`-Imports) |

## Kritische Kopplungen

1. **`SolrDefault`-Vererbungskette (`SolrEdm` und `SolrAuthDefault`):** Nicht nur `SolrEdm`, sondern auch `SolrAuthDefault` erbt von `Fiddk\RecordDriver\SolrDefault`. Dadurch ziehen alle Entitäts-Driver sowohl `EdmReaderTrait` (`getEdmRecord()`, `translateDate()`) als auch die Portal-/Provider-Logik mit. Gleichzeitig nutzen `SolrPerson`, `SolrCorporation` und `SolrEvent` `$this->getEdmRecord()`, `data-related-events.phtml` ruft `$this->driver->translateDate(...)` auf Entitäts-Drivern auf, und `SolrAuthDefault/core.phtml` (Formatter-Gruppe `Provider`) sowie `Recommend/AuthorityInfo.phtml` (`getInstitutionLinked()`) erwarten Provider-Methoden auch auf Authority-Drivern. Trenne daher EDM-Basis (`FiddkEdm`), Entitätsmodell (`FiddkEntities`) und Provider-/Portallogik (`Fiddk`, z. B. über View-Helper/Service oder kompatiblen Portal-Adapter).
2. **`EdmBasicTrait`, `EdmAdvancedTrait` und `EdmRecord`:** `EdmBasicTrait::getAllRecordLinks()` ruft `$this->getTitleIfExists()` aus `EdmAdvancedTrait` auf. `EdmAdvancedTrait` enthält zudem Backend-Abfragen (`"SolrEvent"` in `getEventDate()`, genutzt in `link-event.phtml`) und Portalfunktionen (`getKVKLink()`, `askArchive()`). `EdmRecord` enthält eine hartkodierte Domain-Annahme auf `performing-arts.eu` (`$baseUrl`, `preg_match`). Entkopple Parser, Metadatenzugriff, Relationsabfragen und Portalservices und sichere optionale Backend-Abfragen gegen fehlendes `SolrEvent`-Backend ab.
3. **Entitäts-Driver & Drittmodul-Abhängigkeiten:** `SolrWork` erbt von `SolrEdm` (zulässig). `SolrAuthDefault` implementiert `\VuFindBEACONFinder\RecordDriver\Feature\BEACONFinderInterface` (`ubtue/vufind-beacon-finder` aus `composer.local.json`) und enthält in `getSource()` eine hartkodierte Angabe (`'Theaterlexikon der Schweiz'`). `SolrCorporation` enthält `getCorporateProviderCount()` und `getProviderLabel()` (`RelatedProviderResources`). Dokumentiere die `BEACONFinder`-Abhängigkeit bzw. entkopple Portal-Annahmen.
4. **Backend-Callbacks & Plugin-Manager:** Die vier `Solr*BackendFactory`-Klassen nutzen eigene Methoden auf `Fiddk\RecordDriver\PluginManager` (`getSolrPersonRecord`, `getSolrCorporationRecord`, `getSolrEventRecord`, `getSolrWorkRecord`). Diese Callbacks lassen sich vor Entfernung des Managers auf `VuFind\RecordDriver\PluginManager::getSolrRecord($data, '<Prefix>', '')` (oder eigene Callbacks mit `get()` + `setRawData()` + `setHighlightDetails()`) umstellen.
5. **Theme-, INI- und API-Kompatibilitätsoberfläche:** Theme und Modul sind über Helper-Registrierungen, Templates, Getter, Backend-IDs, Routen und INI-Klassennamen gekoppelt. Insbesondere `local/config/vufind/RecordTabs.ini` referenziert `[Fiddk\RecordDriver\SolrEdm]` und `[Fiddk\RecordDriver\SolrAuthDefault]` direkt über Klassennamen; in `themes/fiddk/templates/event/results.phtml` existiert zudem ein Case-Sensitivity-Pfad `Recorddriver/SolrAuthDefault/view.phtml`. `module/FiddkApi` hängt über die Backend-IDs `SolrPerson`, `SolrCorporation`, `SolrEvent`, `SolrWork` indirekt an den Suchkomponenten.

## Migrationsplan

### Phase 0 – Inventarisierung und Baseline

- Ermittle alle Klassen-, Vererbungs-, Service-, Konfigurations-, INI- und Template-Abhängigkeiten; suche auch nach dynamischen String-Referenzen (Backend-IDs, Klassennamen in `local/config/vufind/RecordTabs.ini`, `BlenderMappings.yaml`, `Blender.ini`, `searchbox.ini`, `themes/fiddk/`).
- Prüfe `Module.php`, `config/module.config.php`, `module/FiddkApi`, `themes/fiddk/theme.config.php`, `Bootstrapper.php`, `composer.local.json` (`psr-4`) und `VUFIND_LOCAL_MODULES` (`local/config/docker/*`).
- Dokumentiere bestehende Routen, Aliase, Backend-IDs, INI-Schlüssel und Overrides.
- Kläre die ausführbare PHP-/Docker-/Solr-/Playwright-Umgebung (Host-Shell besitzt kein direktes `php`; Laufzeit liegt im Docker-Setup unter `local/config/docker/`, Browser-Tools unter `local/tools/`). Erstelle reproduzierbare Smoke-/Regressionstests.
- Verifiziere die Zielzuordnung und dokumentiere Abweichungen vor einer physischen Extraktion.

### Phase 1 – Plugin-Manager vereinfachen

Betroffen: `RecordDriver/PluginManager.php`, `Search/Options/PluginManager.php`, `Search/Params/PluginManager.php`, `Search/Results/PluginManager.php` sowie das ungenutzte `ContentBlock/PluginManager.php`.

- Stelle die vier `Solr*BackendFactory`-Callbacks von `getSolr*Record($data)` auf `\VuFind\RecordDriver\PluginManager::getSolrRecord($data, '<Prefix>', '')` (oder gleichwertige Initialisierungs-Callbacks) um.
- Überführe alle Aliase, Overrides und Factories in die deklarative Konfiguration unter `vufind.plugin_managers` (`recorddriver`, `search_options`, `search_params`, `search_results`) gemäß `VuFind\ServiceManager\AbstractPluginManagerFactory`.
- Entferne `service_manager`-Overrides für die vier Plugin-Manager sowie das ungenutzte `ContentBlock/PluginManager.php` erst, wenn alle Plugins, Search-Optionen (`VuFind\SearchOptionsPluginManager`-Alias in `SearchController`) und API-Endpunkte (`FiddkApi`) nachweislich auflösen.

### Phase 2 – RecordDataFormatter zerlegen

`View/Helper/Fiddk/RecordDataFormatterFactory.php` (ca. 860 Zeilen) vereint Spezifikationen für Ressourcen, Entitäten, Provider und SeeAlso und überschreibt `getDefault*Specs()` (was in VuFind 11.1 eine Deprecation-Warnung erzeugt).

- Extrahiere fachliche Spezifikationsklassen bzw. Spec-Builder (zunächst im bestehenden Modul): EDM (`core`, `ResourceRelated`, `related`), `Person*`, `Corporation*`, `Event*`, `Work*`, `Provider`, `SeeAlso`.
- Prüfe den Umstieg auf `VuFind\RecordDataFormatter\Specs\PluginManager` / `DefaultRecord` (oder dedizierte `SpecInterface`-Klassen unter `vufind.plugin_managers.recorddataformatter_specs`) unter Wahrung der bisherigen Helper-Aliase (`recordDataFormatter`).
- Behalte Feldreihenfolge, Labels, Übersetzungsschlüssel, Bedingungen, Formatter-Callbacks und Template-Kontexte unverändert bei.

### Phase 3 – EDM entkoppeln

- Trenne `Fiddk\RecordDriver\SolrDefault` in:
  1. generische EDM-Basis (`EdmReaderTrait`, `EdmRecord`, `EdmBasicTrait`, Datumsformatierung) ohne Portal- und Entitätszwang,
  2. Portal-/Provider-Logik (`getInstitutionLinked()`, `getMoreAboutProvider()`, `getInfoAboutProvider()`, `getDProvFromConfig()`, `getKVKLink()`, `askArchive()`), ausgelagert in geeignete Portalservices/View-Helper bzw. Adapter in `Fiddk`, sodass auch `SolrAuthDefault` ohne Vererbung von Portalcode auskommt.
- Löse die Abhängigkeit `EdmBasicTrait::getAllRecordLinks()` -> `EdmAdvancedTrait::getTitleIfExists()` sauber auf.
- Behandle `EdmRecord`-Annahmen (`performing-arts.eu`) konfigurierbar oder explizit dokumentiert.
- Sorge dafür, dass EDM (`SolrEdm`) ohne Entitätsindizes (`SolrEvent`, `SolrWork`, `SolrPerson`, `SolrCorporation`) und ohne `Fiddk`-Portalmodul geladen werden kann; optionale Relationsabfragen (`getEventDate()`, `getTitleIfExists()`) müssen bei fehlendem Backend kontrolliert abfallen.

### Phase 4 – FiddkEdm extrahieren

Erstelle Modulstruktur (`module/FiddkEdm/`), Namespace `FiddkEdm\`, `Module.php` und `config/module.config.php` nach VuFind-11.1-Konventionen. Verschiebe ausschließlich entkoppelte EDM-Komponenten (`SolrEdm`, `EdmRecord`, `EdmReaderTrait`, `EdmBasicTrait`, generische EDM-Specs, `StaffViewEdm`). Registriere PSR-4 in `composer.local.json`, führe `composer dump-autoload` aus, passe `VUFIND_LOCAL_MODULES` (`FiddkEdm,Fiddk,FiddkApi`) sowie `local/config/vufind/RecordTabs.ini` (`[FiddkEdm\RecordDriver\SolrEdm]`) an. Prüfe isolierten Betrieb und vollständige Portalinstallation.

### Phase 5 – FiddkEntities extrahieren

Verschiebe die zusammengehörenden Entitätsdriver (`SolrAuthDefault`, `SolrPerson`, `SolrCorporation`, `SolrEvent`, `SolrWork`), Suchkomponenten (`Search/*`, `Autocomplete/*`, `Search/Factory/Solr*BackendFactory`), Controller (`Agent*`, `PersonSearch*`, `CorporationSearch*`, `Event*`, `Work*`), Routen, `Recommend/AuthorityInfo`, `Connection/Lobid` und `Connection/Wikipedia`. Verteile Plugin-Registrierungen auf `FiddkEdm` und `FiddkEntities`, passe `composer.local.json`, `composer dump-autoload`, `VUFIND_LOCAL_MODULES` (`FiddkEdm,FiddkEntities,Fiddk,FiddkApi`) sowie `local/config/vufind/RecordTabs.ini` (`[FiddkEntities\RecordDriver\SolrAuthDefault]`) an. Dokumentiere die `BEACONFinderInterface`-Abhängigkeit und prüfe Entitäten gemeinsam mit `FiddkEdm`, `Fiddk` und `FiddkApi`.

### Phase 6 – Integration konsolidieren

Behalte portalspezifische Overrides (`Bootstrapper`, `Wagtail`, `Content*`, `DataProvider*`, `Feedback*`, `Showcase*`, `SearchController`, `RecordController`, `Statistics`, `SimilarItemsCarousel`, `RecordExists`, Provider-Services/Adapter, `Blender`/`Solr`-Erweiterungen) in `Fiddk` und halte `FiddkApi` kompatibel. Aktualisiere `module/Fiddk/docs/README.md`, Installationshinweise (`composer.local.json`, `VUFIND_LOCAL_MODULES`, Docker-/Apache-Configs) und Modulabhängigkeiten. Entferne Übergangsadapter erst nach Prüfung sämtlicher Verbraucher in Modulen und `themes/fiddk/`.

## Theme

Das Theme `fiddk` bleibt zunächst unverändert als organisatorische Einheit. Es erbt laut `theme.config.php` von `bootstrap5` und nutzt `beacon_finder_mixin`. Passe ausschließlich notwendige Klassenreferenzen an. Erhalte Template-Pfade und Helper-Aliase (`layoutClass`, `piwik`, `record`, `recordDataFormatter`, `recordExists`). Optionale spätere Mixins `fiddk_edm_mixin` und `fiddk_entities_mixin` sind nicht Teil dieses Auftrags.

## Nicht-Ziele und Arbeitsregeln

- Keine Änderung von Solr-Schema, Indexierung, öffentlichen URLs, Backend-IDs oder INI-Schlüsseln ohne explizite Freigabe.
- Keine fachlichen Erweiterungen, UI-Neugestaltung, pauschalen Formatierungen oder allgemeinen VuFind-Upgrades im selben Refactoring.
- Keine Änderungen an VuFind-Core/Vendor-Dateien, wenn Erweiterungspunkte verfügbar sind.
- Verwende bestehende Code- und Testkonventionen; füge keine unnötigen Abhängigkeiten hinzu.
- Arbeite in kleinen, nachvollziehbaren und separat überprüfbaren Änderungen. Prüfe nach jeder Phase, ob die nächste Extraktion sinnvoll ist. Falls nicht, behalte die erreichte interne Modularisierung bei und dokumentiere den Grund.
- Erfinde keine Methoden, Services oder Konfigurationsschlüssel der VuFind-API. Wenn Laufzeitumgebung oder Konfiguration fehlt, kennzeichne betroffene Prüfungen als nicht durchgeführt.

## Akzeptanzkriterien

- [x] Keine verbotenen Modul-Rückabhängigkeiten; Abhängigkeitsgraph (inkl. `FiddkApi`) dokumentiert (`module/Fiddk/docs/README.md`).
- [x] PHP-Syntaxprüfung für alle geänderten Dateien erfolgreich; vorhandene Linter (`phpstan` ohne neue Fehler, `phpcs` auf neuen/geänderten Dateien) ausgeführt (Hinweis: `module/Fiddk` besitzt keine PHPUnit-Tests).
- [x] `composer dump-autoload`, Module (`VUFIND_LOCAL_MODULES`) und Service-/Plugin-Manager (`vufind.plugin_managers`) laden ohne neue Fehler; relevante Aliase und Factories lösen korrekt auf.
- [ ] EDM-Ressourcen: Suche, Detailansicht, Metadatenfelder und Staff View funktionieren *(Suche, RecordLoader, Metadaten-Specs inkl. `core`/`ResourceRelated`/`SeeAlso`/`Provider`, `SimilarItemsCarousel` und `StaffViewEdm`-Tab gegen laufenden `biblio`-Kern verifiziert; vollständiges HTTP-/Browser-Rendering offen)*.
- [ ] Personen, Körperschaften, Ereignisse und Werke: Suche, Detailansicht, Facetten, Autocomplete und gegenseitige Relationen funktionieren *(Suche, RecordLoader, Autocomplete, `SolrAuthority`-Suche, Relationen und Formatierung gegen laufende `authority`-/`biblio`-Kerne verifiziert; vollständiges HTTP-/Browser-Rendering offen)*.
- [ ] Agent-Fallback, Lobid-/GND- und Wikipedia-Anbindung, BEACONFinder sowie AuthorityInfo erhalten ihr Verhalten *(DI/Klassenauflösung verifiziert; Live-HTTP-Abfragen gegen Lobid/Wikipedia/BEACON und Browser-Checks offen)*.
- [ ] `FiddkApi`-Endpunkte (`/api/v1/person*`, `corporation*`, `event*`, `work*`, `search`) funktionieren unverändert *(Routen, Controller und `FiddkApi\Formatter\*` gegen echte Solr-Treffer verifiziert; Live-HTTP-Requests offen)*.
- [ ] Blender-Suche, Provider-Seiten, Wagtail, Showcase, Feedback, Archivanfragen, KVK-Verweise, Statistik und Similar-Items-Carousel funktionieren *(Blender-Suche, `DataProviderService`, `PortalRecordService`/`getKVKLink`/`isArchiveRecord` und `SimilarItemsCarousel` gegen laufendes Solr verifiziert; Wagtail/Showcase/Feedback/Statistik/Browser-Checks offen)*.
- [x] Bestehende URLs, Backend-IDs, Konfigurationen (inkl. `local/config/vufind/RecordTabs.ini`), Übersetzungen und Theme-Rendering bleiben kompatibel *(Routen, Backend-IDs, `RecordTabs.ini`, Helper-Aliase und Template-Vererbung verifiziert; Live-Browser-Rendering offen)*.
- [x] FiddkEdm lässt sich ohne FiddkEntities/Fiddk verwenden; FiddkEntities benötigt kein Fiddk. Notwendige INI-/Solr-Voraussetzungen sind dokumentiert.
- [x] Installationsanleitung enthält Modulregistrierung (`composer.local.json`, `VUFIND_LOCAL_MODULES`), Ladereihenfolge, Abhängigkeiten und Rollback-Hinweise (`module/Fiddk/docs/README.md`).
- [x] Nicht ausführbare Prüfungen sind als offen markiert, nicht als erfolgreich.

## Erwartete Ausgabe des Coding-Agenten

Beginne mit Phase 0: liefere eine verifizierte Bestandsaufnahme, einen Abhängigkeitsgraphen, konkrete betroffene Dateien, erkannte Risiken und einen priorisierten Implementierungsplan. Implementiere anschließend die Phasen inkrementell entsprechend dem erteilten Arbeitsauftrag. Gib pro Phase Änderungen, Tests samt tatsächlichen Ergebnissen, verbleibende Risiken und Abweichungen vom Zielentwurf an. Stoppe vor inkompatiblen Änderungen, die eine fachliche Entscheidung erfordern.

## Grenzen der Ausgangsanalyse

Zu Beginn des Refactorings lagen VuFind-Version (`11.1.0`), VuFind-11.1-Plugin-/Formatter-APIs, `composer.local.json`, lokale INI-/YAML-Dateien unter `local/config/vufind/`, Docker-Konfiguration (`local/config/docker/`), `module/FiddkApi` sowie `themes/fiddk/` zunächst nur statisch im Repository vor.

## Umsetzungs- und Verifikationsstand

- **Abgeschlossene Phasen (0–6):** Plugin-Manager durch deklarative `vufind.plugin_managers`-Konfiguration ersetzt, `RecordDataFormatterFactory` in modulare `Specs`-Klassen + `DelegatorFactory`-Kette zerlegt, `SolrDefault`/`EdmBasicTrait`/`EdmRecord`/Portal-Services entkoppelt, `FiddkEdm` und `FiddkEntities` extrahiert sowie `composer.local.json`, `vufind-env.sh`, Docker-Konfigurationen und Dokumentationen aktualisiert.
- **Verifiziert (CLI/DI & Live-Solr):** `php -l`, `phpcs`, `phpstan` (keine neuen Fehler; Baseline von 19 auf 15 reduziert), DI-Boot über alle 4 Modulkombinationen (`FiddkEdm`; `FiddkEdm,FiddkEntities`; `FiddkEdm,Fiddk`; `FiddkEdm,FiddkEntities,Fiddk,FiddkApi`) sowie End-to-End-Abfragen gegen die laufenden Solr-Kerne (`biblio` und `authority` unter `http://localhost:15884/solr`) inkl. `Solr`, `SolrPerson`, `SolrCorporation`, `SolrEvent`, `SolrWork`, `Blender`, `SolrAuthority`, Autocomplete, `FiddkApi\Formatter\*`, `SimilarItemsCarousel`, `RecordExists` und isoliertem `FiddkEdm`-Lauf.
- **Offen (Umgebung ohne Docker-Daemon / laufenden Webserver):** Docker-Image-Build (`docker compose build`), Apache-/HTTP-Auslieferung, Live-Anfragen an externe APIs (Lobid/Wikipedia/BEACON/Wagtail), Feedback/Statistik/Showcase im Browser sowie Playwright-Checks (`local/tools/test-browser.mjs`).
