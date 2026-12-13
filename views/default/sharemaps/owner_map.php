<?php
/**
 * Map with all maps of a user, each one can be shown or hidden
 * @package sharemaps
 */

use Sharemaps\SharemapsOptions;

$user = elgg_extract('entity', $vars);
if (!$user instanceof ElggUser) {
	return;
}

// only maps which the current user is allowed to view are returned
$entities = elgg_get_entities([
	'type' => 'object',
	'subtype' => ElggMap::SUBTYPE,
	'owner_guid' => $user->guid,
	'limit' => false,
	'batch' => true,
]);

$maps = [];
foreach ($entities as $entity) {
	$type = $entity->getMapType();
	$drawings = (string) $entity->map_objects;
	$distance = $entity->getGpxStats()['distance'] ?? null;

	// maps with a file which cannot be displayed (e.g. kmz) are reported by the script
	if (!$type && !$drawings && !$entity->originalfilename) {
		continue;
	}

	$maps[] = [
		'title' => (string) $entity->getDisplayName(),
		'url' => $entity->getURL(),
		'type' => $type ?: null,
		'file' => $type ? elgg_generate_url('view:object:sharemaps:filepath', [
			'guid' => $entity->guid,
			't' => $entity->time_updated,
		]) : null,
		'drawings' => $drawings,
		'distance' => $distance === null ? null : number_format($distance / 1000, 1) . ' km',
	];
}

if (!$maps) {
	echo elgg_echo('sharemaps:none');
	return;
}

elgg_load_external_file('css', 'sharemaps_leaflet_css');
elgg_load_external_file('css', 'sharemaps_leaflet_fullscreen_css');
elgg_require_js('sharemaps/owner_map');

$map_height = SharemapsOptions::getMapHeight();

echo elgg_format_element('div', [
	'id' => 'sharemaps-owner-map',
	'style' => "height: {$map_height}px;",
	'data-maps' => json_encode($maps),
]);

echo elgg_format_element('div', [
	'id' => 'sharemaps-owner-map-errors',
	'class' => 'elgg-subtext hidden',
], '');
