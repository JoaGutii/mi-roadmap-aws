<?php
/**
 *  WeddingDir - Page Header Banner
 *  -------------------------------
 */
if( ! class_exists( 'WeddingDir_Page_Header_Banner' ) && class_exists( 'WeddingDir' ) ){

    /**
     *  WeddingDir - Page Header Banner
     *  -------------------------------
     */
    class WeddingDir_Page_Header_Banner extends WeddingDir {

        /**
         *  Member Variable
         *  ---------------
         */
        private static $instance;

        /**
         *  Initiator
         *  ---------
         */
        public static function get_instance() {
            
            if ( ! isset( self::$instance ) ) {

                self::$instance = new self;

            }

            return self::$instance;
        }

        public function __construct(){

            /**
             *  1. Load Page Header Banner
             *  --------------------------
             */
            add_action( 'weddingdir/page-header-banner',  [ $this, 'weddingdir_default_page_header' ], absint( '10' ) );

            /**
             *  Archive Title Filter
             *  --------------------
             */
            add_filter( 'get_the_archive_title', [ $this, 'archive_title' ], absint( '10' ), absint( '1' ) );
        }

        /**
         *  Archive Filter
         *  --------------
         *  @credit - https://developer.wordpress.org/reference/functions/get_the_archive_title/#user-contributed-notes
         *  -----------------------------------------------------------------------------------------------------------
         */
        public static function archive_title( $title ) {

            /**
             *  Only removed prefix on selected tax
             *  -----------------------------------
             */
            if ( is_category() ) {

                $title = single_cat_title( '', false );

            } elseif ( is_tag() ) {

                $title = single_tag_title( '', false );

            } elseif ( is_author() ) {

                $title = '<span class="vcard">' . get_the_author() . '</span>';

            } elseif ( is_post_type_archive() ) {

                $title = post_type_archive_title( '', false );

            } elseif ( is_tax() ) {

                $title = single_term_title( '', false );
            }

            /**
             *  Return Title
             *  ------------
             */
            return      $title;
        }

        /**
         *  Image + Page Header Banner
         *  --------------------------
         */
        public static function weddingdir_default_page_header(){

            /**
             *  Front page + Home page not allowed page header banner
             *  -----------------------------------------------------
             */
            if( is_front_page() && is_home() ){

                return;
            }

            /**
             *  Extract Args
             *  ------------
             */
            extract( wp_parse_args( [

                'default_layout'            =>      weddingdir_option( 'page_header_banner_layout', 'layout-one' ),

                'enable_page_banner'        =>      weddingdir_option( 'enable_page_banner', 'on' ),

                'page_header_image'         =>      esc_url( weddingdir_option( 'header_banner', esc_url( WEDDINGDIR_THEME_MEDIA . '/banner-bg.jpg' ) ) ),

                'default_bg_color'          =>      weddingdir_option( 'page_header_banner_background_color', 'rgba(0, 0, 0, 0.4)' )

            ] ) );

            /**
             *  Globally Declare - Page Header Banner Not Visible on Site
             *  ---------------------------------------------------------
             */
            if( $enable_page_banner == 'off' ){

                return;
            }

            /**
             *  Image BG Selected
             *  -----------------
             */
            if( $default_layout ==  esc_attr( 'layout-one' ) ){

                ?>
                <section class="breadcrumbs-page" style="<?php printf( 'background:url(%1$s);background-size:cover;', esc_url( $page_header_image )  ); ?>">

                    <div class="container">

                        <h1 class="page-title"><?php echo self:: weddingdir_page_header_title(); ?></h1>

                        <?php

                            /**
                             *  1. Taxonomy Description
                             *  -----------------------
                             */
                            if( is_tax() ){

                                /**
                                 *  Description
                                 *  -----------
                                 */
                                $description    =  get_term_field( 'description', get_queried_object_id() );

                                /**
                                 *  Have Description
                                 *  ----------------
                                 */
                                if( ! empty( $description ) ){

                                    printf( $description );
                                }
                            }

                        ?>

                        <?php self:: page_breadcrumbs(); ?>

                    </div>

                </section>
                <?php
            }

            /**
             *  Load Solid BG
             *  -------------
             */
            else{

                ?>
                <section class="breadcrumbs-page" style="<?php printf( 'background: %1$s;', $default_bg_color ); ?>">

                    <div class="container">

                        <h1 class="page-title"><?php echo self:: weddingdir_page_header_title(); ?></h1>

                        <?php self:: page_breadcrumbs(); ?>

                    </div>

                </section>
                <?php
            }
        }

        /**
         *  WeddingDir - Post / Page Heading Title
         *  --------------------------------------
         */
        public static function weddingdir_page_header_title(){

            global $wp_query, $post;

            /**
             *  Find Page Title
             *  ---------------
             */
            if( is_home() && ! is_front_page() ){

                /**
                 *  Is Blog Post Page ?
                 *  -------------------
                 */
                return  esc_attr(   get_the_title( get_option( 'page_for_posts' ) )  );


            }elseif( is_archive() ) {

                /**
                 *  Is Archive Page ?
                 *  -----------------
                 */
                return  get_the_archive_title();


            }elseif( is_search() ) {

                /**
                 *  Is Search page ?
                 *  ----------------
                 */
                return      sprintf(    esc_attr__( 'Search : %1$s', 'weddingdir-lite' ),

                                        /**
                                         *  1. Search Query
                                         *  ---------------
                                         */
                                        esc_attr(  get_search_query() )
                            );


            }elseif( is_404() ){

                /**
                 *  Is 404 Error Page ?
                 *  -------------------
                 */
                return  esc_attr__( 'Error Page', 'weddingdir-lite'  );


            }else {

                /**
                 *  Default Get Page Title
                 *  ----------------------
                 */
                return  get_the_title();
            }
        }

        /**
         *  Have Breadcrumbs ?
         *  ------------------
         */
        public static function page_breadcrumbs(){

            ?>
            <section class="weddingdir-page-breadcrumbs">

                <div class="container">

                    <div class="row">

                        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">

                            <?php

                                /**
                                 *  Load WeddingDir - BreadCrumbs
                                 *  -----------------------------
                                 *  @credit - https://github.com/jjgrainger/wp-crumbs
                                 *  -------------------------------------------------
                                 */
                                WeddingDir_BreadCrumbs( [

                                    /**
                                     *  1. Title for the Home (front page) link
                                     *  ---------------------------------------
                                     */
                                    'home'      =>  esc_attr( 'Home' ),

                                    /**
                                     *  2. Title for the blog home page
                                     *  -------------------------------
                                     */
                                    'blog'      =>  esc_attr( 'Blog' ),

                                    /**
                                     *  3. Seperator to use between each crumb (string or false)
                                     *  --------------------------------------------------------
                                     */
                                    'seperator' =>  '',

                                    /**
                                     *  4. The class(es) applied to the wrapper element ('crumbs', 'nav crumbs')
                                     *  ------------------------------------------------------------------------
                                     */
                                    'class'     =>  sanitize_html_class( 'breadcrumb' ),

                                    /**
                                     *  5. Start Elements : The HTML element to use (div, nav, ol, ul)
                                     *  --------------------------------------------------------------
                                     */
                                    'element'   =>  esc_attr( 'ol' )

                                ] );

                            ?>

                        </div>

                    </div>

                </div>

            </section>
            <?php
        }
    }

    /**
     *  WeddingDir - Page Header Banner
     *  -------------------------------
     */
    WeddingDir_Page_Header_Banner::get_instance();
}