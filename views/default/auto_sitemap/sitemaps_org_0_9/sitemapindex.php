<?php
header ("Content-Type:text/xml");
$base_url = elgg_get_site_url();
$dynamic = elgg_get_plugin_setting('manual_update_freq','auto_sitemap') == 'disabled';
$sitemap_elements = $dynamic ? auto_sitemap_getEntityObjUrls() : auto_sitemap_getEntityObjJsonFile();
?>
<?xml version="1.0" encoding="UTF-8"?>
<sitemapindex xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
<?php foreach ($sitemap_elements as $value): ?>
	<sitemap>
		<loc><?php echo $base_url ?>auto_sitemap/<?php echo $value['entity']?>/<?php echo $value['page']?></loc>
		<lastmod><?php echo date('Y-m-d', $value['last_modified']) ?></lastmod>
	</sitemap>
<?php endforeach; ?>
</sitemapindex>