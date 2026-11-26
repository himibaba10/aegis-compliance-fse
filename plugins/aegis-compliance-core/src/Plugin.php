<?php
/**
 * Main plugin bootstrapper.
 *
 * @package AegisCompliance\Core
 */

declare(strict_types=1);

namespace AegisCompliance\Core;

if (!defined('ABSPATH')) {
	exit;
}

final class Plugin
{

	private static ?self $instance = null;

	private bool $booted = false;

	private function __construct()
	{
	}

	public static function instance(): self
	{
		if (null === self::$instance) {
			self::$instance = new self();
		}

		return self::$instance;
	}

	public function boot(): void
	{
		if ($this->booted) {
			return;
		}

		$this->booted = true;
		$this->register_services();
	}

	private function register_services(): void
	{
		// Services (CPTs, taxonomies, meta, queries, forms) will be registered here.
	}

	public static function activate(): void
	{
		// CPTs will be registered and rewrite rules flushed here in Step 2.
	}

	public static function deactivate(): void
	{
		flush_rewrite_rules();
	}
}
