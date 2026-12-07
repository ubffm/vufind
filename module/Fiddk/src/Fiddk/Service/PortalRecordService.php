<?php

/**
 * Portal service for archive inquiry and KVK link generation.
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
use VuFindSearch\Command\SearchCommand;
use VuFindSearch\ParamBag;
use VuFindSearch\Query\Query;
use VuFindSearch\Service as SearchService;

use function in_array;
use function is_array;

/**
 * Portal service for archive inquiry and KVK link generation.
 *
 * @category VuFind
 * @package  Service
 * @author   Julia Beck <j.beck@ub.uni-frankfurt.de>
 * @license  http://opensource.org/licenses/gpl-2.0.php GNU General Public License
 * @link     https://vufind.org/wiki/development Wiki
 */
class PortalRecordService
{
    /**
     * Constructor.
     *
     * @param Config        $mainConfig    Main VuFind configuration
     * @param SearchService $searchService Search service
     */
    public function __construct(
        protected Config $mainConfig,
        protected SearchService $searchService
    ) {
    }

    /**
     * Check whether the record represents an archive or work record.
     *
     * @param RecordDriver $driver Record driver
     *
     * @return int
     */
    public function isArchiveRecord(RecordDriver $driver): int
    {
        try {
            $query = new Query(
                'id:"' . $driver->getUniqueID() . '"' . '+(archive:true OR format:Werk)'
            );
            $params = new ParamBag(['hl' => ['false']]);
            $command = new SearchCommand(
                $driver->getSourceIdentifier(),
                $query,
                0,
                0,
                $params
            );
            return $this->searchService->invoke($command)->getResult()->getTotal();
        } catch (\Throwable $e) {
            return 0;
        }
    }

    /**
     * Get the archive inquiry call number if this record is eligible for archive requests.
     *
     * @param RecordDriver $driver Record driver
     *
     * @return string
     */
    public function askArchive(RecordDriver $driver): string
    {
        $callNumber = '';
        $id = $driver->getUniqueID();
        if (
            $this->isArchiveRecord($driver)
            && (str_starts_with($id, 'DTK') || str_starts_with($id, 'DTMA') || str_starts_with($id, 'MCB'))
        ) {
            $callNumbers = $driver->tryMethod('getCallNumber');
            if (!empty($callNumbers)) {
                $callNumber = (string)$callNumbers[0];
            } else {
                $pos = strpos($id, '_');
                $callNumber = $pos !== false ? substr($id, $pos + 1) : $id;
            }
        }
        return $callNumber;
    }

    /**
     * Build a KVK catalog search link for non-excluded institutions.
     *
     * @param RecordDriver $driver Record driver
     *
     * @return ?string
     */
    public function getKVKLink(RecordDriver $driver): ?string
    {
        $url = '';
        $base = 'http://kvk.bibliothek.kit.edu/?kataloge=SWB&kataloge=BVB&kataloge=NRW&kataloge=HEBIS'
            . '&kataloge=HEBIS_RETRO&kataloge=KOBV_SOLR&kataloge=GBV&kataloge=DDB&kataloge=STABI_BERLIN'
            . '&kataloge=WORLDCAT&digitalOnly=0&embedFulltitle=0&newTab=1&';
        $institutions = $driver->tryMethod('getInstitutions') ?? [];
        $inst = $institutions[0] ?? '';
        $excluded = $this->mainConfig->KVK->excluded_institutions ?? [];
        if (!is_array($excluded)) {
            $excluded = $excluded->toArray();
        }
        $exclude = in_array($inst, $excluded, true);

        if (!$exclude) {
            $isbn = $driver->tryMethod('getCleanISBN');
            if ($isbn) {
                $url = $base . 'SB=' . $isbn . '&';
            } elseif ($title = $driver->tryMethod('getTitle')) {
                $url = $base . 'TI=' . $title . '&';
                $pubDetails = $driver->tryMethod('getPublicationDetails') ?? [];
                if (isset($pubDetails[0])) {
                    $url .= 'PY=' . $pubDetails[0]->getDate() . '&';
                }
                $publishers = $driver->tryMethod('getPublishers') ?? [];
                if (isset($publishers[0])) {
                    $url .= 'PU=' . $publishers[0] . '&';
                }
            }
        }

        return $url !== '' ? htmlspecialchars($url) . 'autosubmit' : null;
    }
}
