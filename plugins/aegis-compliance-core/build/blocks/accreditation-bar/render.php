<?php
/**
 * Server-side render for the Accreditation Trust Bar block.
 *
 * @package AegisCompliance\Core\Blocks
 */

declare(strict_types=1);

if (!\defined('ABSPATH')) {
    exit;
}

use AegisCompliance\Core\Queries\ComplianceQueries;

$aegis_query = ComplianceQueries::get_accreditations(6);

if (!$aegis_query->have_posts()) {
    return;
}
?>
<div <?php echo get_block_wrapper_attributes(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Core helper returns escaped attributes. ?>>
    <ul class="aegis-accreditation-list">
        <?php
        while ($aegis_query->have_posts()) :
            $aegis_query->the_post();
            ?>
            <li class="aegis-accreditation-pill"><?php echo esc_html(get_the_title()); ?></li>
        <?php endwhile; ?>
    </ul>
</div>
<?php
wp_reset_postdata();
