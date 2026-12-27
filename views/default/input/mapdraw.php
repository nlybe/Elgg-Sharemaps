<?php
/**
 * Elgg Sharemaps plugin
 * @package sharemaps 
 */

use Sharemaps\SharemapsOptions;

elgg_load_external_file('css', 'sharemaps_leaflet_css');
elgg_load_external_file('css', 'sharemaps_leaflet_draw_css');
elgg_load_external_file('css', 'sm_leaflet_autocomplete_css');
elgg_load_external_file('css', 'sharemaps_leaflet_fullscreen_css');
elgg_load_external_file('css', 'sharemaps_leaflet_awesome_markers_css');

elgg_load_external_file('js', 'sm_leaflet_js');
elgg_load_external_file('js', 'sm_leaflet_gpx');
elgg_load_external_file('js', 'sm_leaflet_kml');
elgg_load_external_file('js', 'sm_leaflet_draw');
elgg_load_external_file('js', 'sm_leaflet_fullscreen');
elgg_load_external_file('js', 'sm_leaflet_awesome_markers');
elgg_load_external_file('js', 'sm_dropzone');
// registered only when the Google API is enabled
elgg_load_external_file('js', 'google_maps_api');
elgg_load_external_file('js', 'sm_leaflet_googlemutant');
elgg_load_external_file('js', 'sm_leaflet_autocomplete');
elgg_import_esm('sharemaps/leaflet_edit');

$entity = $vars['entity']; 

$file_input_options = [
    'id' => 'file_upload',
    '#type' => 'file',
    'name' => 'upload',
    '#help' => elgg_echo('sharemaps:add:file:help'),
];
if (!$entity instanceof ElggMap) {
    $file_input_options["disabled"] = true;
    $file_input_options["#help"] = elgg_echo('sharemaps:add:file:help:noentity');
}
echo elgg_view_field($file_input_options);

// shown by leaflet_edit.js while a file is being uploaded
echo elgg_format_element('div', [
    'id' => 'sharemaps-upload-progress',
    'role' => 'status',
    'style' => 'display:none;',
    'data-error' => elgg_echo('sharemaps:file:uploadfailed'),
], elgg_view_icon('spinner', ['class' => 'fa-spin']) . ' ' . elgg_echo('sharemaps:upload:progress'));

$map_height = SharemapsOptions::getMapHeight();
echo elgg_format_element('div', ['id' => 'mapid', 'style' => "height: {$map_height}px;"], '');

   
if ($entity instanceof ElggMap) {
    $map_url = elgg_generate_url('view:object:sharemaps:filepath', ['guid' => $entity->guid]) . '?t=' . (int) $entity->time_updated;
    $map_objects = $entity->map_objects;

    echo elgg_format_element('div', ['id' => 'murl', 'data-murl' => $map_url, 'style' => 'display:none;'], "");
    echo elgg_format_element('div', ['id' => 'mtype', 'data-mtype' => $entity->getMapType(), 'data-has-stats' => $entity->getGpxStats() ? '1' : '0', 'style' => 'display:none;'], "");
}

echo elgg_view_field([
    '#type' => 'hidden',
    'id' => 'map_objects',
    'name' => 'map_objects',
    'value' => $map_objects?$map_objects:'',
]);

echo elgg_view_field([
    '#type' => 'hidden',
    'id' => 'route_markers',
    'name' => 'route_markers',
    'value' => $entity instanceof ElggMap ? (string) $entity->route_markers : '',
]);
