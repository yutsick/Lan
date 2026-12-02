<?php
/**
 * Section: text_media — desktop Figma About: heading 59:1253 (120,3034), text 59:1254 (120,3166, w491),
 * art 63:363 (627,3034 368×373) + 63:596 (677,3064 728×224). Canvas 1440 px, origin = heading top. Mobile: stacked (adapted).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$lan_title = lan_get_sub_field( 'title' );
$lan_text  = lan_get_sub_field( 'text' );
?>
<section class="lan-text-media relative mx-auto mt-20 mb-20 flex max-w-full flex-col px-5 lg:mt-[120px] lg:mb-[80px] lg:block lg:h-[380px] lg:w-[1440px] lg:px-0">
	<h2 data-anim="fade-up" class="font-heading text-[32px] leading-[48px] font-bold text-green lg:absolute lg:top-0 lg:left-[120px] lg:w-[491px] lg:text-[40px] lg:leading-[54px]"><?php echo nl2br( esc_html( $lan_title ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></h2>
	<div data-anim="fade" class="mt-6 text-[16px] text-ink lg:absolute lg:top-[132px] lg:left-[120px] lg:mt-0 lg:w-[491px] lg:text-[18px]">
		<?php foreach ( lan_paragraphs( $lan_text ) as $lan_p ) : ?>
			<p class="mb-3 leading-6 last:mb-0 lg:leading-[28px]"><?php echo esc_html( $lan_p ); ?></p>
		<?php endforeach; ?>
	</div>
	<img data-anim="slide-right" src="<?php echo lan_asset( 'img/about/people-farmer.svg' ); ?>" alt="" aria-hidden="true" class="pointer-events-none mx-auto mt-10 block h-auto w-full max-w-[368px] lg:absolute lg:top-0 lg:left-[627px] lg:mx-0 lg:mt-0 lg:h-[373px] lg:w-[368px] lg:max-w-none">
	<img src="<?php echo lan_asset( 'img/about/people-layer.svg' ); ?>" alt="" aria-hidden="true" class="pointer-events-none absolute top-[30px] left-[677px] hidden h-[224px] w-[728px] max-w-none lg:block">
</section>
