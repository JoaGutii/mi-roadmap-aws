<?php
/**
 *  WeddingDir - Header Action / Hooks
 *  ----------------------------------
 */
if( ! class_exists( 'WeddingDir_Head' ) && class_exists( 'WeddingDir' ) ){

    /**
     *  WeddingDir - Header Action / Hooks
     *  ----------------------------------
     */
    class WeddingDir_Head extends WeddingDir {

        private static $instance;

        public static function get_instance() {

            if ( null == self::$instance ) {

                self::$instance = new self();
            }

            return self::$instance;
        }

        /**
         *  Construct
         *  ---------
         */
        public function __construct() {

            /**
             *  1. WeddingDir - <Head> Tag Section
             *  ----------------------------------
             */ 
            add_action( 'weddingdir/head',  [ $this, 'weddingdir_head_markup'    ] );
        }

        /**
         *  WeddingDir - <Head> Tag Section
         *  -------------------------------
         */
        public static function weddingdir_head_markup(){

            ?>

            <meta charset="<?php bloginfo( 'charset' ); ?>">

            <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">

            <link rel="profile" href="http://gmpg.org/xfn/11">

            <?php

            if ( is_singular() && pings_open() ) {
                
                printf( '<link rel="pingback" href="%s">' . "\n", esc_url( get_bloginfo( 'pingback_url' ) ) );
            }
        }
    }   

    /**
     *  WeddingDir - Header Markup Object
     *  ---------------------------------
     */
    WeddingDir_Head:: get_instance();
}