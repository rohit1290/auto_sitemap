<?php
require_once __DIR__ . '/lib/functions.php';

return [
	'plugin' => [
		'name' => 'Auto Sitemap',
    'version' => '7.0',
	],
	'settings' => [
		'schema' => 'sitemaps_org_0_9'
	],
	'routes' => [
		'collection:object:auto_sitemap' => [
			'path' => 'auto_sitemap/{type}/{page}',
			'resource' => 'auto_sitemap/view',
		],
		'auto_sitemap:object:xmlview' => [
			'path' => 'sitemap.xml',
			'resource' => 'auto_sitemap/view',
			'defaults' => [
				'type' => 'index',
				'page' => 1,
			],
		],
		'auto_sitemap:object:xslview' => [
			'path' => 'sitemap.xsl',
			'resource' => 'auto_sitemap/view',
			'defaults' => [
				'type' => 'custom',
				'page' => 1,
			],
		],
	],
];
