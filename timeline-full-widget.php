<?php
/**
 * Plugin Name: Timeline Full Widget
 * Description: A powerful and flexible Timeline plugin compatible with Elementor, Gutenberg, and Classic WordPress themes. Create responsive timelines and transfer layouts between sites using portable import/export!
 * Plugin URI: https://wordpress.org/plugins/timeline-full-widget
 * Version: 4.1.0
 * Requires at least: 5.5
 * Requires PHP: 7.4
 * License: GPL-2.0-or-later
 * License URI:  https://spdx.org/licenses/GPL-2.0-or-later.html
 * Author: Andry Zirka
 * Text Domain: timeline-full-widget
 * Domain Path: /languages
 * Elementor requires at least: 3.0.0
 * Elementor tested up to: 4.0.0
 *
 * @package TimelineFullWidget
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

if ( ! defined( 'TIMELINE_FULL_WIDGET_FILE' ) ) {
    define( 'TIMELINE_FULL_WIDGET_FILE', __FILE__ );
}

if ( ! defined( 'TIMELINE_FULL_WIDGET_PATH' ) ) {
    define( 'TIMELINE_FULL_WIDGET_PATH', plugin_dir_path( __FILE__ ) );
}

if ( ! defined( 'TIMELINE_FULL_WIDGET_URL' ) ) {
    define( 'TIMELINE_FULL_WIDGET_URL', plugin_dir_url( __FILE__ ) );
}

if ( ! defined( 'TIMELINE_FULL_WIDGET_VERSION' ) ) {
    define( 'TIMELINE_FULL_WIDGET_VERSION', '4.1.0' );
}

require_once TIMELINE_FULL_WIDGET_PATH . 'includes/Autoloader.php';

\TimelineFullWidget\Autoloader::register();

\TimelineFullWidget\Plugin::get_instance()->init();
