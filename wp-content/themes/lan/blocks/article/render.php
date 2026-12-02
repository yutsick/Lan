<?php
/**
 * Single news article — desktop Figma Article 64:2029: title 64:2030, date 64:2211, photo 64:2213 (998×560, r24),
 * body 64:2215 (998 wide, 18/30), "Інші новини" 64:2217 + 3 cards (75:735…). Mobile: adapted.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$lan_id      = get_queried_object_id();
$lan_related = get_posts(
	array(
		'numberposts'  => 3,
		'post_status'  => 'publish',
		'post__not_in' => array( $lan_id ),
		'fields'       => 'ids',
		'meta_key'     => '_thumbnail_id', // phpcs:ignore WordPress.DB.SlowDBQuery
	)
);
?>
<main id="main" class="lan-main">
	<article class="lan-article mx-auto mt-10 max-w-[1440px] px-5 lg:mt-[120px] lg:px-[120px]">
		<div class="mx-auto lg:w-[998px]">
			<h1 data-anim="fade-up" class="text-center font-heading text-[32px] leading-[48px] font-bold text-green lg:text-[40px] lg:leading-[54px]"><?php echo esc_html( get_the_title( $lan_id ) ); ?></h1>
			<p class="mt-6 text-center text-[18px] leading-[30px] text-ink"><?php echo esc_html( get_the_date( 'd.m.y', $lan_id ) ); ?></p>
			<?php if ( has_post_thumbnail( $lan_id ) ) : ?>
				<div data-anim="fade" class="relative mt-10 h-[260px] w-full overflow-clip rounded-[24px] lg:h-[560px]">
					<?php
					echo get_the_post_thumbnail( // phpcs:ignore WordPress.Security.EscapeOutput
						$lan_id,
						'full',
						array(
							'class'    => 'absolute inset-0 size-full max-w-none rounded-[24px] object-cover',
							'decoding' => 'async',
						)
					);
					?>
				</div>
			<?php endif; ?>
			<div class="lan-article-body mt-10 text-[16px] leading-6 text-ink lg:text-[18px] lg:leading-[30px]"><?php echo apply_filters( 'the_content', get_post_field( 'post_content', $lan_id ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
		</div>
		<?php if ( $lan_related ) : ?>
			<h2 data-anim="fade-up" class="mx-auto mt-20 text-center font-ui text-[26px] leading-8 font-extrabold text-green lg:w-[998px] lg:text-[32px] lg:leading-[40px]">Інші новини</h2>
			<div data-anim-stagger class="mt-10 grid grid-cols-1 gap-4 lg:grid-cols-3">
				<?php foreach ( $lan_related as $lan_rid ) : ?>
					<div data-anim="fade-up"><?php lan_news_card( $lan_rid, 'w-full' ); ?></div>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</article>
	<div class="h-20" aria-hidden="true"></div>
</main>
