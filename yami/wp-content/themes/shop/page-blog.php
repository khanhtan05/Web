<?php get_header(); ?>

<section id="page-header" class="blog-header">
    <h2>Blog Thời Trang</h2>
    <p>Kiến thức & xu hướng thời trang nam</p>
</section>

<section id="blog" class="section-p1">
    <?php
    $args = array('post_type' => 'post', 'posts_per_page' => 6);
    $query = new WP_Query($args);
    if ($query->have_posts()) : while ($query->have_posts()) : $query->the_post();
    ?>
    <div class="blog-box">
        <h1><?php echo get_the_date('d'); ?></h1>
        <div class="bolg-img">
            <?php if(has_post_thumbnail()) the_post_thumbnail(); ?>
        </div>
        <div class="blog-details">
            <h3><?php the_title(); ?></h3>
            <p><?php the_excerpt(); ?></p>
            <a href="<?php the_permalink(); ?>">Đọc thêm</a>
        </div>
    </div>
    <?php endwhile; endif; wp_reset_postdata(); ?>
</section>

<?php get_footer(); ?>