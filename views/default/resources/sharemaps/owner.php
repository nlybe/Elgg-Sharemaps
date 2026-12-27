<?php
/**
 * Elgg Sharemaps plugin
 * @package sharemaps 
 */

use Elgg\Exceptions\Http\EntityNotFoundException;
use Sharemaps\SharemapsOptions;

$username = elgg_extract('username', $vars);

$user = elgg_get_user_by_username((string) $username);
if (!$user) {
	throw new EntityNotFoundException();
}

elgg_push_breadcrumb(elgg_echo('sharemaps'), elgg_generate_url('default:object:sharemaps'));
elgg_push_collection_breadcrumbs('object', 'sharemaps', $user);

elgg_register_title_button('add', 'object', 'sharemaps');

if (SharemapsOptions::isOwnerMapEnabled()) {
	elgg_register_menu_item('title', [
		'name' => 'owner_map',
		'text' => elgg_echo('sharemaps:owner_map'),
		'href' => elgg_generate_url('collection:object:sharemaps:owner_map', ['username' => $user->username]),
		'icon' => 'map',
		'link_class' => 'elgg-button elgg-button-action',
	]);
}

if (SharemapsOptions::isMapCollectionsEnabled()) {
	elgg_register_menu_item('title', [
		'name' => 'collections',
		'text' => elgg_echo('collection:object:sharemaps-group'),
		'href' => elgg_generate_url('collection:object:sharemaps-group:owner', ['username' => $user->username]),
		'icon' => 'layer-group',
		'link_class' => 'elgg-button elgg-button-action',
	]);
}

$vars['entity'] = $user;
$title = elgg_echo('collection:object:sharemaps');
echo elgg_view_page($title, [
	'filter_value' => $user->guid == elgg_get_logged_in_user_guid() ? 'mine' : 'none',
	'content' => elgg_view('sharemaps/listing/owner', $vars),
	'title' => $title,
	'sidebar' => elgg_view('sharemaps/sidebar', $vars),
]);