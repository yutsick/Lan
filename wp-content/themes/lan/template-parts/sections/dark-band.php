<?php
/**
 * Section: dark_band
 *  desktop — Main 63:312 (news card, 518 px), About 63:940 / Products 64:1386 (text right, 408 px), Team 64:2219 (green, photo right, 462 px)
 *  mobile  — Main 99:7921 (860 px): title, text, card, button stacked; other variants adapted.
 * Background (Black | Green) + optional photo at 20–30 % opacity. Right column: none | latest news | text | photo.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$lan_title       = lan_get_sub_field( 'title' );
$lan_title_color = lan_get_sub_field( 'title_color' ) ?: 'yellow';
$lan_green       = 'green' === lan_get_sub_field( 'bg_color' );
$lan_no_gap      = '0' === (string) lan_get_sub_field( 'space_top' );
$lan_body_color  = $lan_green ? 'text-white' : 'text-beige-light';
$lan_lead        = lan_get_sub_field( 'lead' );
$lan_text        = lan_get_sub_field( 'text' );
$lan_btn         = lan_get_sub_field( 'button_label' );
$lan_btn_to      = lan_get_sub_field( 'button_url' );
$lan_bg          = lan_get_sub_field( 'bg' );
$lan_height      = (int) ( lan_get_sub_field( 'height' ) ?: 518 );
$lan_right       = lan_get_sub_field( 'right' ) ?: 'none';
$lan_right_text  = lan_get_sub_field( 'right_text' );
$lan_right_image = lan_get_sub_field( 'right_image' );
$lan_news        = 'news' === $lan_right ? get_posts(
	array(
		'numberposts' => 1,
		'post_status' => 'publish',
		'fields'      => 'ids',
		'meta_key'    => '_thumbnail_id', // phpcs:ignore WordPress.DB.SlowDBQuery
	)
) : array();
$lan_bg_opacity  = array( '20' => 'opacity-20', '25' => 'opacity-25', '30' => 'opacity-30' )[ (string) ( lan_get_sub_field( 'bg_opacity' ) ?: '25' ) ] ?? 'opacity-25';
?>
<section class="lan-band <?php echo $lan_no_gap ? '' : 'mt-10 lg:mt-[120px]'; ?> <?php echo $lan_green ? 'bg-green' : 'bg-ink'; ?>">
	<div class="relative mx-auto flex max-w-[1440px] flex-col px-5 pt-10 pb-10 lg:block lg:h-[var(--band-h)] lg:p-0" style="--band-h:<?php echo (int) $lan_height; ?>px">
		<?php if ( $lan_bg ) : ?>
			<div class="absolute inset-0 overflow-hidden <?php echo esc_attr( $lan_bg_opacity ); ?>" aria-hidden="true">
				<?php echo lan_img( $lan_bg, 'absolute inset-0 size-full max-w-none object-cover' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
			</div>
		<?php endif; ?>
		<?php // Left column: on mobile its children join the flex column (button is moved after the right column). ?>
		<div class="relative contents lg:absolute lg:top-[80px] lg:left-[120px] lg:block <?php echo 'text' === $lan_right ? 'lg:w-[491px]' : 'lg:w-[592px]'; ?>">
			<h2 data-anim="fade-up" class="relative order-1 font-heading text-[32px] leading-[48px] font-bold lg:text-[40px] lg:leading-[54px] <?php echo 'light' === $lan_title_color ? 'text-beige-light' : 'text-yellow'; ?>"><?php echo esc_html( $lan_title ); ?></h2>
			<?php if ( $lan_lead ) : ?>
				<div data-anim="fade" class="relative order-2 mt-6 flex flex-col font-ui text-[26px] leading-8 font-extrabold text-yellow lg:text-[32px] lg:leading-[40px]">
					<?php foreach ( lan_paragraphs( $lan_lead ) as $lan_l ) : ?>
						<p class="mb-4 last:mb-0"><?php echo esc_html( $lan_l ); ?></p>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
			<?php if ( $lan_text ) : ?>
				<div data-anim="fade" class="relative order-2 mt-6 text-[16px] lg:text-[18px] <?php echo esc_attr( $lan_body_color ); ?>">
					<?php foreach ( lan_paragraphs( $lan_text ) as $lan_p ) : ?>
						<p class="mb-3 leading-6 last:mb-0 lg:leading-[28px]"><?php echo esc_html( $lan_p ); ?></p>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
			<?php if ( $lan_btn ) : ?>
				<a data-anim="fade" href="<?php echo esc_url( $lan_btn_to ?: '#' ); ?>" class="relative order-4 mt-10 flex w-full items-center justify-center gap-2 lan-btn lan-btn--beige rounded-[47.273px] border-2 border-beige px-14 py-[14px] text-center font-ui text-[16px] leading-4 font-bold whitespace-nowrap text-beige uppercase lg:mt-[28px] lg:inline-flex lg:w-auto lg:py-[26px] lg:text-[20px] lg:leading-[20px]"><?php echo esc_html( $lan_btn ); ?></a>
			<?php endif; ?>
		</div>
		<?php if ( 'news' === $lan_right && $lan_news ) : ?>
			<div data-anim="slide-left" class="relative order-3 mt-10 w-full lg:absolute lg:top-[80px] lg:left-[931px] lg:mt-0 lg:w-[389px]">
				<?php lan_news_card( $lan_news[0], 'w-full' ); ?>
			</div>
		<?php elseif ( 'image' === $lan_right && $lan_right_image ) : ?>
			<div data-anim="slide-right" class="relative order-3 mt-10 aspect-[592/382] w-full rounded-[20px] lg:absolute lg:top-1/2 lg:left-[728px] lg:mt-0 lg:h-[382px] lg:w-[592px] lg:-translate-y-1/2">
				<?php echo lan_img( $lan_right_image, 'absolute inset-0 size-full max-w-none rounded-[20px] object-cover' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
			</div>
		<?php elseif ( 'text' === $lan_right ) : ?>
			<div data-anim="fade" class="relative order-3 mt-6 text-[16px] lg:absolute lg:top-[80px] lg:left-[728px] lg:mt-0 lg:w-[592px] lg:text-[18px] <?php echo esc_attr( $lan_body_color ); ?>">
				<?php foreach ( lan_paragraphs( $lan_right_text ) as $lan_p ) : ?>
					<p class="mb-3 leading-6 last:mb-0 lg:leading-[28px]"><?php echo esc_html( $lan_p ); ?></p>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
