<?php

echo elgg_format_element('p', [], elgg_echo('auto_sitemap:refresh:description'));

elgg_set_form_footer(elgg_view_field([
	'#type' => 'submit',
	'text' => elgg_echo('auto_sitemap:refresh'),
]));
