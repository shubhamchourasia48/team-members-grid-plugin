<?php
function tmp_admin_enqueue_scripts($hook) {
    global $post;
    if ( $hook == 'post-new.php' || $hook == 'post.php' ) {
        if ( $post->post_type === 'team_member' ) {
            wp_enqueue_media();
            wp_enqueue_script( 'tmp-admin-js', TMP_PLUGIN_URL . 'js/admin.js', array('jquery'), null, true );
        }
    }
}
add_action('admin_enqueue_scripts', 'tmp_admin_enqueue_scripts');
