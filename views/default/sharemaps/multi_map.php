<?php
/**
 * One map with many maps on it, each one can be shown or hidden
 * @package sharemaps
 *
 * @uses $vars['entities'] maps to show, only the ones which the current user is allowed to view
 */

use Sharemaps\SharemapsOptions;

$entities = elgg_extract('entities', $vars) ?: [];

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
		// shown as text by the script, so entities must not be encoded
		'title' => html_entity_decode((string) $entity->getDisplayName(), ENT_QUOTES | ENT_HTML5, 'UTF-8'),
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
elgg_load_external_file('js', 'sm_leaflet_js');
elgg_load_external_file('js', 'sm_leaflet_gpx');
elgg_load_external_file('js', 'sm_leaflet_kml');
elgg_load_external_file('js', 'sm_leaflet_fullscreen');
elgg_import_esm('sharemaps/multi_map');

$map_height = SharemapsOptions::getMapHeight();

echo elgg_format_element('div', [
	'id' => 'sharemaps-multi-map',
	'style' => "height: {$map_height}px;",
	'data-maps' => json_encode($maps),
]);

echo elgg_format_element('div', [
	'id' => 'sharemaps-multi-map-errors',
	'class' => 'elgg-subtext hidden',
], '');
