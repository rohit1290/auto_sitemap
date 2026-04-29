DESCRIPTION
===========

Adds a dynamic or static sitemap.xml file to your site for SEO purposes.

Users now have both options:
- The sitemap can be generated on each request (this provides real-time entities).
- The sitemap can be stored as a physical file (this will be updated at a defined frequency selected by the user).

The sitemap is split into multiple sub-sitemaps, which are indexed in a sitemap index file. This allows for lightweight and efficient crawling. Each entity type is placed in its own sitemap to avoid overloading a single file.

Additionally, you can manually specify custom URLs for your website.

INSTALL
===========

- Unzip the code into your mod directory.
- Enable the plugin from the admin panel.
- Configure the sitemap settings (if a blank sitemap is displayed, flush the cache).
- Submit http://YOURSITE/sitemap.xml to search engines.