<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
    <div class="post-inner">

        <?php gainlove_post_thumbnail(); ?>

        <div class="post-content">


            <header class="entry-header">
                <?php if ('post' === get_post_type()) : ?>
                    <div class="entry-meta">
                        <?php
                        gainlove_posted_on(); ?>
                    </div><!-- .entry-meta -->
                <?php endif;

                if (is_single()) {
                } elseif (is_front_page() && is_home()) {
                    the_title('<h3 class="entry-title"><a href="' . esc_url(get_permalink()) . '" rel="bookmark">', '</a></h3>');
                } else {
                    the_title('<h2 class="entry-title"><a href="' . esc_url(get_permalink()) . '" rel="bookmark">', '</a></h2>');
                } ?>

            </header><!-- .entry-header -->

            <div class="entry-content">

                <?php
                if (!is_single()) {

                    // If not a single post, highlight the gallery.
                    if (get_post_gallery()) {
                        echo '<div class="entry-gallery">';
                        echo get_post_gallery();
                        echo '</div>';
                    };

                };

                if (is_single() || !get_post_gallery()) {

                    /* translators: %s: Name of current post */
                    the_content('');

                    wp_link_pages(array(
                        'before'      => '<div class="page-links">' . esc_html__('Pages:', 'gainlove'),
                        'after'       => '</div>',
                        'link_before' => '<span class="page-number">',
                        'link_after'  => '</span>',
                    ));

                };
                ?>
            </div><!-- .entry-content -->


            <?php gainlove_entry_footer(); ?> <!-- .entry-footer -->

        </div><!-- .post-content -->
    </div><!-- .post-inner -->
</article><!-- #post-## -->
