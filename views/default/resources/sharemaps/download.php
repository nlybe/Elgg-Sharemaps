<?php
/**
 * Elgg Sharemaps plugin
 * @package sharemaps
 *
 * Download a map as a GPX file, including the changes made on the map
 */

use Sharemaps\GpxExport;

$guid = (int) elgg_extract('guid', $vars);

// only maps which the current user is allowed to view
elgg_entity_gatekeeper($guid, 'object', ElggMap::SUBTYPE);

$entity = get_entity($guid);

$export = new GpxExport((string) $entity->getDisplayName());
$has_file = $entity->exists();
if ($has_file && !$export->addFile($entity->getFilenameOnFilestore())) {
	// the file cannot be read, so give it as it was uploaded instead of losing its content
	elgg_redirect_response($entity->getDownloadURL())->send();
	exit;
}
$export->applyRouteMarkers((string) $entity->route_markers);
$export->addGeoJson((string) $entity->map_objects);
$xml = $export->getXml();

$name = $has_file ? pathinfo((string) $entity->originalfilename, PATHINFO_FILENAME) : '';
$name = $name ?: (string) $entity->getDisplayName();
$name = trim(preg_replace('#[\x00-\x1F\x7F"\\\\/]+#', ' ', $name)) ?: "map-{$guid}";
// for clients which do not support the UTF-8 name
$ascii_name = preg_match('/^[\x20-\x7E]+$/', $name) ? $name : "map-{$guid}";

header('Pragma: public');
header('Cache-Control: private, no-store');
header('Content-Type: application/gpx+xml');
header("Content-Disposition: attachment; filename=\"{$ascii_name}.gpx\"; filename*=UTF-8''" . rawurlencode("{$name}.gpx"));
header('Content-Length: ' . strlen($xml));

while (ob_get_level() > 0) {
	ob_end_clean();
}
echo $xml;

exit;
