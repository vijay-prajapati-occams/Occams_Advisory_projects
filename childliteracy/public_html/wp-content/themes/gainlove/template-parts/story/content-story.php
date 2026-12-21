<?php
if (!defined('ABSPATH')) {
    exit;
}

?>
<article <?php post_class('osf-story-article column-item'); ?>>
    <div class="post-inner">
        <?php if (has_post_thumbnail() && '' !== get_the_post_thumbnail()) : ?>
            <div class="post-thumbnail">
                <a href="<?php the_permalink(); ?>">
                    <?php the_post_thumbnail('gainlove-featured-image-full'); ?>
                </a>
            </div><!-- .post-thumbnail -->
        <?php endif; ?>
        <div class="post-content">
            <header class="entry-header">

                <?php
                the_title('<h4 class="entry-title"><a href="' . esc_url(get_permalink()) . '" rel="bookmark">', '</a></h4>');
                ?>
                <div class="entry-meta">
                    <?php
                    echo sprintf(
                    /* translators: %s: post author */
                        __('<span class="entry-author" >%s </span>', 'gainlove'),
                        '<a class="url fn n" href="' . esc_url(get_author_posts_url(get_the_author_meta('ID'))) . '">' . get_avatar(get_the_author_meta('ID'), 30) . esc_html(get_the_author()) . '</a>'
                    );
                    ?>
                </div>
            </header><!-- .entry-header -->
        </div><!-- .post-content -->
    </div>
</article>
<!-- #post-## -->

