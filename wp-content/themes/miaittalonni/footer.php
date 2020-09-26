<?php
/**
 * The template for displaying the footer.
 *
 * Contains the closing of the #content div and all content after.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package Miaittalonni
 */

?>

	</div><!-- #content -->

	<footer id="colophon" <?php miaittalonni_footer_class() ?> role="contentinfo">
		<!--<a href="https://www.templatemonster.com/wordpress-themes/80269.html">
		<div class="footer-banner">
		<img src="">
		</div>
	</a>-->
		<?php get_template_part( 'template-parts/footer/layout', get_theme_mod( 'footer_layout_type' ) ); ?>

	</footer><!-- #colophon -->
</div><!-- #page -->

<?php wp_footer(); ?>
<!-- {%FOOTER_LINK} -->
</body>
</html>
