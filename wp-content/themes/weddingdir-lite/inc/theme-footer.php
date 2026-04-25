<?php
/**
 *  WeddingDir - Footer Action / Hooks
 *  ----------------------------------
 */
if( ! class_exists( 'WeddingDir_Footer' ) && class_exists( 'WeddingDir' ) ){

    /**
     *  WeddingDir - Footer Action / Hooks
     *  ----------------------------------
     */
    class WeddingDir_Footer extends WeddingDir {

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
             *  1. Footer Markup
             *  ----------------
             */
            add_action( 'weddingdir/footer', [$this, 'weddingdir_footer_markup' ],  absint( '10' ) );

            /**
             *  2. Tiny Footer
             *  --------------
             */
            add_action( 'weddingdir/footer', [$this, 'weddingdir_tiny_footer' ],  absint( '20' ) );

            /**
             *  3. Back To Top
             *  --------------
             */
            add_action( 'weddingdir/footer', [$this, 'back_to_top' ],  absint( '30' ) );
        }

        /**
         *  Footer Markup
         *  -------------
         */
        public static function weddingdir_footer_markup(){

            /**
             *  Default True
             *  ------------
             */
            $_footer_enable     =   esc_attr( 'on' );

            /**
             *  If plugin activate then get option in page so by default footer switch is *ON*
             *  ------------------------------------------------------------------------------
             */
            if(  ! empty( parent:: weddingdir_page_id() ) ){

                /**
                 *  Have Footer Switch is ON / OFF ?
                 *  --------------------------------
                 */
                $_have_footer   =       esc_attr( get_post_meta(

                                            /**
                                             *  1. Page Object ID
                                             *  -----------------
                                             */
                                            absint( parent:: weddingdir_page_id() ),

                                            /**
                                             *  2. Meta Key
                                             *  -----------
                                             */
                                            sanitize_key( 'page_footer_on_off' ),

                                            /**
                                             *  3. TRUE
                                             *  -------
                                             */
                                            true 

                                        ) );

                /**
                 *  This Page have Disable Meta ?
                 *  -----------------------------
                 */
                if( $_have_footer       ==      esc_attr( 'off' ) ){

                    $_footer_enable     =       esc_attr( 'off' );
                }
            }

            /**
             *  Footer Have One Widget ?
             *  ------------------------
             */
            $_have_footer_widget    =   false;

            /**
             *  Footer Widget Have Data ?
             *  -------------------------
             */
            if( is_active_sidebar( WEDDINGDIR_FOOTER_WIDGET . '-1' ) ||
                is_active_sidebar( WEDDINGDIR_FOOTER_WIDGET . '-2' ) ||
                is_active_sidebar( WEDDINGDIR_FOOTER_WIDGET . '-3' ) ||
                is_active_sidebar( WEDDINGDIR_FOOTER_WIDGET . '-4' ) ||
                is_active_sidebar( WEDDINGDIR_FOOTER_WIDGET . '-5' ) ||
                is_active_sidebar( WEDDINGDIR_FOOTER_WIDGET . '-6' ) ){

                $_have_footer_widget        =   true;
            }

            /**
             *  Footer Enable to Load 
             *  ---------------------
             */
            if( $_footer_enable !== esc_attr( 'off' ) && $_have_footer_widget ){

                ?>

                <footer itemtype="https://schema.org/WPFooter" itemscope="itemscope" id="colophon" class="footer">

                    <?php

                        /**
                         *  1. Footer Class condition
                         *  -------------------------
                         */
                        if(   parent:: is_dashboard()  ){

                            $_footer_class  =   sanitize_html_class( 'footer-inner' );

                        }else{

                            $_footer_class  =   sanitize_html_class( 'footer-section' );
                        }
                        
                        /**
                         *  Before Start the Footer
                         *  -----------------------
                         */
                        printf( '<div class="%1$s"><div class="container">',

                                /**
                                 *  1. Footer Class condition
                                 *  -------------------------
                                 */
                                sanitize_html_class( $_footer_class )
                        );

                            /**
                             *  Load the Widgets
                             *  ----------------
                             */
                            self:: weddingdir_footer_widget_markup();

                        /**
                         *  3. Close the Footer
                         *  -------------------
                         */
                        ?></div></div>

                </footer>

                <?php
            }
        }

        /**
         *  Tiny Footer
         *  -----------
         */
        public static function weddingdir_tiny_footer(){

            /**
             *  Default : OFF
             *  -------------
             */
            $tiny_footer_option         =   esc_attr( 'on' );

            /**
             *  If Option Tree Plugin is Activated ?
             *  ------------------------------------
             */
            if( ! empty( parent:: weddingdir_page_id() ) ){

                /**
                 *  Have Tiny Footer Switch ON ? ( Setting Option )
                 *  -----------------------------------------------
                 */
                $_have_footer     =   esc_attr(   get_post_meta(

                                                /**
                                                 *  Page ID
                                                 *  -------
                                                 */
                                                absint( parent:: weddingdir_page_id() ),

                                                /**
                                                 *  Meta Key
                                                 *  --------
                                                 */
                                                sanitize_key( 'page_tiny_footer_on_off' ),

                                                /**
                                                 *  TRUE
                                                 *  ----
                                                 */
                                                true 

                                            )   );

                /**
                 *  Footer is Enable ?
                 *  ------------------
                 */
                if( $_have_footer == esc_attr( 'off' ) ){

                    $tiny_footer_option =  esc_attr( 'off' );
                }
            }

            /**
             *  Have Copy Right Text in Setting Optin ?
             *  ---------------------------------------
             */
            $_have_copyright_text       =   weddingdir_option( 'tiny_footer_one_copyright_text', false );

            /**
             *  Tiny Footer Menu ?
             *  ------------------
             */
            $_tiny_footer_menu          =   has_nav_menu( 'tiny-footer-menu' );

            /**
             *  Check the condition
             *  -------------------
             */
            if( $tiny_footer_option !== esc_attr( 'off' ) && ( ! empty( $_have_copyright_text ) || $_tiny_footer_menu ) ){

                /**
                 *  Show Copyright content
                 *  ----------------------
                 */
                printf( '<div class="copyrights">

                            <div class="container">

                                <div class="row justify-content-between"> %1$s %2$s </div>

                            </div>

                        </div>',

                        /**
                         *  WeddingDir Copyrignt Content here
                         *  ---------------------------------
                         */
                        !   empty( $_have_copyright_text )

                        ?   sprintf( '<div class="col-md-auto col-12">%1$s</div>', 

                                /**
                                 *  1. Copyright Content
                                 *  --------------------
                                 */
                                esc_attr( weddingdir_option( 'tiny_footer_one_copyright_text' ) )
                            )

                        :   '',

                        /**
                         *  Footer Navigation
                         *  -----------------
                         */
                        $_tiny_footer_menu

                        ?   sprintf( '<div class="col-md-auto col-12 copyrights-link ml-md-auto">%1$s</div>',

                                wp_nav_menu( [

                                    'theme_location'    =>  esc_attr( 'tiny-footer-menu' ),

                                    'depth'             =>  absint( '1' ),

                                    'container'         =>  false,

                                    'container_class'   =>  false,

                                    'container_id'      =>  false,

                                    'echo'              =>  false,
                                ] )
                            )

                        :   ''
                );
            }
        }

        /**
         *  Back To Top Markup
         *  ------------------
         */
        public static function back_to_top(){

            ?>
            <a id="back-to-top" href="javascript:" class="btn btn-outline-primary back-to-top">

                <i class="fa fa-arrow-up"></i>

            </a>
            <?php
        }

        /**
         *  Footer Widget Have Grid ?
         *  -------------------------
         */
        public static function weddingdir_footer_widget_markup(){

            /**
             *  Have Footer Column
             *  ------------------
             */
            $_have_footer_column    =   esc_attr( weddingdir_option( 'footer_column' ) );

            /**
             *  Is One Column ?
             *  ---------------
             */
            if(  $_have_footer_column == esc_attr( 'column_1' )  ){

                ?><div class="row"><?php

                    self:: widget_load(  absint( '12' ), absint( '1' )  );

                ?></div><?php
            }

            /**
             *  Is Two Column ?
             *  ---------------
             */
            if( $_have_footer_column == esc_attr( 'column_2' ) ){

                ?><div class="row"><?php

                    foreach( array_map( 'absint', range( absint( '1' ), absint( '2' ) ) ) as $args ){

                        self:: widget_load(  absint( '6' ), absint( $args )  );
                    }

                ?></div><?php
            }

            /**
             *  Is Three Column ?
             *  -----------------
             */
            if( $_have_footer_column == esc_attr( 'column_3' ) ){

                ?><div class="row"><?php

                    foreach(array_map( 'absint', range( absint( '1' ), absint( '3' ) ) ) as $args ){

                        self:: widget_load(  absint( '4' ), absint( $args )  );
                    }

                ?></div><?php
            }

            /**
             *  Is Four Column ?
             *  ----------------
             */
            if( $_have_footer_column == esc_attr( 'column_4' ) ){

                ?><div class="row"><?php

                    foreach( array_map( 'absint', range( absint( '1' ), absint( '4' ) ) ) as $args ){

                        self:: widget_load(  absint( '3' ), absint( $args )  );
                    }

                ?></div><?php
            }

            /**
             *  Is ( 6 / 3 / 3 ) Grid
             *  ---------------------
             */
            if( $_have_footer_column == esc_attr( 'column_5' ) ){

                ?><div class="row"><?php

                    self:: widget_load(  absint( '6' ), absint( '1' )  );

                    self:: widget_load(  absint( '4' ), absint( '2' )  );

                    self:: widget_load(  absint( '4' ), absint( '3' )  );

                ?></div><?php
            }

            /**
             *  Is ( 3 / 3 / 6 ) Grid
             *  ---------------------
             */
            if( $_have_footer_column == esc_attr( 'column_6' ) ){

                ?><div class="row"><?php

                    self:: widget_load(  absint( '4' ), absint( '1' )  );

                    self:: widget_load(  absint( '4' ), absint( '2' )  );

                    self:: widget_load(  absint( '6' ), absint( '3' )  );

                ?></div><?php
            }

            /**
             *  WeddingDir - Custom Grid Here
             *  -----------------------------
             */
            if( $_have_footer_column == esc_attr( 'column_7' ) ){

                ?>
                <div class="row g-0">

                    <!-- col-lg-7 -->
                    <div class="col-lg-7">

                        <div class="row">

                            <div class="col-md-5 weddingdir-footer-block">

                                <?php self:: load_widget( absint( '1' ) );  ?>

                            </div>
                        
                            <div class="col-md weddingdir-footer-block">

                                <?php self:: load_widget( absint( '2' ) );  ?>

                            </div>

                            <div class="col-md weddingdir-footer-block">

                                <?php self:: load_widget( absint( '3' ) );  ?>

                            </div>

                        </div>

                    </div>
                    <!--  / col-lg-7 -->

                    <!-- col-lg-5 -->
                    <div class="col-lg-5 mr-top-footer">

                        <div class="row">

                            <div class="col-md-6 col-12 weddingdir-footer-block">

                                <?php self:: load_widget( absint( '4' ) );  ?>

                            </div>

                            <div class="col-md-6 col-12 weddingdir-footer-block">

                                <?php self:: load_widget( absint( '5' ) );  ?>

                            </div>

                        </div>

                    </div>
                    <!-- col-lg-5 -->

                </div>
                <?php
            }
        }

        /**
         *  Load Widget in Footer
         *  ---------------------
         */
        public static function widget_load( $grid = '4' , $widget_id = '' ){

            /**
             *  Footer Widget Class
             *  -------------------
             */
            if( $grid == absint( '12' ) ){

                print '<div class="col-lg-12 col-md-12 col-12 weddingdir-footer-block">';

            }elseif( $grid == absint( '6' ) ){

                print '<div class="col-lg-6 col-md-6 col-12 weddingdir-footer-block">';

            }elseif( $grid == absint( '4' ) ){

                print '<div class="col-lg-4 col-md-4 col-sm-6 col-12 weddingdir-footer-block">';

            }elseif( $grid == absint( '3' ) ){

                print '<div class="col-xl-3 col-lg-4 col-md-6 col-12 weddingdir-footer-block">';

            }elseif( $grid == absint( '2' ) ){

                print '<div class="col-lg-2 col-md-2 col-sm-6 col-12 weddingdir-footer-block">';
            }
            
            /**
             *  Load Widget
             *  -----------
             */
            if( parent:: _have_data( $widget_id ) ){

                self:: load_widget( $widget_id );
            }

            print   '</div>';
        }

        /**
         *  Widget ID load
         *  --------------
         */
        public static function load_widget( $widget_id = '' ){

            /**
             *  Load Sidebar Widget
             *  -------------------
             */
            if ( is_active_sidebar( WEDDINGDIR_FOOTER_WIDGET . $widget_id ) ) {

                dynamic_sidebar( WEDDINGDIR_FOOTER_WIDGET . $widget_id );
            }
        }
    }

    /**
     *  WeddingDir - Footer Object Call
     *  -------------------------------
     */
    WeddingDir_Footer:: get_instance();
}