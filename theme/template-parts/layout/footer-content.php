<?php
/**
 * Template part for displaying the footer content
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package trinitygort
 */

?>

<footer id="colophon" class="bg-tertiary pb-8">
	 <div class="container flex flex-col sm:flex-row md:justify-between md:items-center border-t-1 pt-8 sm:px-8">


		<div class="site-copyright">

			<?php if ( is_active_sidebar( 'sidebar-1' ) ) : ?>
	<aside role="complementary" aria-label="<?php esc_attr_e( 'Footer', 'trinitygort' ); ?>">
	<?php dynamic_sidebar( 'sidebar-1' ); ?>
	</aside>
	<?php endif; ?>

	<?php if ( has_nav_menu( 'menu-2' ) ) : ?>
	<nav aria-label="<?php esc_attr_e( 'Footer Menu', 'trinitygort' ); ?>">
	<?php
	wp_nav_menu(
	array(
	'theme_location' => 'menu-2',
	'menu_class'     => 'footer-menu',
	'depth'          => 1,
	)
	); 
	?>
	</nav>
	<?php endif; ?>


			<?php
			$trinitygort_blog_info = get_bloginfo( 'name' );
			if ( ! empty( $trinitygort_blog_info ) ) :
			?>
			<div class="text-sm flex justify-center gap-2 text-center flex-col sm:flex-row sm:gap-0">
				<span>&copy;
				<?php echo date("Y"); ?></span>
				<a class="hover:text-primar px-2"href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
				<?php bloginfo('name'); ?> </a></span>
				<span class="block lg:inline pl-2 pb-2 lg:pb-0">All rights reserved</span>

				
				
				<?php
				endif;

				/* translators: 1: WordPress link, 2: WordPress. */
				// printf(
				// 	'<a href="%1$s">proudly powered by %2$s</a>.',
				// 	esc_url( __( 'https://wordpress.org/', 'trinitygort' ) ),
				// 	'WordPress'
				// );
				?>
			</div>
		</div>
		<!-- .site-copyright -->

		<div class="site-credit pt-2 md:pt-0">
			<a href="https://paddygriffin.com"
			class="font-light text-sm  hover:text-primary transition-all duration-300 text-center md:text-left link-hover" target="_blank">
			Site designed and developed by Paddy Griffin
			</a>
		</div>
		<!-- .site-credit -->
	</div>
	<!-- .container -->
</footer><!-- #colophon -->
