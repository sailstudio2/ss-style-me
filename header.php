<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
	<meta http-equiv="Content-type" content="text/html; charset=<?php bloginfo('charset'); ?>">
	<meta http-equiv="X-UA-Compatible" content="IE=Edge">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title><?php wp_title('<', true, 'right'); ?></title>
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
	<div class="wrapper">

		<header>
			<wr>
				<div class="header">
					<div class="logo">
						<?php if (has_custom_logo()): ?>
							<?php echo the_custom_logo(); ?>
						<?php else: ?>
							<?php if (is_front_page() || is_home()): ?>
								<div class="site-title"><?php bloginfo('name'); ?></div>
							<?php else: ?>
								<div class="site-title"><a href="<?php echo esc_url(home_url('/')); ?>"
										rel="home"><?php bloginfo('name'); ?></a></div>
							<?php endif; ?>
						<?php endif; ?>
						<?php
						$description = get_bloginfo('description', 'display');
						if ($description): ?>
							<div class="site-description"><?php echo $description; ?></div>
						<?php endif; ?>
					</div>
					<div class="main-menu">
						<?php wp_nav_menu(array('container_class' => 'main-menu-top', 'theme_location' => 'main_menu')); ?>
					</div>
					<div class="header-right">
						<?php if (!dynamic_sidebar("hright")): ?><?php endif; ?>
					</div>
				</div>
			</wr>

		</header>