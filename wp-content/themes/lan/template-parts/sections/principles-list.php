<?php
/**
 * Section: principles_list — desktop Figma About: heading 59:1255 (120,2306), list 63:358 (728,2306, 592 wide, gap 40),
 * chicken markers 63:989/999/1009/1019 (x 711.52, aligned with each item title). Mobile: stacked (adapted).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$lan_title = lan_get_sub_field( 'title' );
$lan_items = lan_get_sub_field( 'items' ) ?: array();
?>
<section class="lan-principles relative mx-auto mt-20 max-w-[1440px] px-5 lg:mt-[120px] lg:px-[120px]">
	<div class="flex flex-col gap-8 lg:grid lg:grid-cols-2 lg:items-start lg:gap-x-4 lg:gap-y-0">
		<h2 data-anim="fade-up" class="font-heading text-[32px] leading-[48px] font-bold text-green lg:w-[490px] lg:text-[40px] lg:leading-[54px]"><?php echo esc_html( $lan_title ); ?></h2>
		<div data-anim-stagger class="flex flex-col gap-10 lg:w-[592px]">
			<?php foreach ( $lan_items as $lan_item ) : ?>
				<div data-anim="fade-up" class="relative flex flex-col items-start gap-4">
					<img src="<?php echo lan_asset( 'img/about/chicken.svg' ); ?>" alt="" aria-hidden="true" class="pointer-events-none block h-[31.68px] w-[40.52px] max-w-none lg:absolute lg:top-0 lg:left-[-16.48px]">
					<p class="w-full font-ui text-[18px] leading-6 font-bold text-green lg:text-[20px] lg:leading-[26px]"><?php echo esc_html( $lan_item['item_title'] ); ?></p>
					<div class="w-full text-[16px] text-ink lg:text-[18px]">
						<?php foreach ( lan_paragraphs( $lan_item['item_text'] ) as $lan_p ) : ?>
							<p class="mb-3 leading-6 last:mb-0 lg:leading-[28px]"><?php echo esc_html( $lan_p ); ?></p>
						<?php endforeach; ?>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
