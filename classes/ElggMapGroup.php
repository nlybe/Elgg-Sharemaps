<?php
/**
 * Elgg Sharemaps plugin
 * @package sharemaps
 */

/**
 * A collection of maps of a user, shown together on one map. The maps are linked
 * with relationships, so deleted maps are removed from it automatically
 */
class ElggMapGroup extends ElggObject {
	const SUBTYPE = 'sharemaps-group';

	// from the collection to each of its maps
	const RELATIONSHIP = 'sharemaps_group_map';

	/**
	 * {@inheritdoc}
	 */
	protected function initializeAttributes() {
		parent::initializeAttributes();

		$this->attributes['subtype'] = self::SUBTYPE;
	}

	/**
	 * Replace the maps of the collection. Maps of other users are ignored
	 *
	 * @param array $guids guids of the maps
	 *
	 * @return void
	 */
	public function setMaps(array $guids): void {
		$this->removeAllRelationships(self::RELATIONSHIP);

		$guids = array_filter(array_map('intval', $guids));
		if (empty($guids)) {
			// an empty list of guids would return all maps
			return;
		}

		$maps = elgg_get_entities([
			'type' => 'object',
			'subtype' => ElggMap::SUBTYPE,
			'guids' => $guids,
			'owner_guid' => $this->owner_guid,
			'limit' => false,
		]);
		foreach ($maps as $map) {
			$this->addRelationship($map->guid, self::RELATIONSHIP);
		}
	}

	/**
	 * Get the maps of the collection which the current user is allowed to view
	 *
	 * @param array $options additional options for elgg_get_entities()
	 *
	 * @return mixed see elgg_get_entities()
	 */
	public function getMaps(array $options = []) {
		return elgg_get_entities(array_merge([
			'type' => 'object',
			'subtype' => ElggMap::SUBTYPE,
			'relationship' => self::RELATIONSHIP,
			'relationship_guid' => $this->guid,
			'limit' => false,
		], $options));
	}
}
