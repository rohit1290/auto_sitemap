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

function auto_sitemap_getCustomJsonFile() {
  $file = auto_sitemap_path()."custom.json";
  if(file_exists($file)) {
    return json_decode(file_get_contents($file), true);
  } else {
    return auto_sitemap_getCustomUrls();
  }
}

function auto_sitemap_getCustomUrls() {
  $entities = [ 'always' , 'hourly' , 'daily' ,'weekly' , 'monthly', 'yearly', 'never'];
	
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

function auto_sitemap_getEntityJsonFile($entity, $page) {
  $file = auto_sitemap_path()."sitemap_{$entity}_{$page}.json";
  if(file_exists($file)) {
    return json_decode(file_get_contents($file), true);
  } else {
    return auto_sitemap_getEntityUrls($entity, $page);
  }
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

function auto_sitemap_getEntityObjJsonFile() {
  $file = auto_sitemap_path()."sitemapindex.json";
  if(file_exists($file)) {
    return json_decode(file_get_contents($file), true);
  } else {
    return auto_sitemap_getEntityObjUrls();
  }

}

function auto_sitemap_getEntityObjUrls() {
  // custom URLs
  $sitemaps[] = 'custom' ;

  // relevant entities
  global $relevantEntities;
  foreach ($relevantEntities as $entity) {
  	if (elgg_get_plugin_setting( $entity . '_url', 'auto_sitemap')) {
  		$sitemaps[] = $entity;
  	}
  }

  $m = 0;
  $sitemap_elements = [];
  foreach ($sitemaps as $entity) {
  	if($entity == "custom") {
  		$page = 1;
  		$last_modified = time();
  	} else {
  		$type = ($entity == "user" || $entity == "group") ? $entity : "object";
  		$count = elgg_count_entities([
  			'type' => $type,
  			'subtype' => $entity
  		]);
  		$max_urls = get_max_urls_count();
  		$page = ceil($count/$max_urls);
  		if($page > 0) {
  			$lastmod = elgg_get_entities([
  				'type' => $type,
  				'subtype' => $entity,
  				'limit' => 1,
  				'order_by' => 'e.time_updated DESC',
  			]);
  			
  			$last_modified = $lastmod[0]->getTimeUpdated();
  		}
  	}
  	
  	for ($i = 1; $i <= $page ; $i++) {
  		$sitemap_elements[$m]['entity'] = $entity;
  		$sitemap_elements[$m]['page'] = $i;
  		$sitemap_elements[$m]['last_modified'] = $last_modified;
  		$m++;
  	}
  }
  return $sitemap_elements;
}

function auto_sitemap_path() {
  $path = elgg_get_data_path();
  $folder = $path.'auto_sitemap/';
  if (!file_exists($folder)) {
    mkdir($folder, 0777, true);
  }
  return $folder;
}