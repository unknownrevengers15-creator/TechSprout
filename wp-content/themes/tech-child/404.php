<?php

/**
 * The template for displaying 404 pages (Not Found)
 *
 * @package WordPress
 * @subpackage Twenty_Fourteen
 * @since Twenty Fourteen 1.0
 */
?>

<style>
	.main-box {
		margin-top: 100px;
		padding: 30px 65px 30px 65px;
	}

	header.page-header {
		margin-top: 30px;
	}
</style>
<div class="box-sec">
	<div class="container">
		<div class="main-box">
			<div class="row">
				<div class="col-lg-12 col-md-12">
					<div class="page-content">
						<div style="text-align:center;" class="content-section">
							<h1 class="page-title" style="color:#000000;">Error 404 - Not Found</h1>
							<p><img style="display:inline-block;" alt="404" src="<?php echo gsdu(); ?>/images/404.jpg"></p>
							<h1>Whoops!</h1>
							<p>We're sorry, but the page you're looking for can't be found</p>
							<p>Back to <b><a href="<?php echo esc_url(home_url('/')); ?>">Home</a></b></p>
						</div>
					</div>
				</div>
			</div>

		</div>
	</div>
</div>

