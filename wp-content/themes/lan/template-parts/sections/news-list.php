<?php
/**
 * Section: news_list — Figma News 64:1412: heading 64:1428, 3×2 cards (64:1708…), arrow buttons 64:1816 / 64:1836.
 * Runs its own query (6 per page) and paginates with prev/next circles. Mobile: one column (adapted).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$lan_title = lan_get_sub_field( 'title' );
$lan_paged = max( 1, (int) get_query_var( 'paged' ), (int) get_query_var( 'page' ) );
$lan_query = new WP_Query(
	array(
		'post_type'           => 'post',
		'post_status'         => 'publish',
		'posts_per_page'      => 6,
		'paged'               => $lan_paged,
		'ignore_sticky_posts' => true,
		'no_found_rows'       => false,
	)
);
$lan_pages = (int) $lan_query->max_num_pages;

$lan_btn   = 'relative flex size-[52px] items-center justify-center rounded-[47.273px] border-2 border-olive';
$lan_arrow = static function ( $flip ) {
	?>
	<span class="relative block size-5 shrink-0 overflow-clip<?php echo $flip ? ' rotate-180' : ''; ?>" aria-hidden="true">
		<span class="absolute inset-[14.75%_12.5%]">
			<span class="absolute inset-[-5.91%_-5.56%] block">
				<img src="<?php echo lan_asset( 'img/news/arrow-right.svg' ); ?>" alt="" class="block size-full max-w-none">
			</span>
		</span>
	</span>
	<?php
};
?>
<section class="lan-news mx-auto mt-10 mb-20 max-w-[1440px] px-5 lg:mt-[120px] lg:px-[120px]">
	<h1 data-anim="fade-up" class="text-center font-heading text-[32px] leading-[48px] font-bold text-green lg:text-[40px] lg:leading-[54px] lg:whitespace-nowrap"><?php echo esc_html( $lan_title ); ?></h1>
	<div data-anim-stagger class="mt-10 grid grid-cols-1 gap-4 lg:grid-cols-3">
		<?php foreach ( $lan_query->posts as $lan_post ) : ?>
			<div data-anim="fade-up" class="h-full"><?php lan_news_card( $lan_post->ID, 'h-full w-full' ); ?></div>
		<?php endforeach; ?>
	</div>
	<?php if ( $lan_pages > 1 ) : ?>
		<nav class="mt-20 flex items-center justify-center gap-4" aria-label="<?php esc_attr_e( 'Пагінація новин', 'lan' ); ?>">
			<?php if ( $lan_paged > 1 ) : ?>
				<a href="<?php echo esc_url( get_pagenum_link( $lan_paged - 1 ) ); ?>" class="<?php echo esc_attr( $lan_btn ); ?>" rel="prev" aria-label="<?php esc_attr_e( 'Попередня сторінка', 'lan' ); ?>"><?php $lan_arrow( true ); ?></a>
			<?php else : ?>
				<span class="<?php echo esc_attr( $lan_btn ); ?>" aria-disabled="true"><?php $lan_arrow( true ); ?></span>
			<?php endif; ?>
			<?php if ( $lan_paged < $lan_pages ) : ?>
				<a href="<?php echo esc_url( get_pagenum_link( $lan_paged + 1 ) ); ?>" class="<?php echo esc_attr( $lan_btn ); ?>" rel="next" aria-label="<?php esc_attr_e( 'Наступна сторінка', 'lan' ); ?>"><?php $lan_arrow( false ); ?></a>
			<?php else : ?>
				<span class="<?php echo esc_attr( $lan_btn ); ?>" aria-disabled="true"><?php $lan_arrow( false ); ?></span>
			<?php endif; ?>
		</nav>
	<?php endif; ?>
</section>
<?php wp_reset_postdata(); ?>
