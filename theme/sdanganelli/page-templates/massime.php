<?php
/**
 * Template Name: Massime e note a sentenza
 * Template Post Type: page
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
get_template_part( 'template-parts/editorial-collection', null, array( 'mode' => 'notes' ) );
get_footer();
