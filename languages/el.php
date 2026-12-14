<?php
/**
 * Elgg Sharemaps plugin
 * @package sharemaps 
 */

return [

    'sharemaps' => "Χάρτες",
    'sharemaps:menu' => "Χάρτες",
    'sharemaps:settings:no' => "Όχι",
    'sharemaps:settings:yes' => "Ναι", 
    'sharemaps:all' => "Όλοι οι χάρτες",
    'sharemaps:add' => 'Προσθήκη χάρτη',
    'add:object:sharemaps' => 'Προσθήκη χάρτη',
    'collection:object:sharemaps' => 'Χάρτες',
    'collection:object:sharemaps:friends' => 'Χάρτες φίλων',
    'collection:object:sharemaps:group' => 'Χάρτες ομάδας',
    'collection:object:sharemaps:owner' => 'Χάρτες χρήστη %s',
    'item:object:sharemaps' => 'Χάρτες',
	'add:object:map' => "Προσθήκη χάρτη",
    'edit:object:map' => "Επεξεργασία χάρτη",
    'river:object:sharemaps:create' => '%s πρόσθεσε το χάρτη %s',
	'river:object:sharemaps:comment' => '%s σχολίασε το χάρτη %s',
    'groups:tool:sharemaps' => 'Ενεργοποίηση χαρτών ομάδας',
    'sharemaps:numbertodisplay' => 'Αριθμός χαρτών για εμφάνιση',
	
    // form
    'sharemaps:add:requiredfields' => "Τα πεδία με αστερίσκο (*) είναι υποχρεωτικά",
    'sharemaps:add:title:help' => "Εισάγετε τίτλο του χάρτη",
    'sharemaps:add:description:help' => "Εισάγετε περιγραφή του χάρτη",
    'sharemaps:add:tags:help' => "Εισάγετε λέξεις κλειδιά για το χάρτη",
    'sharemaps:add:file:help' => 'Φορτώστε ένα αρχείο GPX ή KML στο χάρτη. Το αρχείο θα αντικαταστήσει αυτόματα οποιοδήποτε τυχόν προϋπάρχει.<br />Για μετατροπή αρχείου μεταξύ GPX και KML μπορείτε να χρησιμοποιήσετε την υπηρεσία <a href="https://gpx2kml.com" target="_blank" title="Μετατροπή αρχείου μεταξύ gpx και kml">http://gpx2kml.com</a>.',
    'sharemaps:add:file:help:noentity' => 'Πρέπει πρώτα να αποθηκεύσετε το χάρτη ώστε να μπορέσετε να φορτώσετε αρχείο GPX ή KML.',
    'sharemaps:add:smap' => "Επεξεργασία χάρτη",
    'sharemaps:add:smap:help' => "Δημιουργείστε επιπλέον στοιχεία στο χάρτη χρησιμοποιώντας την εργαλειοθήκη. Προαιρετικά μπορείτε να φορτώσετε ένα αρχείο GPX ή KML στο χάρτη.",
    
    // status messages
    'sharemaps:save:success' => "Ο χάρτης σας αποθηκεύτηκε επιτυχώς",
    'sharemaps:upload:success' => "Το αρχείο φορτώθηκε επιτυχώς στο χάρτη",

    // errror messages
    'sharemaps:none' => "Δεν βρέθηκαν χάρτες",
    'sharemaps:save:missing_title' => "Δεν εισάγατε τίτλο χάρτη, αδύνατη η αποθήκευση",
    'sharemaps:save:failed' => "Δημιουργήθηκε σφάλμα, αδύνατη η αποθήκευση",
    'sharemaps:save:file:invalid' => 'Μη έγκυρος τύπος αρχείου. Πρέπει να είναι gpx ή kml.',
    'sharemaps:unknown_map' => 'Δεν βρέθηκε ο χάρτης',
    'sharemaps:file:uploadfailed' => "Αποτυχία κατά το ανέβασμα του αρχείου",
    'sharemaps:download:failed' => "Ο χάρτης δεν είναι διαθέσιμος",
    
    // Widgets
	'widgets:sharemaps:name' => 'Χάρτες',
	'widgets:sharemaps:description' => "Εμφάνιση πρόσφατων χαρτών",

    // settings
    'sharemaps:settings:before' => "Πριν",
    'sharemaps:settings:after' => "Μετά",   
    // 'sharemaps:settings:google_maps' => 'Google Maps settings',
    // 'sharemaps:settings:default_coords' => 'Default Location Coordinates', 
    // 'sharemaps:settings:default_coords:help' => 'Enter default location coordinates. Enter latitude and longitude comma seperated, e.g. <strong>35.516426,24.017444</strong>',    
    'sharemaps:settings:leafletjs_version' => 'LeafletJS version',
    'sharemaps:settings:leafletjs_version:help' => 'Enter the LeafletJS version, e.g. 1.5.1. The available releases are list at <a href="https://github.com/Leaflet/Leaflet/blob/master/CHANGELOG.md" target="_blank">Leaflet Changelog</a>.',
    'sharemaps:settings:leaflet_draw_version' => 'Leaflet Draw version',
    'sharemaps:settings:leaflet_draw_version:help' => 'Leaflet Draw is a vector drawing plugin for Leaflet. Enter the Leaflet Draw version, e.g. 1.0.4. The available releases are list at <a href="https://cdnjs.com/libraries/leaflet.draw" target="_blank">Leaflet Draw library</a>.',
    'sharemaps:settings:map_height' => 'Height of map',
    'sharemaps:settings:map_height:help' => 'Enter a numeric value for height in pixels (e.g. 500) or % (e.g. 100%)',
    'sharemaps:settings:google_maps_api' => 'Enable Google API?', 
    'sharemaps:settings:google_maps_api:help' => 'Enable this if want to make available Google map layers (e.g. map, satelite, terain etc). Also an autocomplete search box will become available.',
    'sharemaps:settings:google_maps_api_key' => 'Google API key',
    'sharemaps:settings:google_maps_api_key:help' => 'Go to <a target="_blank" href="https://developers.google.com/maps/documentation/javascript/tutorial#api_key">https://developers.google.com/maps/documentation/javascript/tutorial#api_key</a> to get your "Google API key". <br /><strong>Note:</strong> the API key is NOT required. Only if you want stats on your api usage, or if you have a paid API account the key is needed',
    'sharemaps:settings:map_location' => 'Display map before or after description', 
    'sharemaps:settings:map_location:help' => 'Select where to display the map regarding the description of post. Default value is "before".',
    'sharemaps:settings:leafletjs_toolbox_enabled' => 'Enable LeafletJS toolbox? (beta)', 
    'sharemaps:settings:leafletjs_toolbox_enabled:help' => 'Enable this if want to eneble the LeafletJS toolbox when edit a map. When changing this, you should invalidate the cache in order to  take effect. This is a beta feature.',

    'sharemaps:settings:owner_map_enabled' => 'Ενεργοποίηση σελίδας με όλους τους χάρτες ενός χρήστη;',
    'sharemaps:settings:owner_map_enabled:help' => 'Εμφάνιση όλων των χαρτών ενός χρήστη σε έναν χάρτη, με λίστα επιλογής. Προστίθεται σχετικό κουμπί στη λίστα των χαρτών του χρήστη.',

    'sharemaps:settings:map_collections_enabled' => 'Ενεργοποίηση συλλογών χαρτών;',
    'sharemaps:settings:map_collections_enabled:help' => 'Οι χρήστες μπορούν να ομαδοποιούν χάρτες τους σε μια συλλογή, η οποία τους εμφανίζει μαζί σε έναν χάρτη. Με την απενεργοποίηση οι υπάρχουσες συλλογές αποκρύπτονται, χωρίς να διαγράφονται.',

    'sharemaps:settings:elevation_profile_enabled' => 'Ενεργοποίηση υψομετρικού προφίλ;',
    'sharemaps:settings:elevation_profile_enabled:help' => 'Εμφάνιση διαγράμματος του υψομέτρου κατά μήκος της διαδρομής κάτω από τον χάρτη, εφόσον το αρχείο GPX ή KML περιέχει δεδομένα υψομέτρου.',

    // map collections
    'collection:object:sharemaps-group' => 'Συλλογές χαρτών',
    'collection:object:sharemaps-group:all' => 'Όλες οι συλλογές χαρτών',
    'collection:object:sharemaps-group:owner' => 'Συλλογές χαρτών του χρήστη %s',
    'item:object:sharemaps-group' => 'Συλλογές χαρτών',
    'add:object:sharemaps-group' => 'Δημιουργία συλλογής',
    'edit:object:sharemaps-group' => 'Επεξεργασία συλλογής',
    'sharemaps:group:maps' => 'Χάρτες',
    'sharemaps:group:maps:help' => 'Επιλέξτε τους χάρτες που θα εμφανίζονται μαζί σε αυτή τη συλλογή. Οι επισκέπτες βλέπουν μόνο τους χάρτες που έχουν δικαίωμα να δουν.',
    'sharemaps:group:none' => 'Δεν υπάρχουν συλλογές χαρτών',
    'sharemaps:group:save:success' => 'Η συλλογή αποθηκεύτηκε',
    'sharemaps:group:save:failed' => 'Δεν ήταν δυνατή η αποθήκευση της συλλογής',
    'sharemaps:group:save:missing_title' => 'Λείπει ο τίτλος. Η συλλογή δεν μπορεί να αποθηκευτεί.',

    // all maps of a user on one map
    'collection:object:sharemaps:owner_map' => 'Όλοι οι χάρτες του χρήστη %s',
    'sharemaps:owner_map' => 'Όλοι σε έναν χάρτη',
    'sharemaps:multi_map:all' => 'Επιλογή όλων',
    'sharemaps:multi_map:none' => 'Αποεπιλογή όλων',
    'sharemaps:multi_map:failed' => 'Δεν ήταν δυνατή η εμφάνιση των χαρτών:',

    // elevation profile
    'sharemaps:elevation:title' => 'Υψομετρικό προφίλ',

    // gpx statistics
    'sharemaps:gpx:distance' => 'Απόσταση',
    'sharemaps:gpx:total_time' => 'Συνολικός χρόνος',
    'sharemaps:gpx:moving_time' => 'Χρόνος κίνησης',
    'sharemaps:gpx:moving_speed' => 'Μέση ταχύτητα κίνησης',
    'sharemaps:gpx:max_speed' => 'Μέγιστη ταχύτητα',
    'sharemaps:gpx:elevation_gain' => 'Συνολική ανάβαση',
    'sharemaps:gpx:elevation_loss' => 'Συνολική κατάβαση',
    'sharemaps:gpx:elevation_min' => 'Ελάχιστο υψόμετρο',
    'sharemaps:gpx:elevation_max' => 'Μέγιστο υψόμετρο',
    'sharemaps:gpx:heart_rate' => 'Μέσοι καρδιακοί παλμοί',
    'sharemaps:gpx:cadence' => 'Μέσος ρυθμός πεταλιάς',
    'sharemaps:gpx:temperature' => 'Μέση θερμοκρασία',

    // map markers
    'sharemaps:marker:label' => 'Ετικέτα',
    'sharemaps:marker:icon' => 'Εικονίδιο',
    'sharemaps:marker:color' => 'Χρώμα',
    'sharemaps:marker:icon:map-marker-alt' => 'Πινέζα',
    'sharemaps:marker:icon:motorcycle' => 'Μοτοσυκλέτα',
    'sharemaps:marker:icon:flag' => 'Σημαία',
    'sharemaps:marker:icon:flag-checkered' => 'Τερματισμός',
    'sharemaps:marker:icon:camera' => 'Σημείο φωτογραφίας',
    'sharemaps:marker:icon:gas-pump' => 'Καύσιμα',
    'sharemaps:marker:icon:utensils' => 'Φαγητό',
    'sharemaps:marker:icon:coffee' => 'Καφές',
    'sharemaps:marker:icon:bed' => 'Διαμονή',
    'sharemaps:marker:icon:campground' => 'Κάμπινγκ',
    'sharemaps:marker:icon:parking' => 'Πάρκινγκ',
    'sharemaps:marker:icon:wrench' => 'Συνεργείο',
    'sharemaps:marker:icon:mountain' => 'Βουνό',
    'sharemaps:marker:icon:water' => 'Νερό',
    'sharemaps:marker:icon:tree' => 'Φύση',
    'sharemaps:marker:icon:umbrella-beach' => 'Παραλία',
    'sharemaps:marker:icon:monument' => 'Μνημείο',
    'sharemaps:marker:icon:church' => 'Εκκλησία',
    'sharemaps:marker:icon:home' => 'Σπίτι',
    'sharemaps:marker:icon:star' => 'Αξιοθέατο',
    'sharemaps:marker:icon:info' => 'Πληροφορίες',
    'sharemaps:marker:icon:exclamation-triangle' => 'Προσοχή',
    'sharemaps:marker:color:blue' => 'Μπλε',
    'sharemaps:marker:color:darkblue' => 'Σκούρο μπλε',
    'sharemaps:marker:color:cadetblue' => 'Γαλαζοπράσινο',
    'sharemaps:marker:color:green' => 'Πράσινο',
    'sharemaps:marker:color:darkgreen' => 'Σκούρο πράσινο',
    'sharemaps:marker:color:orange' => 'Πορτοκαλί',
    'sharemaps:marker:color:red' => 'Κόκκινο',
    'sharemaps:marker:color:darkred' => 'Σκούρο κόκκινο',
    'sharemaps:marker:color:purple' => 'Μωβ',
    'sharemaps:marker:color:darkpurple' => 'Σκούρο μωβ',
    'sharemaps:marker:color:gray' => 'Γκρι',
    'sharemaps:marker:color:black' => 'Μαύρο',

];

