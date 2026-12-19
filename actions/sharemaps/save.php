<?php
/**
 * Elgg Sharemaps plugin
 * @package sharemaps
 */

use Sharemaps\Thumbnail;

// Get variables
$title = trim(get_input("title"));
$description = get_input("description");
$map_objects = get_input("map_objects");
// JSON which is only shown as text, so it must not pass through the HTML filter
$route_markers = get_input("route_markers", null, false);
$access_id = (int) get_input("access_id");
$tags = get_input("tags");
$guid = (int) get_input('file_guid');
$container_guid = (int) get_input('container_guid', elgg_get_logged_in_user_guid());
$comments_on = get_input("comments_on");
$thumbnail_type = get_input('thumbnail_type');
$thumbnail_icon = get_input('thumbnail_icon');
$thumbnail_color = get_input('thumbnail_color');

elgg_make_sticky_form('sharemaps');

if (!$title) {
	return elgg_error_response(elgg_echo('sharemaps:save:missing_title'));
}

if ($guid == 0) {
	$container = get_entity($container_guid);
	if (!$container || !$container->canWriteToContainer(0, 'object', ElggMap::SUBTYPE)) {
		return elgg_error_response(elgg_echo('sharemaps:save:failed'), REFERRER, ELGG_HTTP_FORBIDDEN);
	}

    $entity = new ElggMap;
    $entity->subtype = ElggMap::SUBTYPE;
	$entity->container_guid = $container_guid;
	$new = true;
} 
else {
	$new = false;
	$entity = get_entity($guid);
	if (!$entity instanceof ElggMap || !$entity->canEdit()) {
		return elgg_error_response(elgg_echo('sharemaps:save:failed'));
	}
}

$entity->title = $title;
$entity->description = $description;
// drawn shapes are GeoJSON, which the viewer and the GPX export decode
if ($map_objects !== null && $map_objects !== '') {
	$decoded = json_decode((string) $map_objects, true);
	if (!is_array($decoded) || strlen((string) $map_objects) > 2000000) {
		return elgg_error_response(elgg_echo('sharemaps:save:failed'), REFERRER, ELGG_HTTP_BAD_REQUEST);
	}
}
$entity->map_objects = $map_objects;
if (is_string($route_markers) && ($route_markers === '' || is_array(json_decode($route_markers, true)))) {
	$entity->route_markers = $route_markers;
}
$entity->access_id = $access_id;
$entity->tags = elgg_string_to_array($tags);
$entity->comments_on = $comments_on;

if (!in_array($thumbnail_type, Thumbnail::TYPES)) {
	$thumbnail_type = $new ? Thumbnail::TYPE_ROUTE : null;
}
// an older map gets an own choice only if it was changed, so that the plugin setting still applies to it
if ($thumbnail_type && ($new || $entity->thumbnail_type || $thumbnail_type !== Thumbnail::getType($entity))) {
	$entity->thumbnail_type = $thumbnail_type;
}
if (array_key_exists((string) $thumbnail_icon, Thumbnail::ICONS)) {
	$entity->thumbnail_icon = $thumbnail_icon;
}
if (in_array($thumbnail_color, Thumbnail::COLORS)) {
	$entity->thumbnail_color = $thumbnail_color;
}

if (!$entity->save()) {
	return elgg_error_response(elgg_echo('sharemaps:save:failed'));
}

Thumbnail::refresh($entity);

// map saved so clear sticky form
elgg_clear_sticky_form('sharemaps');

$redirect_url = $entity->getURL();

//add to river only if new
if ($new) {
	elgg_create_river_item([
		'view' => 'river/object/sharemaps/create',
		'action_type' => 'create',
		'object_guid' => $entity->getGUID(),
	]);

	// also change redirect_url
	$redirect_url = elgg_generate_url('edit:object:sharemaps', ['guid' => $entity->guid]);
}

return elgg_ok_response('', elgg_echo('sharemaps:save:success'), $redirect_url);

