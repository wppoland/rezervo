<?php

declare(strict_types=1);

namespace Preorder\Admin;

defined('ABSPATH') || exit;

use Preorder\Contract\HasHooks;
use Preorder\Service\Texts;
use Preorder\Settings as SettingsStore;

/**
 * Settings screen registered under WooCommerce > Pre-orders.
 *
 * Stores two values in the `preorder_settings` option: the global enable toggle
 * and the default add-to-cart button label. All output is escaped, all input
 * sanitised, the form is nonce-protected and gated on the manage_woocommerce
 * capability.
 */
final class Settings implements HasHooks
{
    private const PAGE   = 'preorder-settings';
    private const NONCE  = 'preorder_save_settings';
    private const ACTION = 'preorder_settings';

    private ?ProUpsell $proUpsell = null;

    public function __construct(private readonly SettingsStore $store)
    {
    }

    private function proUpsell(): ProUpsell
    {
        return $this->proUpsell ??= new ProUpsell();
    }

    public function registerHooks(): void
    {
        add_action('admin_menu', [$this, 'addMenuPage']);
        add_action('admin_post_' . self::ACTION, [$this, 'handleSave']);
        add_action('admin_enqueue_scripts', [$this, 'enqueueAssets']);
        add_action('admin_init', [$this, 'addPrivacyPolicyContent']);
        add_filter(
            'plugin_action_links_' . plugin_basename(\Preorder\PLUGIN_FILE),
            [$this, 'addSettingsLink'],
        );
        $this->proUpsell()->registerHooks();
    }

    public function addMenuPage(): void
    {
        add_submenu_page(
            'woocommerce',
            __('Pre-orders', 'rezervo'),
            __('Pre-orders', 'rezervo'),
            'manage_woocommerce',
            self::PAGE,
            [$this, 'renderPage'],
        );
    }

    /**
     * @param array<int, string> $links Existing action links.
     * @return array<int, string>
     */
    public function addSettingsLink(array $links): array
    {
        $url = add_query_arg('page', self::PAGE, admin_url('admin.php'));

        $settingsLink = sprintf(
            '<a href="%s">%s</a>',
            esc_url($url),
            esc_html__('Settings', 'rezervo'),
        );

        array_unshift($links, $settingsLink);

        return $links;
    }

    public function enqueueAssets(string $hook): void
    {
        if ('woocommerce_page_' . self::PAGE !== $hook) {
            return;
        }

        wp_enqueue_style(
            'preorder-admin',
            PREORDER_URL . 'assets/css/admin.css',
            [],
            \Preorder\VERSION,
        );

        // Tiny vanilla mirror so merchants see the storefront button label as they
        // type. No framework, no jQuery, registered on its own handle, deferred.
        wp_register_script('preorder-admin', '', [], \Preorder\VERSION, true);
        wp_enqueue_script('preorder-admin');

        $preview = sprintf(
            'document.addEventListener("DOMContentLoaded",function(){'
            . 'var i=document.getElementById("preorder-button-text"),'
            . 'p=document.getElementById("preorder-button-preview");'
            . 'if(!i||!p)return;'
            . 'var d=%s;'
            . 'var sync=function(){p.textContent=(i.value.trim()||d);};'
            . 'i.addEventListener("input",sync);sync();});',
            wp_json_encode(Texts::defaults()['default_button_text']),
        );

        wp_add_inline_script('preorder-admin', $preview);
    }

    public function renderPage(): void
    {
        if (! current_user_can('manage_woocommerce')) {
            return;
        }

        // Raw on purpose: the field must edit what is stored, never the resolved
        // text. Rendering the resolved default as the value would save it back
        // and freeze one language into the option.
        $settings       = $this->store->all();
        $enabled        = (bool) ($settings['enabled'] ?? true);
        $buttonText     = (string) ($settings['default_button_text'] ?? '');
        $defaultButton  = Texts::defaults()['default_button_text'];
        $previewLabel   = '' !== trim($buttonText) ? $buttonText : $defaultButton;
        // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only view parameter, only the value '1' is accepted.
        $saved          = isset($_GET['preorder-saved']) && '1' === sanitize_key((string) wp_unslash($_GET['preorder-saved']));

        ?>
        <div class="wrap preorder-settings">
            <h1><?php echo esc_html__('Pre-orders', 'rezervo'); ?></h1>

            <?php $this->proUpsell()->banner(); ?>

            <?php if ($saved) : ?>
                <div class="notice notice-success is-dismissible" role="status">
                    <p><?php echo esc_html__('Settings saved.', 'rezervo'); ?></p>
                </div>
            <?php endif; ?>

            <p class="preorder-intro">
                <?php echo esc_html__('Flag any product as a pre-order from the product editor (Product data > General). The options here set the store-wide defaults that those products inherit.', 'rezervo'); ?>
            </p>

            <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
                <input type="hidden" name="action" value="<?php echo esc_attr(self::ACTION); ?>" />
                <?php wp_nonce_field(self::NONCE); ?>

                <div class="preorder-section">
                    <h2 class="preorder-section__title"><?php echo esc_html__('Storefront behaviour', 'rezervo'); ?></h2>
                    <p class="preorder-section__lead">
                        <?php echo esc_html__('Controls whether the pre-order rules run on your live store.', 'rezervo'); ?>
                    </p>

                    <table class="form-table" role="presentation">
                        <tbody>
                            <tr>
                                <th scope="row">
                                    <label for="preorder-enabled"><?php echo esc_html__('Enable pre-orders', 'rezervo'); ?></label>
                                </th>
                                <td>
                                    <label class="preorder-toggle">
                                        <input
                                            type="checkbox"
                                            id="preorder-enabled"
                                            name="enabled"
                                            value="1"
                                            <?php checked($enabled); ?>
                                            aria-describedby="preorder-enabled-help"
                                        />
                                        <?php echo esc_html__('Apply pre-order behaviour on the storefront.', 'rezervo'); ?>
                                    </label>
                                    <p class="description" id="preorder-enabled-help">
                                        <?php echo esc_html__('Lets flagged products stay purchasable while out of stock and shows the pre-order button. Turn this off to pause every pre-order store-wide in one click, without un-flagging each product. Default: on.', 'rezervo'); ?>
                                    </p>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="preorder-section">
                    <h2 class="preorder-section__title"><?php echo esc_html__('Pre-order button', 'rezervo'); ?></h2>
                    <p class="preorder-section__lead">
                        <?php echo esc_html__('The label shoppers see in place of the usual add-to-cart text.', 'rezervo'); ?>
                    </p>

                    <table class="form-table" role="presentation">
                        <tbody>
                            <tr>
                                <th scope="row">
                                    <label for="preorder-button-text"><?php echo esc_html__('Default button text', 'rezervo'); ?></label>
                                </th>
                                <td>
                                    <input
                                        type="text"
                                        id="preorder-button-text"
                                        name="default_button_text"
                                        class="regular-text"
                                        value="<?php echo esc_attr($buttonText); ?>"
                                        placeholder="<?php echo esc_attr($defaultButton); ?>"
                                        aria-describedby="preorder-button-text-help"
                                    />
                                    <p class="preorder-preview" aria-hidden="true">
                                        <span class="preorder-preview__label"><?php echo esc_html__('Shoppers see:', 'rezervo'); ?></span>
                                        <span class="preorder-preview__btn" id="preorder-button-preview"><?php echo esc_html($previewLabel); ?></span>
                                    </p>
                                    <p class="description" id="preorder-button-text-help">
                                        <?php
                                        printf(
                                            /* translators: %s: default button label, e.g. "Pre-order now". */
                                            esc_html__('Replaces the add-to-cart label on pre-order products across the store. Leave blank to use %s.', 'rezervo'),
                                            '<code>' . esc_html($defaultButton) . '</code>',
                                        );
                                        ?>
                                    </p>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <?php submit_button(__('Save changes', 'rezervo')); ?>
            </form>

            <?php
            $this->renderCompanionCard();
            $this->proUpsell()->cards();
            ?>
        </div>
        <?php
    }

    /**
     * Cross-recommendation card for sister plugins (Waitlist - Back in Stock).
     * Strictly scoped to the Rezervo settings screen per WordPress.org Guideline 11.
     */
    private function renderCompanionCard(): void
    {
        $isWaitlistActive = defined('\\Waitlist\\VERSION') || (function_exists('is_plugin_active') && (is_plugin_active('plogins-waitlist/plogins-waitlist.php') || is_plugin_active('waitlist/waitlist.php')));

        ?>
        <div class="card" style="max-width: 800px; margin-top: 24px; padding: 18px 22px;">
            <h2 class="title" style="margin-top: 0; font-size: 15px;"><?php echo esc_html__('Complementary integration: Waitlist - Back in Stock for WooCommerce', 'rezervo'); ?></h2>
            <p style="color: #50575e; line-height: 1.5;">
                <?php echo esc_html__('Pair pre-orders with back in stock waitlists so shoppers can subscribe for email restock alerts on products not eligible for pre-order.', 'rezervo'); ?>
            </p>
            <?php if ($isWaitlistActive) : ?>
                <p style="color: #007017; font-weight: 600; margin-bottom: 0;">
                    <span class="dashicons dashicons-yes-alt" style="vertical-align: text-bottom;"></span>
                    <?php echo esc_html__('Waitlist is active.', 'rezervo'); ?>
                </p>
            <?php else : ?>
                <p style="margin-bottom: 0;">
                    <a href="<?php echo esc_url(admin_url('plugin-install.php?s=' . rawurlencode('Waitlist - Back in Stock for WooCommerce') . '&tab=search&type=term')); ?>" class="button button-secondary">
                        <?php echo esc_html__('Explore Waitlist Back in Stock', 'rezervo'); ?> &rarr;
                    </a>
                </p>
            <?php endif; ?>
        </div>
        <?php
    }

    public function handleSave(): void
    {
        if (! current_user_can('manage_woocommerce')) {
            wp_die(esc_html__('You do not have permission to manage these settings.', 'rezervo'));
        }

        check_admin_referer(self::NONCE);

        $buttonText = isset($_POST['default_button_text'])
            ? sanitize_text_field(wp_unslash((string) $_POST['default_button_text']))
            : '';

        $settings = [
            'enabled'             => isset($_POST['enabled']),
            'default_button_text' => $buttonText,
        ];

        update_option(SettingsStore::OPTION, $settings);
        $this->store->flush();

        $redirect = add_query_arg(
            [
                'page'           => self::PAGE,
                'preorder-saved' => '1',
            ],
            admin_url('admin.php'),
        );

        wp_safe_redirect($redirect);
        exit;
    }

    /**
     * Adds a pointer to the plugin's privacy notice to the Privacy Policy guide.
     */
    public function addPrivacyPolicyContent(): void
    {
        if (! function_exists('wp_add_privacy_policy_content')) {
            return;
        }

        wp_add_privacy_policy_content(
            'Rezervo - Pre-Orders for WooCommerce',
            wp_kses_post(wpautop(sprintf(
                /* translators: %s: link to the privacy notice */
                __('What this plugin stores and sends is described at %s.', 'rezervo'),
                '<a href="https://plogins.com/rezervo/privacy/">plogins.com/rezervo/privacy/</a>',
            ))),
        );
    }
}
