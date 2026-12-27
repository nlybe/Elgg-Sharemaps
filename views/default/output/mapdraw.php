<?php
/**
 * Elgg Sharemaps plugin
 * @package sharemaps 
 */

use Sharemaps\SharemapsOptions;

elgg_load_external_file('css', 'sharemaps_leaflet_css');
elgg_load_external_file('css', 'sharemaps_leaflet_fullscreen_css');
elgg_load_external_file('css', 'sharemaps_leaflet_awesome_markers_css');
// elgg_require_css("//unpkg.com/leaflet@{$leafletjs_v}/dist/leaflet.css");
elgg_load_external_file('js', 'sm_leaflet_js');
elgg_load_external_file('js', 'sm_leaflet_gpx');
elgg_load_external_file('js', 'sm_leaflet_kml');
elgg_load_external_file('js', 'sm_leaflet_fullscreen');
elgg_load_external_file('js', 'sm_leaflet_awesome_markers');
// registered only when the Google API is enabled
elgg_load_external_file('js', 'google_maps_api');
elgg_load_external_file('js', 'sm_leaflet_googlemutant');
elgg_load_external_file('js', 'sm_leaflet_autocomplete');
elgg_import_esm('sharemaps/leaflet');

$entity = $vars['entity'];    
$map_url = elgg_generate_url('view:object:sharemaps:filepath', ['guid' => $entity->guid]) . '?t=' . (int) $entity->time_updated;

$map_height = SharemapsOptions::getMapHeight();
echo elgg_format_element('div', ['id' => 'mapid', 'style' => "height: {$map_height}px;"], '');

echo elgg_format_element('div', ['id' => 'murl', 'data-murl' => $map_url, 'style' => 'display:none;'], "");
echo elgg_format_element('div', ['id' => 'mtype', 'data-mtype' => $entity->getMapType(), 'style' => 'display:none;'], "");
echo elgg_format_element('div', ['id' => 'mobjects', 'data-mobjects' => $entity->map_objects, 'style' => 'display:none;'], "");

echo elgg_format_element('div', ['id' => 'mroutemarkers', 'data-mroutemarkers' => $entity->route_markers, 'style' => 'display:none;'], "");

// other plugins may add located photos: lat, long, title, caption, url, thumb, preview
$photos = elgg_trigger_event_results('map_photos', 'sharemaps', ['entity' => $entity], []);
if ($photos) {
	echo elgg_format_element('div', ['id' => 'mphotos', 'data-mphotos' => json_encode(array_values($photos)), 'style' => 'display:none;'], "");
}

if (SharemapsOptions::isElevationProfileEnabled()) {
	echo elgg_format_element('div', ['id' => 'sharemaps-elevation', 'class' => 'sharemaps-elevation', 'style' => 'display:none;'],
		elgg_format_element('h3', [], elgg_echo('sharemaps:elevation:title')) .
		elgg_format_element('div', ['class' => 'sharemaps-elevation-plot'], '')
	);
}

echo elgg_view('sharemaps/gpx_stats', ['entity' => $entity]);
