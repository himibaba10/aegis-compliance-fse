<?php
/**
 * Title: Home Hero
 * Slug: lra/hero
 * Description: Full-width hero with eyebrow, H1, intro text and two buttons over a navy-gradient photo.
 * Categories: lra-sections
 * Keywords: hero, banner
 *
 * The photo is served as AVIF in three sizes: functions.php adds the srcset and
 * high-priority loading to the <img> of any Cover that has the "lra-hero" class.
 *
 * @package LraServices\Theme
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

$lra_hero_bg = get_theme_file_uri('assets/images/hero-1280.avif');
$lra_gradient = 'linear-gradient(90deg,#001433 50%,rgba(22,111,200,0.46) 100%)';
?>
<!-- wp:cover {"url":"<?php echo esc_url($lra_hero_bg); ?>","dimRatio":70,"customGradient":"<?php echo esc_attr($lra_gradient); ?>","isUserOverlayColor":false,"minHeight":650,"contentPosition":"center left","align":"full","className":"lra-hero","style":{"spacing":{"padding":{"top":"0","bottom":"0","left":"20px","right":"20px"}}},"textColor":"base","layout":{"type":"constrained","contentSize":"1280px"}} -->
<div class="wp-block-cover alignfull has-custom-content-position is-position-center-left lra-hero has-base-color has-text-color" style="padding-top:0;padding-right:20px;padding-bottom:0;padding-left:20px;min-height:650px"><img class="wp-block-cover__image-background" alt="" src="<?php echo esc_url($lra_hero_bg); ?>" data-object-fit="cover"/><span aria-hidden="true" class="wp-block-cover__background has-background-dim-70 has-background-dim wp-block-cover__gradient-background has-background-gradient" style="background:<?php echo esc_attr($lra_gradient); ?>"></span><div class="wp-block-cover__inner-container">

    <!-- wp:group {"className":"lra-hero-content","layout":{"type":"default"}} -->
    <div class="wp-block-group lra-hero-content">

        <!-- wp:paragraph {"className":"lra-hero-eyebrow lra-rise","textColor":"aqua"} -->
        <p class="lra-hero-eyebrow lra-rise has-aqua-color has-text-color"><?php echo esc_html__('Legionella Risk Assessments UK', 'lra-services-gutenberg'); ?></p>
        <!-- /wp:paragraph -->

        <!-- wp:heading {"level":1,"className":"lra-hero-title lra-rise","textColor":"base"} -->
        <h1 class="wp-block-heading lra-hero-title lra-rise has-base-color has-text-color"><?php echo esc_html__('Legionella Risk Assessments & Water Hygiene Services Across the UK', 'lra-services-gutenberg'); ?></h1>
        <!-- /wp:heading -->

        <!-- wp:paragraph {"className":"lra-hero-text lra-rise","textColor":"base"} -->
        <p class="lra-hero-text lra-rise has-base-color has-text-color"><?php echo esc_html__('Protecting assets, people, and compliance through fully accredited water hygiene and treatment solutions.', 'lra-services-gutenberg'); ?></p>
        <!-- /wp:paragraph -->

        <!-- wp:buttons {"className":"lra-hero-buttons lra-rise","layout":{"type":"flex","flexWrap":"wrap"}} -->
        <div class="wp-block-buttons lra-hero-buttons lra-rise">
            <!-- wp:button {"url":"/contact-us/"} -->
            <div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="/contact-us/"><?php echo esc_html__('Request a Site Assessment', 'lra-services-gutenberg'); ?></a></div>
            <!-- /wp:button -->

            <!-- wp:button {"url":"/services/","className":"is-style-reverse"} -->
            <div class="wp-block-button is-style-reverse"><a class="wp-block-button__link wp-element-button" href="/services/"><?php echo esc_html__('View Services', 'lra-services-gutenberg'); ?></a></div>
            <!-- /wp:button -->
        </div>
        <!-- /wp:buttons -->

    </div>
    <!-- /wp:group -->

</div></div>
<!-- /wp:cover -->
