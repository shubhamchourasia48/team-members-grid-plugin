<?php
// Add Meta Box
function tmp_add_team_meta_box() {
    add_meta_box('tmp_team_details', 'Team Member Details', 'tmp_render_team_meta_box', 'team_member', 'normal', 'high');
}
add_action('add_meta_boxes', 'tmp_add_team_meta_box');
// Render Meta Box
function tmp_render_team_meta_box($post) {
    wp_nonce_field('tmp_save_team_meta', 'tmp_team_meta_nonce');

    $designation = get_post_meta($post->ID, '_tmp_designation', true);
    $short_bio = get_post_meta($post->ID, '_tmp_short_bio', true);
    $profile_picture = get_post_meta($post->ID, '_tmp_profile_picture', true);
    $social_links = get_post_meta($post->ID, '_tmp_social_links', true);

    ?>
   <p>
      <label>Profile Picture:</label><br>
      <input type="hidden" name="tmp_profile_picture" id="tmp_profile_picture" value="<?php echo esc_attr($profile_picture); ?>" />
      <img id="tmp_profile_picture_preview" src="<?php echo esc_url($profile_picture); ?>" style="max-width:100px; display:block; margin-bottom:10px;">
      <button type="button" class="button" id="tmp_upload_button">Upload/Select Image</button>
      <button type="button" class="button" id="tmp_remove_button">Remove</button>
    </p>

    <p>
        <label>Designation:</label><br>
        <input type="text" name="tmp_designation" value="<?php echo esc_attr($designation); ?>" style="width:100%;" />
    </p>
    <p>
        <label>Short Bio:</label><br>
        <textarea name="tmp_short_bio" style="width:100%;height:80px;"><?php echo esc_textarea($short_bio); ?></textarea>
    </p>
    <p>
        <label>Facebook URL:</label><br>
        <input type="text" name="tmp_facebook" value="<?php echo esc_attr(get_post_meta($post->ID, '_tmp_facebook', true)); ?>" style="width:100%;" placeholder="https://facebook.com/username or #" />
    </p>
    <p>
        <label>Twitter URL:</label><br>
        <input type="text" name="tmp_twitter" value="<?php echo esc_attr(get_post_meta($post->ID, '_tmp_twitter', true)); ?>" style="width:100%;" placeholder="https://twitter.com/username or #" />
    </p>
    <p>
        <label>LinkedIn URL:</label><br>
        <input type="text" name="tmp_linkedin" value="<?php echo esc_attr(get_post_meta($post->ID, '_tmp_linkedin', true)); ?>" style="width:100%;" placeholder="https://linkedin.com/in/username or #" />
    </p>
    <p>
        <label>Instagram URL:</label><br>
        <input type="text" name="tmp_instagram" value="<?php echo esc_attr(get_post_meta($post->ID, '_tmp_instagram', true)); ?>" style="width:100%;" placeholder="https://instagram.com/username or #" />
    </p>

    <?php
}
// Save Meta Box Data
function tmp_save_team_meta($post_id) {
    if (!isset($_POST['tmp_team_meta_nonce']) || !wp_verify_nonce($_POST['tmp_team_meta_nonce'], 'tmp_save_team_meta')) return;
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;

    update_post_meta($post_id, '_tmp_profile_picture', sanitize_text_field($_POST['tmp_profile_picture']));
    update_post_meta($post_id, '_tmp_designation', sanitize_text_field($_POST['tmp_designation']));
    update_post_meta($post_id, '_tmp_short_bio', sanitize_textarea_field($_POST['tmp_short_bio']));
    update_post_meta($post_id, '_tmp_facebook', sanitize_text_field($_POST['tmp_facebook']));
    update_post_meta($post_id, '_tmp_twitter', sanitize_text_field($_POST['tmp_twitter']));
    update_post_meta($post_id, '_tmp_linkedin', sanitize_text_field($_POST['tmp_linkedin']));
    update_post_meta($post_id, '_tmp_instagram', sanitize_text_field($_POST['tmp_instagram']));
}
add_action('save_post', 'tmp_save_team_meta');
