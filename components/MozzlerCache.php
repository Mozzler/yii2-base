<?php
namespace mozzler\base\components;
use yii\mongodb\Cache as MongoCache;

class MozzlerCache extends MongoCache {

	public $namespace;

	public function init() {
		parent::init();
		$this->ensureRbacDisabled();
	}
	
	// prefix key with namespace
	public function buildKey($key) {
		$defaultKey = parent::buildKey($key);
		return $this->namespace.'/'.$defaultKey;
	}
	
	public function clear($namespace) {
		$this->db->getCollection($this->cacheCollection)
			->remove(["LIKE", "id", $namespace."/"]);
	}
	
	public function ensureIndexes() {
		$this->db->getCollection($this->cacheCollection)
			->createIndex(["id" => 1], ["unique" => 1]);
	}

	/**
	 * If RBAC is enabled, ignore the cache collection (framework and app cache share app.cache).
	 */
	protected function ensureRbacDisabled() {
		if (isset(\Yii::$app->rbac)) {
			\Yii::$app->rbac->ignoreCollection($this->cacheCollection);
		}
	}
	
}
