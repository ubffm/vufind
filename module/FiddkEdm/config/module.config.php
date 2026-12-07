<?php

return [
    'vufind' => [
        'plugin_managers' => [
            'recorddriver' => [
                'factories' => [
                    \FiddkEdm\RecordDriver\SolrDefault::class =>
                        \VuFind\RecordDriver\SolrDefaultFactory::class,
                    \FiddkEdm\RecordDriver\SolrEdm::class =>
                        \VuFind\RecordDriver\SolrDefaultFactory::class,
                ],
                'aliases' => [
                    'solredm' => \FiddkEdm\RecordDriver\SolrEdm::class,
                    \VuFind\RecordDriver\SolrDefault::class =>
                        \FiddkEdm\RecordDriver\SolrDefault::class,
                ],
            ],
            'recordtab' => [
                'factories' => [
                    \FiddkEdm\RecordTab\StaffViewEdm::class =>
                        \Laminas\ServiceManager\Factory\InvokableFactory::class,
                ],
                'aliases' => [
                    'staffviewedm' => \FiddkEdm\RecordTab\StaffViewEdm::class,
                ],
            ],
            'recorddataformatter_specs' => [
                'factories' => [
                    \FiddkEdm\RecordDataFormatter\Specs\Edm::class =>
                        \VuFind\RecordDataFormatter\Specs\DefaultRecordFactory::class,
                ],
                'delegators' => [
                    \VuFind\RecordDataFormatter\Specs\DefaultRecord::class => [
                        \FiddkEdm\RecordDataFormatter\Specs\EdmDefaultRecordDelegator::class,
                    ],
                ],
            ],
        ],
    ],
];
