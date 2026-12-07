<?php

/**
 * Delegator factory for adding portal specs to DefaultRecord.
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

namespace Fiddk\RecordDataFormatter\Specs;

use Laminas\ServiceManager\Factory\DelegatorFactoryInterface;
use Psr\Container\ContainerInterface;
use VuFind\RecordDataFormatter\Specs\DefaultRecord;
use VuFind\RecordDataFormatter\Specs\PluginManager as SpecsPluginManager;
use VuFind\View\Helper\Root\RecordDataFormatter\SpecBuilder;

/**
 * Delegator factory for adding portal specs to DefaultRecord.
 *
 * @category VuFind
 * @package  RecordDataFormatter
 * @author   Demian Katz <demian.katz@villanova.edu>
 * @author   Julia Beck <j.beck@ub.uni-frankfurt.de>
 * @license  http://opensource.org/licenses/gpl-2.0.php GNU General Public License
 * @link     https://vufind.org/wiki/development:architecture:record_data_formatter
 */
class PortalDefaultRecordDelegator implements DelegatorFactoryInterface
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
            $portal = $container->get(SpecsPluginManager::class)->get(Portal::class);
            $defaultRecord->setDefaults('Provider', fn () => $portal->getDefaults('Provider'));

            $baseSeeAlso = $defaultRecord->getDefaults('SeeAlso');
            $portalSeeAlso = $portal->getDefaults('SeeAlso');
            $defaultRecord->setDefaults('SeeAlso', function () use ($baseSeeAlso, $portalSeeAlso) {
                $spec = new SpecBuilder($baseSeeAlso);
                foreach ($portalSeeAlso as $key => $lineOptions) {
                    unset($lineOptions['pos']);
                    $dataMethod = $lineOptions['dataMethod'];
                    $renderType = $lineOptions['renderType'] ?? null;
                    unset($lineOptions['dataMethod'], $lineOptions['renderType']);
                    $spec->setLine($key, $dataMethod, $renderType, $lineOptions);
                }
                return $spec->getArray();
            });
        }
        return $defaultRecord;
    }
}
