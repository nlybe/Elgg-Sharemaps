# Change Log

## 7.20 (Dec 2026)

- Upgraded for Elgg 7.x compatibility (requires PHP 8.3); Elgg 6.x is no longer supported
- Maps are shown in the activity again (`river_emittable` capability)
- Fixed the seeder class, which could not be loaded
- Fixed the exception class used on the add and edit pages

## 6.19

- Compatible with Elgg 6 (Elgg 5 is not supported anymore, use version 5.18)
- The JavaScript of the plugin is converted from RequireJS (AMD) modules to ES modules
- Third party libraries (Leaflet, its plugins and Dropzone) are loaded as ordinary scripts. The integrity check of the Leaflet script is removed

## 5.18

- Download gives a GPX file which includes the changes made on the map: the new labels and icons of the file points, and the drawn markers, lines and areas. KML and KMZ files are converted to GPX
- A new map is first created in a popup, with title, tags, access level and comments, and then opens in the edit page to be drawn or to get a GPX or KML file
- The label, icon and color of GPX waypoints and KML points can be changed in their popup, when editing a map. The uploaded file is not modified
- New page with all maps of a user on one map, with a checkbox list to show or hide each one. It is linked from the list of the user's maps. It is disabled by default and can be enabled in the plugin settings
- New map collections (object subtype `sharemaps-group`): a user selects some of their maps, which are shown together on one map, with title, description, tags and access level. They are disabled by default and can be enabled in the plugin settings
- Elevation profile below the map of a route, from the elevation data of its GPX or KML file. Hovering or touching it shows the elevation and distance, and the position on the map. It is disabled by default and can be enabled in the plugin settings
- The thumbnail of a map in lists can be the shape of its route (default for new maps), an activity icon (motorcycle, hiking, running, cycling and others) on a colored tile, or the profile picture of its owner
- Maps uploaded with previous versions keep the profile picture, unless the new plugin setting applies the route shape to all maps
- A progress icon is shown while a map file is being uploaded, and an error message if the upload fails. The upload time limit is raised from 30 seconds to 5 minutes
- Integration with [egallery](https://github.com/nlybe/egallery) plugin in order to optionally show photos on the map


## 5.17

- The distance, times, speeds and elevation of a GPX file (and heart rate, cadence and temperature, if recorded) are calculated on upload, saved and shown below the map
- For GPX files uploaded with previous versions, they are calculated when the map is opened for editing
- The distance is shown in list and full views, next to the date and the access level

## 5.16

- Added colored markers with Font Awesome icons, based on Leaflet.awesome-markers
- The icon and color of a drawn marker can be selected in its popup
- The icon and color names are available in English and Greek
- GPX start, end and waypoints and KML points are shown with the new markers. Custom icons of KML files are not used anymore
- Markers saved with previous versions are shown as blue pins
- Drawn markers and shapes are always shown above the markers and lines of the GPX/KML file
- The start and end markers of a GPX route are always shown above its waypoints
- Fixed broken waypoint image for some waypoint symbol names of GPX files

## 5.15

- Security: map files can only be downloaded by users who are allowed to view the map
- Security: fixed script injection through uploaded KML/GPX files and map shape labels. Text in KML/GPX popups is now shown as plain text
- Fixed map shape labels being erased on save
- Added popups with the shape labels on the map view page
- Fixed "L is not defined" script error when Google Maps is disabled
- Replaced error functions which are not available in Elgg 5

## 5.14

- Upgraded for Elgg 5.1.x compatibility

## 4.13

- Upgraded to be compatible with Elgg 4.x
- Added full view option to the map
- Code cleanup

## 3.12 (July 2022)

- Upgraded to be compatible with Elgg 3.x
- Leaflet JS Integration
- Code cleanup

## 2.11.1

- fix: removed unused js file from views.php

## 2.11

- fix: composer file

## 2.10

- Upgraded to be compatible for Elgg 2.1.x
- Added option in settings to select which type of maps to activate
- Added option in settings to determine the initial location map coordinates
- Added option in settings to select the location of map in full view, before or after description
- Map objects are now likeable
- Fixed comment link on map view
- Fixed owner link on widget for users and groups
- Several code improvements
- Code cleanup

## 1.12.9

- Checked compatibility for Elgg 1.12
- Fixed bug on markers input when editing map (thanks to olairmarcos)
- Some code improvements

## 1.11.8

- Fixed bug for map objects permissions when creating a map
- Several code improvements

## 1.8.7.1

- Fixed bug when creating maps
- Fixed bug on saving map objects
- Fixed bug on group view
- Added option for creating map on groups 

## 1.8.7

- Added compatibility for Elgg 1.9
- Added the option for creating maps on line by adding markers and drawing polygons, rectangles, polylines and circles in order to create maps online. Elgg site members are able to add/edit/delete objects on Google Maps. 
- Added option in setting to allow or not inserting google maps links
- fixed issue #4 on github
- Several code improvements

## 1.8.6

- Added the option to upload gpx files (directly from GPS Trackers)
- Fixed security issue for uploaded files (thanks to Matt Beckett)
- Fixed issue for displaying maps for non-public posts and walled garden sites
- Map display code moved from pages to object view
- Changed icon of post to owner icon
- Several code improvements

## 1.8.5

- Fixed bug on Group maps when creating a map in a group using the link the map ends up contained by the logged in user instead of the group.

## 1.8.4

- Fixed bug on file validation for updated entities, when new file is uploaded

## 1.8.3

- Fixed again bug for displaying kml maps when "non public" access is selected to entity. No symbolic links required any more

## 1.8.2

- Fixed bug on url validation when inserting links from google maps
- Spanish translation added (thanks to Angel Blanco)

## 1.8.1

- Fixed bug for displaying kml maps when "non public" access is selected to entity
- Fixed a bug in group menu when disable maps for this group
- Just some text messages changed
- Fixed bug regarding enable and disable maps on groups
- Fixed bug when link source is diferrent than google.com (e.g. google.de)

## 1.8.0

Initial release
