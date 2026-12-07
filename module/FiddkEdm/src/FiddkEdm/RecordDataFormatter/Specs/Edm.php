<?php

/**
 * EDM RecordDataFormatter specs.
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

namespace FiddkEdm\RecordDataFormatter\Specs;

use VuFind\View\Helper\Root\RecordDataFormatter\SpecBuilder;

/**
 * EDM RecordDataFormatter specs.
 *
 * @category VuFind
 * @package  RecordDataFormatter
 * @author   Demian Katz <demian.katz@villanova.edu>
 * @author   Julia Beck <j.beck@ub.uni-frankfurt.de>
 * @license  http://opensource.org/licenses/gpl-2.0.php GNU General Public License
 * @link     https://vufind.org/wiki/development:architecture:record_data_formatter
 */
class Edm extends \VuFind\RecordDataFormatter\Specs\DefaultRecord
{
    /**
     * Initialize specs.
     *
     * @return void
     */
    protected function init(): void
    {
        parent::init();
        $this->setDefaults('core', [$this, 'getDefaultCoreSpecs'])
            ->setDefaults('ResourceRelated', [$this, 'getDefaultResourceRelatedSpecs'])
            ->setDefaults('SeeAlso', [$this, 'getDefaultSeeAlsoSpecs']);
    }

    /**
     * Get the callback function for processing authors.
     *
     * @return callable
     */
    public function getAuthorFunction(): callable
    {
        return function ($data, $options) {
            // Lookup array of singular/plural labels (note that Other is always
            // plural right now due to lack of translation strings).
            $labels = [
                'primary' => 'dc:contributor',
                'secondary' => 'dc:contributor',
                'corporate' => 'Corporate Author',
            ];
            // Lookup array of schema labels.
            $schemaLabels = [
                'primary' => 'author',
                'secondary' => 'author',
                'corporate' => 'creator',
            ];
            // Lookup array of sort orders.
            $order = ['primary' => 1, 'secondary' => 2, 'corporate' => 3];
            // Sort the data:
            $final = [];
            foreach ($data as $type => $values) {
                $final[] = [
                    'label' => $labels[$type],
                    'values' => [$type => $values],
                    'options' => [
                        'pos' => $options['pos'] + $order[$type],
                        'renderType' => 'RecordDriverTemplate',
                        'template' => 'data-authors.phtml',
                        'context' => [
                            'type' => $type,
                            'schemaLabel' => $schemaLabels[$type],
                            'requiredDataFields' => [
                                ['name' => 'role', 'prefix' => 'edm::'],
                            ],
                        ],
                    ],
                ];
            }
            return $final;
        };
    }

    /**
     * Get default specifications for displaying data in core metadata.
     *
     * @return array
     */
    protected function getDefaultCoreSpecs(): array
    {
        $spec = new SpecBuilder();
        $spec->setLine('Subtitle', 'getSubtitle');
        $spec->setLine('Alternative Title', 'getAlternativeTitles');
        $spec->setLine(
            'New Title',
            'getNewerTitles',
            null,
            ['recordLink' => 'title']
        );
        $spec->setLine(
            'Previous Title',
            'getPreviousTitles',
            null,
            ['recordLink' => 'title']
        );
        $spec->setTemplateLine(
            'In',
            'getContainerTitle',
            'data-containerTitle.phtml'
        );
        $spec->setLine(
            'edm::dc:type',
            'getFormats',
            'RecordHelper',
            ['helperMethod' => 'getFormatList']
        );
        $spec->setTemplateLine(
            'Place',
            'getGeographicsType',
            'data-placeDetails.phtml'
        );
        $spec->setTemplateLine(
            'Date',
            'getDatesType',
            'data-dateDetails.phtml'
        );
        $spec->setLine('edm::dcterms:extent', 'getExtent');
        $spec->setLine('edm::bf:shelfMark', 'getCallNumber');
        $spec->setLine('edm::dcterms:provenance', 'getProvenance');
        $spec->setLine(
            'edm::dc:language',
            'getLanguages',
            null,
            [
                'translate' => true,
                'translationTextDomain' => 'iso639-2::',
            ]
        );
        $spec->setTemplateLine(
            'edm::dc:description',
            'getSummary',
            'data-collapsible.phtml'
        );
        $spec->setLine('ISBN', 'getISBNs');
        $spec->setLine('ISSN', 'getISSNs');
        $spec->setLine(
            'Edition',
            'getEdition',
            null,
            ['prefix' => '<span property="bookEdition">', 'suffix' => '</span>']
        );
        $spec->setTemplateLine('Series', 'getSeries', 'data-series.phtml');
        $spec->setLine('Genre', 'getGenres');
        $spec->setTemplateLine(
            'edm::dc:subject',
            'getAllSubjectHeadings',
            'data-allSubjectHeadings.phtml',
            ['context' => ['extended' => true]]
        );
        $spec->setTemplateLine(
            'edm::dcterms:hasPart',
            'getChildRecordCount',
            'data-childRecords.phtml',
            ['allowZero' => false]
        );
        $spec->setLine('Rights', 'getAccessRestrictions');
        $spec->setTemplateLine('Tags', true, 'data-tags.phtml');
        return $spec->getArray();
    }

    /**
     * Get default specifications for displaying related resource metadata.
     *
     * @return array
     */
    protected function getDefaultResourceRelatedSpecs(): array
    {
        $spec = new SpecBuilder();
        $spec->setMultiLine(
            'dc:contributor',
            'getDeduplicatedAuthors',
            $this->getAuthorFunction()
        );
        $spec->setTemplateLine('RelatedEvents', 'getEvents', 'link-event.phtml');
        $spec->setTemplateLine('RelatedWorks', 'getWorks', 'link-work.phtml');
        return $spec->getArray();
    }

    /**
     * Get default EDM specifications for displaying see also metadata.
     *
     * @return array
     */
    protected function getDefaultSeeAlsoSpecs(): array
    {
        $spec = new SpecBuilder();
        $spec->setTemplateLine(
            'edm::edm:isShownAt',
            'getCatalogueLink',
            'data-externalLink.phtml'
        );
        $spec->setTemplateLine(
            'edm::edm:isShownAt',
            'getLicenseLink',
            'data-licenseLink.phtml'
        );
        $spec->setTemplateLine(
            'edm::edm:hasView',
            'getDigitalCopies',
            'data-collapsible_.phtml'
        );
        $spec->setTemplateLine(
            'edm::edm:isRelatedTo',
            'getAllRecordLinks',
            'data-internalLink.phtml'
        );
        return $spec->getArray();
    }
}
