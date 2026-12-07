<?php

/**
 * Person RecordDataFormatter specs.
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
 * Person RecordDataFormatter specs.
 *
 * @category VuFind
 * @package  RecordDataFormatter
 * @author   Demian Katz <demian.katz@villanova.edu>
 * @author   Julia Beck <j.beck@ub.uni-frankfurt.de>
 * @license  http://opensource.org/licenses/gpl-2.0.php GNU General Public License
 * @link     https://vufind.org/wiki/development:architecture:record_data_formatter
 */
class Person extends AbstractEntitySpecs
{
    /**
     * Initialize specs.
     *
     * @return void
     */
    protected function init(): void
    {
        $this->setDefaults('Person', [$this, 'getDefaultPersonSpecs'])
            ->setDefaults('PersonGnd', [$this, 'getDefaultPersonGndSpecs'])
            ->setDefaults('PersonRelated', [$this, 'getDefaultPersonRelatedSpecs']);
    }

    /**
     * Get default specifications for displaying person core metadata.
     *
     * @return array
     */
    protected function getDefaultPersonSpecs(): array
    {
        $spec = new SpecBuilder();
        $spec->setLine('Alternative', 'getUseFor');
        $spec->setLine('Occupation', 'getOccupation');
        $spec->setLine('Gender', 'getGender');
        $spec->setLine('Birth Date', 'getBirthDate');
        $spec->setLine('Death Date', 'getDeathDate');
        $spec->setLine('Description', 'getDescription');
        $spec->setTemplateLine('Links', 'getLinks', 'data-links.phtml');
        return $spec->getArray();
    }

    /**
     * Get default specifications for displaying person GND metadata.
     *
     * @return array
     */
    protected function getDefaultPersonGndSpecs(): array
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
            'Occupation',
            'getGndOccuptaions',
            'data-label-array.phtml'
        );
        $spec->setTemplateLine(
            'Lebensdaten',
            'getGndBirthDeath',
            'data-birthDeath.phtml'
        );
        $spec->setTemplateLine(
            'Wirkungsdaten',
            'getGndPeriodOfActivity',
            'data-collapsible_str.phtml'
        );
        $spec->setTemplateLine(
            'placeOfActivity',
            'getGndPlaceOfActivity',
            'data-label-array.phtml'
        );
        $spec->setTemplateLine(
            'GeographicAreaCode',
            'getGndGeographicAreaCode',
            'data-label-array.phtml'
        );
        $spec->setTemplateLine(
            'Gender',
            'getGndGenders',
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
            'Publications',
            'getGndPublications',
            'data-collapsible_str.phtml'
        );
        $spec->setTemplateLine(
            'Instrument',
            'getGndInstrument',
            'data-label-array.phtml'
        );
        $spec->setTemplateLine(
            'Affiliation',
            'getGndAffiliation',
            'data-label-array.phtml'
        );
        $spec->setTemplateLine(
            'Homepage',
            'getGndHomepage',
            'data-id-label-array.phtml'
        );
        $spec->setTemplateLine(
            'Familial Relationship',
            'getGndFamilialRel',
            'data-label-array.phtml'
        );
        $spec->setTemplateLine(
            'Professional Relationship',
            'getGndProfessionalRel',
            'data-label-array.phtml'
        );
        $spec->setTemplateLine(
            'Pseudonym',
            'getGndPseudonym',
            'data-label-array.phtml'
        );
        $spec->setTemplateLine(
            'RealIdentity',
            'getGndRealIdentity',
            'data-label-array.phtml'
        );
        $spec->setTemplateLine(
            'edm::skos:altLabel',
            'getGndVariants',
            'data-collapsible_str.phtml'
        );
        return $spec->getArray();
    }

    /**
     * Get default specifications for displaying person related metadata.
     *
     * @return array
     */
    protected function getDefaultPersonRelatedSpecs(): array
    {
        $spec = new SpecBuilder();
        $spec->setTemplateLine(
            'RelatedEvents',
            'getPersonRelatedEventCount',
            'data-related-events.phtml',
            ['field' => 'author_id']
        );
        $spec->setTemplateLine(
            'RelatedWorks',
            'getPersonRelatedWorkCount',
            'data-related-works.phtml',
            ['field' => 'author_id']
        );
        $spec->setTemplateLine(
            'RelatedResources',
            'getPersonRelatedResourceCount',
            'data-related-resources.phtml',
            ['field' => 'author_id']
        );
        return $spec->getArray();
    }
}
