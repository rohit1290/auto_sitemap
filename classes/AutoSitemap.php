<?php

use Elgg\Exceptions\Http\PageNotFoundException;
use Elgg\Http\ResponseBuilder;
use Psr\Log\LogLevel;

class AutoSitemap {

	private const FREQUENCIES = ['always', 'hourly', 'daily', 'weekly', 'monthly', 'yearly', 'never'];

	private const EXCLUDED_SUBTYPES = [
		'plugin', '__base__', 'mdc_certificate', 'mdc_event', 'mdc_partner',
		'coverletter', 'wizard', 'admin_notice', 'messages', 'widget',
		'site_notification', 'elgg_upgrade', 'api_key', 'eventday', 'eventslot',
		'eventregistration', 'eventregistrationquestion', 'tidypics_batch',
		'custom_group_field', 'custom_profile_field', 'custom_profile_type',
		'custom_profile_field_category', 'collaboration', 'folder', 'badge',
		'exam', 'reported_content', 'event_calendar',
	];

	public static function frequencies(): array {
		return self::FREQUENCIES;
	}

	public static function entityTypes(): array {
		$stats = elgg_get_entity_statistics();
		$types = array_diff(array_keys($stats['object'] ?? []), self::EXCLUDED_SUBTYPES, ['user', 'group', 'index', 'custom', 'main'], self::FREQUENCIES);
		$types = array_filter($types, static fn ($type) => preg_match('/^[A-Za-z0-9_-]+$/D', (string) $type));
		return array_merge(['user', 'group'], $types);
	}

	private static function setting(string $name): mixed {
		return elgg_get_plugin_setting($name, 'auto_sitemap');
	}

	private static function pageSize(): int {
		$size = filter_var(self::setting('max_urls'), FILTER_VALIDATE_INT);
		return $size > 0 ? min($size, 50000) : 5000;
	}

	private static function entityOptions(string $type): array {
		$options = ['access_id' => ACCESS_PUBLIC];
		if (in_array($type, ['user', 'group'], true)) {
			$options['type'] = $type;
		} else {
			$options['type'] = 'object';
			$options['subtype'] = $type;
		}
		return $options;
	}

	private static function customUrls(): array {
		$urls = [];
		$main = trim((string) self::setting('main_url'));
		if ($main !== '') {
			$urls[] = ['loc' => $main, 'changefreq' => self::setting('main_url_changefreq'), 'priority' => self::setting('main_url_priority')];
		}
		foreach (self::FREQUENCIES as $frequency) {
			$priority = self::setting("{$frequency}_priority");
			foreach (preg_split('/\R/', (string) self::setting("{$frequency}_url")) as $line) {
				$url = trim($line);
				if ($url !== '') {
					$urls[] = ['loc' => $url, 'changefreq' => $frequency, 'priority' => $priority];
				}
			}
		}
		return $urls;
	}

	private static function entityPageOptions(string $type, int $page): array {
		return self::entityOptions($type) + [
			'limit' => self::pageSize(),
			'offset' => self::pageSize() * ($page - 1),
			'order_by' => 'e.time_updated DESC, e.guid DESC',
		];
	}

	private static function entityUrls(string $type, int $page, ?array $guids = null): array {
		$options = self::entityPageOptions($type, $page);
		if ($guids !== null) {
			if (!$guids) {
				return [];
			}
			$options['guids'] = $guids;
			$options['offset'] = 0;
			$options['limit'] = count($guids);
		}
		$changefreq = self::setting("{$type}_changefreq");
		$priority = self::setting("{$type}_priority");
		$entities = elgg_get_entities($options);
		$containers = self::publicContainers($entities);
		$urls = [];
		foreach ($entities as $entity) {
			if (!self::isPublicEntity($entity, $containers)) {
				continue;
			}
			$url = $entity->getURL();
			if ($url) {
				$urls[] = ['loc' => $url, 'lastmod' => $entity->getTimeUpdated(), 'changefreq' => $changefreq, 'priority' => $priority];
			}
		}
		return $urls;
	}

	private static function publicContainers(array $entities): array {
		$containers = [];
		while ($entities) {
			$pending = [];
			foreach ($entities as $entity) {
				$guid = $entity->getContainerGUID();
				if ($guid && $guid !== $entity->guid && !array_key_exists($guid, $containers)) {
					$containers[$guid] = null;
					$pending[] = $guid;
				}
			}

			// Fetch each distinct parent once. A missing row is treated as inaccessible.
			$entities = [];
			foreach (array_chunk($pending, 1000) as $guids) {
				$parents = elgg_get_entities([
					'guids' => $guids,
					'access_id' => ACCESS_PUBLIC,
					'limit' => count($guids),
				]);
				foreach ($parents as $parent) {
					$containers[$parent->guid] = $parent;
					$entities[] = $parent;
				}
			}
		}

		return $containers;
	}

	private static function isPublicEntity(\ElggEntity $entity, array $containers): bool {
		$seen = [];
		$target = $entity->guid;
		do {
			if ((int) $entity->access_id !== ACCESS_PUBLIC || !$entity->isEnabled() || $entity->isDeleted() ||
				($entity instanceof \ElggUser && $entity->isBanned()) ||
				($entity->guid !== $target && $entity instanceof \ElggGroup &&
					$entity->getContentAccessMode() === \ElggGroup::CONTENT_ACCESS_MODE_MEMBERS_ONLY)) {
				return false;
			}
			$container = $entity->getContainerGUID();
			// Elgg uses self-containment for some top-level entities.
			if (!$container || $container === $entity->guid) {
				return true;
			}
			$seen[$entity->guid] = true;
			$entity = isset($seen[$container]) ? null : ($containers[$container] ?? null);
		} while ($entity);
		return false;
	}

	private static function index(array $custom): iterable {
		for ($page = 1; $page <= ceil(count($custom) / self::pageSize()); $page++) {
			yield ['type' => 'custom', 'page' => $page];
		}
		if (elgg_get_config('walled_garden')) {
			return;
		}
		foreach (self::entityTypes() as $type) {
			if (!self::setting("{$type}_url")) {
				continue;
			}
			$count = elgg_count_entities(self::entityOptions($type));
			for ($page = 1; $page <= ceil($count / self::pageSize()); $page++) {
				yield ['type' => $type, 'page' => $page];
			}
		}
	}

	private static function xml(iterable $entries, bool $index = false): string {
		$xml = new XMLWriter();
		$xml->openMemory();
		$xml->setIndent(true);
		$xml->startDocument('1.0', 'UTF-8');
		$xml->startElementNs(null, $index ? 'sitemapindex' : 'urlset', 'http://www.sitemaps.org/schemas/sitemap/0.9');
		foreach ($entries as $entry) {
			$xml->startElement($index ? 'sitemap' : 'url');
			$loc = $index ? elgg_generate_url('collection:object:auto_sitemap', $entry) : $entry['loc'];
			$xml->writeElement('loc', $loc);
			if (!empty($entry['lastmod'])) {
				$xml->writeElement('lastmod', gmdate('Y-m-d', $entry['lastmod']));
			}
			if (in_array($entry['changefreq'] ?? null, self::FREQUENCIES, true)) {
				$xml->writeElement('changefreq', $entry['changefreq']);
			}
			$priority = $entry['priority'] ?? null;
			if (is_numeric($priority) && $priority >= 0 && $priority <= 1) {
				$xml->writeElement('priority', (string) $priority);
			}
			$xml->endElement();
		}
		$xml->endDocument();
		return $xml->outputMemory();
	}

	public static function view(\Elgg\Request $request): ResponseBuilder {
		$params = $request->getHttpRequest()->getRoute()?->getMatchedParameters() ?? [];
		$type = $params['type'] ?? 'index';
		$page = filter_var($params['page'] ?? 1, FILTER_VALIDATE_INT);
		if (!$page || $page < 1 || $page > intdiv(PHP_INT_MAX, self::pageSize()) || ($type === 'index' && $page !== 1)) {
			throw new PageNotFoundException();
		}

		$content = elgg_call(ELGG_ENFORCE_ACCESS | ELGG_HIDE_DISABLED_ENTITIES | ELGG_HIDE_DELETED_ENTITIES, static function () use ($type, $page) {
			if ($type === 'index') {
				return !elgg_get_config('walled_garden') && ($snapshot = self::readSnapshot('index-1.xml')) !== null
					? $snapshot
					: self::xml(self::index(self::customUrls()), true);
			}
			if ($type === 'custom') {
				$snapshot = self::readSnapshot("custom-{$page}.xml");
				if ($snapshot !== null) {
					return $snapshot;
				}
				$urls = array_slice(self::customUrls(), self::pageSize() * ($page - 1), self::pageSize());
				if ($page > 1 && !$urls) {
					throw new PageNotFoundException();
				}
				return self::xml($urls);
			}
			if (elgg_get_config('walled_garden') || !self::setting("{$type}_url") || !in_array($type, self::entityTypes(), true)) {
				throw new PageNotFoundException();
			}
			$cached = self::readSnapshot("{$type}-{$page}.json");
			$guids = $cached === null ? null : json_decode($cached, true);
			if (is_array($guids) && array_is_list($guids)) {
				return self::xml(self::entityUrls($type, $page, $guids));
			}
			if (elgg_count_entities(self::entityOptions($type)) <= self::pageSize() * ($page - 1)) {
				throw new PageNotFoundException();
			}
			return self::xml(self::entityUrls($type, $page));
		});
		$response = elgg_ok_response($content);
		$response->setHeaders(['Content-Type' => 'application/xml; charset=utf-8']);
		return $response;
	}

	private static function cachePath(): string {
		return elgg_get_data_path() . 'auto_sitemap/';
	}

	private static function readSnapshot(string $filename): ?string {
		if (!self::setting('local_sitemap')) {
			return null;
		}
		$path = self::cachePath();
		$snapshot = @file_get_contents($path . 'current-snapshot');
		if ($snapshot === false || !preg_match('/^snapshot-[a-f0-9]{16}$/D', $snapshot)) {
			return null;
		}
		$content = @file_get_contents("{$path}{$snapshot}/{$filename}");
		return $content === false ? null : $content;
	}

	public static function update(\Elgg\Event $event): void {
		if (!self::setting('local_sitemap') || self::setting('manual_update_freq') !== $event->getType()) {
			return;
		}
		try {
			self::save();
		} catch (\Throwable $exception) {
			elgg_log(elgg_echo('auto_sitemap:log:cron', [$exception->getMessage()], 'en'), LogLevel::ERROR);
		}
	}

	public static function save(): bool {
		$path = self::cachePath();
		if ((!is_dir($path) && !@mkdir($path, 0750, true) && !is_dir($path)) || !($lock = @fopen($path . 'refresh.lock', 'c') ?: @fopen($path . 'refresh.lock', 'r'))) {
			elgg_log(elgg_echo('auto_sitemap:log:cache', [], 'en'), LogLevel::ERROR);
			return false;
		}
		$snapshot = 'snapshot-' . bin2hex(random_bytes(8));
		$directory = $path . $snapshot;
		$pointer = $path . $snapshot . '.tmp';
		$published = false;
		try {
			if (!flock($lock, LOCK_EX | LOCK_NB)) {
				elgg_log(elgg_echo('auto_sitemap:log:lock', [], 'en'), LogLevel::ERROR);
				return false;
			}
			if (!@mkdir($directory, 0770)) {
				elgg_log(elgg_echo('auto_sitemap:log:directory', [], 'en'), LogLevel::ERROR);
				return false;
			}
			$generated = elgg_call(ELGG_ENFORCE_ACCESS | ELGG_HIDE_DISABLED_ENTITIES | ELGG_HIDE_DELETED_ENTITIES, static function () use ($directory) {
				$custom = self::customUrls();
				$index = [];
				foreach (self::index($custom) as $entry) {
					['type' => $type, 'page' => $page] = $entry;
					if ($type === 'custom') {
						$urls = array_slice($custom, self::pageSize() * ($page - 1), self::pageSize());
						$filename = "custom-{$page}.xml";
						$content = self::xml($urls);
					} else {
						$guids = elgg_get_entities(self::entityPageOptions($type, $page) + [
							'callback' => static fn ($row): int => (int) $row->guid,
						]);
						if (!$guids) {
							continue;
						}
						$filename = "{$type}-{$page}.json";
						$content = json_encode($guids, JSON_THROW_ON_ERROR);
					}
					if (!self::writeSnapshotFile("{$directory}/{$filename}", $content)) {
						return false;
					}
					$index[] = $entry;
				}
				return self::writeSnapshotFile("{$directory}/index-1.xml", self::xml($index, true));
			});
			if (!$generated || @file_put_contents($pointer, $snapshot) !== strlen($snapshot) || !@rename($pointer, $path . 'current-snapshot')) {
				elgg_log(elgg_echo('auto_sitemap:log:publish', [], 'en'), LogLevel::ERROR);
				return false;
			}
			$published = true;
			foreach (glob($path . 'snapshot-*', GLOB_ONLYDIR) ?: [] as $previous) {
				if ($previous !== $directory && preg_match('/^snapshot-[a-f0-9]{16}$/D', basename($previous)) && !is_link($previous)) {
					self::removeSnapshot($previous);
				}
			}
			return true;
		} finally {
			if (!$published && is_dir($directory)) {
				self::removeSnapshot($directory);
			}
			if (is_file($pointer)) {
				unlink($pointer);
			}
			fclose($lock);
		}
	}

	private static function writeSnapshotFile(string $path, string $content): bool {
		return @file_put_contents($path, $content) === strlen($content);
	}

	private static function removeSnapshot(string $directory): void {
		foreach (glob($directory . '/*.{xml,json}', GLOB_BRACE) ?: [] as $file) {
			@unlink($file);
		}
		@rmdir($directory);
	}
}
