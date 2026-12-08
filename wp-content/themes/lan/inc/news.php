<?php
/**
 * News card (desktop Main 74:667 / News 64:1708; mobile Main 99:7926): image 220px, date, 2-line title (20/26 desktop, 18/24 mobile).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * @param int    $post_id Post ID.
 * @param string $class   Extra classes for the card root (width etc.).
 */
function lan_news_card( $post_id, $class = '' ) {
	if ( ! $post_id ) {
		return;
	}
	?>
	<a href="<?php echo esc_url( get_permalink( $post_id ) ); ?>" class="flex flex-col items-start overflow-clip rounded-[24px] border border-yellow bg-beige <?php echo esc_attr( $class ); ?>">
		<div class="relative h-[220px] w-full shrink-0">
			<?php
			echo get_the_post_thumbnail( // phpcs:ignore WordPress.Security.EscapeOutput
				$post_id,
				'large',
				array(
					'class'    => 'absolute inset-0 size-full max-w-none object-cover',
					'loading'  => 'lazy',
					'decoding' => 'async',
				)
			);
			?>
		</div>
		<div class="flex w-full grow flex-col items-center justify-start gap-2 px-6 pt-2 pb-6 text-ink">
			<p class="w-full text-[18px] leading-[30px]"><?php echo esc_html( get_the_date( 'd.m.y', $post_id ) ); ?></p>
			<p class="line-clamp-2 w-full font-ui text-[18px] leading-6 font-bold lg:text-[20px] lg:leading-[26px]"><?php echo esc_html( get_the_title( $post_id ) ); ?></p>
		</div>
	</a>
	<?php
}
