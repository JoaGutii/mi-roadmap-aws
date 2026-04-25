<?php
/**
 *  WeddingDir - Breadcrumbs
 *  ------------------------
 */
if( ! class_exists( 'WeddingDir_BreadCrumbs' ) && class_exists( 'WeddingDir' ) ){

    /**
     *  WeddingDir - Breadcrumbs
     *  ------------------------
     */
    class WeddingDir_BreadCrumbs extends WeddingDir{

        /**
         * Array of breadcrumbs
         *
         * @var array
         */
        protected $breadcrumbs = [];

        /**
         * Default options
         *
         * @var array
         */
        protected $defaults = [

            'home'          =>  'Home',

            'blog'          =>  'Blog',

            'blog_url'      =>  '',

            'seperator'     =>  '/',

            'class'         => 'breadcrumbs',

            'element'       =>  'nav'
        ];

        /**
         * The options array
         *
         * @var array
         */
        protected $options = [];

        /**
         * Constructor
         *
         * @param array $options
         */
        public function __construct( array $options = [] ){

            // Determine if the front page is blog archive or page.
            if (get_option('show_on_front') == 'page') {

                $this->defaults['blog_url'] = get_permalink(get_option('page_for_posts'));

            } else {

                $this->defaults['blog_url'] =  esc_url( home_url( '/' ) );
            }

            // Merge defaults with user passed options.
            $this->options = array_replace_recursive($this->defaults, $options);

            // Build breadcrumbs.
            $this->doBreadcrumbs();
        }

        /**
         * 
         * Create and display the breadcrumbs
         *
         * @return string
         */
        public function theBreadcrumbs(){

            $breadcrumbs    =   $this->getBreadcrumbs();

            $count          =   count($breadcrumbs);

            $i              =   absint( '1' );

            $el             =   $this->options['element'];
            
            if( parent:: _is_array( $breadcrumbs ) ){


                /**
                 *  Start the element
                 *  -----------------
                 */
                $html           =   sprintf(   '<%s class="%s" typeof="BreadcrumbList" vocab="https://schema.org/">',

                                            /**
                                             *  1. Element
                                             *  ----------
                                             */
                                            esc_attr( $el ),

                                            /**
                                             *  2. Element Have Class
                                             *  ---------------------
                                             */
                                            sanitize_html_class( $this->options['class']  )
                                    );

                /**
                 *  If Have BreadCrumbs then one by one update in li
                 *  ------------------------------------------------
                 */
                foreach ($breadcrumbs as $crumb) {

                    /**
                     *  if a list wrap each item in a <li>
                     *  ----------------------------------
                     */
                    if ($el === 'ul' || $el === 'ol') {

                        $html .= '<li class="breadcrumb-item">';

                    }

                    /**
                     *  If crumb has a url make a link || Otherwise make a span
                     *  -------------------------------------------------------
                     */
                    if ($crumb['url']) {

                        $html   .=  sprintf( '<a href="%s">%s</a>',

                                        $crumb['url'],

                                        $crumb['title']
                                    );

                    } else {

                        $html   .=  sprintf( '<span>%s</span>', 

                                        $crumb['title']
                                    );
                    }

                    /**
                     *  Add seperators
                     *  --------------
                     */
                    if ($i < $count && !empty($this->options['seperator'])) {

                        $html   .=  sprintf(    '<span class="sep">%s</span>', 

                                        $this->options['seperator']
                                    );
                    }

                    /**
                     *  if list, close <li> tag
                     *  -----------------------
                     */
                    if ($el === 'ul' || $el === 'ol') {

                        $html   .=  '</li>';
                    }

                    $i++;
                }

                /**
                 *   Close the element
                 *   -----------------
                 */
                $html   .=      sprintf('</%s>', $el);

                print   apply_filters( 'weddingdir_breadcrumbs', $html );
            }
        }

        /**
         * Create and return the breadcrumbs array
         *
         * @return array
         */
        public function getBreadcrumbs(){

            $breadcrumbs    =   $this->breadcrumbs;

            $breadcrumbs    =   apply_filters( 'weddingdir_get_breadcrumbs', $breadcrumbs );

            return $breadcrumbs;
        }

        /**
         * Add breadcrumb to the array
         *
         * @param string $title
         * @param string $url
         */
        public function addBreadcrumb(string $title, string $url = ''){

            $this->breadcrumbs[] = [

                'title'     =>  $title,

                'url'       =>  empty( $url ) 

                                ?   false 

                                :   $url,
            ];
        }

        /**
         * Generate the breadcrumbs
         *
         * @return void
         */
        public function doBreadcrumbs(){

            /**
             *  Generate front page breadcrumb.
             *  ------------------------------
             */
            if (!is_front_page()) {

                $this->addBreadcrumb(

                    $this->options['home'],

                    esc_url(   home_url( '/' )    )
                );
            }

            /**
             *  Generate page breadcrumbs
             *  -------------------------
             */
            if ( is_page() && !is_front_page() ) {

                /**
                 *  Get ancestors and add them to the trail
                 *  ---------------------------------------
                 */
                $ancestors  =   get_ancestors(

                                    /**
                                     *  1. Page ID
                                     *  ----------
                                     */
                                    absint( get_the_ID() ), 

                                    /**
                                     *  2. Slug
                                     *  -------
                                     */
                                    esc_attr( 'page' )
                                );

                /**
                 *  Reverse for correct breadcrumb order
                 *  ------------------------------------
                 */
                $ancestors  =   array_reverse(  $ancestors  );

                if (count($ancestors) > 0) {

                    foreach ($ancestors as $page_id) {

                        $this->addBreadcrumb(

                            /**
                             *  1. Page Title
                             *  -------------
                             */
                            get_the_title( $page_id ),

                            /**
                             *  2. Page Link
                             *  ------------
                             */
                            esc_url( get_permalink( $page_id ) )
                        );
                    }
                }

                /**
                 *  Add breadcrumb for the current page
                 *  -----------------------------------
                 */
                $this->addBreadcrumb(   get_the_title()  );
            }

            /**
             *  Generate blog archive breadcrumb
             *  --------------------------------
             */
            if ( is_home() ) {

                $this->addBreadcrumb(

                    $this->options['blog']
                );
            }

            /**
             *  Generate category archive breadcrumb
             *  ------------------------------------
             */
            if ( is_category() ) {

                $this->addBreadcrumb(

                    $this->options['blog'], 

                    esc_url(    $this->options['blog_url']  )
                );

                /**
                 *  Add the category breadcrumb
                 *  ---------------------------
                 */
                $cat        =   get_the_category();

                $cat        =   $cat[0];

                $cat_link   =   esc_url(

                                    get_category_link(

                                        absint( $cat->term_id )
                                    )
                                );

                $this->addBreadcrumb(

                    single_cat_title('', false)
                );
            }

            /**
             *  Generate tag archive breadcrumb
             *  -------------------------------
             */
            if ( is_tag() ) {

                $tag_id     =   get_query_var('tag_id');

                $url        =   get_tag_link(   $tag_id   );

                $this->addBreadcrumb(

                    single_tag_title( '', false )
                );
            }

            /**
             *  Generate date archive breadcrumbs
             *  ---------------------------------
             */
            if ( is_date() ) {

                $this->addBreadcrumb(

                    $this->options['blog'], 

                    esc_url( $this->options['blog_url'] )
                );

                /**
                 *  for day
                 *  -------
                 */
                if ( is_day() ) {

                    $this->addBreadcrumb(

                        get_the_date()
                    );
                }

                /**
                 *  for month
                 *  ---------
                 */
                if ( is_month() ) {

                    $this->addBreadcrumb(

                        get_the_date('F Y')
                    );
                }

                /**
                 *  for year
                 *  --------
                 */
                if ( is_year() ) {

                    $this->addBreadcrumb(

                        get_the_date('Y')
                    );
                }
            }

            /**
             *  Generate breadcrumb for single post
             *  -----------------------------------
             */
            if (is_singular('post')) {

                /** 
                 *  add the archive to breadcrumbs
                 *  ------------------------------
                 */
                $this->addBreadcrumb(

                    $this->options['blog'], 

                    $this->options['blog_url']
                );

                $this->addBreadcrumb(

                    get_the_title()
                );
            }

            /**
             *  Generate post type archive breadcrumbs
             *  --------------------------------------
             */
            if (!is_singular('page') && !is_singular('post')) {

                if (is_post_type_archive()) {

                    $this->addBreadcrumb(

                        post_type_archive_title('', false)
                    );
                }

                if ( is_tax() ) {

                    $taxonomy       =   get_query_var( 'taxonomy' );

                    $term           =   get_term_by( 

                                            'slug', 

                                            get_query_var( $taxonomy ), 

                                            $taxonomy 
                                        );

                    $tax_name       =   $term->name;

                    $this->addBreadcrumb(

                        $tax_name
                    );
                }

                if ( is_singular() ) {

                    $post_type      =   get_post_type( 

                                            absint( get_the_ID() ) 
                                        );

                    $obj            =   get_post_type_object(

                                            $post_type
                                        );

                    $this->addBreadcrumb(

                        $obj->labels->all_items, 

                        get_post_type_archive_link($post_type)
                    );

                    $this->addBreadcrumb(

                        get_the_title()
                    );
                }
            }
        }
    }

    /**
     *  WeddingDir - Breadcrumbs
     *  ------------------------
     */
    WeddingDir_BreadCrumbs::get_instance();
}

/**
 *  Template Functions
 *  ------------------
 */
if ( ! function_exists( 'WeddingDir_BreadCrumbs' ) ) {

    /**
     * Generate and display the breadcrumbs.
     *
     * @param  array  $options
     *
     * @return void
     */
    function WeddingDir_BreadCrumbs( $options = [] ){

        $WeddingDir_BreadCrumbs = new WeddingDir_BreadCrumbs($options);

        $WeddingDir_BreadCrumbs->theBreadcrumbs();
    }
}