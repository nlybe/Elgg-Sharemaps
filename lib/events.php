<?php
/**
 * Elgg Sharemaps plugin
 * @package sharemaps 
 */

use Sharemaps\SharemapsOptions;
use Sharemaps\Thumbnail;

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
 * Open the form of a new map as a popup, from the title button
 *
 * @param \Elgg\Event $event 'register', 'menu:title'
 *
 * @return void
 */
function sharemaps_title_menu_lightbox(\Elgg\Event $event) {
	$add_url = elgg_generate_url('add:object:sharemaps');

	foreach ($event->getValue() as $item) {
		// the trailing slash keeps other routes, like the one of collections, out
		if ($item->getName() === 'add' && str_starts_with((string) $item->getHref(), "{$add_url}/")) {
			$item->addLinkClass('elgg-lightbox');
		}
	}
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

/**
 * Show the chosen thumbnail of a map in list and full views
 *
 * @param \Elgg\Event $event 'view_vars', 'object/elements/summary/icon'
 *
 * @return array|null
 */
function sharemaps_thumbnail(\Elgg\Event $event) {
	$vars = $event->getValue();

	$entity = elgg_extract('entity', $vars);
	// only the default icon is replaced, not one which a view has set
	if (!$entity instanceof \ElggMap || elgg_extract('icon', $vars) !== true || isset($vars['icon_entity'])) {
		return;
	}

	switch (Thumbnail::getType($entity)) {
		case Thumbnail::TYPE_ICON:
			$vars['icon'] = Thumbnail::viewTile($entity, elgg_extract('icon_size', $vars, 'small'));
			break;
		case Thumbnail::TYPE_AVATAR:
			// an icon may remain from the time the plugin setting applied to all maps
			$vars['icon_entity'] = $entity->getOwnerEntity();
			break;
		default:
			// images of older maps are created the first time they are listed. Without one, the avatar is shown
			if (!$entity->thumbnail_empty && !$entity->hasIcon('master')) {
				Thumbnail::generate($entity);
			}
			return;
	}

	return $vars;
}
