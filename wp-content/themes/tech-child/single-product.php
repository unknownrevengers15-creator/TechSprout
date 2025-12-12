<?php

/**
 * The Template for displaying all single posts
 *
 * @package WordPress
 * @subpackage Twenty_Fourteen
 * @since Twenty Fourteen 1.0
 */

get_header();
$url2 = wp_get_attachment_image_src(get_post_thumbnail_id($post->ID), 'full');
?>

<!-- banner start  -->
<div class="banner inner-banner">
    <div class="star-animate"><img src="<?php echo gsdu(); ?>/images/star1.svg" alt=""></div>
    <div class="star-animate star-animates"><img src="<?php echo gsdu(); ?>/images/star3.svg" alt=""></div>
    <div class="container">
        <div class="row">
            <div class="col-xl-7 col-lg-6">
                <div class="banner-text">
                    <div class="star-animate"><img src="<?php echo gsdu(); ?>/images/star2.svg" alt=""></div>
                    <h1><?php the_title(); ?></h1>
                </div>
            </div>
            <div class="col-xl-5 col-lg-6">
                <div class="banner-img">
                    <?php
                    if (!empty($url2)) {
                    ?>
                        <img src="<?php echo $url2[0]; ?>" alt="">
                    <?php
                    } else {
                    ?>
                        <img src="<?php echo gsdu(); ?>/images/product-banner-img.png" alt="">
                    <?php
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- banner end  -->

<div class="product-details-wrapper">
    <div class="service-sec inner-service-sec">
        <div class="star-animate">
            <img src="<?php echo gsdu(); ?>/images/star4.svg" alt="">
        </div>
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <div class="service-img">
                        <?php $solutions_image = get_field('solutions_image', $post->ID);
                        if (!empty($solutions_image)) {
                        ?>

                            <img src="<?php echo $solutions_image['url']; ?>" alt="<?php echo $solutions_image['alt']; ?>" width="<?php echo $solutions_image['width']; ?>" height="<?php echo $solutions_image['height']; ?>">
                        <?php
                        } else {
                        ?>
                            <img src="<?php echo gsdu(); ?>/images/pr-1.png" alt="">
                        <?php
                        }
                        ?>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="service-text">
                        <div class="cmn-title">
                            <h6>Solutions</h6>
                            <h2><?php echo get_field('solutions_heading_1', $post->ID); ?></h2>
                            <?php echo get_field('solutions_content', $post->ID); ?>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="service-img">
                        <?php $how_image = get_field('how_image', $post->ID);
                        if (!empty($how_image)) {
                        ?>
                            <img src="<?php echo $how_image['url']; ?>" alt="<?php echo $how_image['alt']; ?>" width="<?php echo $how_image['width']; ?>" height="<?php echo $how_image['height']; ?>">
                        <?php
                        } else {
                        ?>
                            <img src="<?php echo gsdu(); ?>/images/pr-2.png" alt="">
                        <?php
                        }
                        ?>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="service-text">
                        <div class="cmn-title">
                            <h6>How This Help</h6>
                            <h2><?php echo get_field('how_heading_1', $post->ID); ?></h2>
                            <div class="small-info-wrapper">
                                <?php
                                if (get_field('how_sec', $post->ID)) {
                                    while (has_sub_field('how_sec', $post->ID)) {
                                ?>
                                        <div class="small-info">
                                            <h4><?php echo get_sub_field('how_sec_heading', $post->ID); ?></h4>
                                            <?php echo get_sub_field('how_sec__content', $post->ID); ?>
                                        </div>
                                <?php
                                    }
                                }
                                ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="service-img">
                        <?php $what_image = get_field('what_image', $post->ID);
                        if (!empty($what_image)) {
                        ?>
                            <img src="<?php echo $what_image['url']; ?>" alt="<?php echo $what_image['alt']; ?>" width="<?php echo $what_image['width']; ?>" height="<?php echo $what_image['height']; ?>">
                        <?php
                        } else {
                        ?>
                            <img src="<?php echo gsdu(); ?>/images/carrer-img.png" alt="">
                        <?php
                        }
                        ?>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="service-text">
                        <div class="cmn-title">
                            <h6>What’s So Special</h6>
                            <h2><?php echo get_field('what_heading_1', $post->ID); ?></h2>
                            <?php echo get_field('what_detail_points', $post->ID); ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php $powered_bg_image = get_field('powered_bg_image', $post->ID); ?>
<div class="conversation-sec inner-conversation-sec product-details-convo" style="background-image: url('<?php echo !empty($powered_bg_image['url']) ? $powered_bg_image['url'] : 'no image'; ?>');">

    <div class="conversation-text">
        <h2><?php echo get_field('powered_heading', $post->ID); ?></h2>
        <?php echo get_field('powered_content', $post->ID); ?>
    </div>
</div>

<div class="service-sec inner-service-sec inner-service-sec-end-details">
    <div class="star-animate"><img src="<?php echo gsdu(); ?>/images/star3.svg" alt=""></div>
    <div class="container">
        <div class="row">
            <div class="col-md-6">
                <div class="service-img">
                    <?php $for_image = get_field('for_image', $post->ID);
                    if (!empty($for_image)) {
                    ?>
                        <img src="<?php echo $for_image['url']; ?>" alt="<?php echo $for_image['alt']; ?>" width="<?php echo $for_image['width']; ?>" height="<?php echo $for_image['height']; ?>">
                    <?php
                    } else {
                    ?>
                        <img src="<?php echo gsdu(); ?>/images/pr-3.png" alt="">
                    <?php
                    }
                    ?>
                </div>
            </div>
            <div class="col-md-6">
                <div class="service-text">
                    <div class="cmn-title">
                        <h6>For Whom</h6>
                        <h2><?php echo get_field('for_heading_1', $post->ID); ?></h2>
                        <?php echo get_field('for_detail_points', $post->ID); ?>
                        <h2><?php echo get_field('for_heading_2', $post->ID); ?></h2>
                        <?php
                        if (!empty(get_field('for_button_text', $post->ID))) {
                        ?>
                            <div class="cmn-btn">
                                <a href="<?php echo get_field('for_button_link', $post->ID); ?>"><?php echo get_field('for_button_text', $post->ID); ?><i class="fa-solid fa-arrow-right-long"></i></a>
                            </div>
                        <?php
                        }
                        ?>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php get_footer(); ?>