<?php
/**
 * Elgg Sharemaps plugin
 * @package sharemaps
 */

namespace Sharemaps;

/**
 * Builds a GPX document out of the file of a map and the changes made on the map.
 * It does not depend on Elgg
 */
class GpxExport {

    const NS = 'http://www.topografix.com/GPX/1/1';

    /**
     * Garmin symbol names of the marker icons of js/sharemaps/markers.js. The default icon has none
     */
    const SYMBOLS = [
        'motorcycle' => 'Motorcycle',
        'flag' => 'Flag, Blue',
        'flag-checkered' => 'Flag, Red',
        'camera' => 'Scenic Area',
        'gas-pump' => 'Gas Station',
        'utensils' => 'Restaurant',
        'coffee' => 'Fast Food',
        'bed' => 'Lodging',
        'campground' => 'Campground',
        'parking' => 'Parking Area',
        'wrench' => 'Car Repair',
        'mountain' => 'Summit',
        'water' => 'Drinking Water',
        'tree' => 'Park',
        'umbrella-beach' => 'Beach',
        'monument' => 'Museum',
        'church' => 'Church',
        'home' => 'Residence',
        'star' => 'Pin, Blue',
        'info' => 'Information',
        'exclamation-triangle' => 'Skull and Crossbones',
    ];

    // elements of a waypoint, in the order required by the GPX schema (1.0 and 1.1)
    const WPT_ORDER = [
        'ele', 'time', 'magvar', 'geoidheight', 'name', 'cmt', 'desc', 'src', 'url', 'urlname', 'link', 'sym',
        'type', 'fix', 'sat', 'hdop', 'vdop', 'pdop', 'ageofdgpsdata', 'dgpsid', 'extensions',
    ];

    /**
     * @var \DOMDocument
     */
    protected $doc;

    /**
     * @var \DOMElement the <gpx> element
     */
    protected $root;

    /**
     * Start with an empty document
     *
     * @param string $title name of the map
     */
    public function __construct(string $title = '') {
        $this->doc = new \DOMDocument('1.0', 'UTF-8');
        $this->doc->formatOutput = true;
        $this->root = $this->doc->appendChild($this->doc->createElementNS(self::NS, 'gpx'));
        $this->root->setAttribute('version', '1.1');
        $this->root->setAttribute('creator', 'ShareMaps');

        if ($title !== '') {
            $metadata = $this->append($this->root, 'metadata');
            $this->append($metadata, 'name', $title);
        }
    }

    /**
     * Use the file of the map as the base of the document. A GPX file is kept as it is,
     * the placemarks of a KML or KMZ file are converted. Call it before the other methods
     *
     * @param string $path file to read
     *
     * @return bool false if the file cannot be read as a map
     */
    public function addFile(string $path): bool {
        $xml = $this->load($path);
        if ($xml === null) {
            return false;
        }

        switch ($xml->documentElement->localName) {
            case 'gpx':
                $this->doc = $xml;
                // otherwise non latin characters of the changes are written as numbers
                $this->doc->encoding = 'UTF-8';
                $this->doc->formatOutput = true;
                $this->root = $xml->documentElement;
                return true;
            case 'kml':
                $this->addKml($xml);
                return true;
        }

        return false;
    }

    /**
     * Apply the changes of the user to the points of the file
     *
     * @param string $json the route_markers metadata: label and icon by "lat,lon" of the point
     *
     * @return void
     */
    public function applyRouteMarkers(string $json): void {
        $changes = json_decode($json, true);
        if (!is_array($changes) || !$changes) {
            return;
        }

        foreach ($this->children($this->root, 'wpt') as $wpt) {
            // the same key as pointKey() of js/sharemaps/markers.js
            $key = sprintf('%.6F,%.6F', (float) $wpt->getAttribute('lat'), (float) $wpt->getAttribute('lon'));
            if (!is_array($changes[$key] ?? null)) {
                continue;
            }

            $label = $this->text($changes[$key]['popupContent'] ?? null);
            if ($label !== '') {
                $this->setChild($wpt, 'name', $label);
            }

            $symbol = $this->symbol($changes[$key]['markerIcon'] ?? null);
            if ($symbol !== null) {
                $this->setChild($wpt, 'sym', $symbol);
            }
        }
    }

    /**
     * Add the shapes drawn on the map: markers as waypoints, lines and areas as tracks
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
            $name = $this->text($feature['properties']['popupContent'] ?? null);

            switch ($geometry['type'] ?? '') {
                case 'Point':
                    $this->addWaypoint($coordinates, $name, '', $this->symbol($feature['properties']['markerIcon'] ?? null));
                    break;
                case 'LineString':
                    $this->addTrack([$coordinates], $name);
                    break;
                case 'Polygon':
                case 'MultiLineString':
                    // the rings of a polygon are closed, so they are drawn as they are
                    $this->addTrack($coordinates, $name);
                    break;
            }
        }
    }

    /**
     * @return string the GPX document
     */
    public function getXml(): string {
        return $this->doc->saveXML();
    }

    /**
     * Parse a map file. A KMZ file is a zip archive which contains a KML file
     */
    protected function load(string $path): ?\DOMDocument {
        $content = is_file($path) ? file_get_contents($path) : false;
        if ($content !== false && str_starts_with($content, "PK") && class_exists(\ZipArchive::class)) {
            $content = false;
            $zip = new \ZipArchive();
            if ($zip->open($path) === true) {
                for ($i = 0; $i < $zip->numFiles; $i++) {
                    if (str_ends_with(strtolower((string) $zip->getNameIndex($i)), '.kml')) {
                        $content = $zip->getFromIndex($i);
                        break;
                    }
                }
                $zip->close();
            }
        }
        if ($content === false) {
            return null;
        }

        // blank lines before the XML declaration are a common error of exported files
        $content = preg_replace('/^(\xEF\xBB\xBF)?\s+/', '', $content);
        if ($content === '') {
            return null;
        }

        $previous = libxml_use_internal_errors(true);
        $doc = new \DOMDocument();
        // formatting of the output needs the blank nodes to be dropped
        $doc->preserveWhiteSpace = false;
        $loaded = $doc->loadXML($content, LIBXML_NONET);
        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        return $loaded && $doc->documentElement ? $doc : null;
    }

    /**
     * Convert the placemarks of a KML document
     */
    protected function addKml(\DOMDocument $kml): void {
        $xpath = new \DOMXPath($kml);
        foreach ($xpath->query('//*[local-name()="Placemark"]') as $placemark) {
            $name = trim((string) $xpath->evaluate('string(*[local-name()="name"])', $placemark));
            $description = trim((string) $xpath->evaluate('string(*[local-name()="description"])', $placemark));

            foreach ($xpath->query('.//*[local-name()="Point"]/*[local-name()="coordinates"]', $placemark) as $node) {
                foreach ($this->positions($node->textContent) as $position) {
                    $this->addWaypoint($position, $name, $description);
                }
            }

            $segments = [];
            $query = './/*[local-name()="LineString" or local-name()="LinearRing"]/*[local-name()="coordinates"]';
            foreach ($xpath->query($query, $placemark) as $node) {
                $segments[] = $this->positions($node->textContent);
            }

            // gx:Track has a list of times and a list of "lon lat ele"
            foreach ($xpath->query('.//*[local-name()="Track"]', $placemark) as $track) {
                $times = $xpath->query('*[local-name()="when"]', $track);
                $segment = [];
                foreach ($xpath->query('*[local-name()="coord"]', $track) as $i => $node) {
                    $position = preg_split('/\s+/', trim($node->textContent));
                    $position[3] = $times->item($i) ? trim($times->item($i)->textContent) : null;
                    $segment[] = $position;
                }
                $segments[] = $segment;
            }

            $this->addTrack($segments, $name, $description);
        }
    }

    /**
     * @return array positions of KML coordinates: "lon,lat[,ele]" separated by spaces
     */
    protected function positions(string $coordinates): array {
        $positions = [];
        foreach (preg_split('/\s+/', trim($coordinates)) as $tuple) {
            $positions[] = explode(',', $tuple);
        }

        return $positions;
    }

    /**
     * @param array $position [lon, lat, ele, time], as in GeoJSON
     */
    protected function addWaypoint(array $position, string $name, string $description = '', ?string $symbol = null): void {
        $wpt = $this->point('wpt', $position);
        if (!$wpt) {
            return;
        }

        if ($name !== '') {
            $this->setChild($wpt, 'name', $name);
        }
        if ($description !== '') {
            $this->setChild($wpt, 'desc', $description);
        }
        if ($symbol !== null) {
            $this->setChild($wpt, 'sym', $symbol);
        }

        // waypoints come before routes and tracks
        $this->insertBefore($this->root, $wpt, ['rte', 'trk', 'extensions']);
    }

    /**
     * @param array $segments lists of positions, see addWaypoint()
     */
    protected function addTrack(array $segments, string $name, string $description = ''): void {
        $trk = $this->create('trk');
        if ($name !== '') {
            $this->append($trk, 'name', $name);
        }
        if ($description !== '') {
            $this->append($trk, 'desc', $description);
        }

        $empty = true;
        foreach ($segments as $segment) {
            $trkseg = $this->create('trkseg');
            foreach ((array) $segment as $position) {
                $trkpt = $this->point('trkpt', (array) $position);
                if ($trkpt) {
                    $trkseg->appendChild($trkpt);
                }
            }
            if ($trkseg->firstChild) {
                $trk->appendChild($trkseg);
                $empty = false;
            }
        }

        if (!$empty) {
            $this->insertBefore($this->root, $trk, ['extensions']);
        }
    }

    /**
     * @return \DOMElement|null null if the values are not a coordinate
     */
    protected function point(string $tag, array $position): ?\DOMElement {
        $lon = $position[0] ?? null;
        $lat = $position[1] ?? null;
        if (!is_numeric($lon) || !is_numeric($lat) || abs($lon) > 180 || abs($lat) > 90) {
            return null;
        }

        $point = $this->create($tag);
        $point->setAttribute('lat', (string) (float) $lat);
        $point->setAttribute('lon', (string) (float) $lon);
        if (is_numeric($position[2] ?? null)) {
            $this->append($point, 'ele', (string) (float) $position[2]);
        }
        if (!empty($position[3])) {
            $this->append($point, 'time', (string) $position[3]);
        }

        return $point;
    }

    // new elements get the namespace of the document, which may be GPX 1.0 or none
    protected function create(string $tag): \DOMElement {
        $namespace = $this->root->namespaceURI;

        return $namespace ? $this->doc->createElementNS($namespace, $tag) : $this->doc->createElement($tag);
    }

    protected function append(\DOMElement $parent, string $tag, ?string $value = null): \DOMElement {
        $element = $parent->appendChild($this->create($tag));
        if ($value !== null) {
            $element->appendChild($this->doc->createTextNode($value));
        }

        return $element;
    }

    /**
     * @return \DOMElement[] direct children with the given name
     */
    protected function children(\DOMElement $parent, string $tag): array {
        $children = [];
        foreach ($parent->childNodes as $child) {
            if ($child instanceof \DOMElement && $child->localName === $tag) {
                $children[] = $child;
            }
        }

        return $children;
    }

    // insert before the first child having one of the given names, or at the end
    protected function insertBefore(\DOMElement $parent, \DOMElement $element, array $names): void {
        foreach ($parent->childNodes as $child) {
            if ($child instanceof \DOMElement && in_array($child->localName, $names)) {
                $parent->insertBefore($element, $child);
                return;
            }
        }
        $parent->appendChild($element);
    }

    // set the value of a child of a waypoint, keeping the order of the schema
    protected function setChild(\DOMElement $wpt, string $tag, string $value): void {
        $element = $this->children($wpt, $tag)[0] ?? null;
        if (!$element) {
            $element = $this->create($tag);
            $this->insertBefore($wpt, $element, array_slice(self::WPT_ORDER, array_search($tag, self::WPT_ORDER) + 1));
        }
        $element->textContent = '';
        $element->appendChild($this->doc->createTextNode($value));
    }

    protected function symbol($icon): ?string {
        return is_string($icon) ? (self::SYMBOLS[$icon] ?? null) : null;
    }

    // a user value as text which is allowed in XML
    protected function text($value): string {
        if (!is_string($value)) {
            return '';
        }

        return trim((string) preg_replace('/[^\x{9}\x{A}\x{D}\x{20}-\x{D7FF}\x{E000}-\x{FFFD}\x{10000}-\x{10FFFF}]/u', '', $value));
    }
}
