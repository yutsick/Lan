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
$lan_mask_m    = 'mask-image:url(' . lan_asset( 'img/mobile/q-brush-m.svg' ) . ');' . $lan_mask_base;
// Desktop [container top, photo top, mask pos (container), mask pos (photo), text top]
$lan_pos = $lan_dark
	? array( 29.13, 129, '-32.439px -4.125px', '-19.933px -104px', 80 )
	: array( 19.13, 119, '-32.438px -4.126px', '-19.931px -104px', 120 );

$lan_title_c = $lan_dark ? 'text-yellow' : 'text-green';
$lan_body_c  = $lan_dark ? 'text-white' : 'text-ink';
?>
<section class="lan-quote mt-20 overflow-x-clip <?php echo $lan_dark ? 'bg-green lg:mt-[120px]' : 'relative z-0 lg:mt-0'; ?> lg:overflow-visible">
	<div class="relative mx-auto max-w-[1440px] px-5 pt-[624px] pb-10 lg:p-0 <?php echo $lan_dark ? 'lg:h-[752px] lg:overflow-hidden' : 'lg:h-[732px]'; ?>">
		<?php // Mobile photo (Figma 99:7311): centred 724×773 art, top −29. ?>
		<div class="pointer-events-none absolute top-[-29px] left-1/2 h-[773px] w-[724px] -translate-x-1/2 lg:hidden" aria-hidden="true">
			<div class="absolute top-[4.12px] left-[calc(50%+6.04px)] h-[672.121px] w-[671.195px] -translate-x-1/2 rounded-[20px] bg-beige" style="<?php echo $lan_mask_m; // phpcs:ignore WordPress.Security.EscapeOutput ?>;mask-position:-32.432px -4.125px"></div>
			<div class="absolute top-[104px] left-[calc(50%+10.97px)] flex h-[733.853px] w-[706.068px] -translate-x-1/2 items-center justify-center mix-blend-darken">
				<div class="flex-none rotate-[4.72deg]">
					<div class="relative h-[682.467px] w-[652.075px]" style="<?php echo $lan_mask_m; // phpcs:ignore WordPress.Security.EscapeOutput ?>;mask-position:-19.925px -104px">
						<?php echo lan_img( $lan_photo, 'absolute inset-0 size-full max-w-none object-cover' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
					</div>
				</div>
			</div>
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
		<div class="relative flex flex-col items-start gap-6 lg:absolute lg:top-[var(--top)] lg:left-[120px] lg:w-[592px]" style="--top:<?php echo (int) $lan_pos[4]; ?>px">
			<h2 data-anim="fade-up" class="w-full font-heading text-[32px] leading-[48px] font-bold lg:text-[40px] lg:leading-[54px] <?php echo esc_attr( $lan_title_c ); ?>"><?php echo esc_html( $lan_title ); ?></h2>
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
