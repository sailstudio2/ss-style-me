	</div>
	<footer>
		<wr>
			<div class="footer-widgets">
				<?php if ( is_active_sidebar( 'footer-1' ) ){ ?>
						<div class="widget">
								<?php dynamic_sidebar( 'footer-1' ); ?>
						</div>
				<?php } ?>
				<?php if ( is_active_sidebar( 'footer-2' ) ){ ?>
						<div class="widget">
								<?php dynamic_sidebar( 'footer-2' ); ?>
						</div>
				<?php } ?>
				<?php if ( is_active_sidebar( 'footer-3' ) ){ ?>
						<div class="widget">
								<?php dynamic_sidebar( 'footer-3' ); ?>
						</div>
				<?php } ?>
			</div>
		</wr>
	</footer>
	<?php wp_footer(); ?>

</body>
</html>