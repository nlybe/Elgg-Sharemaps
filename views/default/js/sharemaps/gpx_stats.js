define(['elgg/Ajax'], function (Ajax) {

    /**
     * Get the statistics of a loaded GPX file
     *
     * @param {L.GPX} gpx
     * @param {Document} xml the parsed GPX file
     */
    function collect(gpx, xml) {
        var stats = {
            distance: gpx.get_distance(),
            total_time: gpx.get_total_time() / 1000,
            moving_time: gpx.get_moving_time() / 1000,
            moving_speed: gpx.get_moving_speed(),
            max_speed: gpx.get_speed_max(),
            heart_rate: gpx.get_average_hr(),
            cadence: gpx.get_average_cadence(),
            temperature: gpx.get_average_temp()
        };

        // values which the file has no data for come out as 0, NaN or Infinity
        Object.keys(stats).forEach(function (name) {
            if (!isFinite(stats[name]) || (stats[name] === 0 && name !== 'temperature')) {
                delete stats[name];
            }
        });

        // without elevation data the library returns meaningless values
        if (xml.getElementsByTagName('ele').length) {
            var elevation = {
                elevation_gain: gpx.get_elevation_gain(),
                elevation_loss: gpx.get_elevation_loss(),
                elevation_min: gpx.get_elevation_min(),
                elevation_max: gpx.get_elevation_max()
            };
            Object.keys(elevation).forEach(function (name) {
                if (typeof elevation[name] === 'number' && isFinite(elevation[name])) {
                    stats[name] = elevation[name];
                }
            });
        }

        return stats;
    }

    return {
        collect: collect,

        /**
         * Calculate and store the statistics of the GPX file of a map
         */
        save: function (guid, gpx, xml) {
            new Ajax().action('sharemaps/stats', {
                data: {guid: guid, stats: collect(gpx, xml)}
            });
        }
    };
});
