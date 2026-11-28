<?php

return [
	'plugin' => [
		'name' => 'Auto Sitemap',
		'version' => '7.2',
	],
	'settings' => [
		'max_urls' => 5000,
		'local_sitemap' => 0,
		'manual_update_freq' => 'disabled',
	],
	'routes' => [
		'collection:object:auto_sitemap' => [
			'path' => 'auto_sitemap/{type}/{page}',
			'controller' => 'AutoSitemap::view',
			'requirements' => [
				'type' => '[A-Za-z0-9_-]+',
				'page' => '[1-9][0-9]*',
			],
		],
		'update:object:auto_sitemap' => [
			'path' => 'auto_sitemap/update',
			'resource' => 'auto_sitemap/update',
			'middleware' => [\Elgg\Router\Middleware\AdminGatekeeper::class],
		],
		'auto_sitemap:object:xmlview' => [
			'path' => 'sitemap.xml',
			'controller' => 'AutoSitemap::view',
		],
	],
	'actions' => [
		'auto_sitemap/update' => ['access' => 'admin'],
	],
	'events' => [
		'cron' => [
			'all' => [
				'AutoSitemap::update' => [],
			],
		],
	],
];
