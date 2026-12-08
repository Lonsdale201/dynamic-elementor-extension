<?php

namespace DynamicElementorExtension;

use DynamicElementorExtension\Modules\EndPoints\InsertContent;
use DynamicElementorExtension\Modules\Helpers\CartAjaxRefresh;
use DynamicElementorExtension\Modules\Helpers\CartHelper;
use DynamicElementorExtension\Modules\Helpers\Dependencies;
use DynamicElementorExtension\Modules\Widgets\JetEngineListingGridSkeletonSettings;
use YahnisElsts\PluginUpdateChecker\v5\PucFactory;

final class Loader
{
    private const MINIMUM_WORDPRESS_VERSION = '6.0';
    private const MINIMUM_PHP_VERSION       = '8.0';
    private const MINIMUM_ELEMENTOR_VERSION = '3.22.0';

    private static ?self $instance = null;

    private ?InsertContent $insertContentInstance = null;
    private ?Modules\Widgets\WidgetManager $widgetManager = null;

    public static function instance(): self
    {
        return self::$instance ??= new self();
    }

    private function __construct()
    {
        add_action('init', [$this, 'load_textdomain'], 0);

        add_action('init', [$this, 'on_init']);
        add_action('crocoblocks/register_dynamic_tokens', [$this, 'register_croco_tokens']);
        add_action('crocoblocks/conditions/register_conditions', [$this, 'register_croco_visibility']);
        add_action('crocoblocks/theme_builder/conditions/register', [$this, 'register_croco_theme_conditions']);
        add_filter('crocoblocks/theme_builder/conditions/availability', [Modules\Conditions\ThemeRules::class, 'availability'], 10, 3);
        add_filter('crocoblocks/theme_builder/conditions/validate', [Modules\Conditions\ThemeRules::class, 'validate'], 10, 4);
        add_action('plugins_loaded', [$this, 'on_plugins_loaded']);
        add_action('plugins_loaded', [$this, 'init_updater'], 1);
        add_filter('plugin_action_links_' . plugin_basename(HW_ELE_DYNAMIC_FILE), [$this, 'add_plugin_action_links']);
        add_filter('plugin_row_meta', [$this, 'add_plugin_row_meta'], 10, 2);

        // WP-CLI surface (wp dynamic-ext ...). Registered regardless of Elementor
        // so `status` can still diagnose a misconfigured site. No-op on web requests.
        if ( defined( 'WP_CLI' ) && WP_CLI ) {
            Modules\Cli\CliManager::register();
        }
    }

    public function load_textdomain(): void
    {
        $wp_version = $GLOBALS['wp_version'] ?? '0';

        if (version_compare($wp_version, '6.7', '<')) {
            load_plugin_textdomain('hw-ele-woo-dynamic', false, dirname(plugin_basename(HW_ELE_DYNAMIC_FILE)) . '/languages');
            return;
        }

        load_textdomain(
            'hw-ele-woo-dynamic',
            plugin_dir_path(HW_ELE_DYNAMIC_FILE) . 'languages/hw-ele-woo-dynamic-' . determine_locale() . '.mo'
        );
    }

    public function on_plugins_loaded(): void
    {
        Modules\DynamicSettings::get_instance();
        if (! $this->is_compatible()) {
            return;
        }

        add_action('elementor/init', [$this, 'init_elementor_integration']);
    }

    public function register_croco_tokens($registry): void
    {
        if (Modules\SettingsStore::builder_enabled('crocobuilder') && interface_exists(\Crocoblocks\Dynamic\Token_Provider::class)
            && $registry instanceof \Crocoblocks\Dynamic\Registry) {
            (new Modules\Tags\CrocoProvider())->register_tokens($registry);
            $options = get_option(Modules\SettingsStore::OPTION, []);
            if (Dependencies::is_woocommerce_active() && array_intersect_key(array_filter((array) ($options['enabled_tags'] ?? [])), Modules\Tags\FormattedToken::CART_TAGS)) {
                CartAjaxRefresh::init();
            }
        }
    }

    public function register_croco_visibility($registry): void
    {
        if (Modules\SettingsStore::builder_enabled('crocobuilder') && $registry instanceof \Crocoblocks\Conditions\Registry) {
            Modules\Conditions\VisibilityRules::register_elements($registry);
            Modules\Conditions\ThemeRules::register_elements($registry);
        }
    }

    public function register_croco_theme_conditions($manager): void
    {
        if (Modules\SettingsStore::builder_enabled('crocobuilder') && $manager instanceof \Crocoblocks\Theme_Builder\Conditions\Manager) {
            Modules\Conditions\ThemeRules::register_templates($manager);
        }
    }

    public function init_updater(): void
    {
        if (!class_exists(PucFactory::class)) {
            return;
        }
        $checker = PucFactory::buildUpdateChecker(
            'https://pluginupdater.hellodevs.dev/plugins/hw-elementor-woo-dynamic.json',
            HW_ELE_DYNAMIC_FILE,
            'hw-elementor-woo-dynamic'
        );
        $checker->addHttpRequestArgFilter(static function (array $args): array {
            $args['redirection'] = 0;
            $args['limit_response_size'] = 512 * KB_IN_BYTES;
            return $args;
        });
        $checker->addFilter('request_update_result', static function ($update) {
            if (!$update || 'https' !== wp_parse_url($update->download_url, PHP_URL_SCHEME)
                || 'pluginupdater.hellodevs.dev' !== wp_parse_url($update->download_url, PHP_URL_HOST)) {
                return null;
            }
            $update->translations = [];
            return $update;
        });
        remove_filter('site_transient_update_plugins', [$checker, 'injectTranslationUpdates']);
    }

    public function add_plugin_action_links(array $links): array
    {
        if (! current_user_can('manage_options') || ! menu_page_url('dynamic-extension-settings', false)) {
            return $links;
        }
        $settings_link = '<a href="' . admin_url('admin.php?page=dynamic-extension-settings') . '">' .
            __('Settings', 'hw-ele-woo-dynamic') . '</a>';
        array_unshift($links, $settings_link);

        return $links;
    }

    public function add_plugin_row_meta(array $links, string $file): array
    {
        if ($file === plugin_basename(HW_ELE_DYNAMIC_FILE)) {
            $links[] = '<a href="https://lonsdale201.github.io/lonsdale-plugins.github.io/dynamic-ele-ext/" target="_blank" rel="noopener noreferrer">' .
                __('New Documentation', 'hw-ele-woo-dynamic') . '</a>';
            $links[] = '<a href="https://github.com/Lonsdale201/dynamic-elementor-extension/issues" target="_blank" rel="noopener noreferrer">' .
                __('Feature Requests / Issues', 'hw-ele-woo-dynamic') . '</a>';
        }

        return $links;
    }

    public function on_init(): void
    {
        if (! $this->is_compatible()) {
            return;
        }

        $this->init_elementor_integration();

        if (Dependencies::is_jetengine_active_and_visibility_enabled()) {
            Modules\DynamicVisibility\VisibilityManager::instance();
        }
    }

    /** True after this plugin has initialized its compatible Elementor integration. */
    public function elementor_initialized(): bool
    {
        return null !== $this->widgetManager;
    }

    public function init_elementor_integration(): void
    {
        TagManager::get_instance();
        Modules\ThemeConditions\ThemeConditionManager::instance();
        Modules\Finder\FinderManager::get_instance();
        Modules\WPTopBar\TopBarSettings::get_instance();
        $this->widgetManager ??= new Modules\Widgets\WidgetManager();

        if (Dependencies::is_woocommerce_active()) {
            if (! isset($this->insertContentInstance)) {
                $this->insertContentInstance = new InsertContent();
            }
            CartHelper::init();
            CartAjaxRefresh::init();
        }

        if (class_exists('Jet_Engine')) {
            Modules\JEMacros\MacroManager::instance();
            Modules\Callbacks\CallbackManager::instance();
            JetEngineListingGridSkeletonSettings::instance();

            if (Dependencies::is_woocommerce_active()) {
                Modules\JEQuery\QueryManager::instance();
            }
        }
    }

    private function is_compatible(): bool
    {
        if (! did_action('elementor/loaded')) {
            if (Modules\SettingsStore::builder_enabled('elementor')) {
                add_action('admin_notices', [$this, 'admin_notice_elementor_plugin']);
            }
            return false;
        }

        if (! version_compare(ELEMENTOR_VERSION, self::MINIMUM_ELEMENTOR_VERSION, '>=')) {
            add_action('admin_notices', [$this, 'admin_notice_minimum_elementor_version']);
            return false;
        }

        if (version_compare(get_bloginfo('version'), self::MINIMUM_WORDPRESS_VERSION, '<')) {
            add_action('admin_notices', [$this, 'admin_notice_minimum_wordpress_version']);
            return false;
        }

        if (version_compare(PHP_VERSION, self::MINIMUM_PHP_VERSION, '<')) {
            add_action('admin_notices', [$this, 'admin_notice_minimum_php_version']);
            return false;
        }

        return true;
    }

    public function admin_notice_elementor_plugin(): void
    {
        if (! current_user_can('manage_options')) {
            return;
        }

        echo '<div class="notice notice-warning is-dismissible"><p>' .
            esc_html__('Enable the Elementor plugin to use the Elementor integration, or turn off Enable Elementor in Dynamic Elements.', 'hw-ele-woo-dynamic') .
            '</p></div>';
    }

    public function admin_notice_minimum_wordpress_version(): void
    {
        if (! current_user_can('manage_options')) {
            return;
        }

        echo '<div class="notice notice-warning is-dismissible"><p>' .
            sprintf(
                esc_html__('Dynamic Elementor extension requires WordPress version %s or greater. Please update WordPress to use this plugin.', 'hw-ele-woo-dynamic'),
                esc_html(self::MINIMUM_WORDPRESS_VERSION)
            ) .
            '</p></div>';
    }

    public function admin_notice_minimum_php_version(): void
    {
        if (! current_user_can('manage_options')) {
            return;
        }

        echo '<div class="notice notice-warning is-dismissible"><p>' .
            sprintf(
                esc_html__('Dynamic Elementor extension requires PHP version %s or greater. Please update PHP to use this plugin.', 'hw-ele-woo-dynamic'),
                esc_html(self::MINIMUM_PHP_VERSION)
            ) .
            '</p></div>';
    }

    public function admin_notice_minimum_elementor_version(): void
    {
        if (! current_user_can('manage_options')) {
            return;
        }

        echo '<div class="notice notice-warning is-dismissible"><p>' .
            sprintf(
                esc_html__('Dynamic Elementor extension requires Elementor version %s or greater. Please update Elementor to use this plugin.', 'hw-ele-woo-dynamic'),
                esc_html(self::MINIMUM_ELEMENTOR_VERSION)
            ) .
            '</p></div>';
    }
}
