<?php
/**
 *  Archive : Changelog
 *  -------------------
 */
global $wp_query, $post;

/**
 *  Current Page
 *  ------------
 */
global $wp_query, $post, $page;

/**
 *  Current Page
 *  ------------
 */
$paged  =   get_query_var( 'paged' ) 

        ?   absint( get_query_var( 'paged' ) ) 

        :   absint( '1' );

/**
 *  Container Start
 *  ---------------
 */
do_action( 'weddingdir_main_container' );

    /**
     *  Have WeddingDir - Plugin Activated ?
     *  ------------------------------------
     */
    if( class_exists( 'WeddingDir_Loader' ) ){

            /**
             *   Dashboard action
             *   ----------------
             */
            do_action( 'weddingdir/changelog' );

    }else{

        /**
         *  Article Not Found!
         *  ------------------
         */
        do_action( 'weddingdir_empty_article' );
    }

/**
 *  Container End
 *  -------------
 */
do_action( 'weddingdir_main_container_end' ); ?>