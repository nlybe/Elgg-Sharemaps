<?php
/**
 * All maps of a user on a single map
 * @package sharemaps
 */

use Elgg\Exceptions\Http\EntityNotFoundException;
use Elgg\Exceptions\Http\PageNotFoundException;
use Sharemaps\SharemapsOptions;

if (!SharemapsOptions::isOwnerMapEnabled()) {
	throw new PageNotFoundException();
}

$username = elgg_extract('username', $vars);

$user = elgg_get_user_by_username((string) $username);
if (!$user) {
	throw new EntityNotFoundException();
}

elgg_push_breadcrumb(elgg_echo('sharemaps'), elgg_generate_url('default:object:sharemaps'));
elgg_push_breadcrumb($user->getDisplayName(), elgg_generate_url('collection:object:sharemaps:owner', [
	'username' => $user->username,
]));

$title = elgg_echo('collection:object:sharemaps:owner_map', [$user->getDisplayName()]);

echo elgg_view_page($title, [
	'title' => $title,
	'content' => elgg_view('sharemaps/owner_map', ['entity' => $user]),
	'filter' => false,
	'sidebar' => false,
]);
