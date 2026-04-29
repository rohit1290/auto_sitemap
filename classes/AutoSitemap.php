<?php

class AutoSitemap {
  
  public static function Update(\Elgg\Event $event) {
    $period = elgg_get_plugin_setting('manual_update_freq','auto_sitemap');
    if ($period !== $event->getType()) {
      return;
    }
    self::Save();
  }
  
  public static function Save() {
    $folder = auto_sitemap_path();
    
    // Update sitemap index
    $sitemap_elements = auto_sitemap_getEntityObjUrls();
    file_put_contents($folder."sitemapindex.json", json_encode($sitemap_elements, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));
    
    foreach ($sitemap_elements as $key => $value) {
      $entities = "";
      $type = $value['entity'];
      $page = $value['page'];
      if($type == "custom") {
        // Update Custom
        $entities = auto_sitemap_getCustomUrls();
        file_put_contents($folder."custom.json", json_encode($entities, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));
      } else {
        // Update Entity
        $entities = auto_sitemap_getEntityUrls($type, $page);
        file_put_contents($folder."sitemap_{$type}_{$page}.json", json_encode($entities, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));
      }
    }
    return;
  }
}
?>