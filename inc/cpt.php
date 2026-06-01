<?php
// Register Custom Post Type
function tmp_register_team_members_cpt() {
    $labels = array(
        'name' => 'Team Members',
        'singular_name' => 'Team Member',
        'add_new_item' => 'Add New Team Member',
        'edit_item' => 'Edit Team Member',
    );
    $args = array(
        'label' => 'Team Members',
        'public' => true,
        'menu_icon' => 'dashicons-groups',
        'supports' => array('title', 'editor'),
        'has_archive' => true,
    );
    register_post_type('team_member', $args);
}
add_action('init', 'tmp_register_team_members_cpt');
