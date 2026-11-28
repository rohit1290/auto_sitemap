<?php

if (!elgg_get_plugin_setting('local_sitemap', 'auto_sitemap')) {
	return elgg_error_response(elgg_echo('auto_sitemap:refresh:disabled'));
}

if (!AutoSitemap::save()) {
	return elgg_error_response(elgg_echo('auto_sitemap:refresh:error'));
}

return elgg_ok_response('', elgg_echo('auto_sitemap:refresh:success'));
