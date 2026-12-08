<?php
/**
 * Section: timeline — desktop Figma About: heading 59:1248, lines 59:1257 (Beige) / 63:336 (Yellow, first 399 px),
 * dots 59:1258…1278, entries 59:1259…1279. Canvas 1440 px wide, origin = heading top (About y 764).
 * Mobile: single column with a vertical line on the left (adapted — not in the mockup).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$lan_title   = lan_get_sub_field( 'title' );
$lan_entries = lan_get_sub_field( 'entries' ) ?: array();

// [side, entry top, dot left, dot top] — right column x766, left column x143 (right aligned).
$lan_slots = array(
	array( 'right', 94, 699, 80 ),
	array( 'left', 188, 698, 174 ),
	array( 'right', 338, 699, 324 ),
	array( 'left', 487, 698, 473 ),
	array( 'right', 610, 699, 596 ),
	array( 'left', 732, 699, 718 ),
);
?>
<section data-lan-timeline class="lan-timeline relative mx-auto mt-20 max-w-full px-5 lg:mt-[120px] lg:h-[894px] lg:w-[1440px] lg:px-0">
	<h2 data-anim="fade-up" class="text-center font-heading text-[32px] leading-[48px] font-bold text-green lg:absolute lg:top-0 lg:left-[173px] lg:w-[1094px] lg:text-[40px] lg:leading-[54px] lg:whitespace-nowrap"><?php echo esc_html( $lan_title ); ?></h2>
	<span data-tl-track class="absolute top-[95px] left-[719px] hidden h-[644px] w-[2px] bg-beige lg:block" aria-hidden="true"><span data-tl-fill class="absolute inset-0 origin-top scale-y-0 bg-yellow"></span></span>
	<div class="relative mt-8 flex flex-col gap-8 lg:mt-0 lg:contents">
		<span data-tl-track class="absolute top-2 bottom-2 left-[9px] w-[2px] bg-beige lg:hidden" aria-hidden="true"><span data-tl-fill class="absolute inset-0 origin-top scale-y-0 bg-yellow"></span></span>
		<?php foreach ( $lan_slots as $lan_i => $lan_slot ) : ?>
			<?php $lan_entry = $lan_entries[ $lan_i ] ?? null; ?>
			<?php if ( ! $lan_entry ) : continue; endif; ?>
			<div class="relative pl-12 lg:contents">
				<span data-tl-dot class="absolute top-0 left-0 size-5 rounded-full bg-yellow lg:top-[var(--dy)] lg:left-[var(--dx)] lg:size-[43px]" style="--dx:<?php echo (int) $lan_slot[2]; ?>px;--dy:<?php echo (int) $lan_slot[3]; ?>px" aria-hidden="true"></span>
				<div data-anim="fade-up" class="flex flex-col items-start gap-4 text-ink lg:absolute lg:top-[var(--t)] lg:w-[531px] lg:gap-6 <?php echo 'left' === $lan_slot[0] ? 'lg:left-[143px] lg:items-end lg:text-right' : 'lg:left-[766px] lg:items-start'; ?>" style="--t:<?php echo (int) $lan_slot[1]; ?>px">
					<p class="w-full font-ui text-[18px] leading-6 font-bold lg:text-[20px] lg:leading-[26px]"><?php echo esc_html( $lan_entry['entry_title'] ); ?></p>
					<p class="w-full text-[16px] leading-6 lg:w-[451px] lg:text-[18px] lg:leading-[28px]"><?php echo esc_html( $lan_entry['entry_text'] ); ?></p>
				</div>
			</div>
		<?php endforeach; ?>
	</div>
</section>
