<?php
/**
 * Contract for registrable plugin services.
 *
 * @package LraServices\Core\Contracts
 */

declare(strict_types=1);

namespace LraServices\Core\Contracts;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

interface Registrable
{
    public function register(): void;
}
