<?php

/**
 * Record driver view helper
 *
 * PHP version 7
 *
 * Copyright (C) Villanova University 2010.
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
 * along with this program; if not, write to the Free Software
 * Foundation, Inc., 51 Franklin Street, Fifth Floor, Boston, MA  02110-1301  USA
 *
 * @category VuFind
 * @package  View_Helpers
 * @author   Demian Katz <demian.katz@villanova.edu>
 * @license  http://opensource.org/licenses/gpl-2.0.php GNU General Public License
 * @link     https://vufind.org/wiki/development Wiki
 */

namespace Fiddk\View\Helper\Fiddk;

use Fiddk\Service\DataProviderService;
use Fiddk\Service\PortalRecordService;

/**
 * Record driver view helper
 *
 * @category VuFind
 * @package  View_Helpers
 * @author   Demian Katz <demian.katz@villanova.edu>
 * @license  http://opensource.org/licenses/gpl-2.0.php GNU General Public License
 * @link     https://vufind.org/wiki/development Wiki
 */
class Record extends \VuFind\View\Helper\Root\Record
{
    /**
     * Data provider service.
     *
     * @var ?DataProviderService
     */
    protected ?DataProviderService $dataProviderService = null;

    /**
     * Portal record service.
     *
     * @var ?PortalRecordService
     */
    protected ?PortalRecordService $portalRecordService = null;

    /**
     * Set the data provider service.
     *
     * @param DataProviderService $service Data provider service
     *
     * @return static
     */
    public function setDataProviderService(DataProviderService $service): static
    {
        $this->dataProviderService = $service;
        return $this;
    }

    /**
     * Set the portal record service.
     *
     * @param PortalRecordService $service Portal record service
     *
     * @return static
     */
    public function setPortalRecordService(PortalRecordService $service): static
    {
        $this->portalRecordService = $service;
        return $this;
    }

    /**
     * Render publicationDetails.
     *
     * @return string
     */
    public function getPublicationDetails()
    {
        return $this->renderTemplate(
            'data-publicationDetails.phtml',
            ['data' => $this->driver->getPublicationDetails()]
        );
    }

    /**
     * Get linked institution/data provider information for the current record.
     *
     * @return array
     */
    public function getInstitutionLinked(): array
    {
        if (null === $this->dataProviderService || null === $this->driver) {
            return [];
        }
        return $this->dataProviderService->getInstitutionLinked($this->driver);
    }

    /**
     * Get data provider search/link metadata for the current record.
     *
     * @return array
     */
    public function getMoreAboutProvider(): array
    {
        if (null === $this->dataProviderService || null === $this->driver) {
            return [];
        }
        return $this->dataProviderService->getMoreAboutProvider($this->driver);
    }

    /**
     * Get configured data provider code for the current record.
     *
     * @return string
     */
    public function getInfoAboutProvider(): string
    {
        if (null === $this->dataProviderService || null === $this->driver) {
            return '';
        }
        return $this->dataProviderService->getInfoAboutProvider($this->driver);
    }

    /**
     * Check whether the current record is an archive or work record.
     *
     * @return int
     */
    public function isArchiveRecord(): int
    {
        if (null === $this->portalRecordService || null === $this->driver) {
            return 0;
        }
        return $this->portalRecordService->isArchiveRecord($this->driver);
    }

    /**
     * Get archive inquiry call number for the current record.
     *
     * @return string
     */
    public function askArchive(): string
    {
        if (null === $this->portalRecordService || null === $this->driver) {
            return '';
        }
        return $this->portalRecordService->askArchive($this->driver);
    }

    /**
     * Get KVK catalog lookup URL for the current record.
     *
     * @return ?string
     */
    public function getKVKLink(): ?string
    {
        if (null === $this->portalRecordService || null === $this->driver) {
            return null;
        }
        return $this->portalRecordService->getKVKLink($this->driver);
    }
}
