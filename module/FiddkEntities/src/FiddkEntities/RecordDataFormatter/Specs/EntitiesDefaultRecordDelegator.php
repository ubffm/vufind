<?php

/**
 * Delegator factory for adding entity specs to DefaultRecord.
 *
 * PHP version 8
 *
 * Copyright (C) Villanova University 2025.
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

use Laminas\ServiceManager\Factory\DelegatorFactoryInterface;
use Psr\Container\ContainerInterface;
use VuFind\RecordDataFormatter\Specs\DefaultRecord;
use VuFind\RecordDataFormatter\Specs\PluginManager as SpecsPluginManager;

/**
 * Delegator factory for adding entity specs to DefaultRecord.
 *
 * @category VuFind
 * @package  RecordDataFormatter
 * @author   Demian Katz <demian.katz@villanova.edu>
 * @author   Julia Beck <j.beck@ub.uni-frankfurt.de>
 * @license  http://opensource.org/licenses/gpl-2.0.php GNU General Public License
 * @link     https://vufind.org/wiki/development:architecture:record_data_formatter
 */
class EntitiesDefaultRecordDelegator implements DelegatorFactoryInterface
{
    /**
     * Invokes this factory.
     *
     * @param ContainerInterface $container Service container
     * @param string             $name      Service name
     * @param callable           $callback  Service callback
     * @param ?array             $options   Service options
     *
     * @return object
     *
     * @SuppressWarnings(PHPMD.UnusedFormalParameter)
     */
    public function __invoke(
        ContainerInterface $container,
        $name,
        callable $callback,
        ?array $options = null
    ) {
        $defaultRecord = $callback();
        if ($defaultRecord instanceof DefaultRecord) {
            $specsManager = $container->get(SpecsPluginManager::class);
            $person = $specsManager->get(Person::class);
            $corporation = $specsManager->get(Corporation::class);
            $event = $specsManager->get(Event::class);
            $work = $specsManager->get(Work::class);

            $defaultRecord->setDefaults('Person', fn () => $person->getDefaults('Person'));
            $defaultRecord->setDefaults('PersonGnd', fn () => $person->getDefaults('PersonGnd'));
            $defaultRecord->setDefaults(
                'PersonRelated',
                fn () => $person->getDefaults('PersonRelated')
            );

            $defaultRecord->setDefaults(
                'Corporation',
                fn () => $corporation->getDefaults('Corporation')
            );
            $defaultRecord->setDefaults(
                'CorporationGnd',
                fn () => $corporation->getDefaults('CorporationGnd')
            );
            $defaultRecord->setDefaults(
                'CorporationRelated',
                fn () => $corporation->getDefaults('CorporationRelated')
            );

            $defaultRecord->setDefaults('Event', fn () => $event->getDefaults('Event'));
            $defaultRecord->setDefaults('EventGnd', fn () => $event->getDefaults('EventGnd'));
            $defaultRecord->setDefaults(
                'EventRelated',
                fn () => $event->getDefaults('EventRelated')
            );

            $defaultRecord->setDefaults('Work', fn () => $defaultRecord->getDefaults('core'));
            $defaultRecord->setDefaults('WorkGnd', fn () => $work->getDefaults('WorkGnd'));
            $defaultRecord->setDefaults(
                'WorkRelated',
                fn () => $work->getDefaults('WorkRelated')
            );
        }
        return $defaultRecord;
    }
}
