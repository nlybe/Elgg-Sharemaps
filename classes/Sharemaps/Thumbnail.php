<?php
/**
 * Elgg Sharemaps plugin
 * @package sharemaps
 */

namespace Sharemaps;

/**
 * Thumbnail of a map, as shown in lists
 */
class Thumbnail {

    const TYPE_ROUTE = 'route';     // shape of the route, saved as the icon of the map
    const TYPE_ICON = 'icon';       // Font Awesome icon on a colored tile
    const TYPE_AVATAR = 'avatar';   // profile picture of the owner

    const TYPES = [self::TYPE_ROUTE, self::TYPE_ICON, self::TYPE_AVATAR];

    // activities, each one with its Font Awesome icon. Those without one have
    // an own drawing in graphics/thumbnails
    const ICONS = [
        'motorcycle' => 'motorcycle',
        'hiking' => 'hiking',
        'running' => 'running',
        'cycling' => 'biking',
        'road-cycling' => '',
        'mountain-biking' => '',
        'gravel-riding' => 'bicycle',
        'enduro-biking' => '',
        'car-riding' => 'car',
    ];
    const COLORS = [
        'blue', 'darkblue', 'cadetblue', 'green', 'darkgreen', 'orange',
        'red', 'darkred', 'purple', 'darkpurple', 'gray', 'black',
    ];

    const DEFAULT_ICON = 'motorcycle';
    const DEFAULT_COLOR = 'blue';

    /**
     * Get the type of thumbnail of a map. Maps which have no own choice (created before
     * this feature) show the avatar, unless the settings apply the route shape to all maps
     *
     * @param \ElggMap $entity the map
     *
     * @return string one of self::TYPES
     */
    public static function getType(\ElggMap $entity): string {
        if (in_array($entity->thumbnail_type, self::TYPES)) {
            return $entity->thumbnail_type;
        }

        return SharemapsOptions::isRouteThumbnailForAll() ? self::TYPE_ROUTE : self::TYPE_AVATAR;
    }

    /**
     * Create again the icon of a map, after its file, drawings or thumbnail type changed
     *
     * @param \ElggMap $entity saved map
     *
     * @return void
     */
    public static function refresh(\ElggMap $entity): void {
        $entity->deleteIcon();
        unset($entity->thumbnail_empty);

        if (self::getType($entity) === self::TYPE_ROUTE) {
            self::generate($entity);
        }
    }

    /**
     * Create the icon of a map out of the shape of its route
     *
     * @param \ElggMap $entity saved map
     *
     * @return bool
     */
    public static function generate(\ElggMap $entity): bool {
        $image = new RouteImage();

        $file = $entity->getMapType() ? $entity->getFilenameOnFilestore() : null;
        if ($file && is_readable($file)) {
            $image->addFile($file);
        }
        $image->addGeoJson((string) $entity->map_objects);

        $temp = new \ElggTempFile();
        $temp->setFilename(uniqid('sharemaps', true) . '.png');
        $temp->open('write');
        $temp->close();

        $result = $image->save($temp->getFilenameOnFilestore())
            && $entity->saveIconFromLocalFile($temp->getFilenameOnFilestore());
        $temp->delete();

        if (!$result) {
            // do not try again on every list, until the map changes
            $entity->thumbnail_empty = 1;
        }

        return $result;
    }

    /**
     * Get the icon of an activity
     *
     * @param string $activity one of the keys of self::ICONS
     *
     * @return string HTML
     */
    public static function viewIcon(string $activity): string {
        if (self::ICONS[$activity] !== '') {
            return elgg_view_icon(self::ICONS[$activity]);
        }

        return elgg_view("sharemaps/icons/thumbnails/{$activity}.svg");
    }

    /**
     * Get the tile of a map which uses an icon as thumbnail
     *
     * @param \ElggMap $entity the map
     * @param string   $size   icon size, e.g. small
     *
     * @return string HTML
     */
    public static function viewTile(\ElggMap $entity, string $size): string {
        $icon = isset(self::ICONS[$entity->thumbnail_icon]) ? $entity->thumbnail_icon : self::DEFAULT_ICON;
        $color = in_array($entity->thumbnail_color, self::COLORS) ? $entity->thumbnail_color : self::DEFAULT_COLOR;
        $sizes = elgg_get_icon_sizes('object', $entity->getSubtype());
        $pixels = (int) ($sizes[$size]['w'] ?? 40);
        $font = (int) ($pixels / 2);

        return elgg_view('output/url', [
            'href' => $entity->getURL(),
            'title' => $entity->getDisplayName(),
            'text' => self::viewIcon($icon),
            'class' => "sharemaps-thumbnail sharemaps-thumbnail-{$color}",
            'style' => "width: {$pixels}px; height: {$pixels}px; font-size: {$font}px;",
            'is_trusted' => true,
        ]);
    }
}
