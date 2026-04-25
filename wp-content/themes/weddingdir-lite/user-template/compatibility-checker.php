<?php
/**
 *    Template name: Compatibility Checker
 *    ------------------------------------
 */

global $wp_query, $post;

/**
 *  1. Load WeddingDir - Header
 *  ---------------------------
 */
get_header();

    /**
     *   Dashboard action
     *   ----------------
     */
    do_action( 'weddingdir/compatibility-checker' );

/**
 *  2. Load WeddingDir - Footer
 *  ---------------------------
 */
get_footer();