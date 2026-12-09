<?php
/**
 * Admin screen where the client edits the global site details.
 *
 * @package LraServices\Core\Settings
 */

declare(strict_types=1);

namespace LraServices\Core\Settings;

if (!\defined('ABSPATH')) {
    exit;
}

use LraServices\Core\Contracts\Registrable;

final class SiteOptionsPage implements Registrable
{
    private const PAGE_SLUG = 'lra-site-details';
    private const CAPABILITY = 'manage_options';

    public function register(): void
    {
        add_action('admin_menu', [$this, 'add_menu']);
        add_action('admin_head', [$this, 'print_menu_icon_css']);
    }

    public function add_menu(): void
    {
        add_menu_page(
            __('Site Details', 'lra-services-gutenberg-core'),
            __('Site Details', 'lra-services-gutenberg-core'),
            self::CAPABILITY,
            self::PAGE_SLUG,
            [$this, 'render'],
            'none', // Icon is drawn by print_menu_icon_css() with the @wordpress/icons "info" glyph.
            3
        );
    }

    /**
     * Draws the "info" icon from @wordpress/icons as a CSS mask so it takes the
     * admin menu's own colour (normal, hover, active) like the other menu icons.
     */
    public function print_menu_icon_css(): void
    {
        $svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="black" stroke-width="1.5" stroke-linejoin="round"><path d="M12 16V11M12 9.5V8M19.25 12C19.25 16.0041 16.0041 19.25 12 19.25C7.99594 19.25 4.75 16.0041 4.75 12C4.75 7.99594 7.99594 4.75 12 4.75C16.0041 4.75 19.25 7.99594 19.25 12Z"/></svg>';
        $uri = 'data:image/svg+xml;base64,' . base64_encode($svg);

        printf(
            '<style>#adminmenu .toplevel_page_%1$s .wp-menu-image::before{content:"";display:block;width:24px;height:24px;padding:0;margin:5px auto 0;background:currentColor;-webkit-mask:url(%2$s) center/24px 24px no-repeat;mask:url(%2$s) center/24px 24px no-repeat;}</style>' . "\n",
            esc_attr(self::PAGE_SLUG),
            esc_url($uri, ['data'])
        );
    }

    /**
     * Field layout: key => [label, input type, help text].
     * Keys must match SiteOptions::defaults().
     *
     * @return array<string, array{label: string, type: string, help: string}>
     */
    private function fields(): array
    {
        return [
            'phone_label'    => ['label' => __('Phone (display)', 'lra-services-gutenberg-core'), 'type' => 'text', 'help' => __('Shown to visitors, e.g. 0344 216 3010.', 'lra-services-gutenberg-core')],
            'phone_tel'      => ['label' => __('Phone (dialling link)', 'lra-services-gutenberg-core'), 'type' => 'text', 'help' => __('Used for tap-to-call. Digits only is fine; "tel:" is added automatically.', 'lra-services-gutenberg-core')],
            'email'          => ['label' => __('Email', 'lra-services-gutenberg-core'), 'type' => 'email', 'help' => __('Public enquiries address.', 'lra-services-gutenberg-core')],
            'address'        => ['label' => __('Address', 'lra-services-gutenberg-core'), 'type' => 'textarea', 'help' => __('Leave empty to hide.', 'lra-services-gutenberg-core')],
            'hours'          => ['label' => __('Opening hours', 'lra-services-gutenberg-core'), 'type' => 'textarea', 'help' => __('Leave empty to hide.', 'lra-services-gutenberg-core')],
            'linkedin'       => ['label' => __('LinkedIn URL', 'lra-services-gutenberg-core'), 'type' => 'url', 'help' => __('Full company page address.', 'lra-services-gutenberg-core')],
            'copyright_name' => ['label' => __('Copyright name', 'lra-services-gutenberg-core'), 'type' => 'text', 'help' => __('Shown in the footer after the © year.', 'lra-services-gutenberg-core')],
        ];
    }

    public function render(): void
    {
        if (!current_user_can(self::CAPABILITY)) {
            return;
        }

        $saved = get_option(SiteOptions::OPTION_NAME, []);
        $saved = \is_array($saved) ? $saved : [];
        ?>
        <div class="wrap">
            <h1><?php echo esc_html(get_admin_page_title()); ?></h1>
            <p><?php esc_html_e('These details appear in the header, footer and contact buttons across the site.', 'lra-services-gutenberg-core'); ?></p>

            <form action="options.php" method="post">
                <?php settings_fields(SiteOptions::OPTION_GROUP); ?>

                <table class="form-table" role="presentation">
                    <?php foreach ($this->fields() as $key => $field) :
                        $id    = 'lra-' . $key;
                        $name  = SiteOptions::OPTION_NAME . '[' . $key . ']';
                        $value = (string) ($saved[$key] ?? '');
                        ?>
                        <tr>
                            <th scope="row"><label for="<?php echo esc_attr($id); ?>"><?php echo esc_html($field['label']); ?></label></th>
                            <td>
                                <?php if ('textarea' === $field['type']) : ?>
                                    <textarea id="<?php echo esc_attr($id); ?>" name="<?php echo esc_attr($name); ?>" rows="3" class="large-text"><?php echo esc_textarea($value); ?></textarea>
                                <?php else : ?>
                                    <input id="<?php echo esc_attr($id); ?>" name="<?php echo esc_attr($name); ?>" type="<?php echo esc_attr($field['type']); ?>" value="<?php echo esc_attr($value); ?>" placeholder="<?php echo esc_attr(SiteOptions::defaults()[$key]); ?>" class="regular-text">
                                <?php endif; ?>
                                <p class="description"><?php echo esc_html($field['help']); ?></p>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </table>

                <?php submit_button(__('Save Site Details', 'lra-services-gutenberg-core')); ?>
            </form>
        </div>
        <?php
    }
}
