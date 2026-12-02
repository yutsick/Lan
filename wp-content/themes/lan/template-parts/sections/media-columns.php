<?php
/**
 * Section: media_columns — Figma Products 64:1084 / 64:1085 (two 590 px columns: 320 px photo card with label, bold title, rich text).
 * Mobile: columns stacked (adapted).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$lan_cols = lan_get_sub_field( 'columns' ) ?: array();
?>
<section class="lan-media-columns mx-auto mt-20 max-w-[1440px] px-5 lg:mt-[120px] lg:px-[120px]">
	<div class="flex flex-col items-start gap-10 lg:flex-row lg:gap-4">
		<?php foreach ( $lan_cols as $lan_col ) : ?>
			<div data-anim="fade-up" class="flex w-full flex-col items-start gap-6 text-ink lg:w-[590px] lg:shrink-0">
				<div class="relative flex h-[320px] w-full items-end justify-center overflow-clip rounded-[20px] bg-ink p-6">
					<div class="absolute inset-0 opacity-50" aria-hidden="true">
						<?php echo lan_img( $lan_col['col_image'], 'absolute inset-0 size-full max-w-none rounded-[20px] object-cover' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
					</div>
					<p class="relative min-w-px flex-1 text-center font-ui text-[26px] leading-8 font-extrabold text-beige-light lg:text-[32px] lg:leading-[40px]"><?php echo esc_html( $lan_col['col_label'] ); ?></p>
				</div>
				<p class="w-full font-ui text-[18px] leading-6 font-bold lg:text-[20px] lg:leading-[26px]"><?php echo esc_html( $lan_col['col_title'] ); ?></p>
				<div class="w-full text-[16px] lg:text-[18px]"><?php echo lan_rich( $lan_col['col_text'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
			</div>
		<?php endforeach; ?>
	</div>
</section>
