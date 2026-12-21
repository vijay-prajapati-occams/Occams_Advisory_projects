<div id="post-<?php the_ID(); ?>" <?php post_class('col-md-6 mb-lg-0 mb-4'); ?>>
    <div class="post-inner">
        <?php gainlove_post_thumbnail(); ?>

        <div class="post-content">
            <header class="entry-header">
                <div class="entry-meta">
                    <?php echo sprintf('%s', get_the_date()); ?>
                </div>
                <?php
                the_title('<h3 class="entry-title"><a href="' . esc_url(get_permalink()) . '" rel="bookmark">', '</a></h3>');
                ?>
            </header><!-- .entry-header -->

            <footer class="entry-footer">
                <?php
                // Get the author name; wrap it in a link.
                echo sprintf(
                /* translators: %s: post author */
                    __('<span class="entry-author" >%s </span>', 'gainlove'),
                    '<a class="url fn n" href="' . esc_url(get_author_posts_url(get_the_author_meta('ID'))) . '">' . get_avatar(get_the_author_meta('ID'), 30) . esc_html(get_the_author()) . '</a>'
                );

                echo sprintf(
                /* translators: %s: post comment */
                    __('<span class="entry-comment" >%s </span>', 'gainlove'),
                    '<i class="opal-icon-comment"></i>' . get_comments_number() . '  ' . _n("Comment", "Comments", get_comments_number(), "gainlove")
                );
                ?>
            </footer><!-- .entry-footer -->
        </div>

    </div><!-- .post-content -->
</div><!-- #post-## -->