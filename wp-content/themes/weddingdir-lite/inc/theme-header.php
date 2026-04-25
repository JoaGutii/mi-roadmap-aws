<?php
/**
 *  WeddingDir - Header Action / Hooks
 *  ----------------------------------
 */
if( ! class_exists( 'WeddingDir_Header' ) && class_exists( 'WeddingDir' ) ){

    /**
     *  WeddingDir - Header Action / Hooks
     *  ----------------------------------
     */
    class WeddingDir_Header extends WeddingDir {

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
             *  2. WeddingDir - Header Markup
             *  -----------------------------
             */
            add_action( 'weddingdir/header', [$this, 'have_header_full_width_image' ], absint( '10' ) );

            /**
             *  2. WeddingDir - Header Markup
             *  -----------------------------
             */
            add_action( 'weddingdir/header', [$this, 'load_header_version' ], absint( '20' ) );

            /**
             *  3. WeddingDir - Header Markup
             *  -----------------------------
             */
            add_action( 'weddingdir/header', [$this, 'have_loader' ], absint( '30' ) );

            /**
             *  4. WeddingDir - Custom Header
             *  -----------------------------
             */
            add_action( 'after_setup_theme', [$this, 'weddingdir_custom_header_setup' ] );

            /**
             *  5. WeddingDir - Load Header Version One
             *  ---------------------------------------
             */
            add_action( 'weddingdir_header_version', [ $this, 'weddingdir_header_version' ], absint( '10' ), absint( '1' ) );

            /**
             *  6. Add Primary Menu
             *  -------------------
             */
            add_filter( 'weddingdir/nav-menus', function( $args = [] ){

                /**
                 *  Return the list of Menu
                 *  -----------------------
                 */
                return      array_merge(  

                                /**
                                 *  Have Menu ?
                                 *  -----------
                                 */
                                $args,

                                /**
                                 *  1. Merge New Menu
                                 *  -----------------
                                 */
                                array(

                                    /**
                                     *  Primary Menu - Header Menu Location
                                     *  -----------------------------------
                                     */
                                    'primary-menu'      =>  esc_attr( 'Primary Menu' ),
                                )
                            );

            }, absint( '10' ) );
        }

        /**
         *  Custom Heade
         *  ------------
         *  @credit - http://codex.wordpress.org/Custom_Headers
         *  ---------------------------------------------------
         */
        public static function weddingdir_custom_header_setup() {

            /**
             *  WeddingDir Supported - Custom Header
             *  ------------------------------------
             */
            add_theme_support( 

                /**
                 *  1. Custom Header ID
                 *  -------------------
                 */
                esc_attr( 'custom-header' ),

                /**
                 *  2. Options
                 *  ----------
                 */
                array(

                    'default-image'          =>  '',

                    'default-text-color'     =>  '',

                    'width'                  =>  absint( '2100' ),

                    'height'                 =>  absint( '300' ),

                    'flex-height'            =>  true,

                    'wp-head-callback'       =>  [ __CLASS__, esc_attr( 'weddingdir_custom_header_style' ) ],

                    'admin-head-callback'    =>  [ __CLASS__, esc_attr( 'weddingdir_admin_header_style' )  ],

                    'admin-preview-callback' =>  [ __CLASS__, esc_attr( 'weddingdir_admin_header_image' )  ],
                )
            );
        }

        /**
         *  Have Custom Header Support ?
         *  ----------------------------
         */
        public static function weddingdir_custom_header_style() {
            
            $header_text_color  =   get_header_textcolor();

            /**
             *  Have Custom Header Support ?
             *  ----------------------------
             */
            if ( add_theme_support( 'custom-header' ) == $header_text_color ){

                return;
            }

            /**
             *  Inline style
             *  ------------
             */
            ?><style type="text/css"><?php

                if ( 'blank' == $header_text_color ){

                    printf(    '.weddingdir-site-title {
                                    position    : absolute;
                                    clip        : rect(1px, 1px, 1px, 1px);
                                }'
                    );
                }

                /**
                 *  Logo Text Color
                 *  ---------------
                 */
                else{

                    printf(    '.weddingdir-site-title a{
                                    color: #%1$s;
                                }',

                                /**
                                 *  1. Header Text Color
                                 *  --------------------
                                 */
                                $header_text_color
                    );
                }

            ?></style><?php
        }

        /**
         *  When user are on customizer ( admin css )
         *  -----------------------------------------
         */
        public static function weddingdir_admin_header_style() {
        ?>
            <style type="text/css">
                .appearance_page_custom-header #headimg {
                    border: none;
                }
                #headimg h1,
                #desc {
                }
                #headimg h1 {
                }
                #headimg h1 a {
                }
                #desc {
                }
                #headimg img {
                }
            </style>
        <?php
        }

        /**
         *  WeddingDir - Header Markup / Header Full Width Image
         *  ----------------------------------------------------
         */
        public static function have_header_full_width_image(){

            /**
             *  Is not couple + vendor dashboard page template
             *  ----------------------------------------------
             */
            if( !  parent:: is_dashboard() ){

                /**
                 *  WeddingDir Header Image
                 *  -----------------------
                 */
                self:: weddingdir_admin_header_image();
            }
        }

        /**
         *  WeddingDir - Loader Markup
         *  --------------------------
         */
        public static function have_loader(){

            $_condition_1   =   weddingdir_option( 'weddingdir_have_loader' );

            /**
             *  Have Data ?
             *  -----------
             */
            if(  parent:: _have_data( $_condition_1 ) && $_condition_1 == esc_attr( 'on' )  ) {

                ?>

                <!-- preloader -->

                <div class="preloader">

                    <div class="status">

                        <?php

                            self:: weddingdir_brand( array(

                                'layout'          =>  absint( '3' )

                            ) );

                        ?>

                    </div>

                </div>

                <!-- end preloader -->

                <?php
            }
        }

        /**
         *  Have Header Image ?
         *  -------------------
         */
        public static function weddingdir_admin_header_image(){

            /**
             *  Check Have Header Image to load
             *  -------------------------------
             */
            if ( get_header_image() ){

                /**
                 *  Update Header Image
                 *  -------------------
                 */
                printf( '<img src="%1$s" alt="%2$s" height="%3$s" width="%4$s" />',

                    /**
                     *  1. Load Header Image SRC
                     *  ------------------------
                     */
                    esc_url(    get_header_image()      ),

                    /**
                     *  2. Image Alt text
                     *  -----------------
                     */
                    esc_attr(   get_bloginfo( 'title' )     ),

                    /**
                     *  3. Image Height
                     *  ---------------
                     *  esc_attr( get_custom_header()->height )
                     *  ---------------------------------------
                     */
                    esc_attr( 'auto' ),

                    /**
                     *  4. Image Width
                     *  --------------
                     *  esc_attr( get_custom_header()->width )
                     *  --------------------------------------
                     */
                    esc_attr( '100%' )
                );
            }
        }

        /**
         *  Set Header Version with Meta Option using
         *  -----------------------------------------
         */
        public static function load_header_version(){

            /**
             *  Load Header version
             *  -------------------
             */
            if( ! parent:: is_dashboard() ){

                /**
                 *  Extract Args
                 *  ------------
                 */
                extract( wp_parse_args( [

                    'header_option'     =>   esc_attr( 'on' ),

                    'page_header'       =>   esc_attr( 'off' ),

                    'header_style'      =>   esc_attr( weddingdir_option( 'default_header', 'style-1' ) ),

                ] ) );

                /**
                 *  Load Default Header
                 *  -------------------
                 */
                get_header( $header_style );
            }
        }

        /**
         *  Header Version One : Left Side
         *  ------------------------------
         */
        public static function header_one_have_left_side_data(){

            $_have_data     =   '';

            $_have_menu     =   weddingdir_option( 'header_one_top_nav', [] );

            /**
             *  Have Setting Option Set Header Top Bar Data ?
             *  ---------------------------------------------
             */
            if ( parent:: _is_array( $_have_menu ) ) {

                foreach ( $_have_menu as $value ) {
            
                    /**
                     *  Print the Top Left Side Data
                     *  ----------------------------
                     */
                    $_have_data     .=      sprintf(   '<span>

                                                            <i class="fa %1$s"></i> %2$s

                                                        </span>',

                                                        /**
                                                         *  1. Get Icon
                                                         *  -----------
                                                         */
                                                        esc_attr( $value[ 'icon' ] ),

                                                        /**
                                                         *  2. Content - This is Editor value
                                                         *  ---------------------------------
                                                         */
                                                        strtr(

                                                            /**
                                                             *  Content
                                                             *  -------
                                                             */
                                                            $value[ 'content' ],

                                                            /**
                                                             *  Replace Args
                                                             *  ------------
                                                             */
                                                            array(

                                                                '<p>'      =>  '',

                                                                '</p>'     =>  '',
                                                            )
                                                        )
                                            );
                }

                /**
                 *  Have Left Side Data ?
                 *  ---------------------
                 */
                if( parent:: _have_data( $_have_data ) ){

                    return

                    sprintf(    '<div class="col-lg-9 col-sm-12">

                                    <div class="top-icons"> %1$s </div>

                                </div>',

                                /**
                                 *  1. Update Top Left Sidebar Data
                                 *  -------------------------------
                                 */
                                $_have_data
                    );
                }

            }else{

                return       false;
            }
        }

        /**
         *  Header Version One : Right Side
         *  -------------------------------
         */
        public static function header_one_have_right_side_data(){

            $_have_data     =   '';

            $_have_menu     =   weddingdir_option( 'header_one_social_media', [] );

            /**
             *  Have Setting Option Set Header Top Bar Data ?
             *  ---------------------------------------------
             */
            if ( parent:: _is_array( $_have_menu ) ) {

                foreach ( $_have_menu as $value ) {
            
                    /**
                     *  Print the Top Left Side Data
                     *  ----------------------------
                     */
                    $_have_data     .=          sprintf(   '<li>

                                                                <a href="%2$s" target="_blank"><i class="fa %1$s"></i></a>

                                                            </li>',

                                                            /**
                                                             *  1. Get Icon
                                                             *  -----------
                                                             */
                                                            esc_attr( $value[ 'icon' ] ), 

                                                            /**
                                                             *  2. Get Link
                                                             *  -----------
                                                             */
                                                            esc_url( $value[ 'link' ] ) 
                                                );
                }

                /**
                 *  Have Left Side Data ?
                 *  ---------------------
                 */
                if( parent:: _have_data( $_have_data ) ){

                    return

                    sprintf(    '<div class="col-lg-3 col-sm-12 col-lg">

                                    <div class="social-icons">

                                        <ul class="list-unstyled"> %1$s </ul>

                                    </div>

                                </div>',

                                /**
                                 *  1. Update Top Left Sidebar Data
                                 *  -------------------------------
                                 */
                                $_have_data
                    );
                }

            }else{

                return       false;
            }
        }

        /**
         *  WeddingDir - Theme Logo / Brand Name
         *  ------------------------------------
         */
        public static function weddingdir_brand( $args = [] ){

            /**
             *  Have Args
             *  ---------
             */
            if( parent:: _is_array( $args ) ){

                /**
                 *  Default args merge
                 *  ------------------
                 */
                $args   =   wp_parse_args(

                                /**
                                 *  1. Get Args
                                 *  -----------
                                 */
                                $args, 

                                /**
                                 *  2. Default Args
                                 *  ---------------
                                 */
                                array(

                                    'default_logo'      =>      esc_url( WEDDINGDIR_THEME_DIR . '/assets/images/logo/logo_dark.svg' ),

                                    'image_class'       =>      esc_attr( 'logo' ),

                                    'text_logo'         =>      esc_attr( 'plain_text_logo' ),

                                    'image_logo'        =>      esc_attr( 'weddingdir_dark_logo' ),

                                    'print'             =>      true,

                                    'layout'            =>      absint( '1' ),

                                    'logo_alt'          =>      esc_attr__( 'Brand Site Logo', 'weddingdir-lite' ),

                                    'handler'           =>      ''
                                )
                            );

                /**
                 *  Extract Args
                 *  ------------
                 */
                extract( $args );

                /**
                 *  Is Array ?
                 *  ----------
                 */
                if( parent:: _is_array( $args ) ){

                    /**
                     *  Logo
                     *  ----
                     */
                    $logo                   =   wp_get_attachment_image_url( get_theme_mod( 'custom_logo' ), 'full' );

                    /**
                     *  Has Custom Logo
                     *  ---------------
                     */
                    if ( has_custom_logo() && ! empty( $logo ) ) {

                        $handler    =   sprintf(   '<a class="navbar-brand" href="%1$s" rel="home">

                                                            <img class="%2$s" alt="%3$s %5$s" src="%4$s" />

                                                        </a>',

                                                        /**
                                                         *  1. Home Link
                                                         *  ------------
                                                         */
                                                        esc_url( home_url( '/' ) ),

                                                        /**
                                                         *  2. Have Image Class Sanitize
                                                         *  ----------------------------
                                                         */
                                                        esc_attr( $image_class ),

                                                        /**
                                                         *  3. Blog info name
                                                         *  -----------------
                                                         */
                                                        esc_attr( get_bloginfo( 'name' ) ),

                                                        /**
                                                         *  4. Logo Link
                                                         *  ------------
                                                         */
                                                        esc_url( $logo ),

                                                        /**
                                                         *  5. Image Alt : Translation Ready String
                                                         *  ---------------------------------------
                                                         */
                                                        esc_attr( $logo_alt )
                                            );
                    }
                }

                /**
                 *  Print / Return ?
                 *  ----------------
                 */
                if( $print == true ){

                    print   apply_filters( 'weddingdir_brand', $handler );

                }else{

                    return  apply_filters( 'weddingdir_brand', $handler );
                }
            }
        }

        /**
         *  WeddingDir - Header Version One Logo
         *  ------------------------------------
         */
        public static function have_brand( $args = [] ){

            /**
             *  Have args ?
             *  -----------
             */
            if( parent:: _is_array( $args ) ){


                $args   =   wp_parse_args( $args, array(

                                'print'     =>      false

                            ) );

                /**
                 *  Load WeddingDir - Brand ( Logo / Plain Text )
                 *  ---------------------------------------------
                 */
                printf(    '<div class="d-flex align-items-center %2$s">%1$s %3$s</div>',

                            /**
                             *  1. WeddingDir - Brand Logo
                             *  --------------------------
                             */
                            WeddingDir_Header:: weddingdir_brand( $args ),

                            /**
                             *  2. Is Dashboard ?
                             *  -----------------
                             */
                            parent:: is_dashboard()

                            ?   esc_attr( join( ' ', array_map(

                                    /**
                                     *  Sanitize Html Class
                                     *  -------------------
                                     */
                                    esc_attr( 'sanitize_html_class' ), 

                                    /**
                                     *  WeddingDir - Custom Class
                                     *  -------------------------
                                     */
                                    array( 

                                        esc_attr( 'align-items-center' ), 

                                        esc_attr( 'mx-auto' )
                                    )

                                ) ) )

                            :  sanitize_html_class( 'me-auto' ),

                            /**
                             *  3. Have Tagline and Brand name
                             *  ------------------------------
                             */
                            self:: enable_tagline()
                );
            }
        }

        /**
         *  3. Have Tagline and Brand name
         *  ------------------------------
         */
        public static function enable_tagline(){

            /**
             *  Enable Display Header Text ?
             *  ----------------------------
             */
            if( display_header_text() ){

                /**
                 *  Extract Args
                 *  ------------
                 */
                extract( [

                    'handler'           =>      ''

                ] );

                /**
                 *  Make sure brand name not empty!
                 *  -------------------------------
                 */
                if( ! empty( get_bloginfo( 'name' ) ) ){

                    $handler        .=      

                    sprintf(  '<h1 class="site-title mb-0"><a href="%1$s" rel="home">%2$s</a></h1>',

                            /**
                             *  1. Link
                             *  -------
                             */
                            esc_url( home_url( '/' ) ),

                            /**
                             *  2. Brand Name
                             *  -------------
                             */
                            esc_attr( get_bloginfo( 'name' ) )
                    );
                }

                /**
                 *  Make sure brand info not empty!
                 *  -------------------------------
                 */
                if( ! empty( get_bloginfo( 'description' ) ) ){

                    $handler        .=      

                    sprintf(  '<p class="site-description">%1$s</p>',

                            /**
                             *  1. Brand Info
                             *  -------------
                             */
                            esc_attr( get_bloginfo( 'description' ) )
                    );
                }

                /**
                 *  Make sure content not emtpy!
                 *  ----------------------------
                 */
                if( ! empty( $handler ) ){

                    return      sprintf(   '<div class="brand-name">%1$s</div>',  $handler  );
                }
            }
        }

        /**
         *  4. WeddingDir - Load Header Version One
         *  ---------------------------------------
         */
        public static function weddingdir_header_version( $args = [] ){

            /**
             *  Have Args ?
             *  -----------
             */
            if( parent:: _is_array( $args ) ){

                /**
                 *  Have Args ?
                 *  -----------
                 */
                $args           =       wp_parse_args( 

                                            /**
                                             *  1. Have Args ?
                                             *  --------------
                                             */
                                            $args,

                                            /**
                                             *  2. Default Args
                                             *  ---------------
                                             */
                                            array(

                                                'layout'        =>      absint( '1' )
                                            )
                                        );
                /**
                 *  Extract Values
                 *  --------------
                 */
                extract( $args );

                /**
                 *  Is Layout ONE ?
                 *  ---------------
                 */
                if( $layout     ==      absint( '1' ) ){

                    /**
                     *  1. Load Logo
                     *  ------------
                     */
                    self:: have_brand( $args );

                    /**
                     *  3. Have Menu ?
                     *  --------------
                     */
                    self:: weddingdir_menu();

                    /**
                     *  2. Have Login Button ?
                     *  ----------------------
                     */
                    self:: have_user_buttons( $args );
                }

                /**
                 *  Is Layout Two ?
                 *  ---------------
                 */
                if( $layout     ==      absint( '2' ) ){

                    /**
                     *  1. Load Logo
                     *  ------------
                     */
                    self:: have_brand( $args );

                    /**
                     *  3. Have Menu ?
                     *  --------------
                     */
                    self:: weddingdir_menu();

                    /**
                     *  2. Have Login Button ?
                     *  ----------------------
                     */
                    self:: have_user_buttons( $args );
                }
            }
        }

        /**
         *  2. Update the Buttons for login ( Couple + Vendor )
         *  ---------------------------------------------------
         */
        public static function have_user_buttons( $args = [] ){

            /**
             *  Have Args ?
             *  -----------
             */
            if( parent:: _is_array( $args ) ){

                /**
                 *  Merge Default Args
                 *  ------------------
                 */
                $args   =   wp_parse_args(  

                                /**
                                 *  1. Have Args
                                 *  ------------
                                 */
                                $args,

                                /**
                                 *  2. Default Args
                                 *  ---------------
                                 */
                                array(

                                    'layout'        =>      absint( '1' )
                                )
                            );

                /**
                 *  Extrac Args
                 *  -----------
                 */
                extract( $args );

                /**
                 *  Vendor + Couple Registration / Login Model Popup
                 *  ------------------------------------------------
                 */
                do_action( 'weddingdir/header/button', $args );
            }
        }

        /**
         *  3. Have Menu ?
         *  --------------
         */
        public static function weddingdir_menu(){

            // /**
            //  *  Page ID
            //  *  -------
            //  */
            // $page_id            =       absint( parent:: weddingdir_page_id() );

            // $page_menu_id       =       get_post_meta(  $page_id, sanitize_key( 'header_menu' ), true );

            // $menu_slug          =       esc_attr( 'primary-menu' );

            // /**
            //  *  Select Menu
            //  *  -----------
            //  */
            // if( ! empty( $page_menu_id ) ){

            //     /**
            //      *  Menu Object
            //      *  -----------
            //      */
            //     $menu_object        =       get_term_by( 'id', $page_menu_id, 'nav_menu' );

            //     /**
            //      *  Get Menu List
            //      *  -------------
            //      */
            //     if( ! empty( $menu_object ) ){

            //         $menu_slug      =       esc_attr( $menu_object->slug );
            //     }
            // }

            ?>

            <!-- Toggle Button Start -->
            <button class="navbar-toggler x collapsed" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarCollapse" aria-controls="navbarCollapse" aria-expanded="false"
                aria-label="Toggle navigation">

                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>

            </button>
            <!-- Toggle Button End -->

            <!-- Topbar Request Quote End -->
            <div class="collapse navbar-collapse" id="navbarCollapse" 

                data-hover="dropdown" data-animations="slideInUp slideInUp slideInUp slideInUp">

                <?php

                    /**
                     *  Have Primary Menu ?
                     *  -------------------
                     */
                    if( has_nav_menu( 'primary-menu' ) ){

                            /**
                             *  Load Menu
                             *  ---------
                             */
                            wp_nav_menu( array(

                                'theme_location'    =>  esc_attr( 'primary-menu' ),

                                'depth'             =>  absint( '4' ),

                                'container'         =>  false,

                                'container_class'   =>  false,

                                'container_id'      =>  false,

                                'menu_class'        =>  'navbar-nav ms-auto',

                                'walker'            =>  new     WP_Bootstrap_Navwalker(),
                          ) );
                    }

                ?>

            </div><!-- / Topbar Request Quote End -->
            <?php
        }
    }   

    /**
     *  WeddingDir - Header Markup Object
     *  ---------------------------------
     */
    WeddingDir_Header:: get_instance();
}