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
    elgg_call(ELGG_IGNORE_ACCESS | ELGG_DISABLE_SYSTEM_LOG, function() use ($sitemap_elements, $folder) {
      $json = json_encode($sitemap_elements, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
      if ($json !== false) {
        file_put_contents($folder."sitemapindex.json", $json);
        _elgg_services()->metadataCache->clear();
      }
    });
    
    foreach ($sitemap_elements as $key => $value) {
      $json = "";
      $type = $value['entity'];
      $page = $value['page'];
      if($type == "custom") {
        // Update Custom
        elgg_call(ELGG_IGNORE_ACCESS | ELGG_DISABLE_SYSTEM_LOG, function() use ($type, $page, $folder) {
          $json = json_encode(auto_sitemap_getCustomUrls(), JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
          if ($json !== false) {
            file_put_contents($folder."custom.json", $json);
            _elgg_services()->metadataCache->clear();
          }
        });
      } else {
        // Update Entity
        elgg_call(ELGG_IGNORE_ACCESS | ELGG_DISABLE_SYSTEM_LOG, function() use ($type, $page, $folder) {
          $json = json_encode(auto_sitemap_getEntityUrls($type, $page), JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
          if ($json !== false) {
            file_put_contents($folder."sitemap_{$type}_{$page}.json", $json);
            _elgg_services()->metadataCache->clear();
          }
        });
      }
      _elgg_services()->metadataCache->clear();
    }
  }
}