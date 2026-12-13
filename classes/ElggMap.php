<?php
/**
 * Elgg Sharemaps plugin
 * @package sharemaps 
 */

class ElggMap extends ElggFile {
    const SUBTYPE = "sharemaps";

    /**
     * Statistics of a GPX file, each one stored as metadata "gpx_<name>".
     * Units: meters, seconds, km/h, bpm, rpm, degrees Celsius
     */
    const GPX_STATS = [
        'distance',
        'total_time',
        'moving_time',
        'moving_speed',
        'max_speed',
        'elevation_gain',
        'elevation_loss',
        'elevation_min',
        'elevation_max',
        'heart_rate',
        'cadence',
        'temperature',
    ];
    
    protected $meta_defaults = array(
        "title" => NULL,
        "description" => NULL,
        "tags"  => NULL,
        "comments_on" => NULL,
    ); 
    
    protected function initializeAttributes() {
        parent::initializeAttributes();

        $this->attributes["subtype"] = self::SUBTYPE;
    }
    
    public function __construct($guid = null) {
        if ($guid && !is_object($guid)) {
            $guid = get_entity_as_row($guid);
        }		

        parent::__construct($guid);
    }

    /**
     * Can a user comment on this sharemap post?
     *
     * @see ElggObject::canComment()
     *
     * @param int  $user_guid User guid (default is logged in user)
     * @param bool $default   Default permission
     *
     * @return bool
     */
    public function canComment($user_guid = 0, $default = null): bool {        
        $result = parent::canComment($user_guid, $default);
		if ($result == false) {
			return $result;
		}

		if ($this->comments_on === 'Off') {
            return false;
        }

        return true;
    }  
    
    /**
     * Get the filetype of this map
     *
     * @return string
     */
    public function getMapType() {    
        $allowed_map_types = ['gpx', 'kml'];
        
        $mapfile = $this->getFilenameOnFilestore();
        foreach ($allowed_map_types as $ft) {
            if (strripos($mapfile, ".{$ft}") !== false) {
                return $ft;
            }    
        }

        return false;
    }  

    /**
     * Store the statistics of the GPX file. Statistics which are not given are removed
     *
     * @param array $stats values by statistic name, see self::GPX_STATS
     *
     * @return void
     */
    public function setGpxStats(array $stats = []): void {
        foreach (self::GPX_STATS as $name) {
            $value = $stats[$name] ?? null;
            $this->{"gpx_{$name}"} = is_numeric($value) ? (float) $value : null;
        }
    }

    /**
     * Get the stored statistics of the GPX file
     *
     * @return array values by statistic name
     */
    public function getGpxStats(): array {
        $stats = [];
        foreach (self::GPX_STATS as $name) {
            $value = $this->{"gpx_{$name}"};
            if (is_numeric($value)) {
                $stats[$name] = (float) $value;
            }
        }

        return $stats;
    }
}

