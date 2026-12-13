<?php
/**
 * Elgg Sharemaps plugin
 * @package sharemaps 
 */

use Sharemaps\SharemapsOptions;

 /**
 * Add a menu item to an ownerblock
 *
 * @param \Elgg\Event $event 'register', 'menu:owner_block'
 *
 * @return ElggMenuItem[]
 */
function sharemaps_owner_block_menu(\Elgg\Event $event) {

	$entity = $event->getEntityParam();
	$return = $event->getValue();
	
	if ($entity instanceof \ElggUser) {
		$url = elgg_generate_url('collection:object:sharemaps:owner', ['username' => $entity->username]);
		$item = new ElggMenuItem('sharemaps', elgg_echo('collection:object:sharemaps'), $url);
		$return[] = $item;

		if (SharemapsOptions::isMapCollectionsEnabled()) {
			$url = elgg_generate_url('collection:object:sharemaps-group:owner', ['username' => $entity->username]);
			$return[] = new ElggMenuItem('sharemaps-group', elgg_echo('collection:object:sharemaps-group'), $url);
		}
	} elseif ($entity instanceof \ElggGroup) {
		if ($entity->isToolEnabled('sharemaps')) {
			$url = elgg_generate_url('collection:object:sharemaps:group', ['guid' => $entity->guid]);
			$item = new ElggMenuItem('sharemaps', elgg_echo('collection:object:sharemaps:group'), $url);
			$return[] = $item;
		}
	}
	
	return $return;
}

/**
 * Show the distance of a map in list and full views, next to the date and the access level
 *
 * @param \Elgg\Event $event 'view_vars', 'object/elements/imprint'
 *
 * @return array|null
 */
function sharemaps_imprint_distance(\Elgg\Event $event) {
	$vars = $event->getValue();

	$entity = elgg_extract('entity', $vars);
	if (!$entity instanceof \ElggMap) {
		return;
	}

	$distance = $entity->getGpxStats()['distance'] ?? null;
	if ($distance === null) {
		return;
	}

	$imprint = (array) elgg_extract('imprint', $vars, []);
	$imprint['sharemaps_distance'] = [
		'icon_name' => 'road',
		'content' => number_format($distance / 1000, 1) . ' km',
		'class' => 'elgg-listing-distance',
	];
	$vars['imprint'] = $imprint;

	return $vars;
}
