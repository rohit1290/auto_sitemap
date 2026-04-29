<?php
require_once __DIR__ . '/lib/functions.php';

return [
	'plugin' => [
		'name' => 'Auto Sitemap',
    'version' => '7.1',
	],
	'settings' => [
		'schema' => 'sitemaps_org_0_9',
		'max_urls' => 5000,
		'local_sitemap' => false,
		'manual_update_freq' => 'disabled',
	],
	'routes' => [
		'collection:object:auto_sitemap' => [
			'path' => 'auto_sitemap/{type}/{page}',
			'resource' => 'auto_sitemap/view',
		],
		'update:object:auto_sitemap' => [
			'path' => 'auto_sitemap/update',
			'resource' => 'auto_sitemap/update',
		],
		'auto_sitemap:object:xmlview' => [
			'path' => 'sitemap.xml',
			'resource' => 'auto_sitemap/view',
			'defaults' => [
				'type' => 'index',
				'page' => 1,
			],
		],
	],
	'events' => [
		'cron' => [
			'all' => [
				'AutoSitemap::Update' => [],
			],
		],
	],
];
