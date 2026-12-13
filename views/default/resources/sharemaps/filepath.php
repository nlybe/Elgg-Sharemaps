<?php
/**
 * Elgg Sharemaps plugin
 * @package sharemaps
 */

$guid = (int) elgg_extract('guid', $vars);

// only maps which the current user is allowed to view
elgg_entity_gatekeeper($guid, 'object', ElggMap::SUBTYPE);

$entity = get_entity($guid);
if (!$entity->exists()) {
	throw new \Elgg\Exceptions\Http\EntityNotFoundException();
}

$mime = $entity->getMimeType();
if (!$mime) {
	$mime = "application/octet-stream";
}

$filename = $entity->originalfilename;

// fix for IE https issue
header("Pragma: public");

header("Content-type: $mime");
header("Content-Disposition: attachment; filename=\"$filename\"");

ob_clean();
flush();
readfile($entity->getFilenameOnFilestore());

exit;
