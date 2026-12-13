<?php
/**
 * Create or update a map collection
 * @package sharemaps
 */

use Sharemaps\SharemapsOptions;

if (!SharemapsOptions::isMapCollectionsEnabled()) {
	return elgg_error_response(elgg_echo('sharemaps:group:save:failed'));
}

$guid = (int) get_input('guid');
$title = elgg_get_title_input();

elgg_make_sticky_form('sharemaps-group');

if (!$title) {
	return elgg_error_response(elgg_echo('sharemaps:group:save:missing_title'));
}

if ($guid) {
	$entity = get_entity($guid);
	if (!$entity instanceof ElggMapGroup || !$entity->canEdit()) {
		return elgg_error_response(elgg_echo('sharemaps:group:save:failed'));
	}
} else {
	$entity = new ElggMapGroup();
	$entity->container_guid = elgg_get_logged_in_user_guid();
}

$entity->title = $title;
$entity->description = get_input('description');
$entity->access_id = (int) get_input('access_id');
$entity->tags = elgg_string_to_array((string) get_input('tags'));

if (!$entity->save()) {
	return elgg_error_response(elgg_echo('sharemaps:group:save:failed'));
}

$entity->setMaps((array) get_input('map_guids', []));

elgg_clear_sticky_form('sharemaps-group');

return elgg_ok_response('', elgg_echo('sharemaps:group:save:success'), $entity->getURL());
