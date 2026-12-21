<div class="column-item">
    <div class="post-inner">

        <?php if (has_post_thumbnail() && '' !== get_the_post_thumbnail()) : ?>
            <div class="post-thumbnail">
                <a class="post-thumbnail-inner" href="<?php the_permalink(); ?>" aria-hidden="true" tabindex="-1">
                    <?php the_post_thumbnail('post-thumbnail'); ?>
                </a>
            </div><!-- .post-thumbnail -->
        <?php endif; ?>

        <div class="post-content">

            <header class="entry-header">
                <?php if ('post' === get_post_type()) : ?>
                    <div class="entry-meta">
                        <?php
                        gainlove_posted_on(); ?>
                    </div><!-- .entry-meta -->
                <?php endif;

                the_title('<h3 class="entry-title"><a href="' . esc_url(get_permalink()) . '" rel="bookmark">', '</a></h3>');
                ?>

            </header><!-- .entry-header -->

            <div class="entry-content">
                <?php echo gainlove_get_excerpt(35) ?>
            </div><!-- .entry-content -->

            <?php gainlove_entry_footer(); ?> <!-- .entry-footer -->
        </div><!-- .post-content -->
    </div>
</div><!-- #post-## -->