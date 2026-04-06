<?php get_header(); ?>
<wr>
	<section class="content">
		<h1>
			<?php
				if ( is_category() ) :
					single_cat_title();
				elseif ( is_tag() ) :
					single_tag_title();
				else :
					the_title();
				endif;
			?>
		</h1>
		<div class="blog-list">
			<ul>
				<?php if (have_posts()) : while (have_posts()) : the_post(); ?>
				<li>
					<a href="<?php the_permalink() ?>" rel="bookmark"><?php the_title(); ?>
					<?php if ( has_post_thumbnail()){ ; ?>
						<img src="<?php $thumbnailimg = wp_get_attachment_image_src( get_post_thumbnail_id(), 'medium' ); echo $thumbnailimg[0]; ?>" alt="<?php the_title(); ?>" />
					<?php } ?>
					</a>
					<div class="mini-description"><?php the_excerpt(); ?></div>
				</li>
				<?php endwhile; endif; ?>
			</ul>
		</div>
	</section>
</wr>
<?php get_footer(); ?>