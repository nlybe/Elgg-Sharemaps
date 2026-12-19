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

$path = $entity->getFilenameOnFilestore();
$mime = $entity->getMimeType() ?: 'application/octet-stream';

$name = trim(preg_replace('#[\x00-\x1F\x7F"\\\\/]+#', ' ', (string) $entity->originalfilename)) ?: "map-{$guid}";
// for clients which do not support the UTF-8 name
$ascii_name = preg_match('/^[\x20-\x7E]+$/', $name) ? $name : "map-{$guid}";

header('Pragma: public');
header('Cache-Control: private');
header('X-Content-Type-Options: nosniff');
header("Content-Type: {$mime}");
header("Content-Disposition: attachment; filename=\"{$ascii_name}\"; filename*=UTF-8''" . rawurlencode($name));
$size = filesize($path);
if ($size !== false) {
	header("Content-Length: {$size}");
}

while (ob_get_level() > 0) {
	ob_end_clean();
}
readfile($path);

exit;
