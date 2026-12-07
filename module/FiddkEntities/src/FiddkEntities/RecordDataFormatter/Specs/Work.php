<?php

/**
 * Work RecordDataFormatter specs.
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
 * Work RecordDataFormatter specs.
 *
 * @category VuFind
 * @package  RecordDataFormatter
 * @author   Demian Katz <demian.katz@villanova.edu>
 * @author   Julia Beck <j.beck@ub.uni-frankfurt.de>
 * @license  http://opensource.org/licenses/gpl-2.0.php GNU General Public License
 * @link     https://vufind.org/wiki/development:architecture:record_data_formatter
 */
class Work extends AbstractEntitySpecs
{
    /**
     * Initialize specs.
     *
     * @return void
     */
    protected function init(): void
    {
        $this->setDefaults('WorkGnd', [$this, 'getDefaultWorkGndSpecs'])
            ->setDefaults('WorkRelated', [$this, 'getDefaultWorkRelatedSpecs']);
    }

    /**
     * Get default specifications for displaying work GND metadata.
     *
     * @return array
     */
    protected function getDefaultWorkGndSpecs(): array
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
            'formOfWorkOrExpression',
            'getGndFormOfWork',
            'data-label-array.phtml'
        );
        $spec->setTemplateLine(
            'BiographicalDetails',
            'getGndBio',
            'data-collapsible_str.phtml'
        );
        $spec->setTemplateLine(
            'Published',
            'getGndDateOfPublication',
            'data-collapsible_str.phtml'
        );
        $spec->setTemplateLine(
            'DateOfProduction',
            'getGndDateOfProduction',
            'data-collapsible_str.phtml'
        );
        $spec->setTemplateLine(
            'GeographicAreaCode',
            'getGndGeographicAreaCode',
            'data-label-array.phtml'
        );
        $spec->setTemplateLine(
            'edm::rdau:P60434',
            'getGndAuthor',
            'data-label-array.phtml'
        );
        $spec->setTemplateLine(
            'edm::rdau:P60426',
            'getGndComposer',
            'data-label-array.phtml'
        );
        $spec->setTemplateLine(
            'edm::rdau:P60478',
            'getGndLibrettist',
            'data-label-array.phtml'
        );
        $spec->setTemplateLine(
            'opusNum',
            'getGndOpusNum',
            'data-collapsible_str.phtml'
        );
        $spec->setTemplateLine(
            'literarySource',
            'getGndLiterarySource',
            'data-label-array.phtml'
        );
        $spec->setTemplateLine(
            'MediumOfPerformance',
            'getGndMediumOfPerformance',
            'data-label-array.phtml'
        );
        $spec->setLine('TotalNumPerf', 'getGndTotalNumberOfPerformers');
        $spec->setLine('TotalNumEns', 'getGndTotalNumberOfEnsembles');
        $spec->setTemplateLine(
            'edm::skos:altLabel',
            'getGndVariants',
            'data-collapsible_str.phtml'
        );
        return $spec->getArray();
    }

    /**
     * Get default specifications for displaying work related metadata.
     *
     * @return array
     */
    protected function getDefaultWorkRelatedSpecs(): array
    {
        $spec = new SpecBuilder();
        $spec->setMultiLine(
            'dc:contributor',
            'getDeduplicatedAuthors',
            $this->getAuthorFunction()
        );
        $spec->setTemplateLine(
            'RelatedEvents',
            'getWorkRelatedEventCount',
            'data-related-events.phtml',
            ['field' => 'work_id']
        );
        $spec->setTemplateLine(
            'RelatedResources',
            'getWorkRelatedResourceCount',
            'data-related-resources.phtml',
            ['field' => 'work_id']
        );
        return $spec->getArray();
    }
}
