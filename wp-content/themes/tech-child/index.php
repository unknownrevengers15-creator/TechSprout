<?php

/**
 * The main template file
 *
 * This is the most generic template file in a WordPress theme and one
 * of the two required files for a theme (the other being style.css).
 * It is used to display a page when nothing more specific matches a query,
 * e.g., it puts together the home page when no home.php file exists.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package WordPress
 * @subpackage Twenty_Fourteen
 * @since Twenty Fourteen 1.0
 */

get_header();
$url2 = wp_get_attachment_image_src(get_post_thumbnail_id(156), 'full');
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
					<h1><?php echo get_field('banner_heading_1', 156); ?></h1>
					<h3><?php echo get_field('banner_heading_2', 156); ?></h3>
					<?php echo get_field('banner_content', 156); ?>
				</div>
			</div>
			<div class="col-xl-5 col-lg-6">
				<div class="banner-img"><img src="<?php echo $url2[0]; ?>" alt=""></div>
			</div>
		</div>
	</div>
</div>
<!-- banner end  -->

<!-- blog-listing start  -->
<div class="blog-listing">
	<div class="star-animate"><img src="<?php echo gsdu(); ?>/images/star4.svg" alt=""></div>
	<div class="container">
		<div class="star-animate"><img src="<?php echo gsdu(); ?>/images/star3.svg" alt=""></div>
		<div class="row">
			<?php
			if (have_posts()) {
				while (have_posts()) {
					the_post();
					$url2 = wp_get_attachment_image_src(get_post_thumbnail_id($post->ID), 'blog-custom-size');
			?>
					<div class="col-lg-6 col-md-4 col-sm-6 col-6">
						<div class="blog-box">
							<div class="blog-img">
								<a href="<?php the_permalink(); ?>"><img src="<?php echo $url2[0]; ?>" alt=""></a>
							</div>
							<div class="blog-text">
								<h6><?php echo date('F d, Y'); ?></h6>
								<h4><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h4>
								<p><?php the_excerpt(); ?></p>
								<div class="blg-btn">
									<a href="<?php the_permalink(); ?>">Read More<i class="fa-solid fa-arrow-right"></i></a>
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
		<div class="cmn-btn">
			<a href="#">Load More</a>
		</div>
	</div>
</div>
<!-- blog-listing end  -->

<?php
get_footer();
