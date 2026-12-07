<?php
/**
 * Section: hero_home — desktop Main 59:3767 (art 59:3771, text 59:4698, button 59:4696, stats 59:4712);
 * mobile 98:3549 (art 98:4848 842×433 at x −394, text 98:5275, button 98:5273, stats 98:5282).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$lan_title  = lan_get_sub_field( 'title' );
$lan_text   = lan_get_sub_field( 'text' );
$lan_btn    = lan_get_sub_field( 'button_label' );
$lan_btn_to = lan_get_sub_field( 'button_url' );
$lan_stats  = lan_get_sub_field( 'stats' );
?>
<section class="lan-hero mx-auto max-w-[1440px] overflow-x-clip px-5 pt-[10px] lg:overflow-visible lg:px-[120px] lg:pt-[40px]">
	<div class="relative lg:h-[617px] lg:w-[1200px]">
		<div class="lan-hero__art absolute top-0 left-1/2 -ml-[619px] h-[433px] w-[842px] lg:top-0 lg:left-0 lg:ml-0 lg:h-[617px] lg:w-[1200px] [&_svg]:origin-top-left [&_svg]:scale-[0.7017] lg:[&_svg]:scale-100" data-lan-hero-art aria-hidden="true">
			<?php echo lan_inline_svg( 'assets/img/hero-sketch.svg' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
		</div>
		<div class="h-[433px] lg:hidden" aria-hidden="true"></div>
		<div class="lan-hero__content relative lg:absolute lg:top-[221px] lg:left-0">
			<h1 data-anim="fade-up" class="font-heading text-[38px] leading-[48px] font-bold text-green lg:w-[655px] lg:text-[54px] lg:leading-[66px]"><?php echo esc_html( $lan_title ); ?></h1>
			<?php if ( $lan_text ) : ?>
				<p data-anim="fade" class="mt-6 text-[16px] leading-6 text-ink lg:w-[642px] lg:text-[18px] lg:leading-[28px]"><?php echo esc_html( $lan_text ); ?></p>
			<?php endif; ?>
			<?php if ( $lan_btn ) : ?>
				<a data-anim="fade" href="<?php echo esc_url( $lan_btn_to ?: '#' ); ?>" class="mt-10 flex w-full items-center justify-center gap-2 lan-btn lan-btn--green rounded-[47.273px] border-2 border-green px-14 py-[18px] text-center font-ui text-[16px] leading-4 font-bold whitespace-nowrap text-green uppercase lg:inline-flex lg:w-auto lg:py-[26px] lg:text-[20px] lg:leading-[20px]"><?php echo esc_html( $lan_btn ); ?></a>
			<?php endif; ?>
		</div>
	</div>
	<?php if ( $lan_stats ) : ?>
		<div data-anim-stagger class="mt-10 flex flex-col items-start gap-6 text-green lg:flex-row">
			<?php foreach ( $lan_stats as $lan_stat ) : ?>
				<div data-anim="fade-up" class="flex h-40 w-full min-w-px flex-col items-start justify-center gap-2 rounded-[24px] border border-yellow bg-beige px-10 pt-2 pb-4 lg:h-[200px] lg:flex-1 lg:gap-4 lg:px-8">
					<p class="w-full font-ui text-[26px] leading-8 font-extrabold lg:text-[32px] lg:leading-[40px]"><?php echo wp_kses( $lan_stat['value'], array( 'br' => array() ) ); ?></p>
					<p class="w-full font-ui text-[18px] leading-6 font-bold lg:text-[20px] lg:leading-[26px]"><?php echo esc_html( $lan_stat['text'] ); ?></p>
				</div>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>
</section>
