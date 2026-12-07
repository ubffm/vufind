<?php

/**
 * Portal service for data provider metadata and configuration lookup.
 *
 * PHP version 8
 *
 * Copyright (C) Frankfurt University Library 2025.
 *
 * This program is free software; you can redistribute it and/or modify
 * it under the terms of the GNU General Public License version 2,
 * as published by the Free Software Foundation.
 *
 * This program is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
 * GNU General Public License for more details.
 *
 * You should have received a copy of the GNU General Public License
 * along with this program; if not, see
 * <https://www.gnu.org/licenses/>.
 *
 * @category VuFind
 * @package  Service
 * @author   Julia Beck <j.beck@ub.uni-frankfurt.de>
 * @license  http://opensource.org/licenses/gpl-2.0.php GNU General Public License
 * @link     https://vufind.org/wiki/development Wiki
 */

namespace Fiddk\Service;

use VuFind\Config\Config;
use VuFind\RecordDriver\AbstractBase as RecordDriver;

/**
 * Portal service for data provider metadata and configuration lookup.
 *
 * @category VuFind
 * @package  Service
 * @author   Julia Beck <j.beck@ub.uni-frankfurt.de>
 * @license  http://opensource.org/licenses/gpl-2.0.php GNU General Public License
 * @link     https://vufind.org/wiki/development Wiki
 */
class DataProviderService
{
    /**
     * Constructor.
     *
     * @param Config $mainConfig Main VuFind configuration
     */
    public function __construct(protected Config $mainConfig)
    {
    }

    /**
     * Get an array of all data providers, also taking into consideration if
     * there are intermediate data providers.
     *
     * @param RecordDriver $driver Record driver
     *
     * @return array
     */
    public function getInstitutionLinked(RecordDriver $driver): array
    {
        $institutions = $driver->tryMethod('getInstitutions') ?? [];
        if (empty($institutions)) {
            return [];
        }
        $inst = $institutions[0];
        $inters = $this->getIntermediates($driver);
        $res = [];
        if (
            !empty($inters)
            && $inst != "Projekt „Theater und Musik in Weimar 1754-1990“"
        ) {
            foreach ($inters as $inter) {
                if ($inter == "BASE - Bielefeld Academic Search Engine") {
                    $edmReader = $driver->tryMethod('getEdmReader');
                    $providerValues = $edmReader
                        ? $edmReader->getAttrVals("edm:dataProvider", "ore:Aggregation")
                        : [];
                    $parts = isset($providerValues[0]) ? explode("_", $providerValues[0]) : [];
                    $instkey = $parts[1] ?? '';
                    $instlink = $instkey !== ''
                        ? "https://www.base-search.net/Search/Results?q=dccoll:" . $instkey
                        : $this->getDProvFromConfig($inst, 1);
                } else {
                    $instlink = $this->getDProvFromConfig($inst, 1);
                }
                $interlink = $this->getDProvFromConfig($inter, 1);
                $res = ["inter" => [$inter, $interlink, $inst, $instlink]];
            }
        } else {
            $res = ["inst" => [$inst, $this->getDProvFromConfig($inst, 1)]];
        }
        return $res;
    }

    /**
     * Get metadata needed to link to further records or pages of this provider.
     *
     * @param RecordDriver $driver Record driver
     *
     * @return array
     */
    public function getMoreAboutProvider(RecordDriver $driver): array
    {
        $institutions = $driver->tryMethod('getInstitutions') ?? [];
        if (empty($institutions)) {
            return [];
        }
        $inst = $institutions[0];
        $inters = $this->getIntermediates($driver);
        $dprovConf = $this->mainConfig->DataProvider ?? [];
        $providerCode = $this->findProviderCodeByMatch($inst, $dprovConf);

        if (!empty($inters) && $inst != "Projekt „Theater und Musik in Weimar 1754-1990“") {
            foreach ($inters as $inter) {
                if ($inter == "BASE - Bielefeld Academic Search Engine") {
                    $baseCode = $this->findProviderCodeByMatch("BASE", $dprovConf);
                    $baseMatch = $baseCode ? $this->getDProvFromConfig("BASE", 2) : "BASE";
                    $baseFacet = $baseCode ? $this->getDProvFromConfig("BASE", 3) : "";
                    return [
                        'code' => $baseCode ?? '',
                        'match' => $baseMatch,
                        'facet' => !empty($baseFacet) ? $baseFacet : $baseMatch,
                    ];
                } else {
                    $match = $this->getDProvFromConfig($inst, 2);
                    $facet = $this->getDProvFromConfig($inst, 3);
                    return [
                        'code' => $providerCode ?? '',
                        'match' => $match,
                        'facet' => !empty($facet) ? $facet : $match,
                    ];
                }
            }
        }

        $match = $this->getDProvFromConfig($inst, 2);
        $facet = $this->getDProvFromConfig($inst, 3);
        return [
            'code' => $providerCode ?? '',
            'match' => $match,
            'facet' => !empty($facet) ? $facet : $match,
        ];
    }

    /**
     * Get the configured data provider code for the driver's primary institution.
     *
     * @param RecordDriver $driver Record driver
     *
     * @return string
     */
    public function getInfoAboutProvider(RecordDriver $driver): string
    {
        $institutions = $driver->tryMethod('getInstitutions') ?? [];
        if (empty($institutions)) {
            return '';
        }
        $inst = $institutions[0];
        $dprovConf = $this->mainConfig->DataProvider ?? [];
        return $this->findProviderCodeByMatch($inst, $dprovConf) ?? '';
    }

    /**
     * Get intermediate data providers from driver or raw Solr fields.
     *
     * @param RecordDriver $driver Record driver
     *
     * @return array
     */
    protected function getIntermediates(RecordDriver $driver): array
    {
        $inters = $driver->tryMethod('getIntermediates');
        if (null !== $inters) {
            return (array)$inters;
        }
        $rawData = $driver->tryMethod('getRawData') ?? [];
        return (array)($rawData['intermediate'] ?? []);
    }

    /**
     * Look up a DataProvider configuration property for an institution name.
     *
     * @param string $inst Institution name
     * @param int    $i    Field index (0=label, 1=homepage, 2=match, 3=facet)
     *
     * @return string
     */
    protected function getDProvFromConfig(string $inst, int $i): string
    {
        $dprovConf = $this->mainConfig->DataProvider ?? [];
        $providerCode = $this->findProviderCodeByMatch($inst, $dprovConf);

        if (null === $providerCode) {
            return "[Keine Konfiguration für '$inst']";
        }

        $fieldMap = [
            0 => 'label',
            1 => 'homepage',
            2 => 'match',
            3 => 'facet',
        ];

        if (!isset($fieldMap[$i])) {
            return "[Ungültiger Index $i für '$providerCode']";
        }

        $field = $fieldMap[$i];
        $configKey = $providerCode . '.' . $field;

        if (!isset($dprovConf[$configKey])) {
            return $field === 'facet' ? '' : "[Fehlender Konfigurationswert '$configKey']";
        }

        return (string)$dprovConf[$configKey];
    }

    /**
     * Find provider code from DataProvider config by matching <code>.match or <code>.label value.
     *
     * @param string $inst      Institution/provider value to match
     * @param mixed  $dprovConf DataProvider configuration section
     *
     * @return ?string
     */
    protected function findProviderCodeByMatch(string $inst, mixed $dprovConf): ?string
    {
        foreach ($dprovConf as $key => $value) {
            if (!preg_match('/^(.+)\.match$/', (string)$key, $matches)) {
                continue;
            }
            if ((string)$value === $inst) {
                return $matches[1];
            }
        }

        foreach ($dprovConf as $key => $value) {
            if (!preg_match('/^(.+)\.label$/', (string)$key, $matches)) {
                continue;
            }
            if ((string)$value === $inst) {
                return $matches[1];
            }
        }

        return null;
    }
}
