<?php
/**
 * Elgg Sharemaps plugin
 * @package sharemaps
 */

use Sharemaps\SharemapsOptions;

$title = elgg_echo('sharemaps:add');

$guid = elgg_extract('guid', $vars);
elgg_entity_gatekeeper($guid);

$page_owner = get_entity($guid);

if (!$page_owner->canWriteToContainer(0, 'object', 'sharemaps')) {
	throw new \Elgg\Exceptions\Http\EntityPermissionsException();
}

$body_vars = SharemapsOptions::sharemaps_prepare_form_vars();
$body_vars['container_guid'] = $page_owner->guid;

$form = elgg_view_form('sharemaps/add', [
	'action' => elgg_generate_action_url('sharemaps/save', [], false),
], $body_vars);

// opened as a popup
if (elgg_is_xhr()) {
	echo elgg_view_module('info', $title, $form, ['class' => 'sharemaps-add-popup']);
	return;
}

elgg_push_breadcrumb(elgg_echo('sharemaps'), elgg_generate_url('default:object:sharemaps'));
elgg_push_collection_breadcrumbs('object', 'sharemaps', $page_owner);
elgg_push_breadcrumb($title);

echo elgg_view_page($title, [
	'title' => $title,
	'content' => $form,
	'filter' => false,
]);
