<?php get_header(); ?>
<main id="contenuto" class="sd-main sd-institutional">
    <?php while ( have_posts() ) : the_post(); ?>
        <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
            <header class="sd-page-banner">
                <div class="sd-wrap">
                    <h1><?php the_title(); ?></h1>
                </div>
            </header>
            <div class="sd-wrap sd-page-body">
                <div class="sd-content sd-article">
                    <?php the_content(); wp_link_pages(); ?>
                </div>
            </div>
        </article>
    <?php endwhile; ?>
</main>
<?php get_footer(); ?>
