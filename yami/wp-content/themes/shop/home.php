<?php get_header(); ?>

<?php
echo do_shortcode('[smartslider3 slider="2"]');
?>


<?php
$categories = array(
    array('slug' => 'ao-thun', 'name' => 'Áo Thun', 'desc' => 'Phong cách thoải mái, năng động'),
    array('slug' => 'so-mi', 'name' => 'Sơ Mi', 'desc' => 'Lịch lãm, sang trọng mọi lúc'),
    array('slug' => 'quan', 'name' => 'Quần', 'desc' => 'Thoải mái, phong cách mọi hoạt động'),
    array('slug' => 'ao-khoac', 'name' => 'Áo Khoác', 'desc' => 'Ấm áp, cá tính mùa lạnh'),
);

foreach ($categories as $cat) :
?>
<section id="product-list" class="section-p1">
    <h2><?php echo $cat['name']; ?></h2>
    <p><?php echo $cat['desc']; ?></p>
    <div class="pro-container">
        <?php
        $args = array(
            'post_type' => 'product',
            'posts_per_page' => 4,
            'tax_query' => array(array(
                'taxonomy' => 'product_cat',
                'field' => 'slug',
                'terms' => $cat['slug']
            ))
        );
        $query = new WP_Query($args);
        if ($query->have_posts()) : while ($query->have_posts()) : $query->the_post();
        global $product; if ($product) { ?>
        <a href=""></a>
        <div class="pro">
            <?php the_post_thumbnail('home-thumb'); ?>
            <div class="des">
                <h5><a href="<?php the_permalink() ?>"><?php the_title() ?></a></h5>
                <h4>
                    <?php echo number_format($product->get_regular_price(), 0, ',', '.') ?> VND
                    <span style="text-decoration:line-through;color:#999;font-size:12px;font-weight:400;">
                        <?php echo number_format($product->get_sale_price(), 0, ',', '.') ?> VND
                    </span>
                </h4>
            </div>
        </div>
        <?php } endwhile; endif; wp_reset_postdata(); ?>
    </div>
    <div style="text-align:center;margin-top:30px;">
        <a href="<?php echo home_url('/product-category/' . $cat['slug']); ?>" style="display:inline-block;padding:12px 50px;background-color:transparent;color:#333;text-decoration:none;border:1px solid #333;font-size:14px;font-weight:500;letter-spacing:1px;">Xem tất cả</a>
    </div>
</section>
<?php endforeach; ?>

<?php get_footer(); ?>