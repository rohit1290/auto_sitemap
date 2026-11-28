<?php
return [
	'auto_sitemap:refresh:disabled' => 'Your sitemap is generated on each request. To refresh a saved copy manually, enable local sitemap storage in the plugin settings and save your changes.',
	'auto_sitemap:refresh:settings' => 'Open Auto Sitemap settings',
	'auto_sitemap:refresh:description' => 'Rebuild the saved sitemap using your current settings and public content.',
	'auto_sitemap:refresh' => 'Refresh sitemap',
	'auto_sitemap:refresh:success' => 'Sitemap refreshed.',
	'auto_sitemap:refresh:error' => 'Could not write the saved sitemap. Check the Elgg server log for details.',
  'auto_sitemap:sitemap' => 'Sitemap',
	'auto_sitemap:sitemap-learn-more' => 'If you want to learn more about sitemaps visit: ',

	'auto_sitemap:entity-urls:title' =>'Entity URLs',
	'auto_sitemap:entity-urls:description' =>'Choose which items you want to add to your sitemap',
	'auto_sitemap:custom-urls:title' =>'Custom URLs',
	'auto_sitemap:custom-urls:description' =>'Additionally you can manually specify custom URLs of your website. For example static pages, help pages, etc.',

	'auto_sitemap:basic-config:title' => 'Basic configuration',
	'auto_sitemap:max_urls:title' => 'Max number of URLs in each sitemap',
	'auto_sitemap:max_urls:description' => 'Enter a limit from 1 to 50,000 URLs per sitemap.',
	'auto_sitemap:main_url:title' => 'Main URL of the site',
  'auto_sitemap:main_url:description' => 'Site URL',
  'auto_sitemap:manualUpdatefreq:title' => 'Update sitemap locally',
  'auto_sitemap:manualUpdatefreq:freq' => 'Frequency of Update',
  'auto_sitemap:manualUpdatefreq:description' => 'Do you want to save the sitemap locally in the data folder instead of generating it in real time every time the sitemap URL is called? This will reduce the number of database queries each time a bot or crawler visits your sitemap. However, the sitemap will not be real-time and will instead be updated based on the frequency selected above.',

	/* Options dropdown*/
	'auto_sitemap:updatefreq:disabled' => 'disabled (Skip this value)',
	'auto_sitemap:updatefreq:always' => 'continuously (always)',
	'auto_sitemap:updatefreq:hourly' => 'every hour (hourly)',
	'auto_sitemap:updatefreq:daily' => 'every day (daily)',
	'auto_sitemap:updatefreq:weekly' => 'every week (weekly)',
	'auto_sitemap:updatefreq:monthly' => 'every month (monthly)',
	'auto_sitemap:updatefreq:yearly' => 'every year (yearly)',
	'auto_sitemap:updatefreq:never' => 'never (never)',

	'auto_sitemap:module:header:changefreq' => 'URLs that get updated ',
	'auto_sitemap:changefreq_url:description' => 'Each URL in one line',
	'auto_sitemap:other_entities:description' => 'Choose other entities to include in the sitemap',
	'auto_sitemap:module:active:entity' => 'Add %s to sitemap? ',
  
  'collection:object:user' => "Users",
  'collection:object:group' => "Groups",
  
	'option:yes' => 'Yes',
	'option:no' => 'No',

	'auto_sitemap:priority:none' => 'None',
	'auto_sitemap:changefreq:description' => 'Choose a value for the changefreq atribute',
	'auto_sitemap:priority:description' => 'Choose a priority for this URLs',
];
