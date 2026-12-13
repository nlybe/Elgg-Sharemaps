<?php
/**
 * Elgg Sharemaps plugin
 * @package sharemaps
 *
 * Saves the statistics of a GPX file, as calculated by the leaflet-gpx library
 */

$guid = (int) get_input('guid');
$entity = get_entity($guid);
if (!$entity instanceof ElggMap || !$entity->canEdit() || $entity->getMapType() !== 'gpx') {
	return elgg_error_response(elgg_echo('sharemaps:save:failed'));
}

$entity->setGpxStats((array) get_input('stats', []));

return elgg_ok_response();
