<?php
/**
 * This template is used to display the donation grid with [donation_grid]
 */

// Exit if accessed directly.
use Give\Helpers\Form\Template;
use Give\Helpers\Form\Utils as FormUtils;

// Exit if accessed directly.
if (!defined('ABSPATH')) {
    exit;
}

$form_id          = get_the_ID(); // Form ID.
$give_settings    = $args[0]; // Give settings.
$atts             = $args[1]; // Shortcode attributes.
$raw_content      = ''; // Raw form content.
$stripped_content = ''; // Form content stripped of HTML tags and shortcodes.
$excerpt          = ''; // Trimmed form excerpt ready for display.

$enable_category = give_is_setting_enabled(give_get_option('categories', 'disabled'));
if ($enable_category) {
    $term_list = wp_get_post_terms($form_id, 'give_forms_category', array('fields' => 'names'));
}
$form                = new Give_Donate_Form($form_id);
$goal_option = give_get_meta( $form->ID, '_give_goal_option', true );

// Sanity check - ensure form has pass all condition to show goal.
if ( ( isset( $args['show_goal'] ) && ! filter_var( $args['show_goal'], FILTER_VALIDATE_BOOLEAN ) )
     || empty( $form->ID )
     || ( is_singular( 'give_forms' ) && ! give_is_setting_enabled( $goal_option ) )
     || ! give_is_setting_enabled( $goal_option ) || 0 === $form->goal ) {
    return false;
}

$goal_progress_stats = give_goal_progress_stats($form);
$income              = $goal_progress_stats['raw_actual'];
$goal                = $goal_progress_stats['raw_goal'];
$creator             = new Opal_Give_Creator(get_post_field('post_author', $form_id));
?>

<div class="give-grid__item">
    <?php
    if (
        give_is_setting_enabled(get_post_meta($form_id, '_give_goal_option', true))
        && true === $atts['show_goal']
    ) {
        echo '<div class="give-card__progress top">';
        give_show_goal_progress($form_id);
        echo '</div>';
    }
    ?>
    <div class="give-card__body">

        <div class="give-card__meta">

            <?php
            if (true === $atts['show_title']) { ?>
                <h3 class="give-card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                <?php
            }
            // Maybe display the form excerpt.
            if (true === $atts['show_excerpt']) {
                if (has_excerpt($form_id)) {
                    // Get excerpt from the form post's excerpt field.
                    $raw_content      = get_the_excerpt($form_id);
                    $stripped_content = wp_strip_all_tags(
                        strip_shortcodes($raw_content)
                    );
                } else {
                    // Get content from the form post's content field.
                    $raw_content = give_get_meta($form_id, '_give_form_content', true);

                    if (!empty($raw_content)) {
                        $stripped_content = wp_strip_all_tags(
                            strip_shortcodes($raw_content)
                        );
                    }
                }

                // Maybe truncate excerpt.
                if (0 < $atts['excerpt_length']) {
                    $excerpt = wp_trim_words($stripped_content, $atts['excerpt_length']);
                } else {
                    $excerpt = $stripped_content;
                }

                printf('<p class="give-card__text">%s</p>', $excerpt);
            } ?>



            <?php
            // Print the opening anchor tag based on display style.
            if ('redirect' === $atts['display_style']) {
                printf(
                    '<a class="give-card button-dark give-card__link" href="%2$s"><i class="opal-icon-arrow-circle-right"></i> <span>%3$s</span></a>',
                    esc_attr($form_id),
                    esc_attr(get_the_permalink()),
                    esc_html__('donate now', 'gainlove')
                );
            } elseif ('modal_reveal' === $atts['display_style']) {
                printf(
                    '<a id="give-card-%1$s" class="give-card button-dark give-card__link js-give-grid-modal-launcher" data-effect="mfp-zoom-out" href="#give-modal-form-%1$s"><i class="opal-icon-arrow-circle-right"></i><span>%2$s</span></a>',
                    esc_attr($form_id),
                    esc_html__('donate now', 'gainlove')
                );
            }
            ?>

            <?php
            // If modal, print form in hidden container until it is time to be revealed.
            if ('modal_reveal' === $atts['display_style']) {
                if (!FormUtils::isLegacyForm($form_id)) {
                    echo give_form_shortcode(
                        [
                            'id'            => $form_id,
                            'display_style' => 'button',
                        ]
                    );

                } else {
                    printf(
                        '<div id="give-modal-form-%1$s" class="give-donation-grid-item-form give-modal--slide mfp-hide">',
                        $form_id
                    );
                    give_get_donation_form($form_id);
                    echo '</div>';
                }
            }
            ?>
        </div>
    </div>

    <?php
    // Maybe display the featured image.
    if (
        give_is_setting_enabled($give_settings['form_featured_img'])
        && has_post_thumbnail()
    ) {
        /*
         * Filters the image size used in card layouts.
         *
         * @param string The image size.
         * @param array  Form grid attributes.
         */
        $image_size = apply_filters('give_form_grid_image_size', $atts['image_size'], $atts);
        $image_attr = '';
        ?>

        <div class="give-card__media">

            <?php if ('auto' !== $atts['image_height']) {
                $image_attr = array(
                    'style' => 'height: ' . $atts['image_height'],
                );
            } ?>

            <div class="give-card__thumbnail">
                <?php the_post_thumbnail($image_size, $image_attr); ?>
            </div>

            <?php
            if ($income >= $goal) {
                printf('<div class="give-card__label success">%1$s</div>', esc_html__('Successful', 'gainlove'));
            } else {
                printf('<div class="give-card__label unsuccess">%1$s</div>', esc_html__('Unsuccessful', 'gainlove'));
            }

            $video   = get_post_meta($form_id, 'osf_give_video', true);
            $gallery = get_post_meta($form_id, 'osf_give_gallery', true);
            ?>

            <div class="opal-popup-wrapper">
                <?php if ($gallery) { ?>
                    <div class="opal-image-popup">
                        <div data-gainlove-id="<?php echo esc_html($form_id) ?>" data-toogle="gainlove-gallery">
                            <i class="opal-icon-image"></i>
                        </div>
                    </div>
                <?php } ?>
                <?php if ($video) { ?>
                    <div class="opal-video-popup">
                        <div data-gainlove-id="<?php echo esc_html($form_id) ?>" data-toogle="gainlove-video">
                            <i class="opal-icon-video"></i>
                        </div>
                    </div>
                <?php } ?>
            </div>

            <?php
            if (
                give_is_setting_enabled(get_post_meta($form_id, '_give_goal_option', true))
                && true === $atts['show_goal']
            ) {
                echo '<div class="give-card__progress bottom">';
                give_show_goal_progress($form_id);
                echo '</div>';
            }
            ?>
        </div>
        <?php
    }
    ?>

</div>
