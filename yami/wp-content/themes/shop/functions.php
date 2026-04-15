<?php
define( 'THEME_URL', get_template_directory_uri());

add_theme_support('post-thumbnails');
add_action( 'after_setup_theme', 'wpdocs_theme_setup' );
function wpdocs_theme_setup() {
     add_image_size( 'home-thumb', 270, 250); 
     add_image_size( 'cat-thumb', 300, 150);
}
function get_breadcrumb() {
     if (function_exists('is_woocommerce') && is_woocommerce()) {
        woocommerce_breadcrumb();
        return;
    }
    echo '<ol class="breadcrumb">';
    if (!is_front_page()) {
        echo '<li class="breadcrumb-item"><a href="';
        echo home_url();
        echo '">Home</a></li>';
        if (is_category() || is_single()) {
            echo '<li class="breadcrumb-item">';
            the_category('</li><li class="breadcrumb-item">');
            if (is_single()) {
                echo '</li><li  class="breadcrumb-item">';
                the_title();
                echo '</li>';
            }
        } elseif (is_page()) {
            echo '<li class="breadcrumb-item active">';
            echo the_title();
            echo '</li>';
        }
    }
    echo '</ol>';
}
// Function to display related posts
function display_related_posts() {
    $categories = get_the_category();
    if ( $categories ) {
        $category_ids = array();
        foreach ( $categories as $category ) {
            $category_ids[] = $category->term_id;
        }

        $args = array(
            'category__in'        => $category_ids,
            'post__not_in'        => array( get_the_ID() ), // Exclude the current post
            'posts_per_page'      => 3, // Number of posts to show
            'ignore_sticky_posts' => 1,
            'orderby'             => 'rand' // Optional: randomize the results
        );

        $related_query = new WP_Query( $args );

        if ( $related_query->have_posts() ) {
            echo '<div class="related-posts"><h3>Bài viết liên quan</h3><ul>';
            while ( $related_query->have_posts() ) {
                $related_query->the_post();
                ?>
                <li>
                    <a href="<?php the_permalink(); ?>" title="<?php the_title_attribute(); ?>"><?php the_title(); ?></a>
                </li>
                <?php
            }
            echo '</ul></div>';
            wp_reset_postdata(); // Reset the query data
        }
    }
}

function wpb_get_parent_terms($taxonomy = 'category')
{
    $currentPost = get_post();
    if (!$currentPost) return '';
    $terms = get_the_terms($currentPost->ID, $taxonomy);
 
    if (!$terms || is_wp_error($terms)) return '';
 
    $map = array_map(
        function ($term) use ($taxonomy) {
            return '<a href="' . esc_url(get_term_link($term->term_id,
                    $taxonomy)) . '" title="' . esc_attr($term->name) . '">
                ' . $term->name . '
                </a>';
        },
        array_filter($terms, function ($term) {
            return $term->parent == 0;
        })
    );
 
    return implode(', ', $map);
}
//** *Enable upload for webp image files.*/
function webp_upload_mimes($existing_mimes) {
    $existing_mimes['webp'] = 'image/webp';
    return $existing_mimes;
}
add_filter('mime_types', 'webp_upload_mimes');
//** * Enable preview / thumbnail for webp image files.*/
function webp_is_displayable($result, $path) {
    if ($result === false) {
        $displayable_image_types = array( IMAGETYPE_WEBP );
        $info = @getimagesize( $path );

        if (empty($info)) {
            $result = false;
        } elseif (!in_array($info[2], $displayable_image_types)) {
            $result = false;
        } else {
            $result = true;
        }
    }

    return $result;
}
add_filter('file_is_displayable_image', 'webp_is_displayable', 10, 2);
// Tắt CSS mặc định của WooCommerce
add_filter('woocommerce_enqueue_styles', '__return_empty_array');

add_filter('woocommerce_enqueue_styles', '__return_empty_array');
add_filter('mime_types', 'webp_upload_mimes');
add_filter('file_is_displayable_image', 'webp_is_displayable', 10, 2);
?>