<?php
/**
 * Form to create or edit a map collection
 * @package sharemaps
 *
 * @uses $vars['entity'] the collection, when editing
 */

$entity = elgg_extract('entity', $vars);
$editing = $entity instanceof ElggMapGroup;

// values of a submission which failed
$sticky = elgg_get_sticky_values('sharemaps-group') ?: [];
elgg_clear_sticky_form('sharemaps-group');

$value = function (string $name, $default = '') use ($entity, $editing, $sticky) {
	return $sticky[$name] ?? ($editing ? $entity->$name : $default);
};

echo elgg_view_field([
	'#type' => 'text',
	'name' => 'title',
	'value' => $value('title'),
	'#label' => elgg_echo('title'),
	'required' => true,
]);

echo elgg_view_field([
	'#type' => 'longtext',
	'name' => 'description',
	'value' => $value('description'),
	'#label' => elgg_echo('description'),
]);

// maps of the owner of the collection
$maps = elgg_get_entities([
	'type' => 'object',
	'subtype' => ElggMap::SUBTYPE,
	'owner_guid' => $editing ? $entity->owner_guid : elgg_get_logged_in_user_guid(),
	'limit' => false,
	'batch' => true,
]);

if ($sticky) {
	$selected = (array) elgg_extract('map_guids', $sticky, []);
} else {
	$selected = $editing ? $entity->getMaps(['callback' => function ($row) {
		return (int) $row->guid;
	}]) : [];
}

$checkboxes = '';
foreach ($maps as $map) {
	$checkboxes .= elgg_view('input/checkbox', [
		'name' => 'map_guids[]',
		'value' => $map->guid,
		'checked' => in_array($map->guid, $selected),
		'default' => false,
		// the label is shown as HTML
		'label' => htmlspecialchars((string) $map->getDisplayName(), ENT_QUOTES, 'UTF-8', false),
	]);
}

echo elgg_view_field([
	'#type' => 'fieldset',
	'#label' => elgg_echo('sharemaps:group:maps'),
	'#help' => elgg_echo('sharemaps:group:maps:help'),
	'class' => 'sharemaps-map-select',
	'fields' => [
		[
			'#html' => $checkboxes ?: elgg_echo('sharemaps:none'),
		],
	],
]);

echo elgg_view_field([
	'#type' => 'tags',
	'name' => 'tags',
	'value' => $value('tags'),
	'#label' => elgg_echo('tags'),
]);

echo elgg_view_field([
	'#type' => 'access',
	'name' => 'access_id',
	'value' => $value('access_id', elgg_get_default_access()),
	'entity_type' => 'object',
	'entity_subtype' => ElggMapGroup::SUBTYPE,
	'#label' => elgg_echo('access'),
]);

if ($editing) {
	echo elgg_view_field([
		'#type' => 'hidden',
		'name' => 'guid',
		'value' => $entity->guid,
	]);
}

elgg_set_form_footer(elgg_view_field([
	'#type' => 'submit',
	'text' => elgg_echo('save'),
]));
