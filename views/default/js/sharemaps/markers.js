/**
 * Map markers based on Leaflet.awesome-markers, shared by the map editor and the map view
 */
define(['jquery', 'elgg/i18n', 'sm_leaflet_js', 'sm_leaflet_awesome_markers', 'sm_leaflet_kml'], function ($, i18n) {

    // Font Awesome icons and marker colors a user can choose from. Saved values are
    // checked against these lists, because the library builds HTML out of them
    var ICONS = [
        'map-marker-alt', 'motorcycle', 'flag', 'flag-checkered', 'camera', 'gas-pump',
        'utensils', 'coffee', 'bed', 'campground', 'parking', 'wrench',
        'mountain', 'water', 'tree', 'umbrella-beach', 'monument', 'church',
        'home', 'star', 'info', 'exclamation-triangle'
    ];
    var COLORS = [
        'blue', 'darkblue', 'cadetblue', 'green', 'darkgreen', 'orange',
        'red', 'darkred', 'purple', 'darkpurple', 'gray', 'black'
    ];

    var DEFAULT_ICON = 'map-marker-alt';
    var DEFAULT_COLOR = 'blue';

    // Stacking order: route lines (overlayPane, 400), route markers, drawn shapes,
    // drawn markers (markerPane, 600)
    var ROUTE_PANE = 'sharemaps-route';
    var SHAPES_PANE = 'sharemaps-shapes';

    L.KMLMarker.mergeOptions({pane: ROUTE_PANE, shadowPane: ROUTE_PANE});

    function allowed(value, list, fallback) {
        return list.indexOf(value) > -1 ? value : fallback;
    }

    function createIcon(icon, color) {
        return L.AwesomeMarkers.icon({
            prefix: 'fa',
            icon: allowed(icon, ICONS, DEFAULT_ICON),
            markerColor: allowed(color, COLORS, DEFAULT_COLOR),
            iconColor: 'white'
        });
    }

    function createSelect(values, selected, labelPrefix, title) {
        var $select = $('<select>', {'class': 'sharemaps-marker-select', title: title, 'aria-label': title});
        values.forEach(function (value) {
            $select.append($('<option>', {value: value, text: i18n.echo(labelPrefix + value)}));
        });
        return $select.val(selected);
    }

    return {
        /**
         * Name of the pane of the drawn shapes
         */
        shapesPane: SHAPES_PANE,

        /**
         * Create the panes which keep drawn markers and shapes above the route markers
         */
        createPanes: function (map) {
            map.createPane(ROUTE_PANE).style.zIndex = 450;
            map.createPane(SHAPES_PANE).style.zIndex = 490;
        },

        /**
         * Move a marker of the route file to the lower pane, before it is added to the map.
         * The start and the end of the route stay above its waypoints
         */
        toRoutePane: function (marker, pointType) {
            marker.options.pane = marker.options.shadowPane = ROUTE_PANE;
            if (pointType === 'start' || pointType === 'end') {
                // Leaflet stacks markers by their vertical position, so use a larger offset
                marker.options.zIndexOffset = 1000000;
            }
        },

        /**
         * Icon of a drawn marker, according to the properties of its GeoJSON feature
         */
        iconFor: function (properties) {
            properties = properties || {};
            return createIcon(properties.markerIcon, properties.markerColor);
        },

        /**
         * Build the popup form of a shape. Markers also get an icon and a color selector
         *
         * @param {L.Layer} layer
         * @param {Object}  properties the saved properties of the shape, if any
         *
         * @returns {Object} element: the popup content, getProperties: returns the chosen values
         */
        createForm: function (layer, properties) {
            properties = properties || {};

            // the label is user input, so it is set as a value instead of building HTML
            var $label = $('<input>', {type: 'text', 'aria-label': i18n.echo('sharemaps:marker:label')})
                .val(typeof properties.popupContent === 'string' ? properties.popupContent : '');
            var $form = $('<div>', {'class': 'sharemaps-marker-form'}).append($label);
            var $icon, $color;

            if (layer instanceof L.Marker) {
                $icon = createSelect(ICONS, allowed(properties.markerIcon, ICONS, DEFAULT_ICON),
                    'sharemaps:marker:icon:', i18n.echo('sharemaps:marker:icon'));
                $color = createSelect(COLORS, allowed(properties.markerColor, COLORS, DEFAULT_COLOR),
                    'sharemaps:marker:color:', i18n.echo('sharemaps:marker:color'));

                var update = function () {
                    layer.setIcon(createIcon($icon.val(), $color.val()));
                };
                $icon.on('change', update);
                $color.on('change', update);
                update();

                $form.append($icon, $color);
            }

            return {
                element: $form[0],
                getProperties: function () {
                    var values = {popupContent: $label.val()};
                    if ($icon) {
                        values.markerIcon = $icon.val();
                        values.markerColor = $color.val();
                    }
                    return values;
                }
            };
        },

        /**
         * marker_options for L.GPX
         */
        gpxOptions: function () {
            // no prototype, because waypoint symbols and types of the uploaded file are used as keys
            var wptIcons = Object.create(null);
            wptIcons[''] = createIcon('map-marker-alt', 'blue');

            return {
                startIcon: createIcon('flag', 'green'),
                endIcon: createIcon('flag-checkered', 'red'),
                wptIcons: wptIcons,
                // drop the default image pins of the library
                wptIconUrls: Object.create(null),
                wptIconTypeUrls: Object.create(null)
            };
        },

        /**
         * Replace the icons of all point markers of a loaded KML layer
         */
        styleKml: function (layer) {
            var icon = createIcon(DEFAULT_ICON, DEFAULT_COLOR);
            (function restyle(item) {
                if (item instanceof L.KMLMarker) {
                    item.setIcon(icon);
                }
                else if (item.eachLayer) {
                    item.eachLayer(restyle);
                }
            })(layer);
        }
    };
});
