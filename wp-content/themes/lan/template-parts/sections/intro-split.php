<?php
/**
 * Section: intro_split — Figma About 59:1247 + 59:1249 (also Products 59:1531 + 59:1532). Mobile: stacked (adapted from Main).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$lan_title = lan_get_sub_field( 'title' );
$lan_text  = lan_get_sub_field( 'text' );
?>
<section class="lan-intro mx-auto mt-10 flex max-w-[1440px] flex-col gap-6 px-5 lg:mt-[120px] lg:grid lg:grid-cols-2 lg:items-start lg:gap-x-4 lg:gap-y-0 lg:px-[120px]">
	<h1 data-anim="fade-up" class="font-heading text-[38px] leading-[48px] font-bold text-green lg:w-[592px] lg:text-[40px] lg:leading-[54px]"><?php echo wp_kses( preg_replace( '#</?p[^>]*>#i', '', (string) $lan_title ), array( 'br' => array() ) ); ?></h1>
	<div data-anim="fade" class="text-[16px] text-ink lg:w-[592px] lg:text-[18px]">
		<?php foreach ( lan_paragraphs( $lan_text ) as $lan_p ) : ?>
			<p class="mb-3 leading-6 last:mb-0 lg:leading-[28px]"><?php echo esc_html( $lan_p ); ?></p>
		<?php endforeach; ?>
	</div>
</section>
