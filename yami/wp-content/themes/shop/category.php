<?php
/*
Template Name: Category Page Template
*/
get_header(); ?>

<div class="container-fluid">
		<div class="row justify-content-start">
            <!--Cột bêb trái--->
			<div class="col-sm-12 col-md-12 col-lg-8">
             <h1 class="page-title"><a href="#" class="category-btn-set-2 mt-2 mb-3"><?php single_cat_title(); ?></a> </h1>

        <?php if ( have_posts() ) : ?>
            <?php while ( have_posts() ) : the_post(); ?>
                    
				<div class="software-responsive-100-box">
					<div class="sub-soft-res-20">
						 <?php the_post_thumbnail('full', array('class' => 'img-fluid'));?>
					</div>
					<div class="sub-soft-res-50">
						<article>
							<div class="text-and-btn">
								<h2 class="d-block mr1-auto cus-pad-soft"><a href="#" class="text-title-2"><?php the_title()?></a>
								</h2>
								<a href="<?php the_permalink() ?>" class="games-download-btn mr1-auto"><i class="fas fa-download mr-2"></i>Download</a>
							</div>
							<span class="text-black-50 mobail-descripton-text"><i><?php the_date(); ?><b class="pl-2 pr-2"></b>(<?php the_author() ?>)</i></span>
							<p class="mobail-descripton-text"><?php the_excerpt(); ?></p>
						</article>
					</div>
				</div>


            <?php endwhile; ?>
           
            <?php
            the_posts_pagination( array(
                'prev_text' => __('« Previous', 'textdomain'),
                'next_text' => __('Next »', 'textdomain'),
                'before_page_number' => '<span class="meta-nav screen-reader-text">' . __( 'Page', 'textdomain' ) . ' </span>',
            ) );
            ?>

        <?php else : ?>
            <p><?php _e( 'Sorry, no posts matched your criteria.', 'textdomain' ); ?></p>
        <?php endif; ?>
            </div>
            <!--Cột bên phải--->
            <div class="col-sm-12 col-md-12 col-lg-4">
				<div class="advertisement-area">
					<!-- Advertisement Files -->
				</div>
				<div class="category-list">
					<a href="#" class="category-btn-set"><svg class="svg-inline--fa fa-microsoft fa-w-14 mr-2" aria-hidden="true" data-prefix="fab" data-icon="microsoft" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" data-fa-i2svg=""><path fill="currentColor" d="M0 32h214.6v214.6H0V32zm233.4 0H448v214.6H233.4V32zM0 265.4h214.6V480H0V265.4zm233.4 0H448V480H233.4V265.4z"></path></svg>Game download nhiều</a>
					<ul class="pl-3 mt-2">
						<li class="category-list-btn"><a href="">Programming Software</a><div class="cat-ani-line"></div></li>
						<li class="category-list-btn"><a href="">Programming Software</a><div class="cat-ani-line"></div></li>
						<li class="category-list-btn"><a href="">Programming Software</a><div class="cat-ani-line"></div></li>
						<li class="category-list-btn"><a href="">Programming Software</a><div class="cat-ani-line"></div></li>
						<li class="category-list-btn"><a href="">Programming Software</a><div class="cat-ani-line"></div></li>
						<li class="category-list-btn"><a href="">Programming Software</a><div class="cat-ani-line"></div></li>
						<li class="category-list-btn"><a href="">Programming Software</a><div class="cat-ani-line"></div></li>
						<li class="category-list-btn"><a href="">Programming Software</a><div class="cat-ani-line"></div></li><li class="category-list-btn"><a href="">Programming Software</a><div class="cat-ani-line"></div></li>
						<li class="category-list-btn"><a href="">Programming Software</a><div class="cat-ani-line"></div></li>
						<li class="category-list-btn"><a href="">Programming Software</a><div class="cat-ani-line"></div></li>
						<li class="category-list-btn"><a href="">Programming Software</a><div class="cat-ani-line"></div></li>
						<li class="category-list-btn"><a href="">Programming Software</a><div class="cat-ani-line"></div></li>
					</ul>
				</div>
				
				<div class="advertisement-area">
					<!-- Advertisement Files -->
				</div>
				
				<div class="category-list">
					<a href="#" class="category-btn-set"><svg class="svg-inline--fa fa-microsoft fa-w-14 mr-2" aria-hidden="true" data-prefix="fab" data-icon="microsoft" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" data-fa-i2svg=""><path fill="currentColor" d="M0 32h214.6v214.6H0V32zm233.4 0H448v214.6H233.4V32zM0 265.4h214.6V480H0V265.4zm233.4 0H448V480H233.4V265.4z"></path></svg><!-- <i class="fab fa-microsoft mr-2"></i> -->popular games</a>
					
					<section id="slider" class="container-slide mt-3">
						<ul class="slider-wrapper">
						<li class="current-slide" style="display: none;">
							<img src="http://i9.photobucket.com/albums/a88/creaticode/1_zpsc6871490.jpg" title="" alt="" class="cus-res-img">

							<div class="caption">
								<h2 class="slider-title">Diseño web</h2>
								<p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Labore, placeat est. Alias illo hic quo nobis, aspernatur iste ut voluptate.</p>
							</div>
						</li>

						<li style="display: list-item;">
							<img src="http://i9.photobucket.com/albums/a88/creaticode/2_zps6ccd36bd.jpg" title="" alt="" class="cus-res-img">

							<div class="caption">
								<h2 class="slider-title">Diseño Responsive</h2>
								<p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Illo iusto placeat aliquid tempore harum, similique!</p>
							</div>
						</li>

						<li style="display: none;">
							<img src="http://i9.photobucket.com/albums/a88/creaticode/4_zps611bc9f9.jpg" title="" alt="" class="cus-res-img">

							<div class="caption">
								<h2 class="slider-title">Identidad Corporativa</h2>
								<p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Dignissimos dicta laudantium voluptatem minima! Dolorum tempore dolores excepturi omnis provident. Commodi quis aperiam maiores, dolore a perferendis!</p>
							</div>
						</li>

						<li style="display: none;">
							<img src="http://i9.photobucket.com/albums/a88/creaticode/3_zps70e4fcc5.jpg" title="" alt="" class="cus-res-img">

							<div class="caption">
								<h2 class="slider-title">Desarrollo Web</h2>
								<p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Autem dolore dignissimos laudantium.</p>
							</div>
						</li>
						</ul>
						<!-- Sombras -->
						<div class="slider-shadow"></div>
						<!-- Controles de Navegacion -->
						<ul id="control-buttons" class="control-buttons"><li class=""></li><li class="active"></li><li class=""></li><li class=""></li></ul>
					</section>					
				</div>
				
				<div class="advertisement-area">
					<!-- Advertisement Files -->
				</div>
				<a href="#" class="category-btn-set mt-1 mb-4"><svg class="svg-inline--fa fa-microsoft fa-w-14 mr-2" aria-hidden="true" data-prefix="fab" data-icon="microsoft" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" data-fa-i2svg=""><path fill="currentColor" d="M0 32h214.6v214.6H0V32zm233.4 0H448v214.6H233.4V32zM0 265.4h214.6V480H0V265.4zm233.4 0H448V480H233.4V265.4z"></path></svg><!-- <i class="fab fa-microsoft mr-2"></i> -->Social Media</a>
				<div class="social-cat">
					<a href="#" class="social-share-btn"><svg class="svg-inline--fa fa-facebook-f fa-w-9 fa-2x" aria-hidden="true" data-prefix="fab" data-icon="facebook-f" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 264 512" data-fa-i2svg=""><path fill="currentColor" d="M76.7 512V283H0v-91h76.7v-71.7C76.7 42.4 124.3 0 193.8 0c33.3 0 61.9 2.5 70.2 3.6V85h-48.2c-37.8 0-45.1 18-45.1 44.3V192H256l-11.7 91h-73.6v229"></path></svg><!-- <i class="fab fa-facebook-f fa-2x"></i> --></a>
					<a href="#" class="social-share-btn"><svg class="svg-inline--fa fa-google-plus-g fa-w-20 fa-2x" aria-hidden="true" data-prefix="fab" data-icon="google-plus-g" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 512" data-fa-i2svg=""><path fill="currentColor" d="M386.061 228.496c1.834 9.692 3.143 19.384 3.143 31.956C389.204 370.205 315.599 448 204.8 448c-106.084 0-192-85.915-192-192s85.916-192 192-192c51.864 0 95.083 18.859 128.611 50.292l-52.126 50.03c-14.145-13.621-39.028-29.599-76.485-29.599-65.484 0-118.92 54.221-118.92 121.277 0 67.056 53.436 121.277 118.92 121.277 75.961 0 104.513-54.745 108.965-82.773H204.8v-66.009h181.261zm185.406 6.437V179.2h-56.001v55.733h-55.733v56.001h55.733v55.733h56.001v-55.733H627.2v-56.001h-55.733z"></path></svg><!-- <i class="fab fa-google-plus-g fa-2x"></i> --></a>
					<a href="#" class="social-share-btn"><svg class="svg-inline--fa fa-twitter fa-w-16 fa-2x" aria-hidden="true" data-prefix="fab" data-icon="twitter" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" data-fa-i2svg=""><path fill="currentColor" d="M459.37 151.716c.325 4.548.325 9.097.325 13.645 0 138.72-105.583 298.558-298.558 298.558-59.452 0-114.68-17.219-161.137-47.106 8.447.974 16.568 1.299 25.34 1.299 49.055 0 94.213-16.568 130.274-44.832-46.132-.975-84.792-31.188-98.112-72.772 6.498.974 12.995 1.624 19.818 1.624 9.421 0 18.843-1.3 27.614-3.573-48.081-9.747-84.143-51.98-84.143-102.985v-1.299c13.969 7.797 30.214 12.67 47.431 13.319-28.264-18.843-46.781-51.005-46.781-87.391 0-19.492 5.197-37.36 14.294-52.954 51.655 63.675 129.3 105.258 216.365 109.807-1.624-7.797-2.599-15.918-2.599-24.04 0-57.828 46.782-104.934 104.934-104.934 30.213 0 57.502 12.67 76.67 33.137 23.715-4.548 46.456-13.32 66.599-25.34-7.798 24.366-24.366 44.833-46.132 57.827 21.117-2.273 41.584-8.122 60.426-16.243-14.292 20.791-32.161 39.308-52.628 54.253z"></path></svg><!-- <i class="fab fa-twitter fa-2x"></i> --></a>
					<a href="#" class="social-share-btn"><svg class="svg-inline--fa fa-linkedin-in fa-w-14 fa-2x" aria-hidden="true" data-prefix="fab" data-icon="linkedin-in" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" data-fa-i2svg=""><path fill="currentColor" d="M100.3 480H7.4V180.9h92.9V480zM53.8 140.1C24.1 140.1 0 115.5 0 85.8 0 56.1 24.1 32 53.8 32c29.7 0 53.8 24.1 53.8 53.8 0 29.7-24.1 54.3-53.8 54.3zM448 480h-92.7V334.4c0-34.7-.7-79.2-48.3-79.2-48.3 0-55.7 37.7-55.7 76.7V480h-92.8V180.9h89.1v40.8h1.3c12.4-23.5 42.7-48.3 87.9-48.3 94 0 111.3 61.9 111.3 142.3V480z"></path></svg><!-- <i class="fab fa-linkedin-in fa-2x"></i> --></a>
				</div>
				
			</div>
        

        </div>
</div>
<?php get_footer(); ?>
