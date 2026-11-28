<?php

if (elgg_get_plugin_setting('local_sitemap', 'auto_sitemap')) {
	$content = elgg_view_form('auto_sitemap/update');
} else {
	$content = elgg_format_element('p', [], elgg_echo('auto_sitemap:refresh:disabled'));
	$content .= elgg_view('output/url', [
		'href' => 'admin/plugin_settings/auto_sitemap',
		'text' => elgg_echo('auto_sitemap:refresh:settings'),
	]);
}

echo elgg_view_page(elgg_echo('auto_sitemap:refresh'), [
	'content' => $content,
]);
