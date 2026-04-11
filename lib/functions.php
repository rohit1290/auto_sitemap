<?php
global $relevantEntities;
$relevantEntities = ['user', 'group'];

$excluded_subtypes = [
    'plugin',
    '__base__',
    'mdc_certificate',
    'mdc_event',
    'mdc_partner',
    'coverletter',
    'wizard',
    'admin_notice',
    'messages',
    'widget',
    'site_notification',
    'elgg_upgrade',
    'api_key',
    'eventday',
    'eventslot',
    'eventregistration',
    'eventregistrationquestion',
    'tidypics_batch',
    'custom_group_field',
    'custom_profile_field',
    'custom_profile_type',
    'custom_profile_field_category',
    'collaboration',
    'folder',
    'badge',
    'exam',
    'reported_content',
    'event_calendar',
];

$entity_stats = elgg_get_entity_statistics();

foreach($entity_stats['object'] as $subtype => $counter) {
	if(!in_array($subtype, $excluded_subtypes, true)) {
		$relevantEntities[] = $subtype;
	}
}

function auto_sitemap_getCustomUrls($entities) {
	
	// get main url
	$mainurl = elgg_get_plugin_setting('main_url','auto_sitemap');
	$changefreq = elgg_get_plugin_setting('main_url_changefreq','auto_sitemap');
	$priority = elgg_get_plugin_setting('main_url_priority','auto_sitemap');

	if (!empty($mainurl)) {
		$urls[] = [
			'loc' => $mainurl,
			'changefreq' => $changefreq,
			'priority' => $priority
		];
	}
	
	// get custom urls
	foreach ($entities as $entity) {

		$urlList = [];
		$urlList = explode("\n", elgg_get_plugin_setting( $entity . '_url','auto_sitemap'));
		$priority = elgg_get_plugin_setting( $entity . '_priority','auto_sitemap');

		foreach ($urlList as $url) {
			if (!empty($url)) {
				$urls[] = [
					'loc' => $url,
					'changefreq' => $entity,
					'priority' => $priority
				];
			}
		}
	}

	return $urls;
}

function auto_sitemap_getEntityUrls($entity, $page) {

	switch ($entity) {
		case 'user':
			$options['type'] = 'user';
			break;
		case 'group':
			$options['type'] = 'group';
			break;
		default:
			$options['type'] = 'object';
			$options['subtypes'] = $entity;
		break;
	}

	$changefreq = elgg_get_plugin_setting( $entity . '_changefreq','auto_sitemap');
	$priority = elgg_get_plugin_setting( $entity . '_priority','auto_sitemap');
	$max_urls = get_max_urls_count();

	$options['limit'] = $max_urls;
	$options['offset'] = $max_urls*($page - 1);
	$options['access_id'] = ACCESS_PUBLIC;
	$objects = elgg_get_entities($options);

	$count = count($objects);
	if($count == 0) { return []; }

	foreach ($objects as $value) {
		$loc = $value->getURL();
		if (!empty($loc)) {
			$entityUrls[] = [
				'loc' => $loc,
				'lastmod' => $value->getTimeUpdated(),
				'changefreq' => $changefreq,
				'priority' => $priority
			];
		}
	}

	// Compare
	usort($entityUrls, 'auto_sitemap_compare');

	return $entityUrls;
}

function auto_sitemap_compare($x,$y){
	if ( $x['lastmod'] == $y['lastmod'] )
		return 0;
	else if ( $x['lastmod'] > $y['lastmod'] )
		return -1;
	else
		return 1;
}

function get_max_urls_count() {
	$max_urls = elgg_get_plugin_setting('max_urls','auto_sitemap');
	
	if ( !is_numeric($max_urls) || $max_urls < 1 ) {
		$max_urls = 5000;
	}
	return $max_urls;
}
