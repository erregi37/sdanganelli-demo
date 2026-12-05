<?php
/**
 * Template Name: Sentenze e vittorie dello Studio
 * Template Post Type: page
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
get_template_part( 'template-parts/editorial-collection', null, array( 'mode' => 'wins' ) );
get_footer();
