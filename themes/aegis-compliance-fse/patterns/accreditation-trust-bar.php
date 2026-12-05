<?php
/**
 * Title: Accreditation Trust Bar
 * Slug: aegis/accreditation-trust-bar
 * Categories: featured
 * Inserter: true
 */

declare(strict_types=1);

if (!\defined('ABSPATH')) {
    exit;
}
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40"},"margin":{"top":"0","bottom":"0"}},"border":{"bottom":{"color":"var:preset|color|hairline","width":"1px"}}},"backgroundColor":"base","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-base-background-color has-background" style="border-bottom-color:var(--wp--preset--color--hairline);border-bottom-width:1px;margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40)">
    <!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","justifyContent":"space-between","flexWrap":"wrap","verticalAlignment":"center"}} -->
    <div class="wp-block-group alignwide">
        <!-- wp:paragraph {"style":{"typography":{"fontWeight":"600","textTransform":"uppercase","letterSpacing":"0.05em"}},"textColor":"slate","fontSize":"xs"} -->
        <p class="has-slate-color has-text-color has-xs-font-size" style="font-weight:600;letter-spacing:0.05em;text-transform:uppercase"><?php echo esc_html__('Accreditations & Statutory Alignment', 'aegis-compliance-fse'); ?></p>
        <!-- /wp:paragraph -->

        <!-- wp:aegis/accreditation-bar /-->
    </div>
    <!-- /wp:group -->
</div>
<!-- /wp:group -->
