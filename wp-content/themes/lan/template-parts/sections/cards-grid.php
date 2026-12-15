<?php
/**
 * Section: cards_grid
 *  - horizontal = desktop Main 59:5102/5134/5140/5145 (heading 59:5110, text 59:5111); mobile 98:4193/4198/4203/4208 (photo on top)
 *  - vertical   = desktop Products 59:1534/64:1113/64:1137/64:1168/64:1161/64:1164 (heading 59:1533, text 64:1086); mobile adapted
 * Vertical cards 1, 3, 5 carry an optional SVG ornament at fixed insets taken from Figma (desktop only).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$lan_title    = lan_get_sub_field( 'title' );
$lan_subtitle = lan_get_sub_field( 'subtitle' );
$lan_variant  = lan_get_sub_field( 'variant' ) ?: 'horizontal';
$lan_cards    = lan_get_sub_field( 'cards' ) ?: array();
$lan_vertical = 'vertical' === $lan_variant;

// top, right, bottom, left (Figma "inset" of the ornament inside the 389×400 card), by card index.
$lan_ornaments = array(
	0 => 'top:calc(38.5% - 0.23px);right:calc(63.24% + 0.26px);bottom:calc(-18.21% - 1.36px);left:calc(3.08% - 0.94px)',
	2 => 'top:calc(-9% - 1.18px);right:calc(3.82% - 0.92px);bottom:calc(63% + 0.26px);left:calc(39.29% - 0.21px)',
	4 => 'top:calc(2.75% - 0.94px);right:calc(6.46% - 0.87px);bottom:calc(68.28% + 0.37px);left:calc(58.21% + 0.16px)',
);
?>
<section class="lan-cards mx-auto mt-[120px] <?php echo $lan_vertical ? '' : 'overflow-x-clip lg:mt-[80px]'; ?> max-w-[1440px] px-5 lg:px-[120px]">
	<div class="mx-auto flex flex-col items-center gap-6 text-center <?php echo $lan_vertical ? '' : 'lg:w-[988px]'; ?>">
		<h2 data-anim="fade-up" class="font-heading text-[32px] leading-[48px] font-bold text-green lg:text-[40px] lg:leading-[54px] lg:whitespace-nowrap"><?php echo esc_html( $lan_title ); ?></h2>
		<?php if ( $lan_subtitle ) : ?>
			<p data-anim="fade" class="text-[16px] leading-6 text-ink <?php echo $lan_vertical ? 'lg:whitespace-nowrap' : 'lg:w-[614px]'; ?> lg:text-[18px] lg:leading-[28px]"><?php echo preg_replace( '/\s*(?:\r?\n)+\s*/', ' <br class="lg:hidden">', esc_html( $lan_subtitle ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></p>
		<?php endif; ?>
	</div>
	<?php if ( $lan_vertical ) : ?>
		<div data-anim-stagger data-lan-eq-group class="mt-10 grid grid-cols-1 gap-[22px] lg:grid-cols-3 lg:gap-4">
			<?php foreach ( $lan_cards as $lan_i => $lan_card ) : ?>
				<div data-anim="fade-up" class="relative flex flex-col items-start justify-center gap-4 overflow-clip rounded-[24px] border border-yellow bg-beige px-[25px] pt-6 pb-6 text-center lg:h-[400px] lg:pt-[9px] lg:pb-[17px]">
					<?php if ( ! empty( $lan_card['card_image'] ) && isset( $lan_ornaments[ $lan_i ] ) ) : ?>
						<span class="pointer-events-none absolute hidden lg:block" style="<?php echo esc_attr( $lan_ornaments[ $lan_i ] ); ?>" aria-hidden="true">
							<?php echo lan_img( $lan_card['card_image'], 'absolute inset-0 block size-full max-w-none' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
						</span>
					<?php endif; ?>
					<div data-lan-eq="title" class="relative flex w-full items-center justify-center">
						<p class="w-full font-ui text-[26px] leading-8 font-bold text-green lg:text-[28px] lg:leading-[38px]"><?php echo esc_html( $lan_card['card_title'] ); ?></p>
					</div>
					<p data-lan-eq="text" class="relative w-full text-[16px] leading-6 text-ink lg:text-[18px] lg:leading-[30px]"><?php echo esc_html( $lan_card['card_text'] ); ?></p>
				</div>
			<?php endforeach; ?>
		</div>
	<?php else : ?>
		<div data-anim-stagger class="mt-10 grid grid-cols-1 gap-[22px] lg:grid-cols-2 lg:gap-4">
			<?php foreach ( $lan_cards as $lan_i => $lan_card ) : ?>
				<div data-anim="<?php echo $lan_i % 2 ? 'slide-right' : 'slide-left'; ?>" class="flex h-[377px] flex-col items-center justify-center gap-4 overflow-clip rounded-[24px] border border-yellow bg-beige pb-8 lg:h-[276px] lg:flex-row lg:pr-8 lg:pb-0">
					<div class="relative min-h-px w-full flex-1 lg:h-full lg:min-w-px lg:flex-1">
						<?php echo lan_img( $lan_card['card_image'], 'absolute inset-0 size-full max-w-none object-cover' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
					</div>
					<div class="flex w-[376px] max-w-full shrink-0 flex-col items-start gap-2 px-4 lg:min-w-px lg:px-0 lg:flex-1 lg:gap-4">
						<p class="w-full font-ui text-[26px] leading-8 font-extrabold text-green lg:text-[32px] lg:leading-[40px]"><?php echo esc_html( $lan_card['card_title'] ); ?></p>
						<p class="w-full text-[16px] leading-6 text-ink lg:text-[18px] lg:leading-[28px]"><?php echo esc_html( $lan_card['card_text'] ); ?></p>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>
</section>
