<?php

/**
 * Delegator factory for adding EDM specs to DefaultRecord.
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

namespace FiddkEdm\RecordDataFormatter\Specs;

use Laminas\ServiceManager\Factory\DelegatorFactoryInterface;
use Psr\Container\ContainerInterface;
use VuFind\RecordDataFormatter\Specs\DefaultRecord;
use VuFind\RecordDataFormatter\Specs\PluginManager as SpecsPluginManager;

/**
 * Delegator factory for adding EDM specs to DefaultRecord.
 *
 * @category VuFind
 * @package  RecordDataFormatter
 * @author   Demian Katz <demian.katz@villanova.edu>
 * @author   Julia Beck <j.beck@ub.uni-frankfurt.de>
 * @license  http://opensource.org/licenses/gpl-2.0.php GNU General Public License
 * @link     https://vufind.org/wiki/development:architecture:record_data_formatter
 */
class EdmDefaultRecordDelegator implements DelegatorFactoryInterface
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
            $edm = $container->get(SpecsPluginManager::class)->get(Edm::class);
            $defaultRecord->setDefaults('core', fn () => $edm->getDefaults('core'));
            $defaultRecord->setDefaults(
                'ResourceRelated',
                fn () => $edm->getDefaults('ResourceRelated')
            );
            $defaultRecord->setDefaults('SeeAlso', fn () => $edm->getDefaults('SeeAlso'));
        }
        return $defaultRecord;
    }
}
