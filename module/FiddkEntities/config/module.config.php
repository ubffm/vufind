<?php

$config = [
    'controllers' => [
        'factories' => [
            \FiddkEntities\Controller\AgentController::class =>
                \VuFind\Controller\AbstractBaseFactory::class,
            \FiddkEntities\Controller\CorporationSearchController::class =>
                \VuFind\Controller\AbstractBaseFactory::class,
            \FiddkEntities\Controller\PersonSearchController::class =>
                \VuFind\Controller\AbstractBaseFactory::class,
            \FiddkEntities\Controller\EventSearchController::class =>
                \VuFind\Controller\AbstractBaseFactory::class,
            \FiddkEntities\Controller\EventController::class =>
                \VuFind\Controller\AbstractBaseFactory::class,
            \FiddkEntities\Controller\WorkSearchController::class =>
                \VuFind\Controller\AbstractBaseFactory::class,
            \FiddkEntities\Controller\WorkController::class =>
                \VuFind\Controller\AbstractBaseFactory::class,
        ],
        'aliases' => [
            'Agent' => \FiddkEntities\Controller\AgentController::class,
            'agent' => \FiddkEntities\Controller\AgentController::class,
            'CorporationSearch' => \FiddkEntities\Controller\CorporationSearchController::class,
            'corporationsearch' => \FiddkEntities\Controller\CorporationSearchController::class,
            'EventSearch' => \FiddkEntities\Controller\EventSearchController::class,
            'eventsearch' => \FiddkEntities\Controller\EventSearchController::class,
            'Event' => \FiddkEntities\Controller\EventController::class,
            'event' => \FiddkEntities\Controller\EventController::class,
            'PersonSearch' => \FiddkEntities\Controller\PersonSearchController::class,
            'personsearch' => \FiddkEntities\Controller\PersonSearchController::class,
            'WorkSearch' => \FiddkEntities\Controller\WorkSearchController::class,
            'worksearch' => \FiddkEntities\Controller\WorkSearchController::class,
            'Work' => \FiddkEntities\Controller\WorkController::class,
            'work' => \FiddkEntities\Controller\WorkController::class,
        ],
    ],
    'vufind' => [
        'plugin_managers' => [
            'autocomplete' => [
                'factories' => [
                    \FiddkEntities\Autocomplete\SolrPerson::class => \VuFind\Autocomplete\SolrFactory::class,
                    \FiddkEntities\Autocomplete\SolrCorporation::class => \VuFind\Autocomplete\SolrFactory::class,
                    \FiddkEntities\Autocomplete\SolrEvent::class => \VuFind\Autocomplete\SolrFactory::class,
                    \FiddkEntities\Autocomplete\SolrWork::class => \VuFind\Autocomplete\SolrFactory::class,
                ],
                'aliases' => [
                    'solrperson' => \FiddkEntities\Autocomplete\SolrPerson::class,
                    'solrcorporation' => \FiddkEntities\Autocomplete\SolrCorporation::class,
                    'solrevent' => \FiddkEntities\Autocomplete\SolrEvent::class,
                    'solrwork' => \FiddkEntities\Autocomplete\SolrWork::class,
                ],
            ],
            'recommend' => [
                'factories' => [
                    \FiddkEntities\Recommend\AuthorityInfo::class =>
                        \VuFind\Recommend\AuthorInfoFactory::class,
                ],
                'aliases' => [
                    'authorityinfo' => \FiddkEntities\Recommend\AuthorityInfo::class,
                ],
            ],
            'recorddriver' => [
                'factories' => [
                    \FiddkEntities\RecordDriver\SolrAuthDefault::class =>
                        \VuFind\RecordDriver\SolrDefaultFactory::class,
                    \FiddkEntities\RecordDriver\SolrPerson::class =>
                        \VuFind\RecordDriver\SolrDefaultFactory::class,
                    \FiddkEntities\RecordDriver\SolrCorporation::class =>
                        \VuFind\RecordDriver\SolrDefaultFactory::class,
                    \FiddkEntities\RecordDriver\SolrEvent::class =>
                        \VuFind\RecordDriver\SolrDefaultFactory::class,
                    \FiddkEntities\RecordDriver\SolrWork::class =>
                        \VuFind\RecordDriver\SolrDefaultFactory::class,
                ],
                'aliases' => [
                    'solrperson' => \FiddkEntities\RecordDriver\SolrPerson::class,
                    'solrcorporation' => \FiddkEntities\RecordDriver\SolrCorporation::class,
                    'solrevent' => \FiddkEntities\RecordDriver\SolrEvent::class,
                    'solrwork' => \FiddkEntities\RecordDriver\SolrWork::class,
                    \VuFind\RecordDriver\SolrAuthDefault::class =>
                        \FiddkEntities\RecordDriver\SolrAuthDefault::class,
                ],
            ],
            'search_options' => [
                'factories' => [
                    \FiddkEntities\Search\SolrAuthority\Options::class =>
                        \VuFind\Search\Options\OptionsFactory::class,
                    \FiddkEntities\Search\SolrPerson\Options::class =>
                        \VuFind\Search\Options\OptionsFactory::class,
                    \FiddkEntities\Search\SolrCorporation\Options::class =>
                        \VuFind\Search\Options\OptionsFactory::class,
                    \FiddkEntities\Search\SolrEvent\Options::class =>
                        \VuFind\Search\Options\OptionsFactory::class,
                    \FiddkEntities\Search\SolrWork\Options::class =>
                        \VuFind\Search\Options\OptionsFactory::class,
                ],
                'aliases' => [
                    'solrauthority' => \FiddkEntities\Search\SolrAuthority\Options::class,
                    'solrperson' => \FiddkEntities\Search\SolrPerson\Options::class,
                    'solrcorporation' => \FiddkEntities\Search\SolrCorporation\Options::class,
                    'solrevent' => \FiddkEntities\Search\SolrEvent\Options::class,
                    'solrwork' => \FiddkEntities\Search\SolrWork\Options::class,
                ],
            ],
            'search_params' => [
                'factories' => [
                    \FiddkEntities\Search\SolrAuthority\Params::class =>
                        \VuFind\Search\Solr\ParamsFactory::class,
                    \FiddkEntities\Search\SolrPerson\Params::class =>
                        \VuFind\Search\Solr\ParamsFactory::class,
                    \FiddkEntities\Search\SolrCorporation\Params::class =>
                        \VuFind\Search\Solr\ParamsFactory::class,
                    \FiddkEntities\Search\SolrEvent\Params::class =>
                        \VuFind\Search\Solr\ParamsFactory::class,
                    \FiddkEntities\Search\SolrWork\Params::class =>
                        \VuFind\Search\Solr\ParamsFactory::class,
                ],
                'aliases' => [
                    'solrauthority' => \FiddkEntities\Search\SolrAuthority\Params::class,
                    'solrperson' => \FiddkEntities\Search\SolrPerson\Params::class,
                    'solrcorporation' => \FiddkEntities\Search\SolrCorporation\Params::class,
                    'solrevent' => \FiddkEntities\Search\SolrEvent\Params::class,
                    'solrwork' => \FiddkEntities\Search\SolrWork\Params::class,
                    \VuFind\Search\SolrAuth\Params::class =>
                        \FiddkEntities\Search\SolrAuthority\Params::class,
                ],
            ],
            'search_results' => [
                'factories' => [
                    \FiddkEntities\Search\SolrAuthority\Results::class =>
                        \VuFind\Search\Solr\ResultsFactory::class,
                    \FiddkEntities\Search\SolrPerson\Results::class =>
                        \VuFind\Search\Solr\ResultsFactory::class,
                    \FiddkEntities\Search\SolrCorporation\Results::class =>
                        \VuFind\Search\Solr\ResultsFactory::class,
                    \FiddkEntities\Search\SolrEvent\Results::class =>
                        \VuFind\Search\Solr\ResultsFactory::class,
                    \FiddkEntities\Search\SolrWork\Results::class =>
                        \VuFind\Search\Solr\ResultsFactory::class,
                ],
                'aliases' => [
                    'solrauthority' => \FiddkEntities\Search\SolrAuthority\Results::class,
                    'solrperson' => \FiddkEntities\Search\SolrPerson\Results::class,
                    'solrcorporation' => \FiddkEntities\Search\SolrCorporation\Results::class,
                    'solrevent' => \FiddkEntities\Search\SolrEvent\Results::class,
                    'solrwork' => \FiddkEntities\Search\SolrWork\Results::class,
                ],
            ],
            'search_backend' => [
                'factories' => [
                    'SolrPerson' => \FiddkEntities\Search\Factory\SolrPersonBackendFactory::class,
                    'SolrCorporation' => \FiddkEntities\Search\Factory\SolrCorporationBackendFactory::class,
                    'SolrEvent' => \FiddkEntities\Search\Factory\SolrEventBackendFactory::class,
                    'SolrWork' => \FiddkEntities\Search\Factory\SolrWorkBackendFactory::class,
                ],
            ],
            'recorddataformatter_specs' => [
                'factories' => [
                    \FiddkEntities\RecordDataFormatter\Specs\Person::class =>
                        \Laminas\ServiceManager\Factory\InvokableFactory::class,
                    \FiddkEntities\RecordDataFormatter\Specs\Corporation::class =>
                        \Laminas\ServiceManager\Factory\InvokableFactory::class,
                    \FiddkEntities\RecordDataFormatter\Specs\Event::class =>
                        \Laminas\ServiceManager\Factory\InvokableFactory::class,
                    \FiddkEntities\RecordDataFormatter\Specs\Work::class =>
                        \Laminas\ServiceManager\Factory\InvokableFactory::class,
                ],
                'delegators' => [
                    \VuFind\RecordDataFormatter\Specs\DefaultRecord::class => [
                        \FiddkEntities\RecordDataFormatter\Specs\EntitiesDefaultRecordDelegator::class,
                    ],
                ],
            ],
        ],
    ],
];

// Define entity record view routes -- route name => controller
$recordRoutes = [
    'eventrecord' => 'event',
    'gndeventrecord' => 'gnd',
    'solreventrecord' => 'event',
    'agentrecord' => 'agent',
    'solrpersonrecord' => 'agent',
    'solrcorporationrecord' => 'agent',
    'workrecord' => 'work',
    'solrworkrecord' => 'work',
];

$staticRoutes = [
    'EventSearch/Home',
    'EventSearch/Results',
    'Event/FacetList',
    'CorporationSearch/Results',
    'Agent/Home',
    'PersonSearch/Results',
    'Agent/FacetList',
    'WorkSearch/Home',
    'WorkSearch/Results',
    'Work/FacetList',
];

$routeGenerator = new \VuFind\Route\RouteGenerator();
$routeGenerator->addRecordRoutes($config, $recordRoutes);
$routeGenerator->addStaticRoutes($config, $staticRoutes);

return $config;
