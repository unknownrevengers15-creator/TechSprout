<?php

/**
 * Template Name: About Page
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
                    <h1><?php echo get_field('banner_heading'); ?></h1>
                    <h3><?php echo get_field('banner_sub_heading'); ?></h3>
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
                        <h6><?php echo get_field('service_sub_heading'); ?></h6>
                        <h2><?php echo get_field('service_heading_1st_text'); ?><span><?php echo get_field('service_heading_2nd_text'); ?></span></h2>
                        <?php echo get_field('service_content'); ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- service-sec end  -->

<!-- apart-sec start  -->
<div class="apart-sec">
    <div class="star-animate"><img src="<?php echo gsdu(); ?>/images/star4.svg" alt=""></div>
    <div class="container">
        <div class="row">
            <div class="star-animate"><img src="<?php echo gsdu(); ?>/images/star3.svg" alt=""></div>
            <div class="col-lg-4 col-sm-6">
                <div class="cmn-title">
                    <h6><?php echo get_field('apart_sub_heading'); ?></h6>
                    <h2><?php echo get_field('apart_heading'); ?></h2>
                    <?php echo get_field('apart_content'); ?>
                </div>
            </div>
            <?php
            if (get_field('apart_sec')) {
                while (has_sub_field('apart_sec')) {
            ?>
                    <div class="col-lg-4 col-sm-6">
                        <div class="feature-box">
                            <div class="feature-icon">
                                <?php echo get_sub_field('apart_box_svg_image_content'); ?>
                            </div>
                            <h3><?php echo get_sub_field('apart_box_heading'); ?></h3>
                            <?php echo get_sub_field('apart_box_content'); ?>
                        </div>
                    </div>
            <?php
                }
            }
            ?>
        </div>
    </div>
</div>
<!-- apart-sec end  -->

<!-- conversation-sec start  -->
<?php $conversation_bg_image = get_field('conversation_bg_image'); ?>
<div class="conversation-sec inner-conversation-sec" style="background-image: url(<?php echo $conversation_bg_image['url']; ?>);">
    <div class="conversation-text">
        <h2><?php echo get_field('conversation_heading'); ?></h2>
        <?php echo get_field('conversation_content'); ?>
    </div>
    <div class="cmn-btn">
        <a href="<?php echo get_field('conversation_button_link'); ?>"><?php echo get_field('conversation_button_text'); ?><i class="fa-solid fa-arrow-right-long"></i></a>
    </div>
</div>
<!-- conversation-sec end  -->

<!-- .service-sec start  -->
<div class="service-sec inner-service-sec-2">
    <div class="container">
        <div class="row">
            <div class="col-md-6">
                <div class="service-img">
                    <?php $work_image = get_field('work_image'); ?>
                    <img src="<?php echo $work_image['url']; ?>" alt="<?php echo $work_image['alt']; ?>" width="<?php echo $work_image['width']; ?>" height="<?php echo $work_image['height']; ?>">
                </div>
            </div>
            <div class="col-md-6">
                <div class="service-text">
                    <div class="cmn-title">
                        <h6><?php echo get_field('work_heading_1'); ?></h6>
                        <h2><?php echo get_field('work_heading_2'); ?></h2>
                        <h4><?php echo get_field('work_heading_3'); ?></h4>
                        <?php echo get_field('work_detail_points'); ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- service-sec end  -->


<?php get_footer(); ?>