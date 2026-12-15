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

$lan_mask_base = 'mask-repeat:no-repeat;mask-mode:alpha;mask-size:724.04px 772.874px';
$lan_mask_d    = 'mask-image:url(' . lan_asset( $lan_dark ? 'img/home/q-brush.svg' : 'img/home/q-brush-team.svg' ) . ');' . $lan_mask_base;
// Desktop [container top, photo top, mask pos (container), mask pos (photo), text top]
$lan_pos = $lan_dark
	? array( 29.13, 129, '-32.439px -4.125px', '-19.933px -104px', 80 )
	: array( 19.13, 119, '-32.438px -4.126px', '-19.931px -104px', 120 );

$lan_title_c = $lan_dark ? 'text-yellow' : 'text-green';
$lan_body_c  = $lan_dark ? 'text-white' : 'text-ink';
?>
<section class="lan-quote mt-20 overflow-x-clip <?php echo $lan_dark ? 'bg-green lg:mt-[120px]' : 'relative z-0 lg:mt-0'; ?> lg:overflow-visible">
	<div class="relative mx-auto max-w-[1440px] px-4 pt-4 pb-10 lg:p-0 <?php echo $lan_dark ? 'lg:h-[752px] lg:overflow-hidden' : 'lg:h-[732px]'; ?>">
		<?php // Mobile photo: plain rounded beige card, 16 px from the screen edges (adapted from Figma 99:7311 — no brush mask). ?>
		<div class="overflow-hidden rounded-[20px] bg-beige lg:hidden">
			<?php echo lan_img( $lan_photo, 'block aspect-[418/380] w-full max-w-none object-cover object-top mix-blend-darken' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
		</div>
		<?php // Desktop photo. ?>
		<div class="absolute left-[744.44px] hidden h-[672.121px] w-[671.195px] rounded-[20px] bg-beige lg:block" style="top:<?php echo esc_attr( $lan_pos[0] ); ?>px;<?php echo $lan_mask_d; // phpcs:ignore WordPress.Security.EscapeOutput ?>;mask-position:<?php echo esc_attr( $lan_pos[2] ); ?>" aria-hidden="true"></div>
		<div class="absolute left-[731.93px] hidden h-[733.853px] w-[706.068px] items-center justify-center mix-blend-darken lg:flex" style="top:<?php echo esc_attr( $lan_pos[1] ); ?>px">
			<div class="flex-none rotate-[4.72deg]">
				<div data-anim="slide-right" class="relative h-[682.467px] w-[652.075px]" style="<?php echo $lan_mask_d; // phpcs:ignore WordPress.Security.EscapeOutput ?>;mask-position:<?php echo esc_attr( $lan_pos[3] ); ?>">
					<?php echo lan_img( $lan_photo, 'absolute inset-0 size-full max-w-none object-cover' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
				</div>
			</div>
		</div>
		<div class="relative mt-8 flex flex-col items-start gap-6 lg:absolute lg:top-[var(--top)] lg:mt-0 lg:left-[120px] lg:w-[592px]" style="--top:<?php echo (int) $lan_pos[4]; ?>px">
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
