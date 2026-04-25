(function ($) {

    "use strict";

    /**
     *  WeddingDir - Theme Requred Script
     *  ---------------------------------
     */
    var WeddingDir_Theme_Setup = {

        /**
         *  2. Blog Post ( Gallery ) Carousel
         *  ---------------------------------
         */
        blog_post_type_slider : function(){

            /**
             *  Have Class on Document ?
             *  ------------------------
             */
            if( $('.weddingdir-post-slider').length ){

                /**
                 *  Each Class To Load Script
                 *  -------------------------
                 */
                $('.weddingdir-post-slider').map( function(){

                    /**
                     *  Create Owl Carousel Slider
                     *  --------------------------
                     *  Owl Carousel v2.3.4
                     *  --------------------
                     *  Copyright 2013-2018 David Deutsch
                     *  ---------------------------------
                     *  Licensed under: SEE LICENSE IN https://github.com/OwlCarousel2/OwlCarousel2/blob/master/LICENSE
                     *  -----------------------------------------------------------------------------------------------
                     *  @credit - https://owlcarousel2.github.io/OwlCarousel2/
                     *  ------------------------------------------------------
                     */
                    $( this ).owlCarousel({
        
                        loop                :   true,

                        stagePadding        :   0,

                        margin              :   30,

                        slideBy             :   1,

                        items               :   1,

                        autoplay            :   false,

                        autoplayTimeout     :   10000,

                        smartSpeed          :   1000,

                        nav                 :   true,

                        dots                :   true,

                        navText             :   [
                                                    /**
                                                     *   1. Left Side Text
                                                     *   -----------------
                                                     */
                                                    '<i class="fa fa-angle-left"></i>',

                                                    /**
                                                     *   2. Right Side Text
                                                     *   ------------------
                                                     */
                                                    '<i class="fa fa-angle-right"></i>'
                                                ]
                    });

                } );
            }
        },

        /**
         *  3. Sticky Header Version One
         *  ----------------------------
         */
        sticky_header_version_one: function() {

            /**
             *  Document Have Class ?
             *  ---------------------
             */
            if(  $('.header-version-one').length ){

                var admin_bar   =   '0';

                if( $( '#wpadminbar' ).length && $( window ).width() >= 600 ){

                    admin_bar   =   $( '#wpadminbar' ).height();
                }

                /**
                 *  If Document Scroll then load script
                 *  -----------------------------------
                 */
                if( $( 'html' ).height() >= 1100 ){

                    $( window ).scroll( function() {

                        if( $( '#masthead .top-bar-stripe' ).length ){

                            var i   =   $(this).scrollTop() > $( '#masthead .top-bar-stripe' ).height(),

                                j   =   $( window ).width() >= 991.99;

                            if( i && j ) {

                                $('.header-version-one').addClass('fixed-top fixed').attr( 'style', 'top:'+admin_bar+'px;' );

                                $( 'main#content' ).attr( 'style', 'padding-top:'+ $('.header-version-one').height() +'px;' );

                            } else {

                                $('.header-version-one').removeClass('fixed-top fixed').removeAttr( 'style', '' );

                                $( 'main#content' ).removeAttr( 'style', '' );
                            }

                        }else{

                            if( $( window ).width() >= 991.99 ) {

                                $('.header-version-one').addClass('fixed-top fixed').attr( 'style', 'top:'+admin_bar+'px;' );

                                $( 'main#content' ).attr( 'style', 'padding-top:'+ $('.header-version-one').height() +'px;' );

                            } else {

                                $('.header-version-one').removeClass('fixed-top fixed').removeAttr( 'style', '' );

                                $( 'main#content' ).removeAttr( 'style', '' );
                            }
                        }

                    } );
                }
            }
        },

        /**
         *  4. Sticky Header Version Two
         *  ----------------------------
         */
        sticky_header_version_two: function() {

            /**
             *  Document Have Class ?
             *  ---------------------
             */
            if(  $('.header-version-two').length  ){

                var admin_bar   =   '0';

                if( $( '#wpadminbar' ).length && $( window ).width() >= 600 ){

                    admin_bar   =   $( '#wpadminbar' ).height();
                }

                /**
                 *  If Document Scroll then load script
                 *  -----------------------------------
                 */
                if( $( 'html' ).height() >= 1100 ){

                    $( window ).scroll( function() {

                        if( $(this).scrollTop() && $( window ).width() >= 991.99 ) {

                            $('.header-version-two').addClass('fixed-top fixed').attr( 'style', 'top:'+admin_bar+'px;' );

                            $( 'main#content' ).attr( 'style', 'padding-top:'+ $('.header-version-two').height() +'px;' );

                        } else {

                            $('.header-version-two').removeClass('fixed-top fixed').removeAttr( 'style', '' );

                            $( 'main#content' ).removeAttr( 'style', '' );
                        }

                    } );
                }
            }
        },

        /**
         *  5. Back To Top 
         *  --------------
         */
        back_to_top: function () {

            /**
             *  Have id ?
             *  ---------
             */
            if( $( '#back-to-top' ).length) {

                /**
                 *  Document Scroll to check condition
                 *  ----------------------------------
                 */
                $( window ).scroll( function() {

                    if( $(this).scrollTop() > 100 ) {

                        $('#back-to-top').fadeIn();

                    } else {

                        $('#back-to-top').fadeOut();
                    }

                });

                /**
                 *  If "CLICK" on button to Jump on top
                 *  -----------------------------------
                 */
                $('#back-to-top').click( function() {

                    $('body, html').animate(

                                        /**
                                         *  1. Arguments as Object
                                         *  ----------------------
                                         */
                                        { scrollTop: 0 }, 

                                        /**
                                         *  2. Speed
                                         *  --------
                                         */
                                        800
                                    );

                    return false;
                });
            }
        },

        /**
         *  Select Option
         *  -------------
         */
         weddingdir_select_option_default: function(){

            $( 'body' ).find( 'select:not(.weddingdir-light-select):not(.weddingdir-dark-select):not([class*="weddingdir-"])' ).each( function() {

                var s = $( this );

                if (s.css( 'display' ) != 'none' && ! s.hasClass( 'select2 form-control select2-hidden-accessible' ) ){

                    s.addClass( 'form-control' );

                    s.wrap( '<div class="select_container"></div>' );
                    // Bubble submit() up for widget "Categories"
                    if ( s.parents( '.widget_categories' ).length > 0 ) {
                        s.parent().get(0).submit = function() {
                            jQuery(this).closest('form').submit();
                        };
                    }
                }

            } );
        },

        /**
         *  Load Script
         *  -----------
         */
        init: function (){

            /**
             *  2. Blog Post ( Gallery ) Carousel
             *  ---------------------------------
             */
            this.blog_post_type_slider();

            /**
             *  3. Sticky Header Version One
             *  ----------------------------
             */
            this.sticky_header_version_one();

            /**
             *  4. Sticky Header Version Two
             *  ----------------------------
             */
            this.sticky_header_version_two();

            /**
             *  5. Back To Top
             *  --------------
             */
            this.back_to_top();

            /**
             *  8. Default Select Option
             *  ------------------------
             */
            this.weddingdir_select_option_default();
        }
    }

    /**
     *  Document ready function
     *  -----------------------
     */
    $( document ).ready( function(){

        /**
         *  Read Object File
         *  ----------------
         */
        WeddingDir_Theme_Setup.init();

    } );

    /**
     *  Document Resize handlers
     *  ------------------------
     */
    $( window ).resize( function() {

        /**
         *  3. Sticky Header Version One
         *  ----------------------------
         */
        WeddingDir_Theme_Setup.sticky_header_version_one();

        /**
         *  4. Sticky Header Version Two
         *  ----------------------------
         */
        WeddingDir_Theme_Setup.sticky_header_version_two();
        
    } );

    /**
     *   Website Loader / Loading...
     *   ---------------------------
     */
    $( window ).on( 'load', function() {

        if( $( '.preloader' ).length ){

            $( '.status' ).fadeOut();

            $( '.preloader' ).delay( 350 ).fadeOut( 'slow' );
        }

    } );

})(jQuery);