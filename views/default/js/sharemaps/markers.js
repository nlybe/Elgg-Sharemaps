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

    // Stacking order: route lines (overlayPane, 400), photos (sharemaps/photos, 420),
    // route markers (450), drawn shapes (490), drawn markers (markerPane, 600)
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

    // identifies a point of the route file by its position
    function pointKey(latlng) {
        return latlng.lat.toFixed(6) + ',' + latlng.lng.toFixed(6);
    }

    var api = {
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
         * Label, icon and color of the points of the route file (GPX waypoints and KML points),
         * as changed by the user. The file itself is not modified
         *
         * @param {Object}   saved    changes per point, as stored on the map
         * @param {Function} onChange given in the editor only, receives all the changes as JSON
         *
         * @returns {Function} applies the changes to a marker and sets its popup
         */
        routePoints: function (saved, onChange) {
            var points = $.extend({}, saved);

            return function (marker, name, description) {
                var key = pointKey(marker.getLatLng());
                var values = points[key] || {};
                // the file is not trusted, so only the text of its name and description is used
                var content = L.safePopupContent('b', name, description);
                var title = content.firstChild;
                var original = title.textContent;

                var setLabel = function (label) {
                    title.textContent = label || original;
                    marker.options.title = title.textContent;
                    if (marker.getElement()) {
                        marker.getElement().title = title.textContent;
                    }
                };
                var setPopup = function (element) {
                    if (marker.getPopup()) {
                        marker.setPopupContent(element);
                    }
                    else {
                        marker.bindPopup(element);
                    }
                };

                setLabel(values.popupContent);
                if (values.markerIcon || values.markerColor) {
                    marker.setIcon(api.iconFor(values));
                }

                if (!onChange) {
                    if (title.textContent || content.lastChild.textContent) {
                        setPopup(content);
                    }
                    return;
                }

                var form = api.createForm(marker, $.extend({}, values, {popupContent: title.textContent}));
                $(form.element).on('input change', function () {
                    var chosen = form.getProperties();
                    var label = chosen.popupContent.trim();
                    chosen.popupContent = label === original ? '' : label;
                    setLabel(chosen.popupContent);

                    if (!chosen.popupContent && chosen.markerIcon === DEFAULT_ICON && chosen.markerColor === DEFAULT_COLOR) {
                        delete points[key];
                    }
                    else {
                        points[key] = chosen;
                    }
                    onChange(JSON.stringify(points));
                });

                // the description of the file stays below the inputs
                content.replaceChild(form.element, title);
                setPopup(content);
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
         *
         * @param {L.KML}    layer
         * @param {Function} stylePoint see routePoints
         */
        styleKml: function (layer, stylePoint) {
            var icon = createIcon(DEFAULT_ICON, DEFAULT_COLOR);
            (function restyle(item) {
                if (item instanceof L.KMLMarker) {
                    item.setIcon(icon);
                    if (item.placemark) {
                        stylePoint(item, item.placemark.name, item.placemark.description);
                    }
                }
                else if (item.eachLayer) {
                    item.eachLayer(restyle);
                }
            })(layer);
        }
    };

    return api;
});
