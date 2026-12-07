<?php
/**
 * Server-side render for the Sector Filter Pills block.
 *
 * @package AegisCompliance\Core\Blocks
 */

declare(strict_types=1);

if (!\defined('ABSPATH')) {
    exit;
}

use AegisCompliance\Core\Taxonomies\Sector;

$aegis_sectors = get_terms([
    'taxonomy'   => Sector::TAXONOMY,
    'hide_empty' => false,
    'number'     => 8,
]);

if (is_wp_error($aegis_sectors) || empty($aegis_sectors)) {
    return;
}
?>
<div <?php echo get_block_wrapper_attributes(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Core helper returns escaped attributes. ?>>
    <ul class="aegis-sector-pills">
        <?php
        foreach ($aegis_sectors as $aegis_term) :
            $aegis_link = get_term_link($aegis_term);
            if (is_wp_error($aegis_link)) {
                continue;
            }
            ?>
            <li>
                <a class="aegis-sector-pill" href="<?php echo esc_url($aegis_link); ?>">
                    <?php echo esc_html($aegis_term->name); ?>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>
</div>
