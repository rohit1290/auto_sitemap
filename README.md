# Auto Sitemap

Auto Sitemap provides an XML sitemap index at `/sitemap.xml` for Elgg 7. It lists enabled public entity collections and custom URLs. Existing sitemap page URLs use `/auto_sitemap/{type}/{page}`.

1. Enable Auto Sitemap in Elgg and open its plugin settings.
2. Select the entity collections to include and enter any custom URLs.
3. Submit your site's `/sitemap.xml` URL to search engines.

By default the sitemap is generated on request. To serve a saved snapshot, enable local sitemap storage and choose a daily, weekly, or monthly Elgg cron interval. Save your settings and use **Refresh sitemap** to generate the first snapshot or apply changes immediately. Pages are generated on request until a snapshot is available. Saved entity pages recheck public access each time they are requested. Custom URLs come from your settings. Only enter URLs that visitors can open without signing in.
