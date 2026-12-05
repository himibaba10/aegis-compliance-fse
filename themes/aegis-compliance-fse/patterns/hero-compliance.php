<?php
/**
 * Title: Hero — Compliance Authority
 * Slug: aegis/hero-compliance
 * Categories: featured, banner
 * Inserter: true
 */

declare(strict_types=1);

if (!\defined('ABSPATH')) {
    exit;
}

$aegis_hero_img = get_theme_file_uri('assets/images/hero-engineer.jpg');
$aegis_sectors = get_terms([
    'taxonomy' => 'sector',
    'hide_empty' => false,
    'number' => 6,
]);
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"},"margin":{"top":"0","bottom":"0"}},"border":{"bottom":{"color":"var:preset|color|hairline","width":"1px"}}},"backgroundColor":"surface","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-surface-background-color has-background"
    style="border-bottom-color:var(--wp--preset--color--hairline);border-bottom-width:1px;margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">
    <!-- wp:columns {"align":"wide","verticalAlignment":"center","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|50","left":"var:preset|spacing|60"}}}} -->
    <div class="wp-block-columns alignwide are-vertically-aligned-center">
        <!-- wp:column {"verticalAlignment":"center","width":"50%"} -->
        <div class="wp-block-column is-vertically-aligned-center" style="flex-basis:50%">
            <!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"flex","flexWrap":"wrap"}} -->
            <div class="wp-block-group">
                <!-- wp:paragraph {"style":{"typography":{"fontWeight":"600"},"spacing":{"padding":{"top":"0.3rem","bottom":"0.3rem","left":"0.65rem","right":"0.65rem"}},"border":{"radius":"var(--wp--custom--radius--sm)"}},"backgroundColor":"teal-light","textColor":"teal-dark","fontSize":"xs"} -->
                <p class="has-teal-dark-color has-teal-light-background-color has-text-color has-background has-xs-font-size"
                    style="border-radius:var(--wp--custom--radius--sm);padding-top:0.3rem;padding-right:0.65rem;padding-bottom:0.3rem;padding-left:0.65rem;font-weight:600">
                    <?php echo esc_html__('LCA Registered', 'aegis-compliance-fse'); ?></p>
                <!-- /wp:paragraph -->

                <!-- wp:paragraph {"style":{"typography":{"fontWeight":"600"},"spacing":{"padding":{"top":"0.3rem","bottom":"0.3rem","left":"0.65rem","right":"0.65rem"}},"border":{"radius":"var(--wp--custom--radius--sm)"}},"backgroundColor":"hairline","textColor":"navy","fontSize":"xs"} -->
                <p class="has-navy-color has-hairline-background-color has-text-color has-background has-xs-font-size"
                    style="border-radius:var(--wp--custom--radius--sm);padding-top:0.3rem;padding-right:0.65rem;padding-bottom:0.3rem;padding-left:0.65rem;font-weight:600">
                    <?php echo esc_html__('ISO 9001:2015', 'aegis-compliance-fse'); ?></p>
                <!-- /wp:paragraph -->

                <!-- wp:paragraph {"style":{"typography":{"fontWeight":"600"},"spacing":{"padding":{"top":"0.3rem","bottom":"0.3rem","left":"0.65rem","right":"0.65rem"}},"border":{"radius":"var(--wp--custom--radius--sm)"}},"backgroundColor":"hairline","textColor":"navy","fontSize":"xs"} -->
                <p class="has-navy-color has-hairline-background-color has-text-color has-background has-xs-font-size"
                    style="border-radius:var(--wp--custom--radius--sm);padding-top:0.3rem;padding-right:0.65rem;padding-bottom:0.3rem;padding-left:0.65rem;font-weight:600">
                    <?php echo esc_html__('SafeContractor', 'aegis-compliance-fse'); ?></p>
                <!-- /wp:paragraph -->
            </div>
            <!-- /wp:group -->

            <!-- wp:heading {"level":1,"fontSize":"display"} -->
            <h1 class="wp-block-heading has-display-font-size">
                <?php echo esc_html__('Audit-Ready Water Safety for Regulated UK Estates.', 'aegis-compliance-fse'); ?>
            </h1>
            <!-- /wp:heading -->

            <!-- wp:paragraph {"textColor":"slate","fontSize":"md"} -->
            <p class="has-slate-color has-text-color has-md-font-size">
                <?php echo esc_html__('Independent Legionella risk assessments, cold water tank disinfection, TMV servicing, and UKAS microbiological sampling delivered with transparent SLAs and full statutory documentation.', 'aegis-compliance-fse'); ?>
            </p>
            <!-- /wp:paragraph -->

            <!-- wp:buttons {"style":{"spacing":{"margin":{"top":"var:preset|spacing|30"}}}} -->
            <div class="wp-block-buttons" style="margin-top:var(--wp--preset--spacing--30)">
                <!-- wp:button -->
                <div class="wp-block-button"><a class="wp-block-button__link wp-element-button"
                        href="#survey"><?php echo esc_html__('Schedule a Site Audit', 'aegis-compliance-fse'); ?></a>
                </div>
                <!-- /wp:button -->

                <!-- wp:button {"backgroundColor":"base","textColor":"navy","style":{"border":{"width":"1px","color":"var:preset|color|hairline"}}} -->
                <div class="wp-block-button"><a class="wp-block-button__link has-navy-color has-base-background-color has-text-color has-background has-border-color wp-element-button" href="/case-studies/" style="border-color:var(--wp--preset--color--hairline);border-width:1px"><?php echo esc_html__('Browse Case Studies', 'aegis-compliance-fse'); ?></a></div>
                <!-- /wp:button -->
            </div>
            <!-- /wp:buttons -->

            <?php if (!is_wp_error($aegis_sectors) && !empty($aegis_sectors)): ?>
                <!-- wp:group {"style":{"spacing":{"margin":{"top":"var:preset|spacing|40"},"blockGap":"var:preset|spacing|20"}},"layout":{"type":"constrained"}} -->
                <div class="wp-block-group" style="margin-top:var(--wp--preset--spacing--40)">
                    <!-- wp:paragraph {"style":{"typography":{"fontWeight":"600","textTransform":"uppercase","letterSpacing":"0.05em"}},"textColor":"slate","fontSize":"xs"} -->
                    <p class="has-slate-color has-text-color has-xs-font-size"
                        style="font-weight:600;letter-spacing:0.05em;text-transform:uppercase">
                        <?php echo esc_html__('Filter Services by Sector:', 'aegis-compliance-fse'); ?></p>
                    <!-- /wp:paragraph -->

                    <!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"flex","flexWrap":"wrap"}} -->
                    <div class="wp-block-group">
                        <?php foreach ($aegis_sectors as $aegis_term):
                            $aegis_term_link = get_term_link($aegis_term);
                            if (is_wp_error($aegis_term_link)) {
                                continue;
                            }
                            ?>
                            <!-- wp:paragraph {"style":{"typography":{"fontWeight":"500"},"spacing":{"padding":{"top":"0.35rem","bottom":"0.35rem","left":"0.85rem","right":"0.85rem"}},"border":{"radius":"var(--wp--custom--radius--pill)","width":"1px","color":"var:preset|color|hairline"},"elements":{"link":{"color":{"text":"var:preset|color|navy"}}}},"backgroundColor":"base","textColor":"navy","fontSize":"xs"} -->
                            <p class="has-border-color has-navy-color has-base-background-color has-text-color has-background has-link-color has-xs-font-size" style="border-color:var(--wp--preset--color--hairline);border-width:1px;border-radius:var(--wp--custom--radius--pill);padding-top:0.35rem;padding-right:0.85rem;padding-bottom:0.35rem;padding-left:0.85rem;font-weight:500"><a href="<?php echo esc_url($aegis_term_link); ?>"><?php echo esc_html($aegis_term->name); ?></a></p>
                            <!-- /wp:paragraph -->
                        <?php endforeach; ?>
                    </div>
                    <!-- /wp:group -->
                </div>
                <!-- /wp:group -->
            <?php endif; ?>
        </div>
        <!-- /wp:column -->

        <!-- wp:column {"verticalAlignment":"center","width":"50%"} -->
        <div class="wp-block-column is-vertically-aligned-center" style="flex-basis:50%">
            <!-- wp:group {"className":"aegis-card-frame","style":{"spacing":{"padding":{"top":"0","bottom":"0","left":"0","right":"0"},"blockGap":"0"},"border":{"radius":"var(--wp--custom--radius--lg)","width":"1px","color":"var:preset|color|hairline"},"shadow":"var(--wp--custom--shadow--elevated)"},"backgroundColor":"base","layout":{"type":"constrained"}} -->
            <div class="wp-block-group aegis-card-frame has-border-color has-base-background-color has-background" style="border-color:var(--wp--preset--color--hairline);border-width:1px;border-radius:var(--wp--custom--radius--lg);padding-top:0;padding-right:0;padding-bottom:0;padding-left:0;box-shadow:var(--wp--custom--shadow--elevated)">
                <!-- wp:image {"width":"100%","height":"340px","scale":"cover","sizeSlug":"full","linkDestination":"none"} -->
                <figure class="wp-block-image size-full is-resized"><img src="<?php echo esc_url($aegis_hero_img); ?>" alt="<?php echo esc_attr__('UK water hygiene compliance engineer inspecting stainless steel commercial plant room', 'aegis-compliance-fse'); ?>" style="object-fit:cover;width:100%;height:340px"/></figure>
                <!-- /wp:image -->

                <!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|30","bottom":"var:preset|spacing|30","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}},"border":{"top":{"color":"var:preset|color|hairline","width":"1px"}}},"backgroundColor":"base","layout":{"type":"flex","justifyContent":"space-between","flexWrap":"wrap"}} -->
                <div class="wp-block-group has-base-background-color has-background"
                    style="border-top-color:var(--wp--preset--color--hairline);border-top-width:1px;padding-top:var(--wp--preset--spacing--30);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--30);padding-left:var(--wp--preset--spacing--40)">
                    <!-- wp:paragraph {"style":{"typography":{"fontWeight":"600"}},"textColor":"navy","fontSize":"xs"} -->
                    <p class="has-navy-color has-text-color has-xs-font-size" style="font-weight:600"><span
                            aria-hidden="true"
                            style="display:inline-block;width:10px;height:10px;border-radius:9999px;background-color:var(--wp--preset--color--teal);margin-right:6px"></span><?php echo esc_html__('Next Site Survey Slot: Within 48 Hours', 'aegis-compliance-fse'); ?>
                    </p>
                    <!-- /wp:paragraph -->

                    <!-- wp:paragraph {"style":{"typography":{"fontWeight":"600"}},"textColor":"teal","fontSize":"xs"} -->
                    <p class="has-teal-color has-text-color has-xs-font-size" style="font-weight:600">
                        <?php echo esc_html__('BS 8580-1 · ACOP L8', 'aegis-compliance-fse'); ?></p>
                    <!-- /wp:paragraph -->
                </div>
                <!-- /wp:group -->
            </div>
            <!-- /wp:group -->
        </div>
        <!-- /wp:column -->
    </div>
    <!-- /wp:columns -->
</div>
<!-- /wp:group -->