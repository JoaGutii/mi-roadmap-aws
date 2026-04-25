<?php
/**
 *   WeddingDir - The sidebar containing the main widget area
 *   --------------------------------------------------------
 */

$sidebar   =   esc_attr( WeddingDir_Grid_Managment:: weddingdir_sidebar() );

/**
 *  Have Data ?
 *  -----------
 */
if( WeddingDir:: _have_data( $sidebar ) ){  ?>

    <aside itemtype="https://schema.org/WPSideBar" itemscope="itemscope" <?php do_action( 'weddingdir_get_sidebar_class' ); ?> id="secondary">
        <?php 

            /**
             *  Load Sidebar Widget
             *  -------------------
             */
            dynamic_sidebar( 

                /**
                 *  Widget ID
                 *  ---------
                 */
                esc_attr( $sidebar )
            ); 

        ?>
    </aside>
    <?php
}