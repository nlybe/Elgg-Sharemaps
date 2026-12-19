/**
 * Thumbnails of located photos on a map. The photos are provided by other plugins,
 * see the 'map_photos', 'sharemaps' event.
 *
 * A photo which comes with an "action" can have its position changed by the current user:
 * markers are moved by dragging, the others are placed by choosing the photo and clicking the map
 */
define(['jquery', 'elgg/lightbox', 'elgg/Ajax', 'elgg/i18n', 'sm_leaflet_js'], function ($, lightbox, Ajax, i18n) {

    var SIZE = 44;
    var REL = 'sharemaps-photos';
    // above the route line (overlayPane, 400) and below its markers and the drawn shapes and markers (above 420),
    // see sharemaps/markers
    var PANE = 'sharemaps-photos';

    function text(value) {
        return $('<div>').text(value).html();
    }

    return {
        /**
         * @param {L.Map} map
         * @param {Array} photos with lat and long (null when not placed), title, caption, thumb and preview,
         *                       and guid and action when the position can be changed
         */
        add: function (map, photos) {
            if (!photos || !photos.length) {
                return;
            }

            map.createPane(PANE).style.zIndex = 420;

            // the lightbox steps through the links of the document which have the same rel
            var $links = $('<div>', {'class': 'hidden'}).appendTo('body');
            var editing = false;
            var selected = null;
            var entries = [];
            var $unplaced = null;

            var save = function (photo, data) {
                return new Ajax().action(photo.action, {data: $.extend({guid: photo.guid}, data)});
            };

            var removeEntry = function (entry) {
                map.closePopup();
                map.removeLayer(entry.marker);
                entry.link.remove();
                entries.splice(entries.indexOf(entry), 1);
            };

            var addMarker = function (photo) {
                // the lightbox shows the title as HTML and it is user input, so it is escaped
                var $link = $('<a>', {
                    href: photo.preview,
                    rel: REL,
                    title: text(photo.caption || photo.title)
                }).appendTo($links);

                var marker = L.marker([photo.lat, photo.long], {
                    icon: L.icon({
                        iconUrl: photo.thumb,
                        iconSize: [SIZE, SIZE],
                        className: 'sharemaps-photo-marker'
                    }),
                    title: photo.title,
                    alt: photo.title,
                    pane: PANE
                }).addTo(map);

                var entry = {photo: photo, marker: marker, link: $link};
                entries.push(entry);

                marker.on('click', function () {
                    if (editing && photo.action) {
                        var $remove = $('<button>', {type: 'button', 'class': 'elgg-button elgg-button-action'})
                            .text(i18n.echo('sharemaps:photos:remove'))
                            .on('click', function () {
                                save(photo, {clear: 1}).done(function () {
                                    removeEntry(entry);
                                    photo.lat = photo.long = null;
                                    addUnplaced(photo);
                                });
                            });
                        L.popup({offset: [0, -SIZE / 2]}).setLatLng(marker.getLatLng())
                            .setContent($('<div>', {'class': 'sharemaps-photo-edit'}).append($('<div>').text(photo.title), $remove)[0])
                            .openOn(map);
                        return;
                    }

                    // the lightbox is outside the map, so it cannot be seen in full screen
                    if (map.isFullscreen && map.isFullscreen()) {
                        map.toggleFullscreen();
                    }
                    $link.trigger('click');
                });

                marker.on('dragend', function () {
                    // when zoomed out, the world is repeated, so the position can be outside of the valid range
                    var position = marker.getLatLng().wrap();
                    save(photo, {lat: position.lat, long: position.lng}).done(function () {
                        photo.lat = position.lat;
                        photo.long = position.lng;
                    }).fail(function () {
                        marker.setLatLng([photo.lat, photo.long]);
                    });
                });

                if (editing) {
                    marker.dragging.enable();
                }
            };

            var updateUnplaced = function () {
                if ($unplaced) {
                    $unplaced.toggleClass('hidden', !editing || !$unplaced.find('.sharemaps-photo-unplaced').length);
                }
            };

            var addUnplaced = function (photo) {
                if (!$unplaced) {
                    $unplaced = $('<div>', {'class': 'sharemaps-photos-unplaced hidden'})
                        .append($('<p>').text(i18n.echo('sharemaps:photos:unplaced')))
                        .insertAfter($(map.getContainer()));
                }

                $('<img>', {
                    src: photo.thumb,
                    alt: photo.title,
                    title: photo.title,
                    'class': 'sharemaps-photo-unplaced'
                }).on('click', function () {
                    selected = selected && selected.photo === photo ? null : {photo: photo, $img: $(this)};
                    $unplaced.find('img').removeClass('selected');
                    if (selected) {
                        $(this).addClass('selected');
                    }
                    $(map.getContainer()).toggleClass('sharemaps-placing', !!selected);
                }).data('photo', photo).appendTo($unplaced);

                updateUnplaced();
            };

            photos.forEach(function (photo) {
                if (photo.lat !== null) {
                    addMarker(photo);
                }
                else {
                    addUnplaced(photo);
                }
            });

            // place the chosen photo where the map is clicked
            map.on('click', function (event) {
                if (!editing || !selected) {
                    return;
                }

                var chosen = selected;
                var position = event.latlng.wrap();
                save(chosen.photo, {lat: position.lat, long: position.lng}).done(function () {
                    chosen.photo.lat = position.lat;
                    chosen.photo.long = position.lng;
                    chosen.$img.remove();
                    addMarker(chosen.photo);
                    updateUnplaced();
                });
                selected = null;
                $unplaced.find('img').removeClass('selected');
                $(map.getContainer()).removeClass('sharemaps-placing');
            });

            if (photos.some(function (photo) { return photo.action; })) {
                var Toggle = L.Control.extend({
                    options: {position: 'bottomleft'},
                    onAdd: function () {
                        var $button = $('<button>', {type: 'button', 'class': 'sharemaps-photos-toggle'})
                            .text(i18n.echo('sharemaps:photos:edit'))
                            .on('click', function () {
                                editing = !editing;
                                $button.toggleClass('active', editing)
                                    .text(i18n.echo(editing ? 'sharemaps:photos:edit:done' : 'sharemaps:photos:edit'));
                                entries.forEach(function (entry) {
                                    entry.marker.dragging[editing && entry.photo.action ? 'enable' : 'disable']();
                                });
                                if (!editing) {
                                    map.closePopup();
                                    selected = null;
                                    $unplaced && $unplaced.find('img').removeClass('selected');
                                    $(map.getContainer()).removeClass('sharemaps-placing');
                                }
                                updateUnplaced();
                            });
                        L.DomEvent.disableClickPropagation($button[0]);
                        return $button[0];
                    }
                });
                map.addControl(new Toggle());
            }

            lightbox.bind('a[rel="' + REL + '"]', {photo: true, maxWidth: '95%', maxHeight: '95%'}, false);
        }
    };
});
