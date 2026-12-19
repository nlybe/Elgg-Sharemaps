<?php
/**
 * Create a map collection
 * @package sharemaps
 */

use Elgg\Exceptions\Http\PageNotFoundException;
use Sharemaps\SharemapsOptions;

if (!SharemapsOptions::isMapCollectionsEnabled()) {
	throw new PageNotFoundException();
}

$user = elgg_get_logged_in_user_entity();

elgg_push_collection_breadcrumbs('object', ElggMapGroup::SUBTYPE, $user);

$title = elgg_echo('add:object:sharemaps-group');

echo elgg_view_page($title, [
	'title' => $title,
	'content' => elgg_view_form('sharemaps-group/save'),
	'filter' => false,
]);
