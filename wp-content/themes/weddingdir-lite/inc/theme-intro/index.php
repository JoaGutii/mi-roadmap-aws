<?php
/**
 *  WeddingDir - Theme Intro
 *  ------------------------
 */
if( ! class_exists( 'WeddingDir_Theme_Intro' ) && class_exists( 'WeddingDir' ) ) {

    /**
     *  WeddingDir - Theme Intro
     *  ------------------------
     */
    class WeddingDir_Theme_Intro extends WeddingDir {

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

        /**
         *  Helper
         *  ------
         */
        public static function helper(){

			/**
			 *  Get the theme information
			 *  -------------------------
			 */
			return 		[

				'theme_name'					=>	WEDDINGDIR_THEME_NAME,

				'theme_slug'					=>	WEDDINGDIR_THEME_PREFIX,

				'theme_version'					=>	WEDDINGDIR_THEME_VERSION,

				'theme_variable'				=>	strtolower( str_replace( ' ', '_', WEDDINGDIR_THEME_NAME ) ),

				'theme_data'					=> 	wp_get_theme(),

				'current_path'					=>	get_template_directory() 		. 	'/inc/theme-intro/',

				'current_url'					=>	get_template_directory_uri() 	. 	'/inc/theme-intro/',

				'image_folder'					=>	get_template_directory_uri() 	. 	'/inc/theme-intro/images/',

				'weddingdir_website'			=> 	esc_url( 'https://weddingdir.net/' ),

				'weddingdir_settings'			=> 	esc_url ( admin_url( '/customize.php' ) ),

				'weddingdir_installation'		=> 	esc_url( 'https://www.youtube.com/watch?v=KZPwRJ-bV5I&ab_channel=WeddingDirPro' ),

				'weddingdir_showcase'			=> 	esc_url( 'https://weddingdir.net/wedding/information.php' ),

				'weddingdir_docs'				=> 	esc_url( 'https://wp-organic.gitbook.io/weddingdir-wordpress' ),

				'weddingdir_support'			=> 	esc_url( 'https://wordpress.org/support/theme/' . WEDDINGDIR_THEME_PREFIX ),

				'weddingdir_review'				=> 	esc_url( 'https://wordpress.org/support/theme/'. WEDDINGDIR_THEME_PREFIX .'/reviews/#new-post' ),

				'weddingdir_upgrade'			=> 	esc_url( 'https://themeforest.net/item/weddingdir-directory-listing-wordpress-theme/34095894' ),
			];
        }

        /**
         *  Construct
         *  ---------
         */
        public function __construct() {

        	/**
        	 *  Extract Args
        	 *  ------------
        	 */
        	extract( self:: helper() );

			/**
			 * 	Create Theme Page
			 * 	-----------------
			 */
			add_action( 'admin_menu', [ $this, 'create_theme_add_menu' ] );

            /**
             *  1. Load Script
             *  --------------
             */
            add_action( 'admin_enqueue_scripts', [$this, 'weddingdir_script'] );

			/**
			 *  Admin Notice
			 *  ------------
			 */
			add_action( 'admin_notices', [ $this, 'pro_promotion_notice' ] );

			/**
			 *  Handle AJAX dismiss
			 *  -------------------
			 */
			add_action( 'wp_ajax_' . esc_attr( $theme_variable . '_dismiss_pro_notice' ), [ $this, 'dismiss_pro_notice' ] );

			/**
			 *  When Theme Activated 
			 *  --------------------
			 */
			add_action( 'admin_init', [ $this, 'theme_activated' ] );

			/**
			 *  Add Pro Promotion Section in Customizer
			 *  ---------------------------------------
			 */
			add_action( 'customize_register', [ $this, 'theme_customize_register' ] );
        }

        /**
         *  1. Load Script
         *  --------------
         */
        public static function weddingdir_script( $hook ){

        	/**
        	 *  Extract Args
        	 *  ------------
        	 */
        	extract( self:: helper() );

        	/**
        	 *  Make sure page hook found 
        	 *  -------------------------
        	 */
            if(  $hook !==  esc_attr( 'appearance_page_' . $theme_slug )  ){

                return;
            }

            /**
             *  Load Style
             *  ----------
             */
            wp_enqueue_style( 

                /**
                 *  1. File Name
                 *  ------------
                 */
                esc_attr( 'bootstrap' ),

                /**
                 *  2. File Path
                 *  ------------
                 */
                esc_url(    WEDDINGDIR_THEME_LIBRARY . 'bootstrap-5.0.2/css/bootstrap.min.css'    ),

                /**
                 *  3. Have Dependancy ?
                 *  --------------------
                 */
                [],

                /**
                 *  4. Bootstrap - Library Version
                 *  ------------------------------
                 */
                esc_attr( parent:: _file_version( 'assets/library/bootstrap-5.0.2/css/bootstrap.min.css' ) ),

                /**
                 *  5. Load All Media
                 *  -----------------
                 */
                esc_attr( 'all' )
            );

            /**
             *  Bootstrap FrameWork JS File ( MIN FILE + UNMINFY FILE IS INCLUDED IN LIBRARY FOLDER )
             *  -------------------------------------------------------------------------------------
             */
            wp_enqueue_script( 

                /**
                 *  1. File Name
                 *  ------------
                 */
                esc_attr( 'bootstrap' ), 

                /**
                 *  2. File Path
                 *  ------------
                 */
                esc_url(   WEDDINGDIR_THEME_LIBRARY . 'bootstrap-5.0.2/js/bootstrap.bundle.min.js'   ),

                /**
                 *  3. Load After "JQUERY" Load
                 *  ---------------------------
                 */
                array( 'jquery' ),

                /**
                 *  4. Bootstrap - Library Version
                 *  ------------------------------
                 */
                esc_attr( parent:: _file_version( 'assets/library/bootstrap-5.0.2/js/bootstrap.bundle.min.js' ) ),

                /**
                 *  5. Load in Footer
                 *  -----------------
                 */
                true 
            );

            /**
             *  Load Style
             *  ----------
             */
            wp_enqueue_style( 

                /**
                 *  1. File Name
                 *  ------------
                 */
                esc_attr( sanitize_title( __CLASS__ ) ),

                /**
                 *  2. File Path
                 *  ------------
                 */
                esc_url(   $current_url   .   'style.css'   ),

                /**
                 *  3. Have Dependancy ?
                 *  --------------------
                 */
                [],

                /**
                 *  4. Bootstrap - Library Version
                 *  ------------------------------
                 */
                esc_attr( 	parent:: _file_version(  '/inc/theme-intro/style.css'  ) 	),

                /**
                 *  5. Load All Media
                 *  -----------------
                 */
                esc_attr( 'all' )
            );
        }

        /**
         *  Create Menu
         *  -----------
         */
		public static function create_theme_add_menu() {

        	/**
        	 *  Extract Args
        	 *  ------------
        	 */
        	extract( self:: helper() );

        	/**
        	 *  Add Theme Page
        	 *  --------------
        	 */
			add_theme_page(  $theme_name,  $theme_name,  'edit_theme_options',  $theme_slug,  [ __CLASS__, 'page_content' ]  );
		}

		/*
		 * 	Page content
		 * 	------------
		 */
		public static function page_content() {

        	/**
        	 *  Extract Args
        	 *  ------------
        	 */
        	extract( self:: helper() );

			?>
			
			<div class="theme-wrapper">

				<div class="theme-header">

					<div id="theme-info">

						<div class="theme-message-image">
						<?php

							printf( '<img class="theme-screenshot" src="%1$s" alt="%2$s" />',

								/**
								 *  1. Image Logo
								 *  -------------
								 */
								esc_url( $current_url . 'images/logo.png' ),

								/**
								 *  2. Theme Name
								 *  -------------
								 */
								esc_attr( $theme_name )
							);
						
						?>
						</div>
						
						<p>
						<?php

							echo sprintf(
									
								__( '<span class="theme-name">%1$s Theme</span> <span class="theme-version">(version %2$s)</span>', 'weddingdir-lite' ),

								esc_html( $theme_data->name ),

								esc_html( $theme_data->version )
							);
						?>
						</p>

						<p class="theme-buttons">
						<?php

							printf( '<a class="button button-primary" href="%1$s" rel="noopener" target="_blank">%2$s</a>',

									/**
									 *  1. Preview Page Link
									 *  --------------------
									 */
									esc_url( $weddingdir_website ),

									/**
									 *  2. Translation Ready String
									 *  ---------------------------
									 */
									esc_html__( 'Theme Homepage', 'weddingdir-lite' )
							);

							printf( '<a class="button button-primary theme-button theme-button-youtube" href="%1$s" rel="noopener" 

										target="_blank"> <span class="dashicons dashicons-youtube"></span> %2$s</a>',

									/**
									 *  1. Preview Page Link
									 *  --------------------
									 */
									esc_url( $weddingdir_installation ),

									/**
									 *  2. Translation Ready String
									 *  ---------------------------
									 */
									esc_html__( 'Theme Video Tutorial', 'weddingdir-lite' )
							);							

						?>
						</p>

					</div>

					<div class="theme-documentation">

						<div class="row clearfix">

							<div class="col-md-6 col-12">

								<div class="">

									<div class="doc-section">

										<h3 class="column-title">

											<span class="theme-icon dashicons dashicons-editor-help"></span>

											<span class="theme-title-text"><?php  esc_html_e( 'Documentation and Support', 'weddingdir-lite' );  ?></span>

										</h3>

										<div class="">
										
											<p>
											<?php 

												echo 

												sprintf(
												
													__( 'Please check the theme documentation before using the theme. Support for %1$s Theme is provided in the official WordPress.org community support forum. ', 'weddingdir-lite' ),

													esc_html( $theme_data->name )
												);

											?>
											</p>

											<p class="doc-buttons mb-0">
											<?php

												printf( '<a class="button button-primary" href="%1$s" rel="noopener" target="_blank">%2$s</a>',

														/**
														 *  1. Preview Page Link
														 *  --------------------
														 */
														esc_url( $weddingdir_docs ),

														/**
														 *  2. Translation Ready String
														 *  ---------------------------
														 */
														esc_html__( 'Documentation', 'weddingdir-lite' )
												);

												printf( '<a class="button button-secondary" href="%1$s" rel="noopener" target="_blank">%2$s</a>',

														/**
														 *  1. Preview Page Link
														 *  --------------------
														 */
														esc_url( $weddingdir_support ),

														/**
														 *  2. Translation Ready String
														 *  ---------------------------
														 */
														esc_html__( 'Support Forum', 'weddingdir-lite' )
												);

											?>
											</p>

										</div>

									</div>

									<div class="doc-section">

										<h3 class="column-title">

											<span class="theme-icon dashicons dashicons-youtube"></span>

											<span class="theme-title-text"><?php esc_html_e( 'Theme Video Tutorial', 'weddingdir-lite' ); ?></span>

			                            </h3>

										<div class="theme-doc-column-text-wrapper">
										<?php

											printf( '<p><strong>%1$s</strong></p>', 

												/**
												 *  1. Translation Ready String
												 *  ---------------------------
												 */
												esc_html__('Click the image below to open the video guide in a new browser tab.','weddingdir-lite')
											);

											printf( '<p>

														<a href="%1$s" rel="noopener" target="_blank">

															<img src="%2$s" class="video-preview" alt="%3$s" />

														</a>

													</p>',

													/**
													 *  1. Link
													 *  -------
													 */
													esc_url( $weddingdir_installation ),

													/**
													 *  2. Image
													 *  --------
													 */
													esc_url( $current_url . '/images/import-demo-content.jpg' ),

													/**
													 *  3. Translation Ready String
													 *  ---------------------------
													 */
													esc_attr__( 'WeddingDir Theme Video Tutorial', 'weddingdir-lite' )
											);

										?>
										</div>

									</div>
									
			                        <div class="doc-section">

										<h3 class="column-title">

											<span class="theme-icon dashicons dashicons-awards"></span>

											<span class="theme-title-text"><?php esc_html_e( 'Leave a Review', 'weddingdir-lite' );?></span>

										</h3>

										<div class="theme-doc-column-text-wrapper">
										<?php

											printf(	'<p>%1$s</p>

													<p class="doc-buttons">

					                                    <a class="button button-primary" href="%2$s" rel="noopener" target="_blank">%3$s</a>

					                                </p>', 

												/**
												 *  1. Translation Ready String
												 *  ---------------------------
												 */
												esc_html__( 'If you enjoy using WeddingDir Theme, please leave a review for it on WordPress.org. It encourages us to continue providing updates and support for it.', 'weddingdir-lite' ),

												/**
												 *  2. Link
												 *  -------
												 */
												esc_url( $weddingdir_review ),

												/**
												 *  3. Translation Ready String
												 *  ---------------------------
												 */
												esc_html__( 'Write a Review for WeddingDir', 'weddingdir-lite' )
											);

										?>
										</div>

									</div>

								</div>

							</div>

							<div class="col-md-6 col-12 theme-doc-column theme-doc-column-2">

								<div class="theme-doc-column-wrapper">

									<div class="doc-section">

										<h3 class="column-title">

											<span class="theme-title-text"><?php esc_html_e( '🔓 Upgrade to Pro', 'weddingdir-lite' ); ?></span>

			                            </h3>

										<div class="theme-doc-column-text-wrapper">
											
											<p>
			                              	<?php 

			                              		echo sprintf(

			                                        __( 'If you like the free version of %1$s Theme, you will love the PRO version!', 'weddingdir-lite' ),

			                                        esc_html( $theme_data->name )

			                                    );

			                               	?>
											</p>

											<p>
											<?php 

												esc_html_e( 'You will be able to create an even more unique website using the additional functionalities and customization options available in the pro version.', 'weddingdir-lite' );
											?>
											</p>

											<br>

											<p class="doc-buttons">
											<?php

												printf( '<a class="button button-primary" href="%1$s" rel="noopener" target="_blank">%2$s</a>',

													/**
													 *  1. Link
													 *  -------
													 */
													esc_url( $weddingdir_upgrade ),

													/**
													 *  2. Translation Ready String
													 *  ---------------------------
													 */
													esc_html__( '🔓 Upgrade to Pro', 'weddingdir-lite' )
												);

												printf( '<a class="button button-primary theme-button theme-button-youtube" 

															href="%1$s" rel="noopener" target="_blank">%2$s</a>',

													/**
													 *  1. Link
													 *  -------
													 */
													esc_url( $weddingdir_showcase ),

													/**
													 *  2. Translation Ready String
													 *  ---------------------------
													 */
													esc_html__( 'View Full List of Features', 'weddingdir-lite' )
												);
											?>
											</p>

											<?php 

												/**
												 *  Compare Widget
												 *  --------------
												 */
												self:: compare_widget();
											?>

										</div>

									</div>

								</div>

							</div>

						</div>

					</div>

				</div>

			</div>

			<?php
		}

		/**
		 *  Pro Features List
		 *  -----------------
		 */
		public static function pro_features_list(){

			return	

			[
				[
					'title'			=>		esc_attr__( 'One Click Demo Import', 'weddingdir-lite' ),

					'message'		=>		esc_attr__( 'Import demo content with predefined posts, pages and images for an easier start with the theme.', 'weddingdir-lite' )
				],

				[
					'title'			=>		esc_attr__( 'Mailchimp integration', 'weddingdir-lite' ),

					'message'		=>		esc_attr__( 'Seamless integration with Mailchimp to grow and foster a thriving community of subscribers', 'weddingdir-lite' )
				],

				[
					'title'			=>		esc_attr__( 'Couple Dashboard', 'weddingdir-lite' ),

					'message'		=>		esc_attr__( 'A personalized dashboard where engaged couples can manage their wedding planning — including saved vendors, wishlist, checklist, reviews, and profile details — all in one intuitive interface.', 'weddingdir-lite' )
				],

				[
					'title'			=>		esc_attr__( 'Checklist ( Todo )', 'weddingdir-lite' ),

					'message'		=>		esc_attr__( 'An interactive wedding checklist that helps couples stay organized by tracking tasks, deadlines, and planning milestones — ensuring nothing is missed before the big day.', 'weddingdir-lite' )
				],

				[
					'title'			=>		esc_attr__( 'Budget Calculator', 'weddingdir-lite' ),

					'message'		=>		esc_attr__( 'A smart budgeting tool that allows couples to set, manage, and track their wedding expenses — helping them stay within budget and make informed decisions throughout the planning process.', 'weddingdir-lite' )
				],

				[
					'title'			=>		esc_attr__( 'Wishlist', 'weddingdir-lite' ),

					'message'		=>		esc_attr__( 'Couples can easily save and organize their favorite vendors and services in one place, making it simple to revisit, compare, and book them when ready.', 'weddingdir-lite' )
				],

				[
					'title'			=>		esc_attr__( 'Guest Management', 'weddingdir-lite' ),

					'message'		=>		esc_attr__( 'A streamlined system that helps couples manage their guest list, RSVPs, meal preferences, and seating arrangements — all from one convenient dashboard.', 'weddingdir-lite' )
				],

				[
					'title'			=>		esc_attr__( 'Couple Reviews', 'weddingdir-lite' ),

					'message'		=>		esc_attr__( 'Couples can share their experiences by rating and reviewing vendors they’ve worked with, helping future users make informed choices based on real feedback.', 'weddingdir-lite' )
				],

				[
					'title'			=>		esc_attr__( 'Couple Wedding Website', 'weddingdir-lite' ),

					'message'		=>		esc_attr__( 'Allows couples to create a personalized wedding website to share event details, photos, RSVP options, and important updates with their guests.', 'weddingdir-lite' )
				],	

				[
					'title'			=>		esc_attr__( 'Couple Profile', 'weddingdir-lite' ),

					'message'		=>		esc_attr__( 'A dedicated space where couples can manage their personal information, wedding details, preferences, and settings to personalize their planning experience.', 'weddingdir-lite' )
				],

				[
					'title'			=>		esc_attr__( 'Vendor Dashboard', 'weddingdir-lite' ),

					'message'		=>		esc_attr__( 'A powerful control panel where vendors can manage their listings, request quote, profiles and client rating all in one easy-to-use interface.', 'weddingdir-lite' )
				],

				[
					'title'			=>		esc_attr__( 'My Listings', 'weddingdir-lite' ),

					'message'		=>		esc_attr__( 'Vendor created number of listings ( business profile ) display with list. vendor can easy to deactivated / delete / edit / asssign priority wise badge facility in this page.', 'weddingdir-lite' )
				],

				[
					'title'			=>		esc_attr__( 'Add / Update Listing', 'weddingdir-lite' ),

					'message'		=>		esc_attr__( 'Vendor can create business listing with more details so front end couple can easy to collect information for listing and request quote with hire on couple big day', 'weddingdir-lite' )
				],


				[
					'title'			=>		esc_attr__( 'Request Quote', 'weddingdir-lite' ),

					'message'		=>		esc_attr__( 'An easy-to-use form where couples can send detailed service inquiries to vendors and receive personalized quotes directly through the platform.', 'weddingdir-lite' )
				],

				[
					'title'			=>		esc_attr__( 'Vendor Reviews', 'weddingdir-lite' ),

					'message'		=>		esc_attr__( 'A transparent review system where couples can leave feedback on vendors’ services, helping build trust and guide others in their decision-making.', 'weddingdir-lite' )
				],

				[
					'title'			=>		esc_attr__( 'Invoice', 'weddingdir-lite' ),

					'message'		=>		esc_attr__( 'Vendor purcahse the admin provided pricing paln wise generated invoice display in this page.', 'weddingdir-lite' )
				],

				[
					'title'			=>		esc_attr__( 'Vendor Pay with PayPal', 'weddingdir-lite' ),

					'message'		=>		esc_attr__( 'Enables vendors to make secure payments to the site using the PayPal payment gateway, ensuring fast and trusted transactions.', 'weddingdir-lite' )
				],

				[
					'title'			=>		esc_attr__( 'Vendor Pay with Razorpay', 'weddingdir-lite' ),

					'message'		=>		esc_attr__( 'Allows vendors to securely pay site fees using Razorpay’s reliable payment gateway, offering a smooth and convenient checkout experience.', 'weddingdir-lite' )
				],

				[
					'title'			=>		esc_attr__( 'Vendor Pay with Stripe', 'weddingdir-lite' ),

					'message'		=>		esc_attr__( 'Enables vendors to complete payments securely through Stripe’s trusted payment gateway, providing a seamless and hassle-free transaction process.', 'weddingdir-lite' )
				],

				[
					'title'			=>		esc_attr__( 'Vendor Pay with PayFast', 'weddingdir-lite' ),

					'message'		=>		esc_attr__( 'Allows vendors to securely process payments to the site using PayFast, a trusted payment gateway popular in South Africa, ensuring smooth and reliable transactions.', 'weddingdir-lite' )
				],

				[
					'title'			=>		esc_attr__( 'Vendor Pay with PayStack', 'weddingdir-lite' ),

					'message'		=>		esc_attr__( 'Enables vendors to make secure payments through PayStack, a leading payment gateway in Africa, ensuring quick and reliable transaction processing.', 'weddingdir-lite' )
				],

				[
					'title'			=>		esc_attr__( 'Elementor Page Builder', 'weddingdir-lite' ),

					'message'		=>		esc_attr__( 'Easily create and customize beautiful, responsive wedding websites with the drag-and-drop Elementor page builder—no coding required.', 'weddingdir-lite' )
				],
			];
		}

		/**
		 *  Compare Widget
		 *  --------------
		 */
		public static function compare_widget( $args = [] ){

        	/**
        	 *  Extract Args
        	 *  ------------
        	 */
        	extract( self:: helper() );

        	/**
        	 *  Extract Args
        	 *  ------------
        	 */
        	extract( wp_parse_args( $args, [

				'pro_features_list'		=> 		self:: pro_features_list(),

				'table_name'			=>		sanitize_html_class( 'theme-comparison-table' )

        	] ) );

			?>
			<table class="<?php echo $table_name; ?>">

				<tr>

					<th class="table-feature-title"><?php esc_html_e( 'Feature', 'weddingdir-lite' ); ?></th>

					<th class="table-lite-value"><?php esc_html_e( 'Lite', 'weddingdir-lite' ); ?></th>

					<th class="table-pro-value"><?php esc_html_e( 'PRO', 'weddingdir-lite' ); ?></th>

				</tr>

				<?php

					/**
					 *  Make sure list available
					 *  ------------------------
					 */
					if( parent:: _is_array( $pro_features_list ) ){

						foreach ($pro_features_list as $key => $value ) {

							/**
							 *  Extract Args
							 *  ------------
							 */
							extract( $value );
							
							/**
							 *  Write the list
							 *  --------------
							 */
							self:: compare_list( [

								'title'			=>		$title,

								'message'		=>		$message

							] );
						}
					}					

				?>
				
				<tr>

					<td><?php esc_html_e( 'Support', 'weddingdir-lite' ); ?></td>

					<td>

						<div class="theme-tooltip">	
						<?php

							/**
							 *  Translation Ready String
							 *  ------------------------
							 */
							printf( '<span class="dashicons dashicons-editor-help"></span> %1$s <span class="theme-tooltiptext">%2$s</span>',

								esc_html__( 'Nonpriority', 'weddingdir-lite' ),

								esc_html__( 'Support is provided only in the WordPress.org community forums.', 'weddingdir-lite' )
							);

						?>
                    	</div>

                    </td>

					<td>

						<div class="theme-tooltip">
						<?php

							/**
							 *  Translation Ready String
							 *  ------------------------
							 */
							printf( '<span class="dashicons dashicons-editor-help"></span> <strong>%1$s</strong> <span class="theme-tooltiptext">%2$s</span>',

								esc_html__( 'Priority', 'weddingdir-lite' ),

								esc_html__( 'Quick and friendly support is available via email', 'weddingdir-lite' )
							);

						?>
						</div>

                    </td>

				</tr>

				<tr>

					<td colspan="3" style="text-align: center;">
					<?php

						printf( '<a class="button button-primary" href="%1$s" rel="noopener" target="_blank">%2$s</a>',

							/**
							 *  1. Pro Version link
							 *  -------------------
							 */
							esc_url( $weddingdir_upgrade ),

							/**
							 *  2. Translation Ready String
							 *  ---------------------------
							 */
							esc_html__( '🔓 Upgrade to Pro', 'weddingdir-lite' )
						);

					?>
					</td>

				</tr>

			</table>
			<?php
		}

		/**
		 *  Compare Options
		 *  ---------------
		 */
		public static function compare_list( $args = [] ){

			/**
			 *  Extract Args
			 *  ------------
			 */
			extract( wp_parse_args( $args, [

				'message'			=>		'',

				'title'				=>		'',

				'handler'			=>		'',

				'echo'				=>		true

			] ) );

			$handler 	.=

			sprintf( 	'<tr>

							<td>

								<div class="theme-tooltip">

									<span class="dashicons dashicons-editor-help"></span>

									<span class="theme-tooltiptext">%1$s</span>

								</div>

								%2$s

							</td>

							<td><span class="dashicons dashicons-minus"></span></td>

							<td><span class="dashicons dashicons-yes-alt"></span></td>

						</tr>',

						/**
						 *  1. Message
						 *  ----------
						 */
						$message,

						/**
						 *  2. Title
						 *  --------
						 */
						$title
			);

			/**
			 *  Print ?
			 *  -------
			 */
			if( $echo ){

				print  		$handler;
			}

			else{

				return 		$handler;
			}
		}

		/**
		 *  WeddingDir - Pro version promotion notice
		 *  -----------------------------------------
		 */
		public static function pro_promotion_notice() {

        	/**
        	 *  Extract Args
        	 *  ------------
        	 */
        	extract( self:: helper() );

		    /**
		     *  Show only to admins
		     *  -------------------
		     */
		    if( ! current_user_can( 'manage_options' ) ){

		        return;
		    }

		    /**
		     *  Show only on Dashboard and Themes pages
		     *  ---------------------------------------
		     */
		    $screen 	= 	get_current_screen();

		    if( ! in_array( $screen->id, [ 'dashboard', 'themes' ] ) ) {
		        
		        return;
		    }

		    /**
		     *  Check if user dismissed
		     *  -----------------------
		     */
		    if( get_user_meta( get_current_user_id(), esc_attr( $theme_variable . '_hide_pro_notice' ), true) ){
		        
		        return;
		    }

		    ?>
		    <div class="notice notice-info is-dismissible weddingdir-pro-notice">

		        <p>
		        <?php 

		        	/**
		        	 *  Info
		        	 *  ----
		        	 */
		        	printf( esc_html__( 'Enjoying the %1$s Theme ? Unlock more customization options with the Pro version!', 'weddingdir-lite' ),

		        		/**
		        		 *  Theme Name
		        		 *  ----------
		        		 */
		        		sprintf( '<strong>%1$s</strong>', $theme_name )
		        	);

			       	printf( '<a href="%1$s" target="_blank" class="button-primary" style="margin-left: 10px;">%2$s</a>', 

			       		/**
			       		 *  1. Upgrade Link
			       		 *  ---------------
			       		 */
			       		esc_url( $weddingdir_upgrade ),

			       		/**
			       		 *  2. Translation Ready String
			       		 *  ---------------------------
			       		 */
			       		esc_html__( 'Upgrade to Pro', 'weddingdir-lite' )
			       	);

		        ?>
		        </p>

		    </div>

		    <script>
		    (function($){

		        $(document).on( 'click', '.weddingdir-pro-notice .notice-dismiss', function(){

		            $.post(ajaxurl, {

		                action: '<?php echo esc_attr( $theme_variable . '_dismiss_pro_notice' ); ?>',

		                nonce: '<?php echo wp_create_nonce( esc_attr( $theme_variable . '_dismiss_pro_notice' ) ); ?>'

		            });

		        });

		    })(jQuery);
		    </script>
		    <?php
		}

		/**
		 *  Pro Notice Disable
		 *  ------------------
		 */
		public static function dismiss_pro_notice(){

        	/**
        	 *  Extract Args
        	 *  ------------
        	 */
        	extract( self:: helper() );

			/**
			 *  Check Nonce
			 *  -----------
			 */
		    check_ajax_referer( esc_attr( $theme_variable . '_dismiss_pro_notice' ), 'nonce' );

		    /**
		     *  Update Current User Meta
		     *  ------------------------
		     */
		    update_user_meta( get_current_user_id(), esc_attr( $theme_variable . '_hide_pro_notice' ), true );

		    /**
		     *  Sucess Message
		     *  --------------
		     */
		    wp_send_json_success();
		}

		/**
		 *  When Theme Activated
		 *  --------------------
		 */
		public static function theme_activated(){

        	/**
        	 *  Extract Args
        	 *  ------------
        	 */
        	extract( self:: helper() );

		    /**
		     *  Check if the theme was just activated
		     *  -------------------------------------
		     */
		    if( is_admin() && isset( $_GET[ 'activated' ] ) && $GLOBALS[ 'pagenow' ] === 'themes.php' ) {

				/**
				 *  Redirection on Home Page
				 *  ------------------------
				 */		        
		        exit( wp_redirect( admin_url( 'themes.php?page=' . $theme_slug ) ) );
		    }
		}

		/**
		 *  When User on Customizer Page
		 *  ----------------------------
		 */
		public static function theme_customize_register( $wp_customize ) {

        	/**
        	 *  Extract Args
        	 *  ------------
        	 */
        	extract( self:: helper() );

		    /**
		     *  Add a new section with high priority to show at the top
		     *  -------------------------------------------------------
		     */
		    $wp_customize->add_section( 

		    	esc_attr(  $theme_slug . 'lite_pro_upgrade'  ),

		    	[
		        	'title'       => 	__( '🌟 WeddingDir Pro - Unlock Full Power!', 'weddingdir-lite' ),

		        	'priority'    => 	0, // Top
		    	] 
		    );

		    /**
		     *  Add a setting to hold promotional content
		     *  -----------------------------------------
		     */
		    $wp_customize->add_setting( 

		    	esc_attr(  $theme_slug . 'lite_pro_info'  ), 

		    	[
		        	'sanitize_callback' 	=> 	'wp_kses_post',
		    	]
		    );

		    /**
		     *  Add the control to display the promo content
		     *  --------------------------------------------
		     */
		    $wp_customize->add_control( new WP_Customize_Control( 

		    	$wp_customize, 

		    	esc_attr(  $theme_slug . 'lite_pro_info'  ),

		        array(

		            'label'       	=> 	__( 'Compare Free vs Pro', 'weddingdir-lite' ),

		            'description' 	=> 	self:: promo_shortcode(),

		            'section'     	=> 	esc_attr(  $theme_slug . 'lite_pro_upgrade' ),

		            'settings'    	=> 	esc_attr(  $theme_slug . 'lite_pro_info' ),

		            'type'        	=> 	'hidden', // No input field
		        )

		    ) );
		}

		/**
		 * Reusable shortcode to show Pro promotion block
		 * ----------------------------------------------
		 */
		public static function promo_shortcode() {

        	/**
        	 *  Extract Args
        	 *  ------------
        	 */
        	extract( self:: helper() );

        	/**
        	 *  Collection Start
        	 *  ----------------
        	 */
		    ob_start();

		    ?>
		    <style><?php echo file_get_contents( $current_url . 'style.css' ); ?></style>

		    <div class="theme-lite-pro-box">

		        <div class="pro-toggle" onclick="this.nextElementSibling.style.display = (this.nextElementSibling.style.display === 'block' ? 'none' : 'block')">

		            <?php esc_html_e( '▶ Compare Free vs Pro Features', 'weddingdir-lite' ); ?>

		        </div>

		        <div class="pro-comparison">

		        	<?php self:: compare_widget( [ 'table_name' => sanitize_html_class( 'pro-comparison-table' ) ] ); ?>

		        </div>

		    </div>

		    <?php

		    /**
		     *  Return Content
		     *  --------------
		     */
		    return 		ob_get_clean();
		}
    }

    /**
     *  WeddingDir - Page Template Helper
     *  ---------------------------------
     */
    WeddingDir_Theme_Intro::get_instance();
}