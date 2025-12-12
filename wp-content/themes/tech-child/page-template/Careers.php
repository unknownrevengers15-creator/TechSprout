<?php

/**
 * Template Name: Careers Page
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
<div class="service-sec inner-service-sec">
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
                        <h2><?php echo get_field('service_heading_2'); ?></h2>
                        <?php echo get_field('service_content'); ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- service-sec end  -->


<!-- carrer-listing-sec start  -->
<div class="carrer-listing-sec">
    <div class="container">
        <div class="cmn-title">
            <h6><?php echo get_field('carrer_heading_1'); ?></h6>
            <h2><?php echo get_field('carrer_heading_2'); ?></h2>
        </div>
        <div class="row">
            <?php
            $args = array(
                'post_type' => 'career',
                'posts_per_page' => -1
            );
            $query = new WP_Query($args);

            if ($query->have_posts()) {
                while ($query->have_posts()) {
                    $query->the_post();
                    $url2 = wp_get_attachment_image_src(get_post_thumbnail_id($post->ID), 'career-custom-size');
            ?>
                    <div class="col-xl-4 col-lg-6 col-md-6">
                        <div class="product-box">
                            <div class="product-img">
                                <img src="<?php echo $url2[0]; ?>" alt="">
                            </div>
                            <div class="product-text-front">
                                <div class="product-text-front-title">
                                    <h4><?php the_title(); ?></h4>
                                    <p><?php echo date('d, F Y'); ?><?php the_excerpt(); ?></p>
                                </div>
                                <div class="product-details-show">
                                    <?php the_content(); ?>
                                </div>
                                <div class="feature-btn carrer-feature-btn"><a href="#" data-bs-toggle="modal" data-bs-target="#exampleModal">Apply Now<i class="fa-solid fa-arrow-right"></i></a></div>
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
<!-- carrer-listing-sec end  -->


<!-- Button trigger modal -->

<!-- Modal -->
<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel"><?php echo get_field('modal_form_heading'); ?></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="carrer-form">
                    <?php echo do_shortcode(get_field('modal_form_shortcode')); ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php get_footer(); ?>