<?php
namespace mozzler\base\components;

/**
 * Yii {@see \yii\caching\CacheInterface} storage for framework internals (e.g. UrlManager compiled rules).
 *
 * The main {@see Cache} app component is namespace-based (`get($namespace, $key)`) and does not
 * implement CacheInterface. Yii components such as UrlManager default to `'cache' => 'cache'`, which
 * triggers a warning and disables rule caching unless a CacheInterface component is configured.
 *
 * Register as `frameworkCache` and point UrlManager at it:
 *
 * ```
 * 'frameworkCache' => [
 *     'class' => 'mozzler\base\components\FrameworkCache',
 *     'cacheCollection' => 'app.cache',
 * ],
 * 'urlManager' => [
 *     'cache' => 'frameworkCache',
 *     // ...
 * ],
 * ```
 *
 * Keys are stored under the `yii/` namespace in the cache collection, separate from app cache entries.
 *
 * @see MozzlerCache
 * @see Cache
 */
class FrameworkCache extends MozzlerCache {

	/**
	 * @var string namespace prefix for framework cache keys
	 */
	public $namespace = 'yii';

}
