<?php
/**
 * The Template for displaying all single products
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/single-product.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see         https://woocommerce.com/document/template-structure/
 * @package     WooCommerce\Templates
 * @version     1.6.4
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

get_header( 'shop' ); ?>

	<?php
		/**
		 * woocommerce_before_main_content hook.
		 *
		 * @hooked woocommerce_output_content_wrapper - 10 (outputs opening divs for the content)
		 * @hooked woocommerce_breadcrumb - 20
		 */
		do_action( 'woocommerce_before_main_content' );
	?>

		<?php while ( have_posts() ) : ?>
			<?php the_post(); ?>

			<?php wc_get_template_part( slug: 'content', name: 'single-product' ); ?>

		<?php endwhile; // end of the loop. ?>

	<?php
		/**
		 * woocommerce_after_main_content hook.
		 *
		 * @hooked woocommerce_output_content_wrapper_end - 10 (outputs closing divs for the content)
		 */
		do_action( 'woocommerce_after_main_content' );
	?>

	<?php
		/**
		 * woocommerce_sidebar hook.
		 *
		 * @hooked woocommerce_get_sidebar - 10
		 */
		do_action( 'woocommerce_sidebar' );
	?>
	
<!-- PRODETAILS -->
<section id="prodetails" class="section-p1">
    <div class="single-pro-image">
        <img src="image/Product-img/f1.jpg" width="100%" id="MainImg">
   
    <div class="small-img-group">
        <div class="small-img-col">
            <img src="image/Product-img/f1.jpg"  width="100%" class="small-img">
        </div>

        <div class="small-img-col">
            <img src="image/Product-img/f2.jpg" width="100%" class="small-img">
        </div>

        <div class="small-img-col">
                <img src="image/Product-img/f3.jpg" width="100%" class="small-img">
        </div>

        <div class="small-img-col">
                    <img src="image/Product-img/f4.jpg" width="100%" class="small-img">
        </div>
        </div>
        </div>  
<!-- PRODETAILS IS END -->
<!-- SINGLE-PRO-DETAILS -->
 <div class="single-pro-details">
    <h6>Home / T-Shirt</h6>
    <h4>Men's Fashion T Shirt</h4>
    <h2>$139.00</h2>
    <select>
        <option>Select Size</option>
        <option>XL</option>
        <option>XXL</option>
        <option>Small</option>
        <option>Large</option>
    </select>
    <input type="number" value="1">
    <button class="normal">Add To Cart</button>
    <h4>Product Details</h4>
    <span>The Gildan Ultra Cotton T-shirt is made from a substantial 6.0 oz. per 
          sq. yd. fabric constructed from 100% cotton, this classic fit preshrunk 
          jeresey knit provides unmatched comfort with each wear. Featuring a taped neck and shoulden, and a seamless double-needle collar, and available in a range of colors, it offers it all in the ultime
    </span>
 </div>
</section>

<section id="product-list" class="section-p1">
    <h2>Featured Products</h2>
    <p>Summer Collection New Morden Design</p>
    <div class="pro-container">
        <div class="pro">
            <img src="./image/n1.jpg" alt="">
            <div class="des">
                <span>adidas</span>
                <h5>Cartoon Astronaut T-Shirts</h5>
                <div class="star">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                </div>
                <h4>$78</h4>
            </div>
            <a href="#"><i class="fal fa-shopping-cart"></i></a>
        </div>

        <div class="pro">
            <img src="./image/n2.jpg" alt="">
            <div class="des">
                <span>adidas</span>
                <h5>Cartoon Astronaut T-Shirts</h5>
                <div class="star">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                </div>
                <h4>$78</h4>
            </div>
            <a href="#"><i class="fal fa-shopping-cart"></i></a>
        </div>

        <div class="pro">
            <img src="./image/n3.jpg" alt="">
            <div class="des">
                <span>adidas</span>
                <h5>Cartoon Astronaut T-Shirts</h5>
                <div class="star">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                </div>
                <h4>$78</h4>
            </div>
            <a href="#"><i class="fal fa-shopping-cart"></i></a>
        </div>

        <div class="pro">
            <img src="./image/n4.jpg" alt="">
            <div class="des">
                <span>adidas</span>
                <h5>Cartoon Astronaut T-Shirts</h5>
                <div class="star">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                </div>
                <h4>$78</h4>
            </div>
            <a href="#"><i class="fal fa-shopping-cart"></i></a>
        </div>
</section>

<?php
get_footer( 'shop' );

/* Omit closing PHP tag at the end of PHP files to avoid "headers already sent" issues. */
