<?php
/**
 * The Template for displaying all single posts
 *
 * @package WordPress
 * @subpackage Twenty_Fourteen
 * @since Twenty Fourteen 1.0
 */

get_header(); ?>

<!-- centent-sec start  -->
<div class="centent-sec">
    <div class="container">
        <div class="default-centent-title">
            <h1><?php the_title(); ?></h1>
            <div class="default-centen-date"><b>Date : </b><?php echo date('d M Y'); ?></div>
        </div>
        <div class="default-centent">
            <?php the_content(); ?>
        </div>
        <div class="blog-nav">
		<?php
			$previous_post = get_previous_post();
			$next_post = get_next_post();

			if (!empty($previous_post)) :
				$previous_post_url = get_permalink($previous_post->ID);
				?>
				<a href="<?php echo esc_url($previous_post_url); ?>" class="">Previous</a>
			<?php
			endif;

			if (!empty($next_post)) :
				$next_post_url = get_permalink($next_post->ID);
				?>
				<a href="<?php echo esc_url($next_post_url); ?>" class="active">Next</a>
			<?php
			endif;
			?>

        </div>
    </div>
</div>
<!-- centent-sec end  -->

<?php get_footer(); ?>