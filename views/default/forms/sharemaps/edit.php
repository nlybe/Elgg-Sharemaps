<?php
/**
 * Elgg ShareMaps plugin
 * @package sharemaps
 */

use Sharemaps\Thumbnail;

$title = elgg_extract('title', $vars, '');
$description = elgg_extract('description', $vars, '');
$tags = elgg_extract('tags', $vars, '');
$access_id = elgg_extract('access_id', $vars, ACCESS_DEFAULT);
$container_guid = elgg_extract('container_guid', $vars);
if (!$container_guid) {
	$container_guid = elgg_get_logged_in_user_guid();
}
$guid = elgg_extract('guid', $vars, null);

echo elgg_format_element('p', [], elgg_echo('sharemaps:add:requiredfields'));

echo elgg_view_field([
    '#type' => 'text',
    'name' => 'title',
    'value' => $title,
    '#label' => elgg_echo('title'),
    '#help' => elgg_echo('sharemaps:add:title:help'),
    'required' => true,
]);

echo elgg_view_field([
    '#type' => 'mapdraw',
    'name' => 'mapdraw',
    '#label' => elgg_echo('sharemaps:add:smap'),
    '#help' => elgg_echo('sharemaps:add:smap:help'),
    'entity' => elgg_extract('entity', $vars, null),
]);

elgg_require_js('sharemaps/thumbnail_field');

$thumbnail_type = elgg_extract('thumbnail_type', $vars);
echo elgg_view_field([
    '#type' => 'dropdown',
    'id' => 'sharemaps-thumbnail-type',
    'name' => 'thumbnail_type',
    'value' => $thumbnail_type,
    'options_values' => [
        Thumbnail::TYPE_ROUTE => elgg_echo('sharemaps:thumbnail:route'),
        Thumbnail::TYPE_ICON => elgg_echo('sharemaps:thumbnail:icon'),
        Thumbnail::TYPE_AVATAR => elgg_echo('sharemaps:thumbnail:avatar'),
    ],
    '#label' => elgg_echo('sharemaps:thumbnail'),
    '#help' => elgg_echo('sharemaps:thumbnail:help'),
]);

$choices = [
    'thumbnail_icon' => [array_keys(Thumbnail::ICONS), 'sharemaps:thumbnail:activity', 'sharemaps:marker:icon'],
    'thumbnail_color' => [Thumbnail::COLORS, 'sharemaps:marker:color', 'sharemaps:marker:color'],
];
foreach ($choices as $name => [$values, $prefix, $label]) {
    $options = [];
    foreach ($values as $value) {
        $options[$value] = elgg_echo("{$prefix}:{$value}");
    }

    echo elgg_view_field([
        '#type' => 'dropdown',
        '#class' => ['sharemaps-thumbnail-icon-field', $thumbnail_type === Thumbnail::TYPE_ICON ? '' : 'hidden'],
        'id' => 'sharemaps-' . str_replace('_', '-', $name),
        'name' => $name,
        'value' => elgg_extract($name, $vars),
        'options_values' => $options,
        '#label' => elgg_echo($label),
    ]);
}

// preview of the tile, updated by sharemaps/thumbnail_field
$icon = elgg_extract('thumbnail_icon', $vars);
$icon = isset(Thumbnail::ICONS[$icon]) ? $icon : Thumbnail::DEFAULT_ICON;
$color = elgg_extract('thumbnail_color', $vars);
$color = in_array($color, Thumbnail::COLORS) ? $color : Thumbnail::DEFAULT_COLOR;

$icons = [];
foreach (array_keys(Thumbnail::ICONS) as $activity) {
    $icons[$activity] = Thumbnail::viewIcon($activity);
}

$preview = elgg_format_element('div', [
    'id' => 'sharemaps-thumbnail-preview',
    'class' => "sharemaps-thumbnail sharemaps-thumbnail-{$color}",
    'data-icons' => json_encode($icons),
    'aria-hidden' => 'true',
], $icons[$icon]);

echo elgg_format_element('div', [
    'class' => ['elgg-field', 'sharemaps-thumbnail-icon-field', $thumbnail_type === Thumbnail::TYPE_ICON ? '' : 'hidden'],
], $preview);

echo elgg_view_field([
    '#type' => 'longtext',
    'name' => 'description',
    'value' => $description,
    '#label' => elgg_echo('description'),
    '#help' => elgg_echo('sharemaps:add:description:help'),
]);

echo elgg_view_field([
    '#type' => 'tags',
    'name' => 'tags',
    'value' => $tags,
    '#label' => elgg_echo('tags'),
    '#help' => elgg_echo('sharemaps:add:tags:help'),
]);

echo elgg_view_field([
    '#type' => 'access',
    'name' => 'access_id',
    'value' => $access_id,
    '#label' => elgg_echo('access'),
]);

echo elgg_view_field([
    '#type' => 'dropdown',
    'id' => 'sharemaps_comments_on',
    'name' => 'comments_on',
    'value' => elgg_extract('comments_on', $vars, ''),
    'options_values' => array('On' => elgg_echo('on'), 'Off' => elgg_echo('off')),
    '#label' => elgg_echo('comments'),
]);

?>

<div class="elgg-foot">
<?php

    if ($guid) {
        echo elgg_view_field([
            'id' => 'guid',
            '#type' => 'hidden',
            'name' => 'file_guid',
            'value' => $guid,
        ]);        
    }

    echo elgg_view_field([
        '#type' => 'hidden',
        'name' => 'container_guid',
        'value' => $container_guid,
    ]);

    echo elgg_view_field([
        '#type' => 'submit',
        'value' => elgg_echo('save')
    ]);   
?>
</div>

