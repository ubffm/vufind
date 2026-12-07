<?php

/**
 * Corporation RecordDataFormatter specs.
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

namespace FiddkEntities\RecordDataFormatter\Specs;

use VuFind\View\Helper\Root\RecordDataFormatter\SpecBuilder;

/**
 * Corporation RecordDataFormatter specs.
 *
 * @category VuFind
 * @package  RecordDataFormatter
 * @author   Demian Katz <demian.katz@villanova.edu>
 * @author   Julia Beck <j.beck@ub.uni-frankfurt.de>
 * @license  http://opensource.org/licenses/gpl-2.0.php GNU General Public License
 * @link     https://vufind.org/wiki/development:architecture:record_data_formatter
 */
class Corporation extends AbstractEntitySpecs
{
    /**
     * Initialize specs.
     *
     * @return void
     */
    protected function init(): void
    {
        $this->setDefaults('Corporation', [$this, 'getDefaultCorporateSpecs'])
            ->setDefaults('CorporationGnd', [$this, 'getDefaultCorporateGndSpecs'])
            ->setDefaults('CorporationRelated', [$this, 'getDefaultCorporateRelatedSpecs']);
    }

    /**
     * Get default specifications for displaying corporation core metadata.
     *
     * @return array
     */
    protected function getDefaultCorporateSpecs(): array
    {
        $spec = new SpecBuilder();
        $spec->setLine('Alternative', 'getUseFor');
        return $spec->getArray();
    }

    /**
     * Get default specifications for displaying corporation GND metadata.
     *
     * @return array
     */
    protected function getDefaultCorporateGndSpecs(): array
    {
        $spec = new SpecBuilder();
        $spec->setLine('GndIdentifier', 'getGndIdentifier');
        $spec->setTemplateLine(
            'Entitätstyp',
            'getEntityType',
            'data-collapsible_str.phtml'
        );
        $spec->setTemplateLine(
            'gndSubjectCategory',
            'getGndSubjectCategory',
            'data-label-array.phtml'
        );
        $spec->setTemplateLine(
            'broaderTermInstantial',
            'getGndBroaderTermInstantial',
            'data-label-array.phtml'
        );
        $spec->setTemplateLine(
            'established',
            'getGndEstablishment',
            'data-collapsible_str.phtml'
        );
        $spec->setTemplateLine(
            'terminated',
            'getGndTermination',
            'data-collapsible_str.phtml'
        );
        $spec->setTemplateLine(
            'placeOfBusiness',
            'getGndPlaceOfBusiness',
            'data-label-array.phtml'
        );
        $spec->setTemplateLine(
            'spatialAreaOfActivity',
            'getGndSpatialAreaOfActivity',
            'data-label-array.phtml'
        );
        $spec->setTemplateLine(
            'GeographicAreaCode',
            'getGndGeographicAreaCode',
            'data-label-array.phtml'
        );
        $spec->setTemplateLine(
            'BiographicalDetails',
            'getGndBio',
            'data-collapsible_str.phtml'
        );
        $spec->setTemplateLine(
            'Description',
            'getGndDescription',
            'data-label-array.phtml'
        );
        $spec->setTemplateLine(
            'Homepage',
            'getGndHomepage',
            'data-id-label-array.phtml'
        );
        $spec->setTemplateLine(
            'precedingCorporateBody',
            'getGndPrecedingCorp',
            'data-label-array.phtml'
        );
        $spec->setTemplateLine(
            'succeedingCorporateBody',
            'getGndSucceedingCorp',
            'data-label-array.phtml'
        );
        $spec->setTemplateLine(
            'Abbreviation',
            'getGndAbbreviation',
            'data-collapsible_str.phtml'
        );
        $spec->setTemplateLine(
            'edm::skos:altLabel',
            'getGndVariants',
            'data-collapsible_str.phtml'
        );
        return $spec->getArray();
    }

    /**
     * Get default specifications for displaying corporation related metadata.
     *
     * @return array
     */
    protected function getDefaultCorporateRelatedSpecs(): array
    {
        $spec = new SpecBuilder();
        $spec->setMultiLine(
            'dc:contributor',
            'getDeduplicatedAuthors',
            $this->getAuthorFunction()
        );
        $spec->setTemplateLine(
            'RelatedEvents',
            'getCorporateRelatedEventCount',
            'data-related-events.phtml',
            ['field' => 'author_id']
        );
        $spec->setTemplateLine(
            'RelatedWorks',
            'getCorporateRelatedWorkCount',
            'data-related-works.phtml',
            ['field' => 'author_id']
        );
        $spec->setTemplateLine(
            'RelatedProviderResources',
            'getCorporateProviderCount',
            'data-related-provider-res.phtml',
            [
                'labelFunction' => function ($data, $driver) {
                    return $driver->getProviderLabel();
                },
            ]
        );
        $spec->setTemplateLine(
            'RelatedResources',
            'getCorporateRelatedResourceCount',
            'data-related-resources.phtml',
            ['field' => 'author_id']
        );
        return $spec->getArray();
    }
}
