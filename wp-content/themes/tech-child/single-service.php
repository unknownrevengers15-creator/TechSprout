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
                    <?php
                    if (!empty(get_field('details_page_heading', $post->ID))) {
                    ?>
                        <h1><?php echo get_field('details_page_heading', $post->ID); ?></h1>

                    <?php
                    } else {
                    ?>
                        <h1><?php the_title(); ?></h1>

                    <?php
                    }
                    ?>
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
                        <img src="<?php echo gsdu(); ?>/images/service-details-banner-img.png" alt="">
                    <?php
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- banner end  -->
<?php
if (!empty(get_field('details_page_heading', $post->ID))) {
?>


    <div class="product-details-wrapper">
        <div class="service-sec inner-service-sec">
            <div class="star-animate"><img src="<?php echo gsdu(); ?>/images/star4.svg" alt=""></div>
            <div class="container">


                <?php
                if (get_field('service_sec', $post->ID)) {
                    while (has_sub_field('service_sec', $post->ID)) {
                        $service_sec_image = get_sub_field('service_sec_image', $post->ID);
                ?>
                        <div class="row">

                            <div class="col-md-6">
                                <div class="service-img">
                                    <?php
                                    if (!empty($service_sec_image)) {
                                    ?>
                                        <img src="<?php echo $service_sec_image['url']; ?>" alt="<?php echo $service_sec_image['url']; ?>" width="<?php echo $service_sec_image['width']; ?>" height="<?php echo $service_sec_image['height']; ?>">
                                    <?php
                                    } else {
                                    ?>
                                        <img src="<?php echo gsdu(); ?>/images/spp-1.png" alt="">
                                    <?php
                                    }
                                    ?>

                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="service-text">
                                    <div class="cmn-title">
                                        <h2><?php echo get_sub_field('service_sec_heading', $post->ID); ?></h2>
                                        <?php echo get_sub_field('service_sec_content', $post->ID); ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                <?php
                    }
                }
                ?>


                <div class="row">
                    <div class="col-md-6">
                        <div class="service-img">

                            <?php
                            $offerings_image = get_field('offerings_image', $post->ID);
                            if (!empty($offerings_image)) {
                            ?>
                                <img src="<?php echo $offerings_image['url']; ?>" alt="<?php echo $offerings_image['url']; ?>" width="<?php echo $offerings_image['width']; ?>" height="<?php echo $offerings_image['height']; ?>">
                            <?php
                            } else {
                            ?>
                                <img src="<?php echo gsdu(); ?>/images/spp-3.png" alt="">
                            <?php
                            }
                            ?>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="service-text">
                            <div class="cmn-title">
                                <h2><?php echo get_field('offerings_heading', $post->ID); ?></h2>
                                <div class="small-info-wrapper">
                                    <?php
                                    if (get_field('offerings_sec', $post->ID)) {
                                        while (has_sub_field('offerings_sec', $post->ID)) {
                                    ?>
                                            <div class="small-info">
                                                <h4><?php echo get_sub_field('offerings_right_heading', $post->ID); ?></h4>
                                                <?php echo get_sub_field('offerings_right_content', $post->ID); ?>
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
                            <?php
                            $benefits_image = get_field('benefits_image', $post->ID);
                            if (!empty($benefits_image)) {
                            ?>
                                <img src="<?php echo $benefits_image['url']; ?>" alt="<?php echo $benefits_image['url']; ?>" width="<?php echo $benefits_image['width']; ?>" height="<?php echo $benefits_image['height']; ?>">
                            <?php
                            } else {
                            ?>
                                <img src="<?php echo gsdu(); ?>/images/spp-4.png" alt="">
                            <?php
                            }
                            ?>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="service-text">
                            <div class="cmn-title">
                                <h2><?php echo get_field('benefits_heading', $post->ID); ?></h2>
                                <?php echo get_field('benefits_detail_points', $post->ID); ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- apart-sec start  -->
    <div class="apart-sec inside-apart-sec">
        <div class="star-animate"><img src="<?php echo gsdu(); ?>/images/star4.svg" alt=""></div>
        <div class="container">
            <div class="row">
                <div class="star-animate"><img src="<?php echo gsdu(); ?>/images/star3.svg" alt=""></div>
                <div class="col-lg-4 col-sm-6">
                    <div class="cmn-title">
                        <?php
                        if (!empty(get_field('process_heading_1', $post->ID))) {
                        ?>
                            <h6><?php echo get_field('process_heading_1', $post->ID); ?></h6>
                        <?php
                        }
                        ?>

                        <h2><?php echo get_field('process_heading_2', $post->ID); ?></h2>
                        <?php echo get_field('process_content', $post->ID); ?>
                    </div>
                </div>
                <?php
                if (get_field('process_sec', $post->ID)) {
                    while (has_sub_field('process_sec', $post->ID)) {
                ?>
                        <div class="col-lg-4 col-sm-6">
                            <div class="feature-box">
                                <div class="feature-icon">
                                    <?php echo get_sub_field('process_box_svg_image_content', $post->ID); ?>
                                </div>
                                <h3><?php echo get_sub_field('process_box_heading', $post->ID); ?></h3>
                                <?php echo get_sub_field('process_box_content', $post->ID); ?>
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

    <?php
    if (!empty(get_field('testimonials_heading', $post->ID))) {
    ?>
        <div class="service-slider-wrapper">
            <div class="container">
                <div class="cmn-title">
                    <h2>
                        <?php echo get_field('testimonials_heading', $post->ID); ?>
                    </h2>
                </div>
                <div class="service-slider">
                    <?php
                    if (get_field('testimonials_sec', $post->ID)) {
                        while (has_sub_field('testimonials_sec', $post->ID)) {
                            $testimonials_box_image = get_sub_field('testimonials_box_image', $post->ID);
                    ?>
                            <div class="item">
                                <div class="service-box">
                                    <?php
                                    if (!empty($testimonials_box_image)) {
                                    ?>
                                        <img src="<?php echo $testimonials_box_image['url']; ?>" alt="<?php echo $testimonials_box_image['url']; ?>" width="<?php echo $testimonials_box_image['width']; ?>" height="<?php echo $testimonials_box_image['height']; ?>">
                                    <?php
                                    } else {
                                    ?>
                                        <img src="<?php echo gsdu(); ?>/images/sol-img.png" alt="">
                                    <?php
                                    }
                                    ?>
                                    <div class="service-box-text">
                                        <?php echo get_sub_field('testimonials_content', $post->ID); ?>
                                        <h4><b>- <?php echo get_sub_field('testimonials_author_name', $post->ID); ?> </b></h4>
                                    </div>
                                </div>
                            </div>
                    <?php
                        }
                    }
                    ?>
                </div>
                <div class="arw-dot-holder"></div>
            </div>
        </div>
    <?php
    }
    ?>


    <div class="service-sec inner-service-sec inner-service-sec-end-details">
        <div class="star-animate"><img src="<?php echo gsdu(); ?>/images/star3.svg" alt=""></div>
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <div class="service-img">
                        <?php
                        $connect_image = get_field('connect_image', $post->ID);
                        if (!empty($connect_image)) {
                        ?>
                            <img src="<?php echo $connect_image['url']; ?>" alt="<?php echo $connect_image['url']; ?>" width="<?php echo $connect_image['width']; ?>" height="<?php echo $connect_image['height']; ?>">
                        <?php
                        } else {
                        ?>
                            <img src="<?php echo gsdu(); ?>/images/spp-5.png" alt="">
                        <?php
                        }
                        ?>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="service-text">
                        <div class="cmn-title">
                            <h2><?php echo get_field('connect_heading', $post->ID); ?></h2>
                            <?php echo get_field('connect_detail_points', $post->ID); ?>
                            <h3><?php echo get_field('connect_heading_2', $post->ID); ?></h3>
                            <?php
                            if (!empty(get_field('connect_button_text', $post->ID))) {
                            ?>
                                <div class="cmn-btn">
                                    <a href="<?php echo get_field('connect_button_link', $post->ID); ?>"><?php echo get_field('connect_button_text', $post->ID); ?><i class="fa-solid fa-arrow-right-long"></i></a>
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


<?php
} else {
    echo "Content coming soon ...";
}
?>

<?php get_footer(); ?>