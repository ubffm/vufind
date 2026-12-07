<?php

// namespace Fiddk\Module\Config;

$config = [
    'view_helpers' => [
        'factories' => [
            \Fiddk\View\Helper\RecordExists::class => \Fiddk\View\Helper\RecordExistsFactory::class,
        ],
        'aliases' => [
            'recordExists' => \Fiddk\View\Helper\RecordExists::class,
        ],
    ],

    'router' => [
        'routes' => [
            'dataprovider-page' => [
                'type'    => 'Laminas\Router\Http\Segment',
                'options' => [
                    'route'    => '/DataProvider/[:page]',
                    'constraints' => [
                        'page'     => '[a-zA-Z][a-zA-Z_-]*',
                    ],
                    'defaults' => [
                        'controller' => 'DataProvider',
                        'action'     => 'DataProvider',
                    ],
                ],
            ],
            'showcase' => [
                'type' => 'Laminas\Router\Http\Literal',
                'options' => [
                    'route'    => '/Showcase',
                    'defaults' => [
                        'controller' => 'Showcase',
                        'action'     => 'Home',
                    ],
                ],
            ],
        ],
    ],
    'controllers' => [
        'factories' => [
            'Fiddk\Controller\ContentController' => 'VuFind\Controller\AbstractBaseFactory',
            'Fiddk\Controller\DataProviderController' => 'VuFind\Controller\AbstractBaseFactory',
            'Fiddk\Controller\RecordController' => 'VuFind\Controller\AbstractBaseWithConfigFactory',
            'Fiddk\Controller\SearchController' => 'VuFind\Controller\AbstractBaseFactory',
            'Fiddk\Controller\FeedbackController' => 'VuFind\Controller\AbstractBaseFactory',
            'Fiddk\Controller\ShowcaseController' => 'VuFind\Controller\AbstractBaseFactory',
        ],
        'aliases' => [
            'DataProvider' => 'Fiddk\Controller\DataProviderController',
            'dataprovider' => 'Fiddk\Controller\DataProviderController',
            'Showcase' => 'Fiddk\Controller\ShowcaseController',
            'showcase' => 'Fiddk\Controller\ShowcaseController',
            'Record' => 'Fiddk\Controller\RecordController',
            'record' => 'Fiddk\Controller\RecordController',
            'Search' => 'Fiddk\Controller\SearchController',
            'search' => 'Fiddk\Controller\SearchController',
            'Feedback' => 'Fiddk\Controller\FeedbackController',
            'feedback' => 'Fiddk\Controller\FeedbackController',

            // Overrides
            'VuFind\Controller\ContentController' => 'Fiddk\Controller\ContentController',
            'VuFind\Controller\RecordController' => 'Fiddk\Controller\RecordController',
            'VuFind\Controller\SearchController' => 'Fiddk\Controller\SearchController',
            'VuFind\Controller\FeedbackController' => 'Fiddk\Controller\FeedbackController',
        ],
    ],
    'service_manager' => [
        'factories' => [
            \Fiddk\Service\DataProviderService::class =>
                \Fiddk\Service\DataProviderServiceFactory::class,
            \Fiddk\Service\PortalRecordService::class =>
                \Fiddk\Service\PortalRecordServiceFactory::class,
        ],
    ],
    'vufind' => [
        'plugin_managers' => [
            'search_results' => [
                'factories' => [
                    \Fiddk\Search\Solr\Results::class => \VuFind\Search\Solr\ResultsFactory::class,
                    \Fiddk\Search\Blender\Results::class => \VuFind\Search\Solr\ResultsFactory::class,
                ],
                'aliases' => [
                    'blender' => \Fiddk\Search\Blender\Results::class,
                    'solr' => \Fiddk\Search\Solr\Results::class,
                    \VuFind\Search\Blender\Results::class => \Fiddk\Search\Blender\Results::class,
                    \VuFind\Search\Solr\Results::class => \Fiddk\Search\Solr\Results::class,
                ],
            ],
            'recordtab' => [
                'factories' => [
                    \Fiddk\RecordTab\SimilarItemsCarousel::class =>
                        \Fiddk\RecordTab\SimilarItemsCarouselFactory::class,
                ],
                'aliases' => [
                    'similaritemscarousel' => \Fiddk\RecordTab\SimilarItemsCarousel::class,
                ],
            ],
            'contentblock' => [
                'factories' => [
                    'statistics' => \Fiddk\ContentBlock\StatisticsFactory::class,
                ],
                'aliases' => [
                    'Statistics' => 'statistics',
                ],
            ],
            'recorddataformatter_specs' => [
                'factories' => [
                    \Fiddk\RecordDataFormatter\Specs\Portal::class =>
                        \Laminas\ServiceManager\Factory\InvokableFactory::class,
                ],
                'delegators' => [
                    \VuFind\RecordDataFormatter\Specs\DefaultRecord::class => [
                        \Fiddk\RecordDataFormatter\Specs\PortalDefaultRecordDelegator::class,
                    ],
                ],
            ],
        ],
    ],
];

// Define record view routes -- route name => controller
$recordRoutes = [
    'record' => 'Record',
    'collection' => 'Collection',
    'missingrecord' => 'MissingRecord',
];

$staticRoutes = [
    'Search/More',
    'showcase/playbills',
];

$routeGenerator = new \VuFind\Route\RouteGenerator();
$routeGenerator->addRecordRoutes($config, $recordRoutes);
$routeGenerator->addStaticRoutes($config, $staticRoutes);

// Add the home route last
$config['router']['routes']['home'] = [
    'type' => 'Laminas\Router\Http\Literal',
    'options' => [
        'route'    => '/',
        'defaults' => [
            'controller' => 'Search',
            'action'     => 'Home',
        ],
    ],
];

return $config;
