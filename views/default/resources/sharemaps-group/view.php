<?php
/**
 * View a map collection
 * @package sharemaps
 */

use Elgg\Exceptions\Http\PageNotFoundException;
use Sharemaps\SharemapsOptions;

if (!SharemapsOptions::isMapCollectionsEnabled()) {
	throw new PageNotFoundException();
}

$guid = (int) elgg_extract('guid', $vars);
elgg_entity_gatekeeper($guid, 'object', ElggMapGroup::SUBTYPE);

$entity = get_entity($guid);

elgg_push_entity_breadcrumbs($entity);

$title = $entity->getDisplayName();

echo elgg_view_page($title, [
	'title' => $title,
	'content' => elgg_view_entity($entity, ['full_view' => true]),
	'entity' => $entity,
	'filter' => false,
	'sidebar' => false,
]);
