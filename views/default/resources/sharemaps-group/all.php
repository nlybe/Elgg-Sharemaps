<?php
/**
 * All map collections of the site
 * @package sharemaps
 */

use Elgg\Exceptions\Http\PageNotFoundException;
use Sharemaps\SharemapsOptions;

if (!SharemapsOptions::isMapCollectionsEnabled()) {
	throw new PageNotFoundException();
}

elgg_push_collection_breadcrumbs('object', ElggMapGroup::SUBTYPE);

elgg_register_title_button('add', 'object', ElggMapGroup::SUBTYPE);

$title = elgg_echo('collection:object:sharemaps-group:all');

echo elgg_view_page($title, [
	'title' => $title,
	'content' => elgg_list_entities([
		'type' => 'object',
		'subtype' => ElggMapGroup::SUBTYPE,
		'no_results' => elgg_echo('sharemaps:group:none'),
	]),
	'filter' => false,
]);
