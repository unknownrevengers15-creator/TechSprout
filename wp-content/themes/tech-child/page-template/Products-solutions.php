<?php

/**
 * Template Name: Product & Solutions Page
 */

get_header(); ?>

<!-- banner start  -->
<div class="banner inner-banner">
    <div class="star-animate"><img src="images/star1.svg" alt=""></div>
    <div class="star-animate star-animates"><img src="images/star3.svg" alt=""></div>
    <div class="container">
        <div class="row">
            <div class="col-xl-7 col-lg-6">
                <div class="banner-text">
                    <div class="star-animate"><img src="images/star2.svg" alt=""></div>
                    <h1><?php echo get_field('banner_heading_1'); ?></h1>
                    <h3><?php echo get_field('banner_heading_2'); ?></h3>
                    <?php echo get_field('banner_content'); ?>
                </div>
            </div>
            <div class="col-xl-5 col-lg-6">
                <div class="banner-img">
                    <?php $banner_image = get_field('banner_image'); ?>
                    <img src="<?php echo $banner_image['url']; ?>" alt="<?php echo $banner_image['alt']; ?>" width="<?php echo $banner_image['width']; ?>" height="<?php echo $banner_image['height']; ?>">
                </div>
            </div>
        </div>
    </div>
</div>
<!-- banner end  -->

<div class="carrer-listing-sec inner-carrer-listing-sec">
    <div class="container">
        <div class="cmn-title">
            <h6><?php echo get_field('product_heading_1'); ?></h6>
            <h2><?php echo get_field('product_heading_2'); ?></h2>
        </div>
        <div class="row">
            <?php
            $args = array(
                'post_type' => 'product',
                'posts_per_page' => -1
            );
            $query = new WP_Query($args);

            if ($query->have_posts()) {
                while ($query->have_posts()) {
                    $query->the_post();
                    $frontend_image = get_field('frontend_image', $post->ID);
            ?>
                    <div class="col-xl-4 col-lg-6 col-md-6">
                        <div class="product-box">
                            <div class="product-img">
                                <?php
                                if (!empty($frontend_image)) {
                                ?>
                                    <img src="<?php echo $frontend_image['url']; ?>" alt="<?php echo $frontend_image['alt']; ?>" width="<?php echo $frontend_image['width']; ?>" height="<?php echo $frontend_image['height']; ?>">
                                <?php
                                } else {
                                ?>
                                    <img src="<?php echo gsdu(); ?>/images/No_Image_Available.jpg" alt="">
                                <?php
                                }
                                ?>
                            </div>
                            <div class="product-text-front">
                                <div class="product-text-front-title">
                                    <h4><?php echo get_field('title_first_text', $post->ID); ?></h4>
                                    <p><?php echo get_field('title_second_text', $post->ID); ?></p>
                                </div>
                                <div class="product-details-show">
                                    <h4><?php echo get_field('title_first_text', $post->ID); ?></h4>
                                    <?php echo get_field('content', $post->ID); ?>
                                </div>
                                <div class="feature-btn carrer-feature-btn">
                                    <a href="<?php the_permalink(); ?>" >Learn More<i class="fa-solid fa-arrow-right"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
            <?php

                }
                wp_reset_query();
            }
            ?>
        </div>
    </div>
</div>

<?php get_footer(); ?>