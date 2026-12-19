/**
 * Elevation profile of a route: elevation over the distance travelled
 */
define(['jquery', 'elgg/i18n', 'sm_leaflet_js'], function ($, i18n) {

    var HEIGHT = 180;
    var MARGIN = {top: 10, right: 12, bottom: 22, left: 48};
    var MAX_POINTS = 600;

    function tags(node, name) {
        return Array.prototype.slice.call(node.getElementsByTagName(name));
    }

    function point(lat, lng, ele) {
        return {lat: parseFloat(lat), lng: parseFloat(lng), ele: parseFloat(ele)};
    }

    /**
     * The lines of a GPX file: its track segments, or its routes if it has no track
     */
    function gpxLines(xml) {
        var lines = tags(xml, 'trkseg').map(function (segment) {
            return tags(segment, 'trkpt');
        });
        if (!lines.length) {
            lines = tags(xml, 'rte').map(function (route) {
                return tags(route, 'rtept');
            });
        }

        return lines.map(function (line) {
            return line.map(function (el) {
                var ele = el.getElementsByTagName('ele')[0];
                return point(el.getAttribute('lat'), el.getAttribute('lon'), ele ? ele.textContent : NaN);
            });
        });
    }

    /**
     * The lines of a KML file: LineString and gx:Track elements
     */
    function kmlLines(xml) {
        var lines = tags(xml, 'LineString').map(function (line) {
            var coordinates = line.getElementsByTagName('coordinates')[0];
            var text = coordinates ? coordinates.textContent.trim() : '';
            return text.split(/\s+/).map(function (tuple) {
                var values = tuple.split(',');
                return point(values[1], values[0], values[2]);
            });
        });

        return lines.concat(tags(xml, 'gx:Track').map(function (track) {
            return tags(track, 'gx:coord').map(function (coord) {
                var values = coord.textContent.trim().split(/\s+/);
                return point(values[1], values[0], values[2]);
            });
        }));
    }

    /**
     * Points with elevation, each one with its distance in meters from the start.
     * The gaps between lines do not count as distance
     */
    function toProfile(lines) {
        var profile = [];
        var distance = 0;
        lines.forEach(function (line) {
            var previous = null;
            line.forEach(function (p) {
                if (!isFinite(p.lat) || !isFinite(p.lng)) {
                    return;
                }
                if (previous) {
                    distance += L.latLng(previous.lat, previous.lng).distanceTo(L.latLng(p.lat, p.lng));
                }
                previous = p;
                if (isFinite(p.ele)) {
                    p.distance = distance;
                    profile.push(p);
                }
            });
        });
        return profile;
    }

    // keep the lowest and highest point of each group, so peaks are not lost
    function downsample(points) {
        if (points.length <= MAX_POINTS) {
            return points;
        }
        var size = Math.ceil(points.length / (MAX_POINTS / 2));
        var result = [points[0]];
        for (var i = 0; i < points.length; i += size) {
            var group = points.slice(i, i + size);
            var min = group[0], max = group[0];
            group.forEach(function (p) {
                if (p.ele < min.ele) {
                    min = p;
                }
                if (p.ele > max.ele) {
                    max = p;
                }
            });
            (min.distance < max.distance ? [min, max] : [max, min]).forEach(function (p) {
                if (p !== result[result.length - 1]) {
                    result.push(p);
                }
            });
        }
        if (result[result.length - 1] !== points[points.length - 1]) {
            result.push(points[points.length - 1]);
        }
        return result;
    }

    // a round step which gives about "count" ticks over the range
    function niceStep(range, count) {
        var raw = range / count;
        var magnitude = Math.pow(10, Math.floor(Math.log10(raw)));
        return [1, 2, 5, 10].map(function (m) {
            return m * magnitude;
        }).filter(function (step) {
            return step >= raw;
        })[0];
    }

    function svg(name, attributes, parent) {
        var el = document.createElementNS('http://www.w3.org/2000/svg', name);
        Object.keys(attributes).forEach(function (key) {
            el.setAttribute(key, attributes[key]);
        });
        if (parent) {
            parent.appendChild(el);
        }
        return el;
    }

    function draw($plot, points, map) {
        var width = $plot.width();
        if (!width) {
            return;
        }
        var innerWidth = width - MARGIN.left - MARGIN.right;
        var bottom = HEIGHT - MARGIN.bottom;
        var total = points[points.length - 1].distance;

        var elevations = points.map(function (p) {
            return p.ele;
        });
        var min = Math.min.apply(null, elevations);
        var max = Math.max.apply(null, elevations);
        // a minimum range, so that a flat route does not look mountainous
        var step = niceStep(Math.max(max - min, 50), 4);
        var low = Math.floor(min / step) * step;
        var high = Math.max(Math.ceil(max / step) * step, low + step);

        function x(distance) {
            return MARGIN.left + (distance / total) * innerWidth;
        }
        function y(ele) {
            return bottom - ((ele - low) / (high - low)) * (bottom - MARGIN.top);
        }

        $plot.empty();
        var root = svg('svg', {width: width, height: HEIGHT, role: 'img', 'aria-label': i18n.echo('sharemaps:elevation:title')}, $plot[0]);

        for (var ele = low; ele <= high + step / 2; ele += step) {
            svg('line', {x1: MARGIN.left, x2: width - MARGIN.right, y1: y(ele), y2: y(ele), 'class': 'sharemaps-elevation-grid'}, root);
            svg('text', {x: MARGIN.left - 6, y: y(ele) + 4, 'text-anchor': 'end'}, root).textContent = Math.round(ele) + ' m';
        }

        var km = total / 1000;
        var kmStep = niceStep(km, Math.max(2, Math.floor(innerWidth / 90)));
        for (var tick = 0; tick <= km; tick += kmStep) {
            svg('text', {x: x(tick * 1000), y: HEIGHT - 6, 'text-anchor': tick ? 'middle' : 'start'}, root)
                .textContent = parseFloat(tick.toFixed(2)) + ' km';
        }

        var line = points.map(function (p, i) {
            return (i ? 'L' : 'M') + x(p.distance).toFixed(1) + ' ' + y(p.ele).toFixed(1);
        }).join('');
        svg('path', {d: line + 'L' + x(total) + ' ' + bottom + 'L' + x(points[0].distance) + ' ' + bottom + 'Z', 'class': 'sharemaps-elevation-area'}, root);
        svg('path', {d: line, 'class': 'sharemaps-elevation-line'}, root);

        // crosshair, tooltip and the matching position on the map
        var cursor = svg('line', {y1: MARGIN.top, y2: bottom, 'class': 'sharemaps-elevation-cursor'}, root);
        var dot = svg('circle', {r: 4, 'class': 'sharemaps-elevation-dot'}, root);
        var $tooltip = $('<div>', {'class': 'sharemaps-elevation-tooltip'}).appendTo($plot);
        var marker = L.circleMarker([points[0].lat, points[0].lng], {
            radius: 7, color: '#fff', weight: 2, fillColor: '#2a78d6', fillOpacity: 1, interactive: false, pane: 'markerPane'
        });

        function hide() {
            $(cursor).add(dot).add($tooltip).hide();
            marker.remove();
        }

        function show(p) {
            var px = x(p.distance);
            var py = y(p.ele);
            $(cursor).attr({x1: px, x2: px}).show();
            $(dot).attr({cx: px, cy: py}).show();
            $tooltip.text(Math.round(p.ele) + ' m · ' + (p.distance / 1000).toFixed(1) + ' km').show();
            var half = $tooltip.outerWidth() / 2;
            $tooltip.css('left', Math.min(Math.max(px, half), width - half));
            marker.setLatLng([p.lat, p.lng]).addTo(map);
        }

        hide();
        $(root).on('pointermove pointerdown', function (e) {
            var distance = (e.clientX - root.getBoundingClientRect().left - MARGIN.left) / innerWidth * total;
            var nearest = points.reduce(function (a, b) {
                return Math.abs(b.distance - distance) < Math.abs(a.distance - distance) ? b : a;
            });
            show(nearest);
        }).on('pointerleave', hide);

        return hide;
    }

    return {
        /**
         * Show the elevation profile of a map file. Nothing is shown if the file
         * has no elevation data
         *
         * @param {L.Map} map
         * @param {Document} xml the parsed GPX or KML file
         * @param {string} type "gpx" or "kml"
         */
        show: function (map, xml, type) {
            var $container = $('#sharemaps-elevation');
            if (!$container.length || !xml) {
                return;
            }

            var points = toProfile(type === 'kml' ? kmlLines(xml) : gpxLines(xml));
            // many KML files have 0 as altitude of every point, which means "no data"
            var hasData = points.some(function (p) {
                return p.ele !== 0;
            });
            if (points.length < 2 || !hasData || !points[points.length - 1].distance) {
                return;
            }
            points = downsample(points);

            var $plot = $container.find('.sharemaps-elevation-plot');
            $container.show();
            var hide = draw($plot, points, map);

            var width = $plot.width();
            $(window).on('resize.sharemapsElevation', function () {
                if ($plot.width() !== width) {
                    width = $plot.width();
                    if (hide) {
                        hide();
                    }
                    hide = draw($plot, points, map);
                }
            });
        }
    };
});
