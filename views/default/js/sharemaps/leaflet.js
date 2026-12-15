define(['jquery', 'elgg', 'sharemaps/settings', 'sm_leaflet_js', 'sm_leaflet_gpx', 'sm_leaflet_kml', 'sm_leaflet_fullscreen', 'sm_leaflet_autocomplete', 'sm_leaflet_googlemutant', 'sharemaps/markers', 'sharemaps/elevation', 'sharemaps/photos'], function ($, elgg, sm_settings) {

    var markers = require('sharemaps/markers');
    var elevation = require('sharemaps/elevation');
    var photos = require('sharemaps/photos');

    // require('sm_leaflet_js');
    // require('sm_leaflet_gpx');
    // require('sm_leaflet_kml');
    // require('sm_leaflet_fullscreen');

    // get plugin settings
    // var sm_settings = require("sharemaps/settings");
    var google_maps_api = sm_settings['google_maps_api'];

    // require the autocomplete only if google_maps_api is enabled
    // if (google_maps_api === true) {
        // require(['sm_leaflet_autocomplete', 'sm_leaflet_googlemutant']);
        // require(['sm_leaflet_googlemutant']);
    // }

    // initialize status
    jQuery(function() {
        // initialize map
        // var map = L.map('mapid').setView([map_default_lat, map_default_lng], map_default_zoom);
        // var map = L.map('mapid').setView([51.505, -0.09], 13);
        // map.addLayer(editableLayers);
        
        var map = L.map('mapid').fitWorld();
        markers.createPanes(map);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
        }).addTo(map);
        // map.attributionControl.setPrefix(''); // Don't show the 'Powered by Leaflet' text.

        // create the tile layer with correct attribution
        var osmUrl='https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png';
        var osmAttrib='Map data © <a href="https://openstreetmap.org">OpenStreetMap</a> contributors';
        var osm = new L.TileLayer(osmUrl, {attribution: osmAttrib});
        map.addLayer(osm);

        // add full view control
        map.addControl(new L.Control.Fullscreen());

        if (google_maps_api === true) {
            // autocomplete / replace with https://github.com/smeijer/leaflet-geosearch
            new L.Control.GPlaceAutocomplete({
                callback: function(place){
                    var loc = place.geometry.location;
                    map.setView(new L.LatLng(loc.lat(), loc.lng()), 18);
                    // var home_marker = L.marker([loc.lat(), loc.lng()], {draggable: 'true'}).addTo(map);
                }
            }).addTo(map);
            
            // map layers
            var roadMutant = L.gridLayer.googleMutant({
                maxZoom: 24,
                type:'roadmap'
            }); //.addTo(map);  // addTo(map) set it as default layer

            var satMutant = L.gridLayer.googleMutant({
                maxZoom: 24,
                type:'satellite'
            });        
            var terrainMutant = L.gridLayer.googleMutant({
                maxZoom: 24,
                type:'terrain'
            });        
            var hybridMutant = L.gridLayer.googleMutant({
                maxZoom: 24,
                type:'hybrid'
            });
        
            var trafficMutant = L.gridLayer.googleMutant({
                maxZoom: 24,
                type:'roadmap'
            });
            trafficMutant.addGoogleLayer('TrafficLayer');
        
            L.control.layers({
              OpenStreetMap: osm,
              Roadmap: roadMutant,
              Aerial: satMutant,
              Hybrid: hybridMutant,
              Terrain: terrainMutant,
              Traffic: trafficMutant
            }, {}, {
                collapsed: true
            }).addTo(map);
        }

        var map_url = $("#murl").data("murl");  // get the map URL
        var map_type = $("#mtype").data("mtype");   // get the map file type

        var stylePoint = markers.routePoints($("#mroutemarkers").data("mroutemarkers"));

        if (map_type == 'gpx') {
            new L.GPX(map_url, {
                async: true,
                marker_options: markers.gpxOptions()
            }).on('addpoint', function(e) {
                markers.toRoutePane(e.point, e.point_type);
                if (e.point_type === 'waypoint') {
                    stylePoint(e.point, $(e.element).children('name').text(), $(e.element).children('desc').text());
                }
            }).on('loaded', function(e) {
                map.fitBounds(e.target.getBounds());
                elevation.show(map, e.element, map_type);
            }).addTo(map);
        }
        else if (map_type == 'kml') {
            fobject = new L.KML(map_url, {
                async: true
            }).on('loaded', function (e) {
                markers.styleKml(e.target, stylePoint);
                map.fitBounds(e.target.getBounds());
                elevation.show(map, e.xml, map_type);
            })
            .addTo(map);
        }

        var map_objects = $("#mobjects").data("mobjects");   // get the map objects
        L.geoJSON(map_objects, {
            pane: markers.shapesPane,
            pointToLayer: function (feature, latlng) {
                return L.marker(latlng, {icon: markers.iconFor(feature.properties)});
            },
            onEachFeature: function (feature, layer) {
                var label = feature.properties && feature.properties.popupContent;
                if (typeof label === 'string' && label.trim()) {
                    // the label is user input, so show it as text and not as HTML
                    layer.bindPopup($('<div>').text(label)[0]);
                }
            }
        }).addTo(map);

        photos.add(map, $("#mphotos").data("mphotos"));
                    
    });
    
});
