<?php
/**
 * Section: cycle_diagram
 *  desktop — Figma Main: heading 59:4711, circles 59:3768/3769/3770/5016/5018, labels 59:4701/4704/4707/4722/4725,
 *            arrows 59:4763, decor 59:4738/4753/5027/5048/75:703. Canvas 1440 px, origin = heading top (Main y 1097).
 *  mobile  — Figma Main 98:3549: heading 98:5293, ONE step at a time (circle 99:6495 + label 99:6496) with yellow arrow controls (99:6504/6505).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$lan_title = lan_get_sub_field( 'title' );
$lan_steps = lan_get_sub_field( 'steps' ) ?: array();

// Desktop: [circle x, circle y, label x, label y] — clockwise from the top circle.
$lan_slots = array(
	array( 601, 148, 576, 412 ),
	array( 956, 337, 931, 601 ),
	array( 798, 787, 773, 1051 ),
	array( 403, 787, 378, 1051 ),
	array( 245, 337, 221, 601 ),
);

$lan_decor = array(
	array( 'decor-sprout-top.svg', 563, 291, 88, 97 ),
	array( 'decor-sprout.svg', 153, 509, 180, 82 ),
	array( 'decor-chick.svg', 365, 902, 78, 125 ),
	array( 'decor-scoop.svg', 1137, 911, 155, 129 ),
	array( 'decor-leaf.svg', 1174, 493, 90, 142 ),
);
?>
<section class="lan-cycle relative mx-auto mt-20 max-w-full overflow-x-clip px-5 lg:mt-[120px] lg:h-[1233px] lg:w-[1440px] lg:overflow-visible lg:px-0" data-lan-cycle>
	<h2 data-anim="fade-up" class="mx-auto text-center font-heading text-[32px] leading-[48px] font-bold text-green lg:absolute lg:top-0 lg:left-[436px] lg:w-[569px] lg:text-[40px] lg:leading-[54px]"><?php echo esc_html( $lan_title ); ?></h2>

	<div data-cycle="arrows" class="pointer-events-none absolute top-[234px] left-[287px] hidden h-[864px] w-[843px] lg:block" aria-hidden="true">
		<img src="<?php echo lan_asset( 'img/home/cycle-arrows.svg' ); ?>" alt="" class="absolute top-[-0.4%] left-0 block h-[100.4%] w-full max-w-none">
	</div>

	<div class="relative mx-auto mt-6 w-[450px] max-w-full lg:static lg:mt-0 lg:w-auto lg:max-w-none">
		<?php foreach ( $lan_slots as $lan_i => $lan_slot ) : ?>
			<?php $lan_step = $lan_steps[ $lan_i ] ?? null; ?>
			<?php if ( ! $lan_step ) : continue; endif; ?>
			<div class="lan-step<?php echo 0 === $lan_i ? ' is-active' : ''; ?> relative left-[6.5px] flex flex-col items-center lg:contents">
				<div data-anim="fade" data-cycle="circle" class="size-[240px] shrink-0 overflow-clip rounded-[500px] lg:absolute lg:top-[var(--y)] lg:left-[var(--x)]" style="--x:<?php echo (int) $lan_slot[0]; ?>px;--y:<?php echo (int) $lan_slot[1]; ?>px">
					<?php echo lan_img( $lan_step['step_image'], 'size-full max-w-none rounded-[500px] object-cover' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
				</div>
				<div data-anim="fade" data-cycle="label" class="mt-6 flex w-[288px] flex-col items-start gap-4 text-center leading-6 text-ink lg:absolute lg:top-[var(--ly)] lg:left-[var(--lx)] lg:mt-0 lg:leading-[normal]" style="--lx:<?php echo (int) $lan_slot[2]; ?>px;--ly:<?php echo (int) $lan_slot[3]; ?>px">
					<p class="w-full font-ui text-[18px] leading-6 font-bold lg:text-[20px] lg:leading-[26px]"><?php echo esc_html( $lan_step['step_title'] ); ?></p>
					<p class="w-full text-[16px] leading-6 lg:text-[18px] lg:leading-[28px]"><?php echo esc_html( $lan_step['step_text'] ); ?></p>
				</div>
			</div>
		<?php endforeach; ?>

		<?php // Mobile arrow controls (Figma 99:6504 right / 99:6505 left), 128×27 beside the circle. ?>
		<button type="button" class="absolute top-[90.5px] left-[-10px] h-11 w-[128px] lg:hidden" data-lan-cycle-prev aria-label="<?php esc_attr_e( 'Попередній крок', 'lan' ); ?>">
			<img src="<?php echo lan_asset( 'img/mobile/cycle-arrow.svg' ); ?>" alt="" class="absolute top-1/2 left-[0.26%] block w-[102.54%] max-w-none -translate-y-1/2 -scale-x-100">
		</button>
		<button type="button" class="absolute top-[90.5px] right-[-9px] h-11 w-[128px] lg:hidden" data-lan-cycle-next aria-label="<?php esc_attr_e( 'Наступний крок', 'lan' ); ?>">
			<img src="<?php echo lan_asset( 'img/mobile/cycle-arrow.svg' ); ?>" alt="" class="absolute top-1/2 left-[0.26%] block w-[102.54%] max-w-none -translate-y-1/2">
		</button>
	</div>

	<?php foreach ( $lan_decor as $lan_d ) : ?>
		<img src="<?php echo lan_asset( 'img/home/' . $lan_d[0] ); ?>" alt="" aria-hidden="true" data-cycle="decor" class="pointer-events-none absolute hidden max-w-none lg:block" style="left:<?php echo (int) $lan_d[1]; ?>px;top:<?php echo (int) $lan_d[2]; ?>px;width:<?php echo (int) $lan_d[3]; ?>px;height:<?php echo (int) $lan_d[4]; ?>px">
	<?php endforeach; ?>
</section>
