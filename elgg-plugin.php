<?php
/**
 * Elgg Sharemaps plugin
 * @package sharemaps 
 */

use Sharemaps\Elgg\Bootstrap;

require_once(dirname(__FILE__) . "/lib/events.php");

return [
    'plugin' => [
        'name' => 'ShareMaps',
		'version' => '7.20',
		'dependencies' => [
			// optional, adds the photos of a map's gallery on the map
			'egallery' => [
				'must_be_active' => false,
			],
		],
	],
	'bootstrap' => Bootstrap::class,
	'entities' => [
		[
            'type' => 'object',
            'subtype' => 'sharemaps',
            'class' => '\ElggMap',
            'capabilities' => [
				'commentable' => true,
				'searchable' => true,
				'likable' => true,
				'river_emittable' => true,
			],
        ],
		[
			'type' => 'object',
			'subtype' => 'sharemaps-group',
			'class' => '\ElggMapGroup',
			'capabilities' => [
				'commentable' => false,
				'searchable' => true,
				'likable' => true,
			],
		],
    ],
	'settings' => [
		'google_maps_api' => 'no',
		'leafletjs_version' => '1.9.4',
		'params[map_height]' => 500,
		'leaflet_draw_version' => '1.0.4',
		'map_location' => 'before',
		'leafletjs_toolbox_enable' => 'no',
		'owner_map_enabled' => 'no',
		'map_collections_enabled' => 'no',
		'elevation_profile_enabled' => 'no',
		'thumbnail_apply_all' => 'no',
    ],
    'actions' => [
		'sharemaps/save' => [],
		'sharemaps/upload' => [],
		'sharemaps/stats' => [],
		'sharemaps-group/save' => [],
    ],
	'routes' => [
        'default:object:sharemaps' => [
			'path' => '/maps',
			'resource' => 'sharemaps/all',
		],
		'collection:object:sharemaps:all' => [
			'path' => '/maps/all',
			'resource' => 'sharemaps/all',
        ],  
        'collection:object:sharemaps:owner' => [
			'path' => '/maps/owner/{username?}',
			'resource' => 'sharemaps/owner',
		],
		'collection:object:sharemaps:owner_map' => [
			'path' => '/maps/map/{username}',
			'resource' => 'sharemaps/owner_map',
		],
		'collection:object:sharemaps:friends' => [
			'path' => '/maps/friends/{username}',
			'resource' => 'sharemaps/friends',
		],		
		'collection:object:sharemaps:group' => [
			'path' => '/maps/group/{guid?}',
			'resource' => 'sharemaps/group',
		],	
		'add:object:sharemaps' => [
			'path' => '/maps/add/{guid?}',
			'resource' => 'sharemaps/add',
			'middleware' => [
				\Elgg\Router\Middleware\Gatekeeper::class,
			],
		],
		'edit:object:sharemaps' => [
			'path' => '/maps/edit/{guid}',
			'resource' => 'sharemaps/edit',
			'middleware' => [
				\Elgg\Router\Middleware\Gatekeeper::class,
			],
		],
		'view:object:sharemaps' => [
			'path' => '/maps/view/{guid}/{title?}',
			'resource' => 'sharemaps/view',
		],
		'collection:object:sharemaps-group:all' => [
			'path' => '/maps/collections/all',
			'resource' => 'sharemaps-group/all',
		],
		'collection:object:sharemaps-group:owner' => [
			'path' => '/maps/collections/owner/{username}',
			'resource' => 'sharemaps-group/owner',
		],
		'add:object:sharemaps-group' => [
			'path' => '/maps/collections/add/{guid?}',
			'resource' => 'sharemaps-group/add',
			'middleware' => [
				\Elgg\Router\Middleware\Gatekeeper::class,
			],
		],
		'edit:object:sharemaps-group' => [
			'path' => '/maps/collections/edit/{guid}',
			'resource' => 'sharemaps-group/edit',
			'middleware' => [
				\Elgg\Router\Middleware\Gatekeeper::class,
			],
		],
		'view:object:sharemaps-group' => [
			'path' => '/maps/collections/view/{guid}/{title?}',
			'resource' => 'sharemaps-group/view',
		],
		'view:object:sharemaps:filepath' => [
			'path' => '/maps/filepath/{guid}',
			'resource' => 'sharemaps/filepath',
		],
		'download:object:sharemaps' => [
			'path' => '/maps/download/{guid}',
			'resource' => 'sharemaps/download',
			'middleware' => [
				\Elgg\Router\Middleware\Gatekeeper::class,
			],
		],
    ],
	'events' => [
		'register' => [
			'menu:owner_block' => [
				'sharemaps_owner_block_menu' => []
			],
			'menu:title' => [
				'sharemaps_title_menu_lightbox' => [],
			],
		],
		'view_vars' => [
			'object/elements/imprint' => [
				'sharemaps_imprint_distance' => [],
			],
			'object/elements/summary/icon' => [
				'sharemaps_thumbnail' => [],
			],
		],
	],
	'widgets' => [
		'sharemaps' => [
			'context' => ['profile', 'dashboard'],
		],
	],
    'views' => [
        'default' => [
			'sharemaps/icons/' => __DIR__ . '/graphics',
			'sm_leaflet_kml.js' => __DIR__ . '/vendors/leaflet_plugins/leaflet.kml.js',
			'sm_leaflet_autocomplete.js' => __DIR__ . '/vendors/leaflet_plugins/leaflet-gplaces-autocomplete.js',
			'sm_leaflet_autocomplete.css' => __DIR__ . '/vendors/leaflet_plugins/leaflet-gplaces-autocomplete.css',
			'sm_dropzone.js' => __DIR__ . '/vendors/js/dropzone.js',
        ],
    ],
	'view_extensions' => [
		'elgg.css' => [
			'sharemaps/sharemaps.css' => [],
		],
	],
	'upgrades' => [],
];

