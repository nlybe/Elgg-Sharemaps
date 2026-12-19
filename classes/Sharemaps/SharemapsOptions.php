<?php
/**
 * Elgg Sharemaps plugin
 * @package sharemaps
 */

namespace Sharemaps;

class SharemapsOptions {

    const PLUGIN_ID = 'sharemaps';    // current plugin ID
    const SM_YES = 'yes';  // general purpose yes
    const SM_NO = 'no';    // general purpose no
    const MAP_LOCATION_BEFORE = 'before';   // general purpose string for before  
    const MAP_LOCATION_AFTER = 'after';    // general purpose string for after
    const MAP_DEFAUL_HEIGHT = 500;    // map default height

    /**
     * Get param value from settings
     * 
     * @return type
     */
    Public Static function getParams($setting_param = ''){
        if (!$setting_param) {
            return false;
        }
        
        return trim(elgg_get_plugin_setting($setting_param, self::PLUGIN_ID)); 
    }  

    /**
     * Check if the given map type is active in settings
     * 
     * @return boolean
     */
    Public Static function isTypeActive($map_type) {
        if (!$map_type) {
            return false;
        }
        
        $get_param = trim(elgg_get_plugin_setting($map_type, self::PLUGIN_ID));
        if ($get_param === self::SM_YES) {
            return true;
        }
            
        return false;
    }    

    /**
     * Get an array containing allowed map file types
     * 
     * @return array
     */
    Public Static function getAllowedMapFiles() {
        return  [
            'application/vnd.google-earth.kml+xml',
            'application/vnd.google-earth.kmz',
            'application/gpx+xml',
            'text/xml',
        ];
    }    

    /**
     * Get the LeafletJS version to use, as has been defined in settings
     * 
     * @return string
     */
    Public Static function getLeafletJSVersion() {
        return self::getParams('leafletjs_version');
    }
    
    /**
     * Get the Leaflet Draw version to use, as has been defined in settings
     * 
     * @return string
     */
    Public Static function getLeafletDrawVersion() {
        return self::getParams('leaflet_draw_version');
    }
    
    /**
     * Get height of the map, as has been defined in settings
     * 
     * @return string
     */
    Public Static function getMapHeight() {
        $map_height = self::getParams('map_height');
        if (!$map_height || !is_numeric($map_height)) {
            $map_height = self::MAP_DEFAUL_HEIGHT;
        }

        return $map_height;
    } 

    /**
     * Check if Google API is enabled
     * 
     * @return boolean
     */
    Public Static function isGoogleAPIEnabled() {
        $get_param = trim(elgg_get_plugin_setting('google_maps_api', self::PLUGIN_ID));
        if ($get_param === self::SM_YES) {
            return true;
        }
            
        return false;
    }  

    /**
     * Get the Google API key
     * 
     * @return string
     */
    Public Static function getGoogleAPIKey() {
        return trim(self::getParams('google_maps_api_key'));
    }

    /**
     * Check if LeafletJS Toolbox feature is enabled
     * 
     * @return boolean
     */
    Public Static function isLeafletJSToolboxEnabled() {
        $get_param = trim(elgg_get_plugin_setting('leafletjs_toolbox_enabled', self::PLUGIN_ID));
        if ($get_param === self::SM_YES) {
            return true;
        }
            
        return false;
    } 

    /**
     * Check if the page with all maps of a user on one map is enabled
     * 
     * @return boolean
     */
    Public Static function isOwnerMapEnabled() {
        return elgg_get_plugin_setting('owner_map_enabled', self::PLUGIN_ID) === self::SM_YES;
    }

    /**
     * Check if map collections are enabled
     * 
     * @return boolean
     */
    Public Static function isMapCollectionsEnabled() {
        return elgg_get_plugin_setting('map_collections_enabled', self::PLUGIN_ID) === self::SM_YES;
    }

    /**
     * Check if the elevation profile of routes is enabled
     * 
     * @return boolean
     */
    Public Static function isElevationProfileEnabled() {
        return elgg_get_plugin_setting('elevation_profile_enabled', self::PLUGIN_ID) === self::SM_YES;
    }

    /**
     * Check if maps without an own thumbnail choice show the shape of their route
     * 
     * @return boolean
     */
    Public Static function isRouteThumbnailForAll() {
        return elgg_get_plugin_setting('thumbnail_apply_all', self::PLUGIN_ID) === self::SM_YES;
    }

    /**
     * Prepare the upload/edit form variables
     *
     * @param SharemapsPluginMap $sharemaps
     * @return array
     */
    Public Static function sharemaps_prepare_form_vars($sharemaps = null) {

        // input names => defaults
        $values = array(
            'title' => '',
            'description' => '',
            'map_objects' => '',
            'access_id' => ACCESS_DEFAULT,
            'tags' => '',
            'container_guid' => elgg_get_page_owner_guid(),
            'comments_on' => '',
            'thumbnail_type' => $sharemaps ? Thumbnail::getType($sharemaps) : Thumbnail::TYPE_ROUTE,
            'thumbnail_icon' => Thumbnail::DEFAULT_ICON,
            'thumbnail_color' => Thumbnail::DEFAULT_COLOR,
            'guid' => null,
            'entity' => $sharemaps,
        );

        if ($sharemaps) {
            foreach (array_keys($values) as $field) {
                if (isset($sharemaps->$field)) {
                    $values[$field] = $sharemaps->$field;
                }
            }
        }

        if (elgg_is_sticky_form('sharemaps')) {
            $sticky_values = elgg_get_sticky_values('sharemaps');
            foreach ($sticky_values as $key => $value) {
                $values[$key] = $value;
            }
        }

        elgg_clear_sticky_form('sharemaps');

        return $values;
    }    
}
