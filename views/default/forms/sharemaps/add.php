<?php
/**
 * Short form to create a map. The map itself is made afterwards in the edit page
 * @package sharemaps
 */

$container_guid = (int) elgg_extract('container_guid', $vars);

echo elgg_view_field([
	'#type' => 'text',
	'name' => 'title',
	'value' => elgg_extract('title', $vars),
	'#label' => elgg_echo('title'),
	'#help' => elgg_echo('sharemaps:add:title:help'),
	'required' => true,
]);

echo elgg_view_field([
	'#type' => 'tags',
	'name' => 'tags',
	'value' => elgg_extract('tags', $vars),
	'#label' => elgg_echo('tags'),
	'#help' => elgg_echo('sharemaps:add:tags:help'),
]);

echo elgg_view_field([
	'#type' => 'access',
	'name' => 'access_id',
	'value' => elgg_extract('access_id', $vars, ACCESS_DEFAULT),
	'entity_type' => 'object',
	'entity_subtype' => ElggMap::SUBTYPE,
	'container_guid' => $container_guid,
	'#label' => elgg_echo('access'),
]);

echo elgg_view_field([
	'#type' => 'dropdown',
	'name' => 'comments_on',
	'value' => elgg_extract('comments_on', $vars),
	'options_values' => ['On' => elgg_echo('on'), 'Off' => elgg_echo('off')],
	'#label' => elgg_echo('comments'),
]);

echo elgg_view_field([
	'#type' => 'hidden',
	'name' => 'container_guid',
	'value' => $container_guid,
]);

$footer = elgg_view_field([
	'#type' => 'submit',
	'text' => elgg_echo('sharemaps:add:continue'),
]);
elgg_set_form_footer($footer);
