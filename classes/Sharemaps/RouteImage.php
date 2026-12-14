<?php
/**
 * Elgg Sharemaps plugin
 * @package sharemaps
 */

namespace Sharemaps;

/**
 * Draws the shape of a route on a plain background. It does not depend on Elgg or on map tiles
 */
class RouteImage {

    const SIZE = 400;   // pixels of the produced square image
    const SCALE = 3;    // drawn larger and then resampled, for smooth edges

    const BACKGROUND = [238, 241, 236];
    const LINE = [42, 120, 214];
    const START = [46, 160, 67];
    const END = [214, 61, 46];

    /**
     * @var array lines of the route, each one a list of [longitude, latitude]
     */
    protected $lines = [];

    /**
     * @var array single points, drawn only if there are no lines
     */
    protected $points = [];

    /**
     * Add the tracks, routes, lines and points of a GPX or KML file
     *
     * @param string $path file to read
     *
     * @return void
     */
    public function addFile(string $path): void {
        $previous = libxml_use_internal_errors(true);

        $reader = new \XMLReader();
        if ($reader->open($path, null, LIBXML_NONET)) {
            $line = [];
            $in_point = false;
            while ($reader->read()) {
                $name = $reader->localName;
                if (in_array($name, ['trkseg', 'rte', 'LineString', 'LinearRing', 'Track'])) {
                    // start or end of a line
                    $this->addLine($line);
                    $line = [];
                    continue;
                }
                if ($name === 'Point') {
                    $in_point = $reader->nodeType === \XMLReader::ELEMENT && !$reader->isEmptyElement;
                    continue;
                }
                if ($reader->nodeType !== \XMLReader::ELEMENT) {
                    continue;
                }

                if ($name === 'trkpt' || $name === 'rtept' || $name === 'wpt') {
                    $position = $this->position($reader->getAttribute('lon'), $reader->getAttribute('lat'));
                    if ($position === null) {
                        continue;
                    }
                    if ($name === 'wpt') {
                        $this->points[] = $position;
                    }
                    else {
                        $line[] = $position;
                    }
                }
                else if ($name === 'coordinates') {
                    // KML: "lon,lat[,ele]" separated by spaces
                    foreach (preg_split('/\s+/', trim($reader->readString())) as $tuple) {
                        $parts = explode(',', $tuple);
                        $position = $this->position($parts[0] ?? null, $parts[1] ?? null);
                        if ($position === null) {
                            continue;
                        }
                        if ($in_point) {
                            $this->points[] = $position;
                        }
                        else {
                            $line[] = $position;
                        }
                    }
                }
                else if ($name === 'coord') {
                    // KML gx:Track: "lon lat ele"
                    $parts = preg_split('/\s+/', trim($reader->readString()));
                    $position = $this->position($parts[0] ?? null, $parts[1] ?? null);
                    if ($position !== null) {
                        $line[] = $position;
                    }
                }
            }
            $this->addLine($line);
            $reader->close();
        }

        libxml_clear_errors();
        libxml_use_internal_errors($previous);
    }

    /**
     * Add the shapes drawn on the map
     *
     * @param string $json GeoJSON, as stored in the map_objects metadata
     *
     * @return void
     */
    public function addGeoJson(string $json): void {
        $data = json_decode($json, true);
        foreach ((array) ($data['features'] ?? []) as $feature) {
            $geometry = $feature['geometry'] ?? [];
            $coordinates = $geometry['coordinates'] ?? null;
            if (!is_array($coordinates)) {
                continue;
            }

            switch ($geometry['type'] ?? '') {
                case 'Point':
                    $position = $this->position($coordinates[0] ?? null, $coordinates[1] ?? null);
                    if ($position !== null) {
                        $this->points[] = $position;
                    }
                    break;
                case 'LineString':
                    $this->addPositions($coordinates);
                    break;
                case 'Polygon':
                case 'MultiLineString':
                    foreach ($coordinates as $ring) {
                        $this->addPositions((array) $ring);
                    }
                    break;
            }
        }
    }

    /**
     * Write the image of the added shapes
     *
     * @param string $path PNG file to create
     *
     * @return bool false if there is nothing to draw
     */
    public function save(string $path): bool {
        $lines = $this->lines;
        $points = $lines ? [] : $this->points;
        if (!$lines && !$points) {
            return false;
        }

        $all = $points;
        foreach ($lines as $line) {
            foreach ($line as $position) {
                $all[] = $position;
            }
        }

        $xs = array_column($all, 0);
        $ys = array_column($all, 1);
        $size = self::SIZE * self::SCALE;
        $margin = $size * 0.13;
        $span = max(max($xs) - min($xs), max($ys) - min($ys));
        $zoom = $span > 0 ? ($size - 2 * $margin) / $span : 0;
        $center_x = (max($xs) + min($xs)) / 2;
        $center_y = (max($ys) + min($ys)) / 2;

        $pixel = function (array $position) use ($size, $zoom, $center_x, $center_y) {
            return [
                (int) round($size / 2 + ($position[0] - $center_x) * $zoom),
                (int) round($size / 2 - ($position[1] - $center_y) * $zoom),
            ];
        };

        $image = imagecreatetruecolor($size, $size);
        imagefill($image, 0, 0, imagecolorallocate($image, ...self::BACKGROUND));
        $line_color = imagecolorallocate($image, ...self::LINE);
        $width = (int) ($size * 0.045);

        foreach ($lines as $line) {
            $last = $pixel($line[0]);
            imagefilledellipse($image, $last[0], $last[1], $width, $width, $line_color);
            $count = count($line);
            for ($i = 1; $i < $count; $i++) {
                $next = $pixel($line[$i]);
                $length = hypot($next[0] - $last[0], $next[1] - $last[1]);
                // tracks have thousands of points, most of them on the same pixels
                if ($length < $width / 8 && $i < $count - 1) {
                    continue;
                }
                if ($length > 0) {
                    $dx = (int) round(($last[1] - $next[1]) / $length * $width / 2);
                    $dy = (int) round(($next[0] - $last[0]) / $length * $width / 2);
                    imagefilledpolygon($image, [
                        $last[0] + $dx, $last[1] + $dy,
                        $next[0] + $dx, $next[1] + $dy,
                        $next[0] - $dx, $next[1] - $dy,
                        $last[0] - $dx, $last[1] - $dy,
                    ], $line_color);
                    imagefilledellipse($image, $next[0], $next[1], $width, $width, $line_color);
                }
                $last = $next;
            }
        }

        $dot = function (array $position, array $rgb) use ($image, $pixel, $width) {
            [$x, $y] = $pixel($position);
            $white = imagecolorallocate($image, 255, 255, 255);
            imagefilledellipse($image, $x, $y, (int) ($width * 2.4), (int) ($width * 2.4), $white);
            imagefilledellipse($image, $x, $y, (int) ($width * 1.8), (int) ($width * 1.8), imagecolorallocate($image, ...$rgb));
        };

        if ($lines) {
            // the start is drawn last, to stay visible when the route is a loop
            $last_line = $lines[count($lines) - 1];
            $dot($last_line[count($last_line) - 1], self::END);
            $dot($lines[0][0], self::START);
        }
        else {
            foreach ($points as $position) {
                $dot($position, self::LINE);
            }
        }

        $result = imagecreatetruecolor(self::SIZE, self::SIZE);
        imagecopyresampled($result, $image, 0, 0, 0, 0, self::SIZE, self::SIZE, $size, $size);

        return imagepng($result, $path);
    }

    /**
     * Add a line given as a list of GeoJSON positions
     */
    protected function addPositions(array $coordinates): void {
        $line = [];
        foreach ($coordinates as $pair) {
            $position = $this->position($pair[0] ?? null, $pair[1] ?? null);
            if ($position !== null) {
                $line[] = $position;
            }
        }
        $this->addLine($line);
    }

    /**
     * Add a line. A line needs at least two positions
     */
    protected function addLine(array $line): void {
        if (count($line) > 1) {
            $this->lines[] = $line;
        }
    }

    /**
     * Project a coordinate to Web Mercator, as in the map
     *
     * @return array|null [x, y] in degrees, null if the values are not a coordinate
     */
    protected function position($longitude, $latitude): ?array {
        if (!is_numeric($longitude) || !is_numeric($latitude) || abs($longitude) > 180 || abs($latitude) > 85) {
            return null;
        }

        return [(float) $longitude, rad2deg(log(tan(M_PI_4 + deg2rad((float) $latitude) / 2)))];
    }
}
