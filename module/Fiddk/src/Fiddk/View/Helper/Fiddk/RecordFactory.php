<?php

/**
 * Record helper factory.
 *
 * PHP version 8
 *
 * Copyright (C) Villanova University 2018.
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
 * @package  View_Helpers
 * @author   Demian Katz <demian.katz@villanova.edu>
 * @license  http://opensource.org/licenses/gpl-2.0.php GNU General Public License
 * @link     https://vufind.org/wiki/development Wiki
 */

namespace Fiddk\View\Helper\Fiddk;

use Fiddk\Service\DataProviderService;
use Fiddk\Service\PortalRecordService;
use Psr\Container\ContainerInterface;

/**
 * Record helper factory.
 *
 * @category VuFind
 * @package  View_Helpers
 * @author   Demian Katz <demian.katz@villanova.edu>
 * @license  http://opensource.org/licenses/gpl-2.0.php GNU General Public License
 * @link     https://vufind.org/wiki/development Wiki
 */
class RecordFactory extends \VuFind\View\Helper\Root\RecordFactory
{
    /**
     * Create an object.
     *
     * @param ContainerInterface $container     Service manager
     * @param string             $requestedName Service being created
     * @param ?array             $options       Extra options (optional)
     *
     * @return object
     */
    public function __invoke(
        ContainerInterface $container,
        $requestedName,
        ?array $options = null
    ) {
        $helper = parent::__invoke($container, $requestedName, $options);
        if ($helper instanceof Record) {
            if ($container->has(DataProviderService::class)) {
                $helper->setDataProviderService($container->get(DataProviderService::class));
            }
            if ($container->has(PortalRecordService::class)) {
                $helper->setPortalRecordService($container->get(PortalRecordService::class));
            }
        }
        return $helper;
    }
}
