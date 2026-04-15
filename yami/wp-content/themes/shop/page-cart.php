<?php
/*
Template Name: Cart Page
*/
get_header();
?>

<section id="page-header">
    <h2>Giỏ Hàng</h2>
    <p>Kiểm tra và thanh toán đơn hàng của bạn</p>
</section>

<section class="section-p1">
    <?php echo do_shortcode('[woocommerce_cart]'); ?>
</section>

<?php get_footer(); ?>