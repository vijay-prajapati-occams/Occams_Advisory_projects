<?php
if (!function_exists('gainlove_single_give_donor_wall')) {
    /**
     * Single Give Donor Wall
     */
    function gainlove_single_give_donor_wall() {
        ?>
        <div class="sidebar-donor-wall">
            <?php
            echo '<h2 class="widget-title">' . esc_html__('Backers', 'gainlove') . '</h2>';
            echo do_shortcode('[give_donor_wall form_id="' . get_the_ID() . '" show_comments="false" show_name="false" columns="1" donors_per_page="5"]');
            ?>
        </div>
        <?php
    }
}

if (!function_exists('gainlove_single_give_creator')) {
    /**
     * Single Give Creator
     */
    function gainlove_single_give_creator() {
        $creator_id = get_the_author_meta('ID');
        $creator    = new Opal_Give_Creator($creator_id);

        if ($creator->get_donner_count() != 0) {
            ?>
            <div class="sidebar-creator">
                <?php
                echo '<h2 class="widget-title">' . esc_html__('Creator.', 'gainlove') . '</h2>';
                ?>
                <div class="d-flex align-items-center flex-column">
                    <div class="creator-avatar"><?php echo sprintf('%s', $creator->get_avatar(190)); ?></div>
                    <div class="creator-info text-center">
                        <span class="author-name"><?php the_author(); ?></span>
                        <span class="campaigns-count"><?php echo esc_html($creator->get_donner_count()) . esc_html__(' campaigns', 'gainlove'); ?></span>
                    </div>
                </div><!-- .entry-meta -->
                <div class="creator-description text-center">
                    <?php echo sprintf('%s', $creator->description); ?>
                </div>
            </div>
            <?php
        } else {
            return;
        }
    }
}
remove_all_actions('hooks_after_sidebar');
add_action('gainlove_hooks_after_sidebar', 'give_show_goal_progress', 10);
add_action('gainlove_hooks_after_sidebar', 'gainlove_single_give_creator', 20);
add_action('gainlove_hooks_after_sidebar', 'gainlove_single_give_donor_wall', 30);

add_action('give_before_single_form_summary', 'gainlove_hooks_after_sidebar', 10);
function gainlove_hooks_after_sidebar() {
    do_action('gainlove_hooks_after_sidebar', get_the_ID());
}

add_filter('give_left_sidebar_pre_wrap', 'gainlove_give_left_sidebar_pre_wrap');
function gainlove_give_left_sidebar_pre_wrap() {
    $output = '<div id="give-sidebar-left" class="give-sidebar give-single-form-sidebar-left"><div class="inner">';
    return $output;
}

add_filter('give_left_sidebar_post_wrap', 'gainlove_give_left_sidebar_post_wrap');
function gainlove_give_left_sidebar_post_wrap() {
    $output = '</div></div>';
    return $output;
}

