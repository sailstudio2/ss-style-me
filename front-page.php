<?php get_header(); ?>
<wr>
	<section class="content">
		<h1><?php the_title(); ?></h1>
		<div class="blog-list">
			<ul>
				<?php 
				$temp_query = $wp_query;
				$wp_query = new WP_Query('showposts=12');
				if ($wp_query->have_posts()) : while ($wp_query->have_posts()) : $wp_query->the_post(); ?>
				<li>
					<a href="<?php the_permalink(); ?>" title="Read more">
						<?php if ( has_post_thumbnail()){ ; ?>
							<img src="<?php $thumbnailimg = wp_get_attachment_image_src( get_post_thumbnail_id(), 'medium' ); echo $thumbnailimg[0]; ?>" alt="<?php the_title(); ?>" />
						<?php } ?>
						<div class="ptitle"><?php the_title(); ?></div>
					</a>
					<div class="mini-description"><?php the_excerpt(); ?></div>
				</li>
				<?php endwhile; endif; wp_reset_postdata(); $wp_query = $temp_query; ?>
			</ul>
		</div>
	</section>
</wr>
<?php get_footer(); ?>