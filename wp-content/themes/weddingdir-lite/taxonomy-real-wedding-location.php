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
     *  Taxonomy Slug
     *  -------------
     */
    $slug     =     esc_attr( 'real-wedding-location' );

    $obj      =     get_term_by(

                        /**
                         *  1. Listing Name
                         *  ---------------
                         */
                        esc_attr( 'name' ),

                        /**
                         *  2. Get Title
                         *  ------------
                         */
                        single_cat_title( '', false ), 

                        /**
                         *  3. Categroy Slug
                         *  ----------------
                         */
                        esc_attr( $slug ) 
                    );
    /**
     *  Category ID
     *  -----------
     */
    $term_id    =   absint ( $obj->term_id );

    /**
     *  Have Child Taxonomy ?
     *  ---------------------
     */
    $_have_child    =   get_term_children( $term_id, $slug );

    $terms          =   get_terms( $slug, array(

                            'hide_empty'    => false,

                            'orderby'       => 'name',

                            'order'         => 'ASC',

                            'parent'        => ''

                        ) );

    /**
     *   Have Term ?
     *   -----------
     */
    $args   =   [];

    if( WeddingDir_Loader:: _is_array( $terms ) ){

        foreach( $terms as $key ){

            if( $key->parent == $obj->term_id && $key->count >= absint( '1' ) ){

                $args[] =  absint( $key->term_id );
            }
        }
    }

    /**
     *  Is Array ?
     *  ----------
     */
    if( \WeddingDir_Loader:: _is_array( $args ) ){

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
                sprintf( '[weddingdir_realwedding_location style="%1$s" post_ids="%2$s" layout="%3$s"][/weddingdir_realwedding_location]',

                    /**
                     *  1. Style
                     *  ---------
                     */
                    absint( '1' ),

                    /**
                     *  2. Term IDs
                     *  -----------
                     */
                    implode( ',', $args ),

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
        $_post_ids      =   apply_filters( 'weddingdir/post/data', [

                                'post_type'     =>  esc_attr( 'real-wedding' ),

                                'tax_query'     =>  [

                                    [
                                        'taxonomy'  =>  esc_attr( $slug ) ,

                                        'field'     =>  esc_attr( 'id' ),

                                        'terms'     =>  absint ( $term_id )
                                    ]
                                ]

                            ] );


        /**
         *  Have Post Ids ?
         *  ---------------
         */
        if( WeddingDir_Loader:: _is_array( $_post_ids ) ){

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
                    sprintf( '[weddingdir_realwedding layout="1" style="%1$s" post_ids="%2$s" posts_per_page="12"][/weddingdir_realwedding]',

                        /**
                         *  1. Style
                         *  ---------
                         */
                        absint( '1' ),

                        /**
                         *  2. Term IDs
                         *  -----------
                         */
                        implode( ',', array_keys( $_post_ids ) )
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