<?php

/**
 * Event RecordDataFormatter specs.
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
 * Event RecordDataFormatter specs.
 *
 * @category VuFind
 * @package  RecordDataFormatter
 * @author   Demian Katz <demian.katz@villanova.edu>
 * @author   Julia Beck <j.beck@ub.uni-frankfurt.de>
 * @license  http://opensource.org/licenses/gpl-2.0.php GNU General Public License
 * @link     https://vufind.org/wiki/development:architecture:record_data_formatter
 */
class Event extends AbstractEntitySpecs
{
    /**
     * Initialize specs.
     *
     * @return void
     */
    protected function init(): void
    {
        $this->setDefaults('Event', [$this, 'getDefaultEventSpecs'])
            ->setDefaults('EventGnd', [$this, 'getDefaultEventGndSpecs'])
            ->setDefaults('EventRelated', [$this, 'getDefaultEventRelatedSpecs']);
    }

    /**
     * Get default specifications for displaying event core metadata.
     *
     * @return array
     */
    protected function getDefaultEventSpecs(): array
    {
        $spec = new SpecBuilder();
        $spec->setLine('Alternative', 'getUseFor');
        $spec->setLine('Type of Event', 'getEventType');
        $spec->setLine('Genre', 'getGenres');
        $spec->setTemplateLine(
            'edm::edm:occuredAt',
            'getEventDate',
            'data-dates.phtml'
        );
        $spec->setTemplateLine(
            'edm::edm:happenedAt',
            'getEventPlace',
            'data-places.phtml'
        );
        $spec->setLine('edm::dc:description', 'getDescription');
        return $spec->getArray();
    }

    /**
     * Get default specifications for displaying event GND metadata.
     *
     * @return array
     */
    protected function getDefaultEventGndSpecs(): array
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
            'edm::edm:occuredAt',
            'getGndDateOfEvent',
            'data-collapsible_str.phtml'
        );
        $spec->setTemplateLine(
            'edm::edm:happenedAt',
            'getGndPlaceOfEvent',
            'data-label-array.phtml'
        );
        $spec->setTemplateLine(
            'placeOfActivity',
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
            'edm::skos:altLabel',
            'getGndVariants',
            'data-collapsible_str.phtml'
        );
        return $spec->getArray();
    }

    /**
     * Get default specifications for displaying event related metadata.
     *
     * @return array
     */
    protected function getDefaultEventRelatedSpecs(): array
    {
        $spec = new SpecBuilder();
        $spec->setMultiLine(
            'dc:contributor',
            'getDeduplicatedAuthors',
            $this->getAuthorFunction()
        );
        $spec->setTemplateLine(
            'RelatedWorksEve',
            'getWorks',
            'data-related-works.phtml'
        );
        $spec->setTemplateLine(
            'RelatedResources',
            'getEventRelatedResourceCount',
            'data-related-resources.phtml',
            ['field' => 'event_id']
        );
        return $spec->getArray();
    }
}
