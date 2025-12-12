<?php

/**
 * Template Name: Services Page
 */

get_header(); ?>

<!-- banner start  -->
<div class="banner inner-banner">
    <div class="star-animate"><img src="<?php echo gsdu(); ?>/images/star1.svg" alt=""></div>
    <div class="star-animate star-animates"><img src="<?php echo gsdu(); ?>/images/star3.svg" alt=""></div>
    <div class="container">
        <div class="row">
            <div class="col-xl-7 col-lg-6">
                <div class="banner-text">
                    <div class="star-animate"><img src="<?php echo gsdu(); ?>/images/star2.svg" alt=""></div>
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


<!-- .service-sec start  -->
<div class="service-sec inner-service-sec srv-pg-srv-sec">
    <div class="container">
        <div class="row">
            <div class="col-md-6">
                <div class="service-img">
                    <?php $service_image = get_field('service_image'); ?>
                    <img src="<?php echo $service_image['url']; ?>" alt="<?php echo $service_image['alt']; ?>" width="<?php echo $service_image['width']; ?>" height="<?php echo $service_image['height']; ?>">
                </div>
            </div>
            <div class="col-md-6">
                <div class="service-text">
                    <div class="cmn-title">
                        <h6><?php echo get_field('service_heading_1'); ?></h6>
                        <h2> <?php echo get_field('service_heading_2'); ?></h2>
                        <?php echo get_field('service_content'); ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- service-sec end  -->


<!-- apart-sec start  -->
<div class="apart-sec srv-apart-sec">
    <!-- <div class="star-animate"><img src="<?php echo gsdu(); ?>/images/star4.svg" alt=""></div> -->
    <div class="container">
        <div class="row">
            <?php
            $args = array(
                'post_type' => 'service',
                'posts_per_page' => -1,
                'order' => 'ASC'
            );
            $query = new WP_Query($args);

            if ($query->have_posts()) {
                while ($query->have_posts()) {
                    $query->the_post();
            ?>
                    <div class="col-lg-4 col-sm-6">
                        <div class="feature-box">
                            <div class="feature-icon">
                                <?php echo get_field('svg_image_content', $post->ID); ?>
                            </div>
                            <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                            <p class="srv-apart-para">
                                <?php
                                $excerpt = get_the_excerpt();
                                if (mb_strlen($excerpt) <= 150) {
                                    echo esc_html($excerpt);
                                } else {
                                    $excerpt = mb_substr($excerpt, 0, 150);
                                    echo esc_html($excerpt) . '...';
                                }
                                ?>
                            </p>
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
<!-- apart-sec end  -->

<?php get_footer(); ?>