<?php
/**
 * Edit a map collection
 * @package sharemaps
 */

use Elgg\Exceptions\Http\PageNotFoundException;
use Sharemaps\SharemapsOptions;

if (!SharemapsOptions::isMapCollectionsEnabled()) {
	throw new PageNotFoundException();
}

$guid = (int) elgg_extract('guid', $vars);
elgg_entity_gatekeeper($guid, 'object', ElggMapGroup::SUBTYPE, true);

$entity = get_entity($guid);

elgg_push_entity_breadcrumbs($entity);

$title = elgg_echo('edit:object:sharemaps-group');

echo elgg_view_page($title, [
	'title' => $title,
	'content' => elgg_view_form('sharemaps-group/save', [], ['entity' => $entity]),
	'filter' => false,
]);
