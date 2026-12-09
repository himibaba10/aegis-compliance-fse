<?php
/**
 * Title: Site Footer
 * Slug: lra/footer
 * Description: Footer with brand, link columns, bound contact details and bottom card.
 * Inserter: no
 *
 * @package LraServices\Theme
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

$lra_bg   = get_theme_file_uri('assets/images/footer-bg.webp');
$lra_logo = get_theme_file_uri('assets/images/logo-footer.webp');

$lra_mail_icon  = '<svg class="lra-icon" aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/></svg>';
$lra_phone_icon = '<svg class="lra-icon" aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>';
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"0","bottom":"0"},"margin":{"top":"0","bottom":"0"},"blockGap":"0"},"border":{"top":{"color":"var:preset|color|aqua","width":"3px"}}},"className":"lra-footer","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull lra-footer" style="border-top-color:var(--wp--preset--color--aqua);border-top-width:3px;margin-top:0;margin-bottom:0;padding-top:0;padding-bottom:0">

    <!-- wp:cover {"url":"<?php echo esc_url($lra_bg); ?>","dimRatio":85,"overlayColor":"primary","isUserOverlayColor":true,"minHeight":0,"align":"full","style":{"spacing":{"padding":{"top":"60px","bottom":"80px"}}},"textColor":"base","layout":{"type":"constrained"}} -->
    <div class="wp-block-cover alignfull has-base-color has-text-color" style="padding-top:60px;padding-bottom:80px"><span aria-hidden="true" class="wp-block-cover__background has-primary-background-color has-background-dim-85 has-background-dim"></span><img class="wp-block-cover__image-background" alt="" src="<?php echo esc_url($lra_bg); ?>" loading="lazy" decoding="async" data-object-fit="cover"/><div class="wp-block-cover__inner-container">

        <!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"2rem","left":"20px"}}},"className":"lra-footer-cols"} -->
        <div class="wp-block-columns alignwide lra-footer-cols">

            <!-- wp:column {"width":"28.8%"} -->
            <div class="wp-block-column" style="flex-basis:28.8%">
                <!-- wp:image {"width":"170px","sizeSlug":"full","linkDestination":"none","style":{"spacing":{"margin":{"top":"0","bottom":"16px"}}}} -->
                <figure class="wp-block-image size-full is-resized" style="margin-top:0;margin-bottom:16px"><img src="<?php echo esc_url($lra_logo); ?>" alt="<?php echo esc_attr__('LRA Services', 'lra-services-gutenberg'); ?>" width="170" height="89" loading="lazy" decoding="async" style="width:170px"/></figure>
                <!-- /wp:image -->

                <!-- wp:paragraph {"textColor":"base","style":{"typography":{"fontSize":"18px","lineHeight":"1.5"},"spacing":{"margin":{"top":"0"}}}} -->
                <p class="has-base-color has-text-color" style="margin-top:0;font-size:18px;line-height:1.5"><?php echo esc_html__('Safe, Compliant, Reliable Water Hygiene Solutions Nationwide.', 'lra-services-gutenberg'); ?></p>
                <!-- /wp:paragraph -->
            </div>
            <!-- /wp:column -->

            <!-- wp:column {"width":"13.2%"} -->
            <div class="wp-block-column" style="flex-basis:13.2%">
                <!-- wp:heading {"level":3,"textColor":"base","style":{"typography":{"fontSize":"1.5rem","lineHeight":"1"}}} -->
                <h3 class="wp-block-heading has-base-color has-text-color" style="font-size:1.5rem;line-height:1"><?php echo esc_html__('Useful Links', 'lra-services-gutenberg'); ?></h3>
                <!-- /wp:heading -->

                <!-- wp:list {"className":"lra-footer-links"} -->
                <ul class="wp-block-list lra-footer-links">
                    <!-- wp:list-item --><li><a href="/about-us/"><?php echo esc_html__('About Us', 'lra-services-gutenberg'); ?></a></li><!-- /wp:list-item -->
                    <!-- wp:list-item --><li><a href="/sectors/"><?php echo esc_html__('Sectors', 'lra-services-gutenberg'); ?></a></li><!-- /wp:list-item -->
                    <!-- wp:list-item --><li><a href="/services/"><?php echo esc_html__('Services', 'lra-services-gutenberg'); ?></a></li><!-- /wp:list-item -->
                    <!-- wp:list-item --><li><a href="/legionella-training-courses-uk/"><?php echo esc_html__('Training Courses', 'lra-services-gutenberg'); ?></a></li><!-- /wp:list-item -->
                </ul>
                <!-- /wp:list -->
            </div>
            <!-- /wp:column -->

            <!-- wp:column {"width":"26.4%"} -->
            <div class="wp-block-column" style="flex-basis:26.4%">
                <!-- wp:heading {"level":3,"textColor":"base","style":{"typography":{"fontSize":"1.5rem","lineHeight":"1"}}} -->
                <h3 class="wp-block-heading has-base-color has-text-color" style="font-size:1.5rem;line-height:1"><?php echo esc_html__('Services', 'lra-services-gutenberg'); ?></h3>
                <!-- /wp:heading -->

                <!-- wp:list {"className":"lra-footer-links"} -->
                <ul class="wp-block-list lra-footer-links">
                    <!-- wp:list-item --><li><a href="/services/legionella-risk-assessment-uk/"><?php echo esc_html__('Legionella &amp; Risk Assessments', 'lra-services-gutenberg'); ?></a></li><!-- /wp:list-item -->
                    <!-- wp:list-item --><li><a href="/services/water-hygiene-services-uk/"><?php echo esc_html__('Water Hygiene Monitoring &amp; Environmental Services', 'lra-services-gutenberg'); ?></a></li><!-- /wp:list-item -->
                    <!-- wp:list-item --><li><a href="/services/water-treatment-services-uk/"><?php echo esc_html__('Water Treatment &amp; Systems Services', 'lra-services-gutenberg'); ?></a></li><!-- /wp:list-item -->
                </ul>
                <!-- /wp:list -->
            </div>
            <!-- /wp:column -->

            <!-- wp:column {"width":"24.5%"} -->
            <div class="wp-block-column" style="flex-basis:24.5%">
                <!-- wp:heading {"level":3,"textColor":"base","style":{"typography":{"fontSize":"1.5rem","lineHeight":"1"}}} -->
                <h3 class="wp-block-heading has-base-color has-text-color" style="font-size:1.5rem;line-height:1"><?php echo esc_html__('Contact', 'lra-services-gutenberg'); ?></h3>
                <!-- /wp:heading -->

                <!-- wp:group {"className":"lra-footer-contact","style":{"spacing":{"blockGap":"0.5rem","margin":{"top":"29px"}}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"}} -->
                <div class="wp-block-group lra-footer-contact" style="margin-top:29px">
                    <!-- wp:html -->
                    <?php echo $lra_mail_icon; // phpcs:ignore WordPress.Security.EscapeOutput -- static SVG. ?>
                    <!-- /wp:html -->
                    <!-- wp:paragraph {"style":{"spacing":{"margin":{"top":"0","bottom":"0"}}}} -->
                    <p style="margin-top:0;margin-bottom:0"><?php echo esc_html__('Contact Us:', 'lra-services-gutenberg'); ?></p>
                    <!-- /wp:paragraph -->
                    <!-- wp:buttons {"layout":{"type":"flex","flexWrap":"nowrap"}} -->
                    <div class="wp-block-buttons">
                        <!-- wp:button {"className":"is-style-plain-link","fontSize":"md","metadata":{"bindings":{"url":{"source":"lra/site-options","args":{"key":"email_link"}},"text":{"source":"lra/site-options","args":{"key":"email"}}}}} -->
                        <div class="wp-block-button has-custom-font-size is-style-plain-link has-md-font-size"><a class="wp-block-button__link wp-element-button" href="mailto:enquiries@lraservices.co.uk">enquiries@lraservices.co.uk</a></div>
                        <!-- /wp:button -->
                    </div>
                    <!-- /wp:buttons -->
                </div>
                <!-- /wp:group -->

                <!-- wp:group {"className":"lra-footer-contact","style":{"spacing":{"blockGap":"0.5rem","margin":{"top":"10px"}}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"}} -->
                <div class="wp-block-group lra-footer-contact" style="margin-top:10px">
                    <!-- wp:html -->
                    <?php echo $lra_phone_icon; // phpcs:ignore WordPress.Security.EscapeOutput -- static SVG. ?>
                    <!-- /wp:html -->
                    <!-- wp:paragraph {"style":{"spacing":{"margin":{"top":"0","bottom":"0"}}}} -->
                    <p style="margin-top:0;margin-bottom:0"><?php echo esc_html__('Call Us:', 'lra-services-gutenberg'); ?></p>
                    <!-- /wp:paragraph -->
                    <!-- wp:buttons {"layout":{"type":"flex","flexWrap":"nowrap"}} -->
                    <div class="wp-block-buttons">
                        <!-- wp:button {"className":"is-style-plain-link","fontSize":"md","metadata":{"bindings":{"url":{"source":"lra/site-options","args":{"key":"phone_tel"}},"text":{"source":"lra/site-options","args":{"key":"phone_label"}}}}} -->
                        <div class="wp-block-button has-custom-font-size is-style-plain-link has-md-font-size"><a class="wp-block-button__link wp-element-button" href="tel:03442163010">0344 216 3010</a></div>
                        <!-- /wp:button -->
                    </div>
                    <!-- /wp:buttons -->
                </div>
                <!-- /wp:group -->
            </div>
            <!-- /wp:column -->

        </div>
        <!-- /wp:columns -->

        <!-- wp:group {"align":"wide","style":{"spacing":{"padding":{"top":"25px","bottom":"25px","left":"50px","right":"50px"},"margin":{"top":"80px"}},"border":{"radius":"24px"}},"backgroundColor":"base","textColor":"ink","className":"lra-footer-bar","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"center"}} -->
        <div class="wp-block-group alignwide lra-footer-bar has-ink-color has-base-background-color has-text-color has-background" style="border-radius:24px;margin-top:80px;padding-top:25px;padding-right:50px;padding-bottom:25px;padding-left:50px">
            <!-- wp:paragraph {"style":{"spacing":{"margin":{"top":"0","bottom":"0"}}},"metadata":{"bindings":{"content":{"source":"lra/site-options","args":{"key":"copyright"}}}}} -->
            <p style="margin-top:0;margin-bottom:0">Copyright © 2026, LRA Services</p>
            <!-- /wp:paragraph -->

            <!-- wp:group {"style":{"spacing":{"blockGap":"0"}},"className":"lra-footer-legal","layout":{"type":"flex","flexWrap":"wrap","verticalAlignment":"center"}} -->
            <div class="wp-block-group lra-footer-legal">
                <!-- wp:paragraph {"style":{"spacing":{"margin":{"top":"0","bottom":"0"}}}} -->
                <p style="margin-top:0;margin-bottom:0"><a href="/privacy-policy/"><?php echo esc_html__('Privacy Policy', 'lra-services-gutenberg'); ?></a></p>
                <!-- /wp:paragraph -->

                <!-- wp:paragraph {"className":"lra-divided","style":{"spacing":{"margin":{"top":"0","bottom":"0"}}}} -->
                <p class="lra-divided" style="margin-top:0;margin-bottom:0"><a href="/term-of-services/"><?php echo esc_html__('Terms &amp; Conditions', 'lra-services-gutenberg'); ?></a></p>
                <!-- /wp:paragraph -->

                <!-- wp:buttons {"className":"lra-divided"} -->
                <div class="wp-block-buttons lra-divided">
                    <!-- wp:button {"className":"is-style-plain-link lra-linkedin","metadata":{"bindings":{"url":{"source":"lra/site-options","args":{"key":"linkedin"}}}}} -->
                    <div class="wp-block-button is-style-plain-link lra-linkedin"><a class="wp-block-button__link wp-element-button" href="https://www.linkedin.com/company/lra-services" target="_blank" rel="noopener noreferrer">LinkedIn</a></div>
                    <!-- /wp:button -->
                </div>
                <!-- /wp:buttons -->
            </div>
            <!-- /wp:group -->
        </div>
        <!-- /wp:group -->

    </div></div>
    <!-- /wp:cover -->

</div>
<!-- /wp:group -->
