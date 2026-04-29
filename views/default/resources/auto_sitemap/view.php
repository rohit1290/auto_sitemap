<?php
$type = (string) elgg_extract('type', $vars);
$page = (int) elgg_extract('page', $vars);
$schema = elgg_get_plugin_setting('schema', 'auto_sitemap') ?: 'sitemaps_org_0_9';

switch ($type) {
	case 'index':
		echo elgg_view('auto_sitemap/' . $schema . "/sitemapindex");
		break;
	
	case 'custom':
		echo elgg_view('auto_sitemap/' . $schema . "/0_9_scheme", [
			'pagetype' => 'custom'
		]);
		break;
	
	default:
		echo elgg_view('auto_sitemap/' . $schema . "/0_9_scheme", [
			'pagetype' => 'default',
			'type' => $type,
			'page' => $page,
		]);
		break;
}


