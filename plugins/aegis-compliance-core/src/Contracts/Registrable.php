<?php
/**
 * Contract for registrable plugin services.
 *
 * @package AegisCompliance\Core\Contracts
 */

declare(strict_types=1);

namespace AegisCompliance\Core\Contracts;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

interface Registrable
{
    public function register(): void;
}
