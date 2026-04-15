<?php get_header(); ?>

<!-- Breadcrumb -->
<?php if (function_exists('get_breadcrumb')): ?>
<nav aria-label="breadcrumb" class="breadcrumb-wrapper">
    <?php get_breadcrumb(); ?>
</nav>
<?php endif; ?>

<!-- Main Content -->
<section id="main-content">
    <?php if (have_posts()): while (have_posts()): the_post(); ?>

        <article <?php post_class(); ?>>

            <!-- Thumbnail -->
            <?php if (has_post_thumbnail()): ?>
                <div class="post-thumbnail">
                    <?php the_post_thumbnail('full'); ?>
                </div>
            <?php endif; ?>

            <!-- Title -->
            <h1 class="post-title"><?php the_title(); ?></h1>

            <!-- Content -->
            <div class="post-content">
                <?php the_content(); ?>
            </div>

        </article>

    <?php endwhile; endif; ?>
</section>

<!-- Related posts -->
<?php if (function_exists('display_related_posts')): ?>
<section class="related-post">
    <?php display_related_posts(); ?>
</section>
<?php endif; ?>

<?php get_footer(); ?>