<?php
/**
 * Section: team_grid — Figma Team cards 64:2676…2697 (288×400, gap 16; 4 per row, last row centred). Mobile: one column (adapted).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$lan_members = lan_get_sub_field( 'members' ) ?: array();
?>
<section class="lan-team mx-auto mt-20 mb-20 max-w-[1440px] px-5 lg:mt-0 lg:mb-[120px] lg:px-[120px]">
	<div data-anim-stagger class="flex flex-col gap-4 lg:flex-row lg:flex-wrap lg:justify-center">
		<?php foreach ( $lan_members as $lan_m ) : ?>
			<div data-anim="fade-up" class="flex h-[400px] w-full flex-col items-center justify-center gap-10 overflow-clip rounded-[24px] border border-yellow bg-beige px-[25px] pt-[25px] pb-[17px] lg:w-[288px]">
				<?php echo lan_img( $lan_m['member_avatar'], 'block h-[120px] w-auto max-w-none shrink-0' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
				<div class="flex w-full flex-col items-start gap-4 text-center">
					<p class="w-full font-ui text-[20px] leading-[26px] font-bold text-green"><?php echo esc_html( $lan_m['member_name'] ); ?></p>
					<p class="w-full text-[18px] leading-[30px] text-ink"><?php echo esc_html( $lan_m['member_role'] ); ?></p>
				</div>
			</div>
		<?php endforeach; ?>
	</div>
</section>
