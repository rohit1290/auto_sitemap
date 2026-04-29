<?php
header ("Content-Type:text/xml");
$dynamic = elgg_get_plugin_setting('manual_update_freq','auto_sitemap') == 'disabled';

switch ($vars['pagetype']) {
	case 'custom':
		$entities = $dynamic ? auto_sitemap_getCustomUrls() : auto_sitemap_getCustomJsonFile();
		break;
	
	default:
		if (!elgg_get_plugin_setting($vars['type'] . '_url', 'auto_sitemap')) {
			$entities = [];
		} else {
			$type = $vars['type'];
			$page = $vars['page'];
			$entities = $dynamic ? auto_sitemap_getEntityUrls($type, $page) : auto_sitemap_getEntityJsonFile($type, $page);
		}
		break;
}

if (empty($entities)) {
	// sitemap doesnt exists
	return false;
}

$sitemap_elements = [];

$m = 0;
foreach ($entities as $element) {
	$sitemap_elements[$m][] = '<loc>' . trim($element['loc']) . '</loc>';
	
	if(array_key_exists('lastmod', $element)){
		if ( $element['lastmod'] ) {
			$sitemap_elements[$m][] = '<lastmod>' . date('Y-m-d', $element['lastmod']  ) . '</lastmod>';
		}
	}
	
	if(array_key_exists('changefreq', $element)){
		if ( $element['changefreq'] && $element['changefreq'] != 'disabled') {
			$sitemap_elements[$m][] = '<changefreq>' . $element['changefreq'] . '</changefreq>';
		}
	}
	
	if(array_key_exists('priority', $element)){
		if ( $element['priority'] != 'none') {
			$sitemap_elements[$m][] = '<priority>' . $element['priority'] . '</priority>';
		}
	}
	$m++;
}
?>
<?xml version="1.0" encoding="UTF-8"?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
<?php foreach ($sitemap_elements as $value): ?>
	<url>
<?php foreach ($value as $val): ?>
		<?php echo $val . PHP_EOL; ?>
<?php endforeach; ?>
	</url>
<?php endforeach; ?>
</urlset>