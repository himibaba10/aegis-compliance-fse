<?php
/**
 * Registers compiled custom blocks from build/blocks/.
 *
 * @package LraServices\Core\Blocks
 */

declare(strict_types=1);

namespace LraServices\Core\Blocks;

if (!\defined('ABSPATH')) {
    exit;
}

use LraServices\Core\Contracts\Registrable;

final class AccreditationBar implements Registrable
{
    public function register(): void
    {
        add_action('init', [$this, 'register_block']);
    }

    public function register_block(): void
    {
        $block_files = glob(LRA_CORE_PATH . 'build/blocks/*/block.json');

        if (!is_array($block_files)) {
            return;
        }

        foreach ($block_files as $block_json) {
            register_block_type(\dirname($block_json));
        }
    }
}
