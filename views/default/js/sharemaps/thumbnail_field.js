/**
 * Show the icon and color inputs only when the thumbnail of the map is an icon,
 * together with a preview of the chosen tile
 */
define(['jquery'], function ($) {

    function toggle() {
        $('.sharemaps-thumbnail-icon-field').toggleClass('hidden', $('#sharemaps-thumbnail-type').val() !== 'icon');
    }

    function preview() {
        var $preview = $('#sharemaps-thumbnail-preview');
        var icon = ($preview.data('icons') || {})[$('#sharemaps-thumbnail-icon').val()];
        if (!icon) {
            return;
        }
        $preview.attr('class', 'sharemaps-thumbnail sharemaps-thumbnail-' + $('#sharemaps-thumbnail-color').val());
        // the markup of each icon is prepared by the server
        $preview.html(icon);
    }

    $(document).on('change', '#sharemaps-thumbnail-type', toggle);
    $(document).on('change input', '#sharemaps-thumbnail-icon, #sharemaps-thumbnail-color', preview);
    $(function () {
        toggle();
        // the browser may have restored other values than the ones of the page
        preview();
    });
});
