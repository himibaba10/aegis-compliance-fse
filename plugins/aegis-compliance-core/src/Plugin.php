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

use AegisCompliance\Core\Blocks\AccreditationBar;
use AegisCompliance\Core\Contracts\Registrable;

use AegisCompliance\Core\PostTypes\Accreditation;
use AegisCompliance\Core\PostTypes\CaseStudy;
use AegisCompliance\Core\PostTypes\ComplianceService;

use AegisCompliance\Core\Taxonomies\Sector;
use AegisCompliance\Core\Taxonomies\RegulationStandard;

use AegisCompliance\Core\Meta\ServiceMeta;
use AegisCompliance\Core\Meta\BlockBindings;

use AegisCompliance\Core\Forms\SurveyForm;

use AegisCompliance\Core\Queries\ArchiveFilters;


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

    /**
     * @return list<Registrable>
     */
    private function get_services(): array
    {
        return [
            new ComplianceService(),
            new CaseStudy(),
            new Accreditation(),
            new Sector(),
            new RegulationStandard(),
            new ServiceMeta(),
            new SurveyForm(),
            new AccreditationBar(),
            new BlockBindings(),
            new ArchiveFilters()
        ];
    }

    private function register_services(): void
    {
        foreach ($this->get_services() as $service) {
            $service->register();
        }
    }

    public static function activate(): void
    {
        (new ComplianceService())->register_post_type();
        (new CaseStudy())->register_post_type();
        (new Sector())->register_taxonomy();
        (new RegulationStandard())->register_taxonomy();

        flush_rewrite_rules();
    }

    public static function deactivate(): void
    {
        flush_rewrite_rules();
    }
}
