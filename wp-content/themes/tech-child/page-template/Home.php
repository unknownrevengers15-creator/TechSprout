<?php



/**

 * Template Name: Home Page

 */



get_header(); ?>



<!-- banner start  -->

<div class="banner">

    <div class="star-animate"><img src="<?php echo gsdu(); ?>/images/star1.svg" alt=""></div>

    <div class="star-animate star-animates"><img src="<?php echo gsdu(); ?>/images/star3.svg" alt=""></div>

    <div class="container">

        <div class="banner-wrapper">

            <div class="banner-text">

                <div class="star-animate"><img src="<?php echo gsdu(); ?>/images/star2.svg" alt=""></div>

                <h1><?php echo get_field('banner_heading'); ?></h1>

                <?php echo get_field('banner_content'); ?>

                <div class="cmn-btn">

                    <a href="<?php echo get_field('banner_button_link'); ?>"><?php echo get_field('banner_button_text'); ?><i class="fa-solid fa-arrow-right-long"></i></a>

                </div>

            </div>

            <div class="banner-img">

                <?php $banner_image = get_field('banner_image'); ?>

                <img src="<?php echo $banner_image['url']; ?>" alt="<?php echo $banner_image['alt']; ?>" width="<?php echo $banner_image['width']; ?>" height="<?php echo $banner_image['height']; ?>">

            </div>

        </div>

    </div>

</div>

<!-- banner end  -->



<!-- .about-sec start  -->

<div class="about-sec">

    <div class="container">

        <div class="cmn-title">

            <h6><?php echo get_field('about_heading_1'); ?></h6>

            <h2><?php echo get_field('about_heading_2'); ?></h2>

            <h4><?php echo get_field('about_heading_3'); ?></h4>

            <?php echo get_field('about_content'); ?>

        </div>

        <div class="curve-about-sec">

            <?php

            if (get_field('about_sec')) {

                while (has_sub_field('about_sec')) {

            ?>

                    <div class="curve-box">

                        <h3><?php echo get_sub_field('about_box_heading'); ?></h3>

                        <?php echo get_sub_field('about_box_content'); ?>

                    </div>

            <?php

                }
            }

            ?>



        </div>

        <div class="cmn-title">

            <h4><?php echo get_field('about_bottom_content'); ?></h4>

        </div>

        <div class="cmn-btn justify-content-center">

            <a href="<?php echo get_field('about_button_link'); ?>"><?php echo get_field('about_button_text'); ?><i class="fa-solid fa-arrow-right-long"></i></a>

        </div>

    </div>

</div>

<!-- .about-sec end  -->



<!-- .service-sec start  -->

<div class="service-sec">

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

                        <h2><?php echo get_field('service_heading'); ?></h2>

                        <?php echo get_field('service_content'); ?>

                    </div>

                    <div class="cmn-btn"><a href="<?php echo get_field('service_button_link'); ?>"><?php echo get_field('service_button_text'); ?><i class="fa-solid fa-arrow-right-long"></i></a></div>

                </div>

            </div>

        </div>

    </div>

</div>

<!-- service-sec end  -->



<!-- feature-sec start  -->

<div class="feature-sec">

    <div class="container">

        <div class="star-animate"><img src="<?php echo gsdu(); ?>/images/star4.svg" alt=""></div>

        <div class="feature-slider">

        <?php
            $args = array(
                'post_type' => 'service ',
                'posts_per_page' => -1
            );
            $query = new WP_Query($args);

            if ($query->have_posts()) {
                while ($query->have_posts()) {
                    $query->the_post();
            ?>

                    <div class="item">

                        <div class="feature-box">

                            <div class="feature-icon">  

                                <?php echo get_field('svg_image_content', $post->ID); ?>

                            </div>

                            <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>

                            <?php the_excerpt(); ?>

                            <div class="feature-btn">
                                <a href="<?php the_permalink(); ?>">Learn More<i class="fa-solid fa-arrow-right"></i></a>
                            </div>

                        </div>

                    </div>

                    <?php

}
wp_reset_query();
}
?>

        </div>

        <div class="arw-dot-holder"></div>

    </div>

</div>

<!-- feature-sec end  -->



<!-- conversation-sec start  -->

<?php $conversation_bg_image = get_field('conversation_bg_image'); ?>

<div class="conversation-sec" style="background-image: url(<?php echo $conversation_bg_image['url']; ?>);">

    <div class="conversation-text">

        <h2><?php echo get_field('conversation_heading'); ?></h2>

        <?php echo get_field('conversation_content'); ?>

    </div>

    <div class="cmn-btn">

        <a href="<?php echo get_field('conversation_button_link'); ?>"><?php echo get_field('conversation_button_text'); ?><i class="fa-solid fa-arrow-right-long"></i></a>

    </div>

</div>

<!-- conversation-sec end  -->



<!-- product-sec start  -->

<div class="product-sec">

    <div class="container">

        <div class="cmn-title">

            <h6><?php echo get_field('product_sub_heading'); ?></h6>

            <h2><?php echo get_field('product_heading'); ?></h2>

        </div>

        <div class="product-slider">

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

                    <div class="item">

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

                                <div class="feature-btn">

                                    <a href="<?php the_permalink(); ?>">Learn More<i class="fa-solid fa-arrow-right"></i></a>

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

        <div class="arw-dot-holder"></div>

    </div>

</div>

<!-- product-sec end  -->





<?php get_footer(); ?>