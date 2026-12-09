<?php
/**
 * Site Survey / Risk Assessment enquiry form.
 *
 * @package LraServices\Core\Forms
 */

declare(strict_types=1);

namespace LraServices\Core\Forms;

if (!defined('ABSPATH')) {
    exit;
}

use LraServices\Core\Contracts\Registrable;

final class SurveyForm implements Registrable
{
    public const ACTION = 'lra_submit_survey';

    private const NONCE_ACTION = 'lra_survey_nonce_action';
    private const NONCE_FIELD = 'lra_survey_nonce';

    public function register(): void
    {
        add_shortcode('lra_survey_form', [$this, 'render']);
        add_action('admin_post_' . self::ACTION, [$this, 'handle_submission']); //runs when logged-in users submit
        add_action('admin_post_nopriv_' . self::ACTION, [$this, 'handle_submission']); //runs when guests submit
    }

    public function render(): string
    {
        // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Display-only status flag from PRG redirect.
        $status = isset($_GET['lra_survey']) ? sanitize_key((string) wp_unslash($_GET['lra_survey'])) : '';

        ob_start();
        ?>
        <div class="lra-survey-form-wrapper">
            <?php if ('success' === $status): ?>
                <div class="lra-notice lra-notice--success" role="status">
                    <p><?php echo esc_html__('Thank you. Your site survey request has been received—a compliance engineer will respond within 1 working day.', 'lra-services-gutenberg-core'); ?>
                    </p>
                </div>
            <?php elseif ('error' === $status): ?>
                <div class="lra-notice lra-notice--error" role="alert">
                    <p><?php echo esc_html__('Please complete all required fields with a valid work email address and try again.', 'lra-services-gutenberg-core'); ?>
                    </p>
                </div>
            <?php endif; ?>

            <form class="lra-survey-form" method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
                <input type="hidden" name="action" value="<?php echo esc_attr(self::ACTION); ?>">
                <?php wp_nonce_field(self::NONCE_ACTION, self::NONCE_FIELD); ?>

                <div style="position:absolute;left:-9999px;" aria-hidden="true">
                    <label for="lra_website"><?php echo esc_html__('Website', 'lra-services-gutenberg-core'); ?></label>
                    <input type="text" id="lra_website" name="lra_website" value="" tabindex="-1" autocomplete="off">
                </div>

                <div class="lra-form-grid">
                    <div class="lra-field">
                        <label for="lra_name"><?php echo esc_html__('Full Name *', 'lra-services-gutenberg-core'); ?></label>
                        <input type="text" id="lra_name" name="lra_name" required>
                    </div>

                    <div class="lra-field">
                        <label for="lra_email"><?php echo esc_html__('Work Email *', 'lra-services-gutenberg-core'); ?></label>
                        <input type="email" id="lra_email" name="lra_email" required>
                    </div>

                    <div class="lra-field">
                        <label for="lra_organisation"><?php echo esc_html__('Organisation / Trust *', 'lra-services-gutenberg-core'); ?></label>
                        <input type="text" id="lra_organisation" name="lra_organisation" required>
                    </div>

                    <div class="lra-field">
                        <label for="lra_site_count"><?php echo esc_html__('Number of Sites', 'lra-services-gutenberg-core'); ?></label>
                        <input type="number" id="lra_site_count" name="lra_site_count" min="1" value="1">
                    </div>

                    <div class="lra-field lra-field--full">
                        <label for="lra_notes"><?php echo esc_html__('Compliance Scope / Notes', 'lra-services-gutenberg-core'); ?></label>
                        <textarea id="lra_notes" name="lra_notes" rows="4"></textarea>
                    </div>

                    <div class="lra-field lra-field--full">
                        <button type="submit" class="wp-element-button"><?php echo esc_html__('Request Site Survey', 'lra-services-gutenberg-core'); ?></button>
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

        if (!empty($_POST['lra_website'])) {
            $this->redirect_with_status('success');
        }

        $name = sanitize_text_field((string) wp_unslash(($_POST['lra_name'] ?? '')));
        $email = sanitize_email((string) wp_unslash(($_POST['lra_email'] ?? '')));
        $organisation = sanitize_text_field((string) wp_unslash(($_POST['lra_organisation'] ?? '')));
        $site_count = max(1, absint($_POST['lra_site_count'] ?? 1));
        $notes = wp_kses_post((string) wp_unslash(($_POST['lra_notes'] ?? '')));

        if ('' === $name || '' === $organisation || !is_email($email)) {
            $this->redirect_with_status('error');
        }

        $to = (string) get_option('admin_email');
        $subject = sprintf(
            /* translators: %s: Organisation name */
            __('New Site Survey Request: %s', 'lra-services-gutenberg-core'),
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
        $url = add_query_arg('lra_survey', $status, remove_query_arg('lra_survey', $target));

        wp_safe_redirect($url);
        exit;
    }
}
