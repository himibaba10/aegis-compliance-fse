<?php
/**
 * Server-side render for the Accreditation Trust Bar block.
 *
 * @package LraServices\Core\Blocks
 */

declare(strict_types=1);

if (!\defined('ABSPATH')) {
    exit;
}

use LraServices\Core\Queries\ComplianceQueries;

$lra_query = ComplianceQueries::get_accreditations(6);

if (!$lra_query->have_posts()) {
    return;
}
?>
<div <?php echo get_block_wrapper_attributes(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Core helper returns escaped attributes. ?>>
    <ul class="lra-accreditation-list">
        <?php
        while ($lra_query->have_posts()) :
            $lra_query->the_post();
            ?>
            <li class="lra-accreditation-pill"><?php echo esc_html(get_the_title()); ?></li>
        <?php endwhile; ?>
    </ul>
</div>
<?php
wp_reset_postdata();
