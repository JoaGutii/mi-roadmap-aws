<?php
/**
 *  WeddingDir - Theme Header Template
 *  ----------------------------------
 *  @link - https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *  ---------------------------------------------------------------------------------------
 */
do_action( 'weddingdir/page-start' ); ?>

<!DOCTYPE html>

<?php do_action( 'weddingdir/html-start' ); ?>

<html <?php language_attributes(); ?>>

  <head><?php do_action( 'weddingdir/head' ); wp_head(); ?></head>

  <body <?php do_action( 'weddingdir_body' ); ?>>

  <?php wp_body_open(); ?>

  <div id="page" class="site">

      <a class="skip-link screen-reader-text" href="#content"><?php esc_html_e( 'Skip to content', 'weddingdir-lite' ); ?></a>
      
      <?php

      /**
       *  Load Header ?
       *  -------------
       */
      if( ! is_singular( 'website' ) ){

          /**
           *  WeddingDir - Header Actions
           *  ---------------------------
           */
          do_action( 'weddingdir/header' );
      }

      ?>
      <main id="content" class="site-content">