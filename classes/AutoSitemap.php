<?php

class AutoSitemap {
  
  public static function Update(\Elgg\Event $event) {
    $period = elgg_get_plugin_setting('manual_update_freq','auto_sitemap');
    if ($period !== $event->getType()) {
      return;
    }
    self::Clean();
    self::Save();
  }
  
  public static function Clean() {
    $files = glob(auto_sitemap_path().'*');
    foreach($files as $file) {
      if(is_file($file)) {
        unlink($file);
      }
    }
  }
  
  public static function Save() {
    $folder = auto_sitemap_path();
    
    // Update sitemap index
    $sitemap_elements = auto_sitemap_getEntityObjUrls();
    $json = json_encode($sitemap_elements, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    if ($json !== false) {
      file_put_contents($folder."sitemapindex.json", $json);
    }
    
    foreach ($sitemap_elements as $key => $value) {
      $entities = "";
      $json = "";
      $type = $value['entity'];
      $page = $value['page'];
      if($type == "custom") {
        // Update Custom
        $entities = auto_sitemap_getCustomUrls();
        $json = json_encode($entities, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        if ($json !== false) {
          file_put_contents($folder."custom.json", $json);
        }
      } else {
        // Update Entity
        $entities = auto_sitemap_getEntityUrls($type, $page);
        $json = json_encode($entities, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        if ($json !== false) {
          file_put_contents($folder."sitemap_{$type}_{$page}.json", $json);
        }
      }
    }
    return;
  }
}
?>