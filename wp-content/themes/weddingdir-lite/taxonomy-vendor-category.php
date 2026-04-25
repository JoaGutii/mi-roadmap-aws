<?php

global $post, $wp_query;

/**
 *  Container Start
 *  ---------------
 */
do_action( 'weddingdir_main_container' );

/**
 *  Make sure core plugin activated
 *  -------------------------------
 */
if( class_exists( 'WeddingDir_Loader' ) ){

    /**
     *  Extract
     *  -------
     */
    extract( (array) get_queried_object() );

    /**
     *  Get Post IDs
     *  ------------
     */
    $post_ids   =   apply_filters( 'weddingdir/post/data', [

                        'post_type'     =>      esc_attr( 'vendor' ),

                        'tax_query'     =>      [
                                                    [   'taxonomy'  =>  $taxonomy,

                                                        'terms'     =>  $term_id,
                                                    ]
                                                ]
                    ] );

    /**
     *  Have Post Ids ?
     *  ---------------
     */
    if( WeddingDir_Loader:: _is_array( $post_ids ) ){

        /**
         *  Load Post
         *  ---------
         */
        printf( '<div class="row row-cols-xxl-4 row-cols-xl-4 row-cols-lg-3 row-cols-md-2 row-cols-sm-2 row-cols-1">%1$s</div>', 

            /**
             *  Load Post
             *  ---------
             */
            do_shortcode(

                /**
                 *  ShortCode Args
                 *  --------------
                 */
                sprintf( '[weddingdir_vendor layout="1" style="%1$s" post_ids="%2$s" posts_per_page="12"][/weddingdir_vendor]',

                    /**
                     *  1. Style
                     *  ---------
                     */
                    absint( '1' ),

                    /**
                     *  2. Term IDs
                     *  -----------
                     */
                    implode( ',', array_keys( $post_ids ) )
                )
            )
        );
    }

    /**
     *  Empty Article
     *  -------------
     */
    else{

        /**
         *  Article Not Found!
         *  ------------------
         */
        do_action( 'weddingdir_empty_article' );
    }
}

/**
 *  Empty Article
 *  -------------
 */
else{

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
do_action( 'weddingdir_main_container_end' );