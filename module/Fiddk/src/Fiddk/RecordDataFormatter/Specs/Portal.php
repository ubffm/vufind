<?php

/**
 * Portal RecordDataFormatter specs (Provider and portal-specific SeeAlso links).
 *
 * PHP version 8
 *
 * Copyright (C) Villanova University 2016.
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
 * @package  RecordDataFormatter
 * @author   Demian Katz <demian.katz@villanova.edu>
 * @author   Julia Beck <j.beck@ub.uni-frankfurt.de>
 * @license  http://opensource.org/licenses/gpl-2.0.php GNU General Public License
 * @link     https://vufind.org/wiki/development:architecture:record_data_formatter
 */

namespace Fiddk\RecordDataFormatter\Specs;

use VuFind\View\Helper\Root\RecordDataFormatter\SpecBuilder;

/**
 * Portal RecordDataFormatter specs (Provider and portal-specific SeeAlso links).
 *
 * @category VuFind
 * @package  RecordDataFormatter
 * @author   Demian Katz <demian.katz@villanova.edu>
 * @author   Julia Beck <j.beck@ub.uni-frankfurt.de>
 * @license  http://opensource.org/licenses/gpl-2.0.php GNU General Public License
 * @link     https://vufind.org/wiki/development:architecture:record_data_formatter
 */
class Portal extends \VuFind\RecordDataFormatter\Specs\AbstractBase
{
    /**
     * Constructor.
     *
     * @param array $config Config
     */
    public function __construct(array $config = [])
    {
        parent::__construct($config);
    }

    /**
     * Initialize specs.
     *
     * @return void
     */
    protected function init(): void
    {
        $this->setDefaults('Provider', [$this, 'getDefaultProviderSpecs'])
            ->setDefaults('SeeAlso', [$this, 'getDefaultSeeAlsoSpecs']);
    }

    /**
     * Get default specifications for displaying provider metadata.
     *
     * @return array
     */
    protected function getDefaultProviderSpecs(): array
    {
        $spec = new SpecBuilder();
        $spec->setTemplateLine(
            'Homepage',
            true,
            'data-provHome.phtml',
            ['recordHelperMethod' => 'getInstitutionLinked']
        );
        $spec->setTemplateLine(
            'About',
            true,
            'data-provInfo.phtml',
            ['recordHelperMethod' => 'getInfoAboutProvider']
        );
        $spec->setTemplateLine(
            'Search Results',
            true,
            'data-provLink.phtml',
            ['recordHelperMethod' => 'getMoreAboutProvider']
        );
        return $spec->getArray();
    }

    /**
     * Get portal-specific specifications for displaying see also metadata.
     *
     * @return array
     */
    protected function getDefaultSeeAlsoSpecs(): array
    {
        $spec = new SpecBuilder();
        $spec->setTemplateLine(
            'Availability',
            true,
            'data-externalLinkKVK.phtml',
            ['recordHelperMethod' => 'getKVKLink']
        );
        $spec->setTemplateLine(
            'Ask Archive',
            true,
            'data-askArchive.phtml',
            ['recordHelperMethod' => 'askArchive']
        );
        return $spec->getArray();
    }
}
