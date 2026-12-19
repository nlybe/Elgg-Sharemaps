<?php
/**
 * A map collection, in listings and in full view
 * @package sharemaps
 */

$entity = elgg_extract('entity', $vars);
if (!$entity instanceof ElggMapGroup) {
	return;
}

if (elgg_extract('full_view', $vars)) {
	$body = '';
	if ($entity->description) {
		$body .= elgg_view('output/longtext', [
			'value' => $entity->description,
			'class' => 'mbm',
		]);
	}

	$body .= elgg_view('sharemaps/multi_map', [
		'entities' => $entity->getMaps(['batch' => true]),
	]);

	echo elgg_view('object/elements/full', array_merge([
		'icon' => true,
		'show_summary' => true,
		'body' => $body,
	], $vars));
	return;
}

echo elgg_view('object/elements/summary', array_merge([
	'icon' => true,
	'content' => $entity->description ? elgg_get_excerpt($entity->description) : '',
], $vars));
