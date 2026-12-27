<?php
/**
 * Elgg Sharemaps plugin
 * @package sharemaps
 */

namespace Sharemaps\Elgg;

use Elgg\DefaultPluginBootstrap;
use Sharemaps\SharemapsOptions;

class Bootstrap extends DefaultPluginBootstrap {
	
	const HANDLERS = [];
	
	/**
	 * {@inheritdoc}
	 */
	public function init() {
		$this->initViews();

		if (!SharemapsOptions::isMapCollectionsEnabled()) {
			elgg_entity_disable_capability('object', \ElggMapGroup::SUBTYPE, 'searchable');
		}
	}

	/**
	 * Init views
	 *
	 * @return void
	 */
	protected function initViews() {
				
		// The third party libraries are not ES modules and expect a global "L", so they are
		// loaded as ordinary scripts. These run before the ES modules of the plugin, and are
		// added to a page in the order of registration, so Leaflet must be the first one
		$leafletjs_v = SharemapsOptions::getLeafletJSVersion();
		elgg_register_external_file('js', 'sm_leaflet_js', "//unpkg.com/leaflet@{$leafletjs_v}/dist/leaflet.js");
		elgg_register_external_file('css', 'sharemaps_leaflet_css', "//unpkg.com/leaflet@{$leafletjs_v}/dist/leaflet.css");

		// leaflet gpx library
		elgg_register_external_file('js', 'sm_leaflet_gpx', '//cdnjs.cloudflare.com/ajax/libs/leaflet-gpx/1.7.0/gpx.min.js');

		// leaflet kml library
		elgg_register_external_file('js', 'sm_leaflet_kml', elgg_get_simplecache_url('sm_leaflet_kml.js'));

		if (SharemapsOptions::isGoogleAPIEnabled()) {
			// Google API library
			$google_maps_api_key = SharemapsOptions::getGoogleAPIKey();
			elgg_register_external_file('js', 'google_maps_api', "//maps.googleapis.com/maps/api/js?libraries=places&key={$google_maps_api_key}");

			// leaflet GoogleMutant library / Google layers
			elgg_register_external_file('js', 'sm_leaflet_googlemutant', '//unpkg.com/leaflet.gridlayer.googlemutant@latest/dist/Leaflet.GoogleMutant.js');

			// Leaflet autocomplete library
			elgg_register_external_file('js', 'sm_leaflet_autocomplete', elgg_get_simplecache_url('sm_leaflet_autocomplete.js'));
			elgg_register_external_file('css', 'sm_leaflet_autocomplete_css', elgg_get_simplecache_url('sm_leaflet_autocomplete.css'));
		}

		// Leaflet Draw plugin
		$leaflet_draw_v = SharemapsOptions::getLeafletDrawVersion();
		elgg_register_external_file('js', 'sm_leaflet_draw', "//cdnjs.cloudflare.com/ajax/libs/leaflet.draw/{$leaflet_draw_v}/leaflet.draw-src.js");
		elgg_register_external_file('css', 'sharemaps_leaflet_draw_css', "//cdnjs.cloudflare.com/ajax/libs/leaflet.draw/{$leaflet_draw_v}/leaflet.draw.css");

		// fullscreen control
		elgg_register_external_file('js', 'sm_leaflet_fullscreen', '//api.mapbox.com/mapbox.js/plugins/leaflet-fullscreen/v1.0.1/Leaflet.fullscreen.min.js');
		elgg_register_external_file('css', 'sharemaps_leaflet_fullscreen_css', '//api.mapbox.com/mapbox.js/plugins/leaflet-fullscreen/v1.0.1/leaflet.fullscreen.css');

		// awesome markers, colored markers with Font Awesome icons (Font Awesome is loaded by Elgg)
		elgg_register_external_file('js', 'sm_leaflet_awesome_markers', '//cdnjs.cloudflare.com/ajax/libs/Leaflet.awesome-markers/2.0.2/leaflet.awesome-markers.min.js');
		elgg_register_external_file('css', 'sharemaps_leaflet_awesome_markers_css', '//cdnjs.cloudflare.com/ajax/libs/Leaflet.awesome-markers/2.0.2/leaflet.awesome-markers.css');

		// dropzone.js library
		elgg_register_external_file('js', 'sm_dropzone', elgg_get_simplecache_url('sm_dropzone.js'));

		// register settings module
		elgg_register_simplecache_view('sharemaps/settings.mjs');

		// Site navigation
		elgg_register_menu_item('site', [
			'name' => 'sharemaps',
			'icon' => 'newspaper',
			'text' => elgg_echo('sharemaps:menu'),
			'href' => elgg_generate_url('default:object:sharemaps'),
		]);
		
		// Groups
		elgg()->group_tools->register('sharemaps');

	}
}
