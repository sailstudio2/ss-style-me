<?php get_header(); ?>
<wr>
	<section class="content">
		<h1><?php the_title(); ?></h1>
		<div class="content-page">
			<?php if (have_posts()):
				while (have_posts()):
					the_post(); ?>
					<?php the_content(); ?>
				<?php endwhile; endif; ?>
		</div>
	</section>
</wr>
<?php get_footer(); ?>