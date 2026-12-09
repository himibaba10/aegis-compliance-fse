<?php
/**
 * Server-side render for the Sector Filter Pills block.
 *
 * @package LraServices\Core\Blocks
 */

declare(strict_types=1);

if (!\defined('ABSPATH')) {
    exit;
}

use LraServices\Core\Taxonomies\Sector;

$lra_sectors = get_terms([
    'taxonomy'   => Sector::TAXONOMY,
    'hide_empty' => false,
    'number'     => 8,
]);

if (is_wp_error($lra_sectors) || empty($lra_sectors)) {
    return;
}
?>
<div <?php echo get_block_wrapper_attributes(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Core helper returns escaped attributes. ?>>
    <ul class="lra-sector-pills">
        <?php
        foreach ($lra_sectors as $lra_term) :
            $lra_link = get_term_link($lra_term);
            if (is_wp_error($lra_link)) {
                continue;
            }
            ?>
            <li>
                <a class="lra-sector-pill" href="<?php echo esc_url($lra_link); ?>">
                    <?php echo esc_html($lra_term->name); ?>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>
</div>
