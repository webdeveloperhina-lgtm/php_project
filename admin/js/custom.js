$(document).ready(function() {
    "use strict";

    // LEFT MOBILE MENU OPEN (new sidebar)
    $(".atab-menu").on('click', function(e) {
        e.preventDefault();
        $("body").addClass("sidebar-open");
        $(".btn-close-menu").css("display", "inline-block");
    });

    // LEFT MOBILE MENU CLOSE
    $(".btn-close-menu, .sidebar-overlay").on('click', function(e) {
        e.preventDefault();
        $("body").removeClass("sidebar-open");
        $(".btn-close-menu").css("display", "none");
    });

    // Keep desktop clean after resize
    $(window).on('resize', function() {
        if (window.innerWidth > 992) {
            $("body").removeClass("sidebar-open");
            $(".btn-close-menu").css("display", "none");
        }
    });

    //MATERIAL SELECT BOX
    $('select').material_select();

    //MATERIAL COLLAPSIBLE
    $('.collapsible').collapsible();

    //MATERIAL CHIP COMMON
    $('.chips').material_chip();
    $('.chips-initial').material_chip({
        data: [{
            tag: 'Apple',
        }, {
            tag: 'Microsoft',
        }, {
            tag: 'Google',
        }],
    });

    //MATERIAL CHIP PLACEHOLDER
    $('.chips-placeholder').material_chip({
        placeholder: 'Enter a tag',
        secondaryPlaceholder: '+Amini (press enter)',
    });

    //MATERIAL CHIP AUTO-COMPLETE
    $('.chips-autocomplete').material_chip({
        autocompleteOptions: {
            data: {
                'Apple': null,
                'Microsoft': null,
                'Google': null
            },
            limit: Infinity,
            minLength: 1
        }
    });

});
