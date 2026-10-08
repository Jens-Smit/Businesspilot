<?php

/**
 * This file has been auto-generated
 * by the Symfony Routing Component.
 */

return [
    false, // $matchHost
    [ // $staticRoutes
        '/customers' => [[['_route' => 'app_customer_index', '_controller' => 'App\\Controller\\CustomerController::index'], null, ['GET' => 0], null, false, false, null]],
        '/customers/new' => [[['_route' => 'app_customer_new', '_controller' => 'App\\Controller\\CustomerController::new'], null, ['GET' => 0, 'POST' => 1], null, false, false, null]],
        '/customers/import' => [[['_route' => 'app_customer_import', '_controller' => 'App\\Controller\\CustomerController::import'], null, ['GET' => 0, 'POST' => 1], null, false, false, null]],
        '/customers/import/sample' => [[['_route' => 'app_customer_import_sample', '_controller' => 'App\\Controller\\CustomerController::sample'], null, ['GET' => 0], null, false, false, null]],
        '/' => [[['_route' => 'app_dashboard', '_controller' => 'App\\Controller\\DashboardController::index'], null, ['GET' => 0], null, false, false, null]],
        '/dashboard/prepare' => [[['_route' => 'app_dashboard_prepare', '_controller' => 'App\\Controller\\DashboardController::prepare'], null, ['POST' => 0], null, false, false, null]],
        '/dashboard/optimize' => [[['_route' => 'app_dashboard_optimize', '_controller' => 'App\\Controller\\DashboardController::optimize'], null, ['POST' => 0], null, false, false, null]],
        '/mails' => [[['_route' => 'app_mail_index', '_controller' => 'App\\Controller\\MailController::index'], null, ['GET' => 0], null, false, false, null]],
        '/mails/new' => [[['_route' => 'app_mail_new', '_controller' => 'App\\Controller\\MailController::new'], null, ['GET' => 0, 'POST' => 1], null, false, false, null]],
        '/mails/fetch' => [[['_route' => 'app_mail_fetch', '_controller' => 'App\\Controller\\MailController::fetch'], null, ['POST' => 0], null, false, false, null]],
        '/product' => [[['_route' => 'app_product_index', '_controller' => 'App\\Controller\\ProductController::index'], null, ['GET' => 0], null, false, false, null]],
        '/product/new' => [[['_route' => 'app_product_new', '_controller' => 'App\\Controller\\ProductController::new'], null, ['GET' => 0, 'POST' => 1], null, false, false, null]],
        '/templates' => [[['_route' => 'app_template_index', '_controller' => 'App\\Controller\\TemplateController::index'], null, ['GET' => 0], null, false, false, null]],
        '/templates/new' => [[['_route' => 'app_template_new', '_controller' => 'App\\Controller\\TemplateController::new'], null, ['GET' => 0, 'POST' => 1], null, false, false, null]],
    ],
    [ // $regexpList
        0 => '{^(?'
                .'|/_error/(\\d+)(?:\\.([^/]++))?(*:35)'
                .'|/customers/(?'
                    .'|(\\d+)(*:61)'
                    .'|(\\d+)/edit(*:78)'
                    .'|(\\d+)/delete(*:97)'
                    .'|(\\d+)/status(*:116)'
                    .'|(\\d+)/rescore(*:137)'
                    .'|(\\d+)/draft/(acquisition|followup)(*:179)'
                .')'
                .'|/insight/(\\d+)/adopt(*:208)'
                .'|/mails/(?'
                    .'|(\\d+)(*:231)'
                    .'|(\\d+)/edit(*:249)'
                    .'|(\\d+)/send(*:267)'
                    .'|(\\d+)/delete(*:287)'
                    .'|(\\d+)/reply(*:306)'
                .')'
                .'|/product/(?'
                    .'|(\\d+)/edit(*:337)'
                    .'|(\\d+)/delete(*:357)'
                .')'
                .'|/templates/(?'
                    .'|(\\d+)/edit(*:390)'
                    .'|(\\d+)/delete(*:410)'
                .')'
            .')/?$}sDu',
    ],
    [ // $dynamicRoutes
        35 => [[['_route' => '_preview_error', '_controller' => 'error_controller::preview', '_format' => 'html'], ['code', '_format'], null, null, false, true, null]],
        61 => [[['_route' => 'app_customer_show', '_controller' => 'App\\Controller\\CustomerController::show'], ['id'], ['GET' => 0], null, false, true, null]],
        78 => [[['_route' => 'app_customer_edit', '_controller' => 'App\\Controller\\CustomerController::edit'], ['id'], ['GET' => 0, 'POST' => 1], null, false, false, null]],
        97 => [[['_route' => 'app_customer_delete', '_controller' => 'App\\Controller\\CustomerController::delete'], ['id'], ['POST' => 0], null, false, false, null]],
        116 => [[['_route' => 'app_customer_status', '_controller' => 'App\\Controller\\CustomerController::status'], ['id'], ['POST' => 0], null, false, false, null]],
        137 => [[['_route' => 'app_customer_rescore', '_controller' => 'App\\Controller\\CustomerController::rescore'], ['id'], ['POST' => 0], null, false, false, null]],
        179 => [[['_route' => 'app_customer_draft', '_controller' => 'App\\Controller\\CustomerController::draft'], ['id', 'type'], ['POST' => 0], null, false, true, null]],
        208 => [[['_route' => 'app_insight_adopt', '_controller' => 'App\\Controller\\DashboardController::adopt'], ['id'], ['POST' => 0], null, false, false, null]],
        231 => [[['_route' => 'app_mail_show', '_controller' => 'App\\Controller\\MailController::show'], ['id'], ['GET' => 0], null, false, true, null]],
        249 => [[['_route' => 'app_mail_edit', '_controller' => 'App\\Controller\\MailController::edit'], ['id'], ['GET' => 0, 'POST' => 1], null, false, false, null]],
        267 => [[['_route' => 'app_mail_send', '_controller' => 'App\\Controller\\MailController::send'], ['id'], ['POST' => 0], null, false, false, null]],
        287 => [[['_route' => 'app_mail_delete', '_controller' => 'App\\Controller\\MailController::delete'], ['id'], ['POST' => 0], null, false, false, null]],
        306 => [[['_route' => 'app_mail_reply', '_controller' => 'App\\Controller\\MailController::reply'], ['id'], ['POST' => 0], null, false, false, null]],
        337 => [[['_route' => 'app_product_edit', '_controller' => 'App\\Controller\\ProductController::edit'], ['id'], ['GET' => 0, 'POST' => 1], null, false, false, null]],
        357 => [[['_route' => 'app_product_delete', '_controller' => 'App\\Controller\\ProductController::delete'], ['id'], ['POST' => 0], null, false, false, null]],
        390 => [[['_route' => 'app_template_edit', '_controller' => 'App\\Controller\\TemplateController::edit'], ['id'], ['GET' => 0, 'POST' => 1], null, false, false, null]],
        410 => [
            [['_route' => 'app_template_delete', '_controller' => 'App\\Controller\\TemplateController::delete'], ['id'], ['POST' => 0], null, false, false, null],
            [null, null, null, null, false, false, 0],
        ],
    ],
    null, // $checkCondition
];
