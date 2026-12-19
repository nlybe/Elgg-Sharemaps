<?php
/**
 * Map collections of a user
 * @package sharemaps
 */

use Elgg\Exceptions\Http\EntityNotFoundException;
use Elgg\Exceptions\Http\PageNotFoundException;
use Sharemaps\SharemapsOptions;

if (!SharemapsOptions::isMapCollectionsEnabled()) {
	throw new PageNotFoundException();
}

$user = elgg_get_user_by_username((string) elgg_extract('username', $vars));
if (!$user) {
	throw new EntityNotFoundException();
}

elgg_push_collection_breadcrumbs('object', ElggMapGroup::SUBTYPE, $user);

elgg_register_title_button('add', 'object', ElggMapGroup::SUBTYPE);

$title = elgg_echo('collection:object:sharemaps-group:owner', [$user->getDisplayName()]);

echo elgg_view_page($title, [
	'title' => $title,
	'content' => elgg_list_entities([
		'type' => 'object',
		'subtype' => ElggMapGroup::SUBTYPE,
		'owner_guid' => $user->guid,
		'no_results' => elgg_echo('sharemaps:group:none'),
	]),
	'filter' => false,
]);
