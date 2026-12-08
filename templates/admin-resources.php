<?php
/** Information shown on the Resources and Changelog tabs. */
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

return [
    'contact' => [
        'title' => __( 'Contact & Profiles', 'hw-ele-woo-dynamic' ),
        'items' => [
            [
                'label' => __( 'Email', 'hw-ele-woo-dynamic' ),
                'links' => [
                    [ 'text' => __( 'lonsdale201@hotmail.com', 'hw-ele-woo-dynamic' ), 'url' => 'mailto:lonsdale201@hotmail.com' ],
                ],
            ],
            [
                'label' => __( 'Discord', 'hw-ele-woo-dynamic' ),
                'detail' => __( 'lonsdale201', 'hw-ele-woo-dynamic' ),
            ],
            [
                'label' => __( 'GitHub', 'hw-ele-woo-dynamic' ),
                'links' => [
                    [ 'text' => __( 'github.com/Lonsdale201', 'hw-ele-woo-dynamic' ), 'url' => 'https://github.com/Lonsdale201' ],
                ],
            ],
            [
                'label' => __( 'Gist', 'hw-ele-woo-dynamic' ),
                'links' => [
                    [ 'text' => __( 'gist.github.com/Lonsdale201', 'hw-ele-woo-dynamic' ), 'url' => 'https://gist.github.com/Lonsdale201?page=1' ],
                ],
            ],
        ],
    ],
    'plugin' => [
        'title' => __( 'Project links', 'hw-ele-woo-dynamic' ),
        'items' => [
            [
                'label' => __( 'Source repository', 'hw-ele-woo-dynamic' ),
                'icon'  => 'editor-code',
                'links' => [
                    [ 'text' => __( 'github.com/Lonsdale201/dynamic-elementor-extension', 'hw-ele-woo-dynamic' ), 'url' => 'https://github.com/Lonsdale201/dynamic-elementor-extension' ],
                ],
            ],
            [
                'label' => __( 'Report an issue or request a feature', 'hw-ele-woo-dynamic' ),
                'icon'  => 'format-chat',
                'links' => [
                    [ 'text' => __( 'GitHub Issues', 'hw-ele-woo-dynamic' ), 'url' => 'https://github.com/Lonsdale201/dynamic-elementor-extension/issues' ],
                ],
            ],
            [
                'label' => __( 'Documentation', 'hw-ele-woo-dynamic' ),
                'featured' => true,
                'detail' => __( 'Explore the guides for dynamic tags, widgets and visibility conditions.', 'hw-ele-woo-dynamic' ),
                'links' => [
                    [ 'text' => __( 'Open documentation', 'hw-ele-woo-dynamic' ), 'url' => 'https://lonsdale201.github.io/lonsdale-plugins.github.io/dynamic-ele-ext/' ],
                ],
            ],
            [
                'label' => __( 'Legacy wiki', 'hw-ele-woo-dynamic' ),
                'icon'  => 'backup',
                'links' => [
                    [ 'text' => __( 'Wiki / Start-here', 'hw-ele-woo-dynamic' ), 'url' => 'https://github.com/Lonsdale201/dynamic-elementor-extension/wiki/Start-here' ],
                ],
            ],
        ],
    ],
    'integrations' => [
        'title' => __( 'Supported Plugins', 'hw-ele-woo-dynamic' ),
        'items' => [
            [
                'label' => __( 'Elementor', 'hw-ele-woo-dynamic' ),
                'links' => [
                    [ 'text' => __( 'Elementor', 'hw-ele-woo-dynamic' ), 'url' => 'https://elementor.com/' ],
                ],
            ],
            [
                'label' => __( 'JetEngine', 'hw-ele-woo-dynamic' ),
                'links' => [
                    [ 'text' => __( 'JetEngine', 'hw-ele-woo-dynamic' ), 'url' => 'https://crocoblock.com/plugins/jetengine/' ],
                ],
            ],
            [
                'label' => __( 'WooCommerce', 'hw-ele-woo-dynamic' ),
                'links' => [
                    [ 'text' => __( 'WooCommerce', 'hw-ele-woo-dynamic' ), 'url' => 'https://woocommerce.com/' ],
                ],
            ],
            [
                'label' => __( 'WooCommerce Membership', 'hw-ele-woo-dynamic' ),
                'links' => [
                    [ 'text' => __( 'WooCommerce Membership', 'hw-ele-woo-dynamic' ), 'url' => 'https://woocommerce.com/products/woocommerce-memberships/' ],
                ],
            ],
            [
                'label' => __( 'WooCommerce Subscriptions', 'hw-ele-woo-dynamic' ),
                'links' => [
                    [ 'text' => __( 'WooCommerce Subscriptions', 'hw-ele-woo-dynamic' ), 'url' => 'https://woocommerce.com/products/woocommerce-subscriptions/' ],
                ],
            ],
            [
                'label' => __( 'WooCommerce Name Your Price', 'hw-ele-woo-dynamic' ),
                'links' => [
                    [ 'text' => __( 'WooCommerce Name Your Price', 'hw-ele-woo-dynamic' ), 'url' => 'https://woocommerce.com/products/name-your-price/' ],
                ],
            ],
            [
                'label' => __( 'Tab Manager for WooCommerce (by Skyverge)', 'hw-ele-woo-dynamic' ),
                'links' => [
                    [ 'text' => __( 'Tab Manager for WooCommerce (by Skyverge)', 'hw-ele-woo-dynamic' ), 'url' => 'https://woocommerce.com/products/woocommerce-tab-manager/' ],
                ],
            ],
            [
                'label' => __( 'Product Bundles for WooCommerce', 'hw-ele-woo-dynamic' ),
                'links' => [
                    [ 'text' => __( 'Product Bundles for WooCommerce', 'hw-ele-woo-dynamic' ), 'url' => 'https://woocommerce.com/products/product-bundles/' ],
                ],
            ],
            [
                'label' => __( 'LearnDash', 'hw-ele-woo-dynamic' ),
                'links' => [
                    [ 'text' => __( 'LearnDash', 'hw-ele-woo-dynamic' ), 'url' => 'https://www.learndash.com/' ],
                ],
            ],
            [
                'label' => __( 'Memberpress', 'hw-ele-woo-dynamic' ),
                'links' => [
                    [ 'text' => __( 'Memberpress', 'hw-ele-woo-dynamic' ), 'url' => 'https://memberpress.com/' ],
                ],
            ],
        ],
    ],
    'roadmap' => [
        'title' => __( 'Roadmap', 'hw-ele-woo-dynamic' ),
        'items' => [
            [
                'label' => __( 'Removed the WooCommerce dependency', 'hw-ele-woo-dynamic' ),
                'done' => true,
            ],
            [
                'label' => __( 'Migrated the previously created plugin functions: Elementor Extra Theme Conditions', 'hw-ele-woo-dynamic' ),
                'done' => true,
            ],
            [
                'label' => __( 'Woo Membership and subscriptions dynamic tags / functions', 'hw-ele-woo-dynamic' ),
                'done' => true,
            ],
            [
                'label' => __( 'LearnDash compatibility', 'hw-ele-woo-dynamic' ),
                'done' => true,
            ],
            [
                'label' => __( 'New Widgets', 'hw-ele-woo-dynamic' ),
                'done' => true,
            ],
            [
                'label' => __( 'Tutor LMS integration', 'hw-ele-woo-dynamic' ),
                'done' => false,
            ],
            [
                'label' => __( 'WooCommerce My Account settings', 'hw-ele-woo-dynamic' ),
                'done' => false,
            ],
            [
                'label' => __( 'New JetEngine custom callbacks', 'hw-ele-woo-dynamic' ),
                'done' => false,
            ],
        ],
    ],
    'projects' => [
        'title' => __( 'Related projects', 'hw-ele-woo-dynamic' ),
        'items' => [
            [
                'label' => __( 'WP Agent Skills', 'hw-ele-woo-dynamic' ),
                'detail' => __( 'More than 300 AI agent skills for over a dozen WordPress plugins.', 'hw-ele-woo-dynamic' ),
                'links' => [
                    [ 'text' => __( 'WP Agent Skills', 'hw-ele-woo-dynamic' ), 'url' => 'https://github.com/Lonsdale201/wp-agent-skills' ],
                    [ 'text' => __( 'View on GitHub', 'hw-ele-woo-dynamic' ), 'url' => 'https://github.com/Lonsdale201/wp-agent-skills' ],
                ],
            ],
            [
                'label' => __( 'Better Route', 'hw-ele-woo-dynamic' ),
                'detail' => __( 'A PHP library for typed WordPress REST APIs, with routing, middleware, OpenAPI export and dedicated AI agent skills.', 'hw-ele-woo-dynamic' ),
                'links' => [
                    [ 'text' => __( 'Better Route', 'hw-ele-woo-dynamic' ), 'url' => 'https://github.com/Lonsdale201/better-route' ],
                    [ 'text' => __( 'GitHub', 'hw-ele-woo-dynamic' ), 'url' => 'https://github.com/Lonsdale201/better-route' ],
                    [ 'text' => __( 'Documentation', 'hw-ele-woo-dynamic' ), 'url' => 'https://lonsdale201.github.io/better-docs/docs/better-route/getting-started/installation/' ],
                    [ 'text' => 'XERJ', 'url' => 'https://hub.xerj.org/contributors/Lonsdale201' ],
                    [ 'text' => 'Context7', 'url' => 'https://context7.com/lonsdale201/better-route' ],
                    [ 'text' => 'Packagist', 'url' => 'https://packagist.org/packages/better-route/better-route' ],
                ],
            ],
            [
                'label' => __( 'FluentCRM Subscriptions for JetFormBuilder', 'hw-ele-woo-dynamic' ),
                'detail' => __( 'Adds subscription functionality to FluentCRM through JetFormBuilder forms.', 'hw-ele-woo-dynamic' ),
                'links' => [
                    [ 'text' => __( 'FluentCRM Subscriptions for JetFormBuilder', 'hw-ele-woo-dynamic' ), 'url' => 'https://github.com/Lonsdale201/fluentcrm-subscriptions-for-jetformbuilder' ],
                    [ 'text' => __( 'Download Link', 'hw-ele-woo-dynamic' ), 'url' => 'https://github.com/Lonsdale201/fluentcrm-subscriptions-for-jetformbuilder' ],
                ],
            ],
            [
                'label' => __( 'AI for JetFormBuilder', 'hw-ele-woo-dynamic' ),
                'detail' => __( 'Add AI-powered actions to JetFormBuilder — process form submissions with an AI service.', 'hw-ele-woo-dynamic' ),
                'links' => [
                    [ 'text' => __( 'AI for JetFormBuilder', 'hw-ele-woo-dynamic' ), 'url' => 'https://github.com/Lonsdale201/ai-for-jetformbuilder' ],
                    [ 'text' => __( 'Download Link', 'hw-ele-woo-dynamic' ), 'url' => 'https://github.com/Lonsdale201/ai-for-jetformbuilder' ],
                ],
            ],
            [
                'label' => __( 'Google Sheet for JetFormBuilder', 'hw-ele-woo-dynamic' ),
                'detail' => __( 'Send JetFormBuilder form submissions straight to Google Sheets.', 'hw-ele-woo-dynamic' ),
                'links' => [
                    [ 'text' => __( 'Google Sheet for JetFormBuilder', 'hw-ele-woo-dynamic' ), 'url' => 'https://github.com/Lonsdale201/google-sheet-for-jetformbuilder' ],
                    [ 'text' => __( 'Download Link', 'hw-ele-woo-dynamic' ), 'url' => 'https://github.com/Lonsdale201/google-sheet-for-jetformbuilder' ],
                ],
            ],
        ],
    ],
    'changelog' => [
        'title' => __( 'Changelog', 'hw-ele-woo-dynamic' ),
        'items' => [
            [
                'label' => __( 'Version 2.4.6 (in development)', 'hw-ele-woo-dynamic' ),
                'notes' => [
                    __( 'Fixed blank Convert units results in JetEngine Dynamic Fields. Existing listings keep their callback and formatting settings.', 'hw-ele-woo-dynamic' ),
                    __( 'WP-CLI now covers all settings, including individual widgets and builder switches.', 'hw-ele-woo-dynamic' ),
                    __( 'Custom PHP snippets that reference plugin classes should use the DynamicElementorExtension namespace.', 'hw-ele-woo-dynamic' ),
                    __( 'The Resources tab now groups documentation and related projects.', 'hw-ele-woo-dynamic' ),
                    __( 'Enable CrocoBuilder in Dynamic Elements to use your selected dynamic tags in its token picker. Elementor and CrocoBuilder can be switched independently.', 'hw-ele-woo-dynamic' ),
                    __( 'Manage individual Elementor widgets in the new Widgets tab. All widgets are enabled by default.', 'hw-ele-woo-dynamic' ),
                    __( 'Access Memberships can now include Free Trial memberships in JetEngine visibility rules.', 'hw-ele-woo-dynamic' ),
                    __( 'The Dynamic Elements menu now uses native WordPress controls and saves only the fields you change.', 'hw-ele-woo-dynamic' ),
                    __( 'Existing settings are retained, including settings for inactive integrations.', 'hw-ele-woo-dynamic' ),
                    __( 'Fixed duplicate Elementor widget registration during initialization.', 'hw-ele-woo-dynamic' ),
                ],
            ],
            [
                'label' => __( 'Version 2.4.5.3 - 2026.06.17', 'hw-ele-woo-dynamic' ),
                'notes' => [
                    __( 'New: WP-CLI support — manage the plugin from the terminal via `wp dynamic-ext` (status diagnostics, enable / disable dynamic tags, export / import settings).', 'hw-ele-woo-dynamic' ),
                    __( 'WC Order HPOS Query Builder: new Include / Exclude Brands filters, and a Shipping Methods filter in the General tab.', 'hw-ele-woo-dynamic' ),
                    __( 'Improved dynamic tag registration (migrated to Elementor’s modern dynamic_tags/register API).', 'hw-ele-woo-dynamic' ),
                ],
            ],
            [
                'label' => __( 'Version 2.4.5.2 - 2026.04.10', 'hw-ele-woo-dynamic' ),
                'notes' => [
                    __( 'Cart Values and Cart Tax Values dynamic tags now refresh via AJAX on cart events (no page reload needed).', 'hw-ele-woo-dynamic' ),
                    __( 'New JetEngine Dynamic Visibility condition: Purchased Products (WooCommerce) — checks if the current user has purchased any of the selected products.', 'hw-ele-woo-dynamic' ),
                    __( 'New JetEngine Dynamic Visibility condition: Has Selected Subscription Active (Woo Subscriptions) — checks if the user has an active subscription for the selected products.', 'hw-ele-woo-dynamic' ),
                    __( 'Free Shipping Amount tag: new Advanced Mode with {freeamount} and {remainingamount} macros, and AJAX refresh support.', 'hw-ele-woo-dynamic' ),
                    __( 'WC Order HPOS Query Builder: added Include/Exclude Categories filters and macro support for all include/exclude fields.', 'hw-ele-woo-dynamic' ),
                ],
            ],
            [
                'label' => __( 'Version 2.4.5 - 2025.12.08', 'hw-ele-woo-dynamic' ),
                'notes' => [
                    __( 'New Widget: Dynamic text editor', 'hw-ele-woo-dynamic' ),
                    __( 'Fixed a bug that occurred when Elementor Pro was not installed, causing an infinite editor loading error.', 'hw-ele-woo-dynamic' ),
                ],
            ],
            [
                'label' => __( 'Version 2.4.4.2 - 2025.11.06', 'hw-ele-woo-dynamic' ),
                'notes' => [
                    __( 'New Auto Apply skeleton loader for Lisitng grid', 'hw-ele-woo-dynamic' ),
                    __( 'Now handle class additions more efficiently and have expanded the list of supported widgets with specific skeleton displays.', 'hw-ele-woo-dynamic' ),
                    __( 'FIxed how listing grid IDs are handled when using skeletons, and having multiple listing grids on the same page no longer causes issues.', 'hw-ele-woo-dynamic' ),
                    __( 'Advanced stock, and Stock Quantity extra dynamic tag received additions.', 'hw-ele-woo-dynamic' ),
                ],
            ],
            [
                'label' => __( 'Version 2.4.4.1 - 2025.11.05', 'hw-ele-woo-dynamic' ),
                'notes' => [
                    __( 'Added new options for the Skeleton loader', 'hw-ele-woo-dynamic' ),
                    __( 'Disabled the standard Lisitng grid opacity effect if skeleton systems are used with loadmore and infinitescroll', 'hw-ele-woo-dynamic' ),
                ],
            ],
            [
                'label' => __( 'Version 2.4.4 - 2025.11.04', 'hw-ele-woo-dynamic' ),
                'notes' => [
                    __( 'JetEngine Listing Grid: full skeleton loading mechanism implemented with support for JetSmartFilters, pagination, load more, and infinite scroll.', 'hw-ele-woo-dynamic' ),
                    __( 'Added a new Dynamic Tag: Post Content.', 'hw-ele-woo-dynamic' ),
                    __( 'Added a new Query Filter for JetEngine Query Builder (Woo HPOS): include or exclude products based on their presence in an order.', 'hw-ele-woo-dynamic' ),
                ],
            ],
            [
                'label' => __( 'Version 2.4.3 - 2025.10.28', 'hw-ele-woo-dynamic' ),
                'notes' => [
                    __( 'JetEngine Query Builder: new WC Order HPOS Query Type with payment-method filtering and improved date handling.', 'hw-ele-woo-dynamic' ),
                    __( 'Added WooCommerce order dynamic tags for JetEngine listings: Order ID (linkable), Order Date, Order Status, Order Link, Total Price, Order Items Count, Ordered Items (enhanced variation output), Order Customer, Order Payment Method.', 'hw-ele-woo-dynamic' ),
                ],
            ],
            [
                'label' => __( 'Version 2.4.2.1 - 2025.10.10', 'hw-ele-woo-dynamic' ),
                'notes' => [
                    __( 'Fixed the Author archive Elementor template condition issue.', 'hw-ele-woo-dynamic' ),
                ],
            ],
            [
                'label' => __( 'Version 2.4.2 - 2025.10.09', 'hw-ele-woo-dynamic' ),
                'notes' => [
                    __( 'Added two new LearnDash JetEngine Dynamic Visibility conditions: Lessons Completed and Quizzes Completed.', 'hw-ele-woo-dynamic' ),
                    __( 'Fixed text-domain loading to support WordPress 6.7+ locale handling changes.', 'hw-ele-woo-dynamic' ),
                    __( 'Added a new global Elementor dynamic tag Author URL.', 'hw-ele-woo-dynamic' ),
                    __( 'Membership card widget now offers a “Linkable Card” option and uses localized WooCommerce Membership status labels.', 'hw-ele-woo-dynamic' ),
                    __( 'Introduced a new Dynamic Add to Calendar widget.', 'hw-ele-woo-dynamic' ),
                    __( 'Current User Role JetEngine macro now returns all roles assigned to the user.', 'hw-ele-woo-dynamic' ),
                    __( 'Added the Dynamic Opening Hours widget.', 'hw-ele-woo-dynamic' ),
                ],
            ],
            [
                'label' => __( 'Version 2.4.0 - 2025.06.08', 'hw-ele-woo-dynamic' ),
                'notes' => [
                    __( 'Elementor widgets is here! Dynamic Checkbox, Dynamic Bulk Add to cart, Membership cards, Dynamic Calculations', 'hw-ele-woo-dynamic' ),
                    __( 'New Dynamic tags', 'hw-ele-woo-dynamic' ),
                    __( 'Improving existing dynamic tags', 'hw-ele-woo-dynamic' ),
                    __( 'full changelog can be found on github', 'hw-ele-woo-dynamic' ),
                ],
            ],
            [
                'label' => __( 'Version 2.3.3.1 - 2025.05.11', 'hw-ele-woo-dynamic' ),
                'notes' => [
                    __( 'New update server implmentation, and fallback to the old server.', 'hw-ele-woo-dynamic' ),
                    __( 'Fixed the critical issue cause a missing file', 'hw-ele-woo-dynamic' ),
                ],
            ],
            [
                'label' => __( 'Version 2.3.2 - 2025.03.21', 'hw-ele-woo-dynamic' ),
                'notes' => [
                    __( 'Fixed the Course Resume and Course Resume Text problems, now they work correctly even if the course has not started yet', 'hw-ele-woo-dynamic' ),
                    __( 'We have improved the Lessons Number dynamic tag (learndash), now it can be set to take into account topics and aggregate them with lessons', 'hw-ele-woo-dynamic' ),
                    __( 'New JetEngine Macro: Current User Role', 'hw-ele-woo-dynamic' ),
                    __( 'New JetEngine Dynamic Visibility for Learndash: Course Not started', 'hw-ele-woo-dynamic' ),
                    __( 'New JetEngine Dynamic Visibility for global usage: User Registration Time Elapsed', 'hw-ele-woo-dynamic' ),
                ],
            ],
            [
                'label' => __( 'Version 2.3.1 - 2025.02.14', 'hw-ele-woo-dynamic' ),
                'notes' => [
                    __( 'Fixed the Advanced price dynamic tag WC_Tax::calc_tax issue', 'hw-ele-woo-dynamic' ),
                ],
            ],
            [
                'label' => __( 'Version 2.3 - 2025.02.11', 'hw-ele-woo-dynamic' ),
                'notes' => [
                    __( 'Removed the WooCommerce dependency', 'hw-ele-woo-dynamic' ),
                    __( 'New Dynamic tag for WooCommerce: Advanced price', 'hw-ele-woo-dynamic' ),
                    __( 'New Elementor Theme conditions for WooCommerce: Is Product Individually Sold', 'hw-ele-woo-dynamic' ),
                    __( 'New Elementor Theme Conditions for WooCommerce: Is product Bundle (Product Bundles for WooCommerce plugin)', 'hw-ele-woo-dynamic' ),
                    __( 'Spec badge improvements: Woo Subs, Woo Bundle, and Sale support for badges', 'hw-ele-woo-dynamic' ),
                    __( 'New Dynamic Visibility - Memberpress - Access memberships', 'hw-ele-woo-dynamic' ),
                    __( 'New JetEngine Callback - Convert Units for Dynamic field widget', 'hw-ele-woo-dynamic' ),
                    __( 'Backend updates:', 'hw-ele-woo-dynamic' ),
                    __( 'New badge if new functions available', 'hw-ele-woo-dynamic' ),
                    __( 'New Settings design', 'hw-ele-woo-dynamic' ),
                ],
            ],
        ],
    ],
];
