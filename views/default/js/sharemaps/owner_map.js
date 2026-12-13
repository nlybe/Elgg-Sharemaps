/**
 * All maps of a user on a single map, with a checkbox list to show or hide each one
 */
define(['jquery', 'elgg/i18n', 'sm_leaflet_js', 'sm_leaflet_gpx', 'sm_leaflet_kml', 'sm_leaflet_fullscreen'], function ($, i18n) {

    var COLORS = [
        '#e6194b', '#4363d8', '#3cb44b', '#f58231', '#911eb4', '#008080',
        '#9a6324', '#f032e6', '#800000', '#000075', '#808000', '#000000'
    ];
    var WEIGHT = 4;
    var HOVER_WEIGHT = 7;
    // number of route files which are loaded at the same time
    var PARALLEL_LOADS = 4;

    // collect the lines, shapes and points of a layer and its sublayers
    function collect(layer, found) {
        if (layer instanceof L.Polyline) {
            found.lines.push(layer);
        }
        else if (layer.getLatLng) {
            found.points.push(layer.getLatLng());
        }
        else if (layer.eachLayer) {
            layer.eachLayer(function (child) {
                collect(child, found);
            });
        }
    }

    function parseFile(type, text) {
        text = text.replace(/^﻿/, '').trim();

        // L.GPX takes anything else as a URL
        if (text.charAt(0) !== '<') {
            throw new Error('not an XML file');
        }

        if (type === 'gpx') {
            return [new L.GPX(text, {
                async: false,
                marker_options: {startIconUrl: null, endIconUrl: null}
            })];
        }

        return L.KML.parseKML(new DOMParser().parseFromString(text, 'text/xml'));
    }

    /**
     * Add to the group of a map its lines and shapes, in the color of the map.
     * Points are shown only for maps without any line or shape
     */
    function draw(group, sources, color, popup) {
        var found = {lines: [], points: []};
        sources.forEach(function (source) {
            collect(source, found);
        });

        // new layers are created, so as to have the same style and popup for every file type
        var layers = found.lines.map(function (line) {
            var Shape = line instanceof L.Polygon ? L.Polygon : L.Polyline;
            return new Shape(line.getLatLngs(), {color: color, weight: WEIGHT});
        });
        if (!layers.length) {
            layers = found.points.map(function (latlng) {
                return L.circleMarker(latlng, {color: color, radius: 6, fillOpacity: 0.8});
            });
        }

        layers.forEach(function (layer) {
            layer.bindPopup(popup);
            if (layer instanceof L.Polyline) {
                layer.on('mouseover', function () {
                    layer.setStyle({weight: HOVER_WEIGHT}).bringToFront();
                }).on('mouseout', function () {
                    layer.setStyle({weight: WEIGHT});
                });
            }
            group.addLayer(layer);
        });
    }

    // label of the checkbox. The layers control takes HTML and the title is user input
    function createLabel(item, color) {
        var $label = $('<span>', {'class': 'sharemaps-route-label'});
        $('<span>', {'class': 'sharemaps-route-color'}).css('background-color', color).appendTo($label);
        $label.append(document.createTextNode(item.title));
        if (item.distance) {
            $('<small>').text(' ' + item.distance).appendTo($label);
        }
        return $label.prop('outerHTML');
    }

    function init() {
        var $element = $('#sharemaps-owner-map');
        var maps = $element.data('maps') || [];

        var map = L.map($element[0]).fitWorld();
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
        }).addTo(map);
        map.addControl(new L.Control.Fullscreen());

        var control = L.control.layers(null, null, {
            // on small screens the list would hide the map
            collapsed: map.getSize().x < 600,
            sortLayers: false
        }).addTo(map);

        var groups = [];
        var queue = [];
        var failed = [];
        var pending = maps.length;

        maps.forEach(function (item, index) {
            var color = COLORS[index % COLORS.length];
            var group = L.featureGroup().addTo(map);
            var popup = $('<a>', {href: item.url}).text(item.title)[0];

            groups.push(group);
            control.addOverlay(group, createLabel(item, color));
            queue.push({item: item, group: group, color: color, popup: popup});
        });

        // show or hide all the maps at once
        var $toggle = $('<div>', {'class': 'sharemaps-routes-toggle'});
        [['sharemaps:owner_map:all', true], ['sharemaps:owner_map:none', false]].forEach(function (button) {
            $('<button>', {type: 'button', text: i18n.echo(button[0])})
                .on('click', function () {
                    groups.forEach(function (group) {
                        if (button[1]) {
                            map.addLayer(group);
                        }
                        else {
                            map.removeLayer(group);
                        }
                    });
                })
                .appendTo($toggle);
        });
        $(control.getContainer()).find('.leaflet-control-layers-list').prepend($toggle);

        // a long list scrolls inside the map
        var resizeList = function () {
            $(control.getContainer()).find('.leaflet-control-layers-overlays')
                .css('max-height', Math.max(map.getSize().y - 110, 100) + 'px');
        };
        map.on('resize', resizeList);
        resizeList();

        // zoom to all the maps, unless the user has already moved the map
        var moved = false;
        $element.one('mousedown wheel touchstart', function () {
            moved = true;
        });
        var fit = function () {
            var bounds = L.latLngBounds([]);
            groups.forEach(function (group) {
                bounds.extend(group.getBounds());
            });
            if (bounds.isValid() && !moved) {
                map.fitBounds(bounds, {maxZoom: 15});
            }
        };

        var done = function (entry) {
            if (!entry.group.getLayers().length) {
                failed.push(entry.item.title);
            }
            if (--pending === 0) {
                fit();
                if (failed.length) {
                    $('#sharemaps-owner-map-errors')
                        .text(i18n.echo('sharemaps:owner_map:failed') + ' ' + failed.join(', '))
                        .removeClass('hidden');
                }
            }
        };

        var next = function () {
            var entry = queue.shift();
            if (!entry) {
                return;
            }
            var item = entry.item;

            if (item.drawings) {
                try {
                    draw(entry.group, [L.geoJSON(JSON.parse(item.drawings))], entry.color, entry.popup);
                }
                catch (error) {
                    console.warn('Invalid drawings of map', item.url, error);
                }
            }

            var request = item.file ? fetch(item.file, {credentials: 'same-origin'}).then(function (response) {
                if (!response.ok) {
                    throw new Error('HTTP ' + response.status);
                }
                return response.text();
            }).then(function (text) {
                draw(entry.group, parseFile(item.type, text), entry.color, entry.popup);
            }) : Promise.resolve();

            request.catch(function (error) {
                console.warn('Could not load the file of map', item.url, error);
            }).then(function () {
                done(entry);
                next();
            });
        };

        for (var i = 0; i < PARALLEL_LOADS; i++) {
            next();
        }
    }

    jQuery(init);
});
