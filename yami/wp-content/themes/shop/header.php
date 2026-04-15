<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php bloginfo('name'); ?> - <?php bloginfo('description'); ?></title>
    <link rel="shortcut icon" href="<?php echo THEME_URL ?>/image/iconnn.png" type="image/x-icon">
    <link rel="stylesheet" href="https://pro.fontawesome.com/releases/v5.10.0/css/all.css">
    <link rel="stylesheet" href="<?php echo THEME_URL ?>/style.css">
</head>
<body>
<section id="header" style="position: sticky; top: 0; z-index: 999;">
    <a href="<?php echo home_url(); ?>">
        <img src="http://localhost:8080/yami/wp-content/uploads/2026/03/loho.png" alt="Yami Store" class="logo">
    </a>
    <div>
        <ul id="navbar">
            <li><a class="active" href="<?php echo home_url(); ?>">Home</a></li>
            <li class="dropdown">
                <a href="#">Trang Phục <i class="fas fa-chevron-down"></i></a>
                <ul class="dropdown-menu">
                    <li><a href="<?php echo home_url('/product-category/ao-thun'); ?>">Áo Thun</a></li>
                    <li><a href="<?php echo home_url('/product-category/so-mi'); ?>">Sơ Mi</a></li>
                    <li><a href="<?php echo home_url('/product-category/quan'); ?>">Quần</a></li>
                    <li><a href="<?php echo home_url('/product-category/ao-khoac'); ?>">Áo Khoác</a></li>
                    <li><a href="<?php echo home_url('/product-category/phu-kien'); ?>">Phụ Kiện</a></li>
                </ul>
            </li>
            <li class="dropdown">
                <a href="#">Áo <i class="fas fa-chevron-down"></i></a>
                <ul class="dropdown-menu">
                    <li><a href="<?php echo home_url('/product-category/ao-thun'); ?>">Áo Thun</a></li>
                    <li><a href="<?php echo home_url('/product-category/so-mi'); ?>">Sơ Mi</a></li>
                    <li><a href="<?php echo home_url('/product-category/ao-khoac'); ?>">Áo Khoác</a></li>
                </ul>
            </li>
            <li><a href="<?php echo home_url('/product-category/quan'); ?>">Quần</a></li>
            <li><a href="<?php echo home_url('/product-category/phu-kien'); ?>">Phụ Kiện</a></li>
            <li><a href="<?php echo home_url('/blog'); ?>">Blog</a></li>
            <li><a href="<?php echo home_url('/about'); ?>">Giới Thiệu</a></li>
            <li><a href="<?php echo home_url('/contact'); ?>">Liên Hệ</a></li>
            <li id="lg-bag"><a href="<?php echo wc_get_cart_url(); ?>"><i class="fa fa-shopping-bag"></i></a></li>
            <a href="#" id="close"><i class="far fa-times"></i></a>
        </ul>
    </div>
    <div id="mobile">
        <a href="<?php echo wc_get_cart_url(); ?>"><i class="far fa-shopping-bag"></i></a>
        <i id="bar" class="fas fa-outdent"></i>
    </div>
</section>