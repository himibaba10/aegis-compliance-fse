<?php
/**
 * Site Survey / Risk Assessment enquiry form.
 *
 * @package AegisCompliance\Core\Forms
 */

declare(strict_types=1);

namespace AegisCompliance\Core\Forms;

if (!defined('ABSPATH')) {
    exit;
}

use AegisCompliance\Core\Contracts\Registrable;

final class SurveyForm implements Registrable
{
    public const ACTION = 'aegis_submit_survey';

    private const NONCE_ACTION = 'aegis_survey_nonce_action';
    private const NONCE_FIELD = 'aegis_survey_nonce';

    public function register(): void
    {
        add_shortcode('aegis_survey_form', [$this, 'render']);
        add_action('admin_post_' . self::ACTION, [$this, 'handle_submission']); //runs when logged-in users submit
        add_action('admin_post_nopriv_' . self::ACTION, [$this, 'handle_submission']); //runs when guests submit
    }

    public function render(): string
    {
        // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Display-only status flag from PRG redirect.
        $status = isset($_GET['aegis_survey']) ? sanitize_key((string) wp_unslash($_GET['aegis_survey'])) : '';

        ob_start();
        ?>
        <div class="aegis-survey-form-wrapper">
            <?php if ('success' === $status): ?>
                <div class="aegis-notice aegis-notice--success" role="status">
                    <p><?php echo esc_html__('Thank you. Your site survey request has been received—a compliance engineer will respond within 1 working day.', 'aegis-compliance-core'); ?>
                    </p>
                </div>
            <?php elseif ('error' === $status): ?>
                <div class="aegis-notice aegis-notice--error" role="alert">
                    <p><?php echo esc_html__('Please complete all required fields with a valid work email address and try again.', 'aegis-compliance-core'); ?>
                    </p>
                </div>
            <?php endif; ?>

            <form class="aegis-survey-form" method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
                <input type="hidden" name="action" value="<?php echo esc_attr(self::ACTION); ?>">
                <?php wp_nonce_field(self::NONCE_ACTION, self::NONCE_FIELD); ?>

                <div style="position:absolute;left:-9999px;" aria-hidden="true">
                    <label for="aegis_website"><?php echo esc_html__('Website', 'aegis-compliance-core'); ?></label>
                    <input type="text" id="aegis_website" name="aegis_website" value="" tabindex="-1" autocomplete="off">
                </div>

                <div class="aegis-form-grid">
                    <div class="aegis-field">
                        <label for="aegis_name"><?php echo esc_html__('Full Name *', 'aegis-compliance-core'); ?></label>
                        <input type="text" id="aegis_name" name="aegis_name" required>
                    </div>

                    <div class="aegis-field">
                        <label for="aegis_email"><?php echo esc_html__('Work Email *', 'aegis-compliance-core'); ?></label>
                        <input type="email" id="aegis_email" name="aegis_email" required>
                    </div>

                    <div class="aegis-field">
                        <label for="aegis_organisation"><?php echo esc_html__('Organisation / Trust *', 'aegis-compliance-core'); ?></label>
                        <input type="text" id="aegis_organisation" name="aegis_organisation" required>
                    </div>

                    <div class="aegis-field">
                        <label for="aegis_site_count"><?php echo esc_html__('Number of Sites', 'aegis-compliance-core'); ?></label>
                        <input type="number" id="aegis_site_count" name="aegis_site_count" min="1" value="1">
                    </div>

                    <div class="aegis-field aegis-field--full">
                        <label for="aegis_notes"><?php echo esc_html__('Compliance Scope / Notes', 'aegis-compliance-core'); ?></label>
                        <textarea id="aegis_notes" name="aegis_notes" rows="4"></textarea>
                    </div>

                    <div class="aegis-field aegis-field--full">
                        <button type="submit" class="wp-element-button"><?php echo esc_html__('Request Site Survey', 'aegis-compliance-core'); ?></button>
                    </div>
                </div>
            </form>
        </div>
        <?php

        return trim((string) preg_replace('/>\s+</', '><', (string) ob_get_clean()));
    }

    public function handle_submission(): void
    {
        $nonce = isset($_POST[self::NONCE_FIELD])
            ? sanitize_text_field((string) wp_unslash($_POST[self::NONCE_FIELD]))
            : '';

        if (!wp_verify_nonce($nonce, self::NONCE_ACTION)) {
            $this->redirect_with_status('error');
        }

        if (!empty($_POST['aegis_website'])) {
            $this->redirect_with_status('success');
        }

        $name = sanitize_text_field((string) wp_unslash(($_POST['aegis_name'] ?? '')));
        $email = sanitize_email((string) wp_unslash(($_POST['aegis_email'] ?? '')));
        $organisation = sanitize_text_field((string) wp_unslash(($_POST['aegis_organisation'] ?? '')));
        $site_count = max(1, absint($_POST['aegis_site_count'] ?? 1));
        $notes = wp_kses_post((string) wp_unslash(($_POST['aegis_notes'] ?? '')));

        if ('' === $name || '' === $organisation || !is_email($email)) {
            $this->redirect_with_status('error');
        }

        $to = (string) get_option('admin_email');
        $subject = sprintf(
            /* translators: %s: Organisation name */
            __('New Site Survey Request: %s', 'aegis-compliance-core'),
            $organisation
        );

        $body = sprintf(
            "Name: %s\nEmail: %s\nOrganisation: %s\nSites: %d\n\nNotes:\n%s",
            $name,
            $email,
            $organisation,
            $site_count,
            wp_strip_all_tags($notes)
        );

        $headers = [
            'Content-Type: text/plain; charset=UTF-8',
            sprintf('Reply-To: %s <%s>', $name, $email),
        ];

        $sent = wp_mail($to, $subject, $body, $headers);

        $this->redirect_with_status($sent ? 'success' : 'error');
    }

    private function redirect_with_status(string $status): never
    {
        $referer = wp_get_referer();
        $target = $referer ? $referer : home_url('/');
        $url = add_query_arg('aegis_survey', $status, remove_query_arg('aegis_survey', $target));

        wp_safe_redirect($url);
        exit;
    }
}
