<?php
function tmp_team_members_shortcode()
{
    ob_start();
    $query = new WP_Query([
        'post_type'      => 'team_member',
        'posts_per_page' => -1,
    ]);

    if ($query->have_posts()):
        echo '<div class="tmp-team-grid">';
        while ($query->have_posts()): $query->the_post();
            $designation     = get_post_meta(get_the_ID(), '_tmp_designation', true);
            $short_bio       = get_post_meta(get_the_ID(), '_tmp_short_bio', true);
            $full_bio        = apply_filters('the_content', get_the_content());
            $profile_picture = get_post_meta(get_the_ID(), '_tmp_profile_picture', true);
            if (empty($profile_picture)) {
                $profile_picture = plugin_dir_url(__FILE__) . 'default-profile.png';
            }

            $facebook  = get_post_meta(get_the_ID(), '_tmp_facebook', true);
            $twitter   = get_post_meta(get_the_ID(), '_tmp_twitter', true);
            $linkedin  = get_post_meta(get_the_ID(), '_tmp_linkedin', true);
            $instagram = get_post_meta(get_the_ID(), '_tmp_instagram', true);

            echo '<div class="tmp-team-member">';
            echo '<img src="' . esc_url($profile_picture) . '" alt="' . esc_attr(get_the_title()) . '">';
            echo '<h3>' . get_the_title() . '</h3>';
            echo '<p class="designation">' . esc_html($designation) . '</p>';
            echo '<p>' . esc_html($short_bio) . '</p>';
            echo '<button class="tmp-read-more" data-id="' . get_the_ID() . '">Read More</button>';
            echo '</div>';

            echo '<div id="tmp-modal-' . get_the_ID() . '" class="tmp-modal">';
            echo '<div class="tmp-modal-content">';
            echo '<span class="tmp-close">&times;</span>';
            echo '<h2>' . get_the_title() . '</h2>';
            echo '<div class="tmp-bio">' . apply_filters('the_content', $full_bio) . '</div>';

            echo '<div class="tmp-connect"> <h4>Connect with ' . get_the_title() . '</h4> </div>';
            echo '<div class="tmp-social-links">';
            if ($facebook) {
                echo '<a href="' . ($facebook === '#' ? '#' : esc_url($facebook)) . '" target="_blank"><i class="fab fa-facebook-f"></i></a> ';
            }
            if ($twitter) {
                echo '<a href="' . ($twitter === '#' ? '#' : esc_url($twitter)) . '" target="_blank"><i class="fab fa-twitter"></i></a> ';
            }
            if ($linkedin) {
                echo '<a href="' . ($linkedin === '#' ? '#' : esc_url($linkedin)) . '" target="_blank"><i class="fab fa-linkedin-in"></i></a> ';
            }
            if ($instagram) {
                echo '<a href="' . ($instagram === '#' ? '#' : esc_url($instagram)) . '" target="_blank"><i class="fab fa-instagram"></i></a> ';
            }
            echo '</div>';

            echo '</div></div>';
        endwhile;
        echo '</div>';
    endif;
    wp_reset_postdata();

    return ob_get_clean();
}
add_shortcode('team_members', 'tmp_team_members_shortcode');
