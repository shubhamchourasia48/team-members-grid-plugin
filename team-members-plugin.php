<?php
/*
Plugin Name: Team Members
Description: Custom Team Members section with modal popups.
Version: 1.0
Author: Shubham Chourasia
*/

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) exit;

// Define constants
define( 'TMP_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'TMP_PLUGIN_URL', plugin_dir_url( __FILE__ ) );

// Register custom image size for team member profile picture
add_action('after_setup_theme', function() {
    add_image_size('team_member_thumb', 300, 300, true); // 300x300 hard crop
});

// Includes
require_once TMP_PLUGIN_DIR . 'inc/cpt.php';
require_once TMP_PLUGIN_DIR . 'inc/meta-fields.php';
require_once TMP_PLUGIN_DIR . 'inc/shortcode.php';
require_once TMP_PLUGIN_DIR . 'inc/enqueue.php';
require_once TMP_PLUGIN_DIR . 'inc/admin-enqueue.php';

// Activation Hook
register_activation_hook(__FILE__, function() {
    // Register CPT first so rewrite rules work
    tmp_register_team_members_cpt();
    flush_rewrite_rules();
});

// Deactivation Hook
register_deactivation_hook(__FILE__, function() {
    // Flush rewrite rules on deactivation
    flush_rewrite_rules();
});