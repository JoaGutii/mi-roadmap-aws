<?php
/**
 *  Global Var
 *  ----------
 */
global $post, $wp_query;

/**
 *  Container Start
 *  ---------------
 */
do_action( 'weddingdir_main_container' );

/**
 *  Load Taxonomy Post
 *  ------------------
 */
if( class_exists( 'WeddingDir_Loader' ) ){

    /**
     *  Extract
     *  -------
     */
    extract( (array) get_queried_object() );

    /**
     *  Have Child Taxonomy ?
     *  ---------------------
     */
    $have_child     =   get_term_children( $term_id, $taxonomy );

    $child_terms    =   get_terms( $taxonomy, [

                            'hide_empty'    =>  false,

                            'orderby'       =>  'name',

                            'order'         =>  'ASC',

                            'parent'        =>  ''

                        ] );

    /**
     *   Have Term ?
     *   -----------
     */
    $child_term_ids   =   [];

    if( WeddingDir_Loader:: _is_array( $child_terms ) ){

        foreach( $child_terms as $key ){

            if( $key->parent == $term_id && $key->count >= absint( '1' ) ){

                $child_term_ids[] =  absint( $key->term_id );
            }
        }
    }

    /**
     *  Is Array ?
     *  ----------
     */
    if( \WeddingDir_Loader:: _is_array( $child_term_ids ) ){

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
                sprintf( '[weddingdir_listing_location style="%1$s" post_ids="%2$s" layout="%3$s"][/weddingdir_listing_location]',

                    /**
                     *  1. Style
                     *  ---------
                     */
                    absint( '1' ),

                    /**
                     *  2. Term IDs
                     *  -----------
                     */
                    implode( ',', $child_term_ids ),

                    /**
                     *  3. Layout
                     *  ---------
                     */
                    absint( '1' )
                )
            )
        );
    }

    /**
     *  Display Map with Listing
     *  ------------------------
     */
    else{

        /**
         *  Load Term Details Page
         *  ----------------------
         */
        do_action( 'weddingdir/term-page/listing-location', [

            'term_id'       =>      absint( $term_id ),

        ] );
    }
}

/**
 *  Container End
 *  -------------
 */
do_action( 'weddingdir_main_container_end' );