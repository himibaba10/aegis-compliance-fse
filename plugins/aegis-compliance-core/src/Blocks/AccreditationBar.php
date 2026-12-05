<?php
/**
 * Registers compiled custom blocks from build/blocks/.
 *
 * @package AegisCompliance\Core\Blocks
 */

declare(strict_types=1);

namespace AegisCompliance\Core\Blocks;

if (!\defined('ABSPATH')) {
    exit;
}

use AegisCompliance\Core\Contracts\Registrable;

final class AccreditationBar implements Registrable
{
    public function register(): void
    {
        add_action('init', [$this, 'register_block']);
    }

    public function register_block(): void
    {
        $block_dir = AEGIS_CORE_PATH . 'build/blocks/accreditation-bar';

        if (file_exists($block_dir . '/block.json')) {
            register_block_type($block_dir);
        }
    }
}
