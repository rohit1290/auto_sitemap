<?php
set_time_limit(0);
ini_set('memory_limit', '512M');
ini_set('max_input_time', 0);
echo "AutoSitemap update started\n<br>" . PHP_EOL;
\AutoSitemap::Clean();
\AutoSitemap::Save();
echo "AutoSitemap update ended\n<br>" . PHP_EOL;
?>