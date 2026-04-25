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
                sprintf( '[weddingdir_vendor_location style="%1$s" post_ids="%2$s" layout="%3$s"][/weddingdir_vendor_location]',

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
     *  It's last depth child
     *  ---------------------
     */
    else{

        /**
         *  Get Post IDs
         *  ------------
         */
        $post_ids   =   apply_filters( 'weddingdir/post/data', [

                            'post_type'     =>  esc_attr( 'vendor' ),

                            'tax_query'     =>  [
                                                    [
                                                        'taxonomy'  =>  esc_attr( $taxonomy ) ,

                                                        'terms'     =>  absint ( $term_id )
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
}

/**
 *  Container End
 *  -------------
 */
do_action( 'weddingdir_main_container_end' );