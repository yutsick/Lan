<?php
/**
 * Section: quote_person
 *  - dark  = desktop Main 59:5151 (1440×752, bg Green, button); mobile 99:6510 (450×1268: photo on top, text from y 624)
 *  - light = desktop Team 79:656 (text) + 79:263 (photo): same art, 10 px higher, text at y+120, no button; mobile adapted from dark.
 * Photo = beige brush shape (mask) + rotated portrait (darken blend) masked by the brush SVG.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$lan_variant = lan_get_sub_field( 'variant' ) ?: 'dark';
$lan_dark    = 'light' !== $lan_variant;
$lan_title   = lan_get_sub_field( 'title' );
$lan_text    = lan_get_sub_field( 'text' );
$lan_name    = lan_get_sub_field( 'name' );
$lan_role    = lan_get_sub_field( 'role' );
$lan_btn     = lan_get_sub_field( 'button_label' );
$lan_btn_to  = lan_get_sub_field( 'button_url' );
$lan_photo   = lan_get_sub_field( 'photo' );

$lan_mask      = 'mask-repeat:no-repeat;mask-mode:alpha;mask-size:100% 100%;mask-image:url({url})';
$lan_mask_m    = str_replace( '{url}', lan_asset( 'img/mobile/q-brush-m.svg' ), $lan_mask );
// Desktop offsets (Figma): art top inside the block, text top. Team (light) variant sits 10 px higher, text 40 px lower.
$lan_art_top  = $lan_dark ? 'lg:mt-[25px]' : 'lg:mt-[15px]';
$lan_text_top = $lan_dark ? 'lg:mt-[80px]' : 'lg:mt-[120px]';

$lan_title_c = $lan_dark ? 'text-yellow' : 'text-green';
$lan_body_c  = $lan_dark ? 'text-white' : 'text-ink';
?>
<section class="lan-quote mt-20 overflow-x-clip <?php echo $lan_dark ? 'bg-green lg:mt-[120px]' : 'relative z-0 lg:mt-0'; ?> lg:overflow-visible">
	<div class="mx-auto flex max-w-[1440px] flex-col px-4 pt-4 pb-10 lg:grid lg:grid-cols-[592px_1fr] lg:items-start lg:py-0 lg:pr-0 lg:pl-[120px] <?php echo $lan_dark ? 'lg:h-[752px] lg:overflow-hidden' : 'lg:h-[732px]'; ?>">
		<?php // Mobile photo = ONE box: beige fill + portrait, both clipped by the brush mask (art 636×693). Desktop: see tailwind/custom/components/quote.css. ?>
		<figure class="aspect-[636/693] w-full bg-beige lg:hidden" style="<?php echo $lan_mask_m; // phpcs:ignore WordPress.Security.EscapeOutput ?>">
			<?php echo lan_img( $lan_photo, 'block size-full max-w-none object-cover mix-blend-darken' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
		</figure>
		<figure data-anim="slide-right" class="lan-quote-art hidden lg:col-start-2 lg:row-start-1 lg:block lg:justify-self-start <?php echo esc_attr( $lan_art_top ); ?>" style="--brush:url(<?php echo esc_url( lan_asset( $lan_dark ? 'img/home/q-brush.svg' : 'img/home/q-brush-team.svg' ) ); ?>)">
			<div class="lan-quote-art__bg"></div>
			<div class="lan-quote-art__photo"><div><?php echo lan_img( $lan_photo ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div></div>
		</figure>
		<div class="mt-8 flex flex-col items-start gap-6 lg:col-start-1 lg:row-start-1 lg:w-[592px] <?php echo esc_attr( $lan_text_top ); ?>">
			<h2 data-anim="fade-up" class="w-full font-heading text-[28px] leading-9 font-bold lg:text-[40px] lg:leading-[54px] <?php echo esc_attr( $lan_title_c ); ?>"><?php echo esc_html( $lan_title ); ?></h2>
			<div data-anim="fade" class="w-full text-[16px] lg:text-[18px] <?php echo esc_attr( $lan_body_c ); ?>">
				<?php foreach ( lan_paragraphs( $lan_text ) as $lan_p ) : ?>
					<p class="mb-3 leading-6 last:mb-0 lg:leading-[28px]"><?php echo esc_html( $lan_p ); ?></p>
				<?php endforeach; ?>
			</div>
			<div class="flex flex-col items-start gap-1 text-[16px] leading-6 whitespace-nowrap lg:text-[18px] lg:leading-[28px]">
				<p class="font-bold <?php echo esc_attr( $lan_title_c ); ?>"><?php echo esc_html( $lan_name ); ?></p>
				<p class="<?php echo esc_attr( $lan_body_c ); ?>"><?php echo esc_html( $lan_role ); ?></p>
			</div>
			<?php if ( $lan_dark && $lan_btn ) : ?>
				<a data-anim="fade" href="<?php echo esc_url( $lan_btn_to ?: '#' ); ?>" class="inline-flex items-center gap-2 lan-btn lan-btn--beige rounded-[47.273px] border-2 border-beige px-14 py-[26px] text-center font-ui text-[16px] leading-4 font-bold whitespace-nowrap text-beige uppercase lg:py-[26px] lg:text-[20px] lg:leading-[20px]"><?php echo esc_html( $lan_btn ); ?></a>
			<?php endif; ?>
		</div>
	</div>
</section>
