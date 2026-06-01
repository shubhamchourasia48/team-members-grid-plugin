<?php
function tmp_enqueue_assets() {
    wp_enqueue_style('tmp-style', TMP_PLUGIN_URL . 'css/style.css');
    wp_enqueue_script('tmp-main', TMP_PLUGIN_URL . 'js/main.js', array('jquery'), false, true);
    wp_enqueue_style('tmp-fontawesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css');
}
add_action('wp_enqueue_scripts', 'tmp_enqueue_assets');
