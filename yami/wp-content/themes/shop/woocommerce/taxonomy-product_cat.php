<?php
get_header();
?>

<section id="page-header">
    <h2><?php single_term_title(); ?></h2>
    <p>Bộ sưu tập <?php single_term_title(); ?> mới nhất</p>
</section>

<section id="product-list" class="section-p1">
    <div class="pro-container">
    <?php
    $term = get_queried_object();
    $args = array(
        'post_type' => 'product',
        'posts_per_page' => -1,
        'tax_query' => array(
            array(
                'taxonomy' => 'product_cat',
                'field'    => 'slug',
                'terms'    => $term->slug,
            ),
        ),
    );
    $query = new WP_Query($args);
    if ($query->have_posts()) :
        while ($query->have_posts()) : $query->the_post();
        global $product;
        if ($product) :
    ?>
        <div class="pro">
            <a href="<?php the_permalink(); ?>">
                <?php the_post_thumbnail('home-thumb'); ?>
            </a>
            <div class="des">
                <h5><a href="<?php the_permalink() ?>"><?php the_title() ?></a></h5>
                <h4>
                    <?php echo number_format($product->get_regular_price(), 0, ',', '.') ?> VND
                    <span style="text-decoration:line-through; color:#999; font-size:12px; font-weight:400;">
                        <?php echo number_format($product->get_sale_price(), 0, ',', '.') ?> VND
                    </span>
                </h4>
            </div>
        </div>
    <?php
        endif;
        endwhile;
        wp_reset_postdata();
    endif;
    ?>
    </div>
</section>

<?php get_footer(); ?>