<?php
/**
 * Site header — Figma desktop 59:4728 / mobile 98:4804 (burger) + menu 105:7978 (full-screen overlay).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$lan_label   = lan_option( 'cta_label' ) ?: 'Зателефонувати';
$lan_phone_d = (string) lan_option( 'cta_phone' );
$lan_phone   = preg_replace( '/[^\d+]/', '', $lan_phone_d );
$lan_address = (string) lan_option( 'contact_address' );
$lan_email   = (string) ( lan_option( 'contact_email' ) ?: '' );
$lan_logo    = '<img src="' . esc_url( get_theme_file_uri( 'assets/img/logo.png' ) ) . '" alt="" class="absolute top-[calc(50%+0.5px)] left-1/2 h-[94px] w-[107px] max-w-none -translate-x-1/2 -translate-y-1/2 object-cover">';
?>
<div class="lan-header mx-auto box-border flex h-20 max-w-[1440px] items-center justify-between border-b border-yellow px-5 lg:px-[120px]">
	<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="relative block h-[79px] w-[91px] shrink-0 overflow-clip" aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>"><?php echo $lan_logo; // phpcs:ignore WordPress.Security.EscapeOutput ?></a>
	<div class="hidden shrink-0 items-center gap-[40px] lg:flex">
		<nav class="flex items-center justify-end gap-[24px] text-center text-[18px] leading-[28px] whitespace-nowrap text-green" aria-label="<?php esc_attr_e( 'Головне меню', 'lan' ); ?>">
			<?php foreach ( lan_nav_items( 'header' ) as $lan_item ) : ?>
				<a href="<?php echo esc_url( $lan_item['url'] ); ?>" class="<?php echo $lan_item['current'] ? 'font-bold' : 'font-normal'; ?>"<?php echo $lan_item['current'] ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $lan_item['label'] ); ?></a>
			<?php endforeach; ?>
		</nav>
		<a href="<?php echo $lan_phone ? esc_url( 'tel:' . $lan_phone ) : '#contacts'; ?>" class="flex shrink-0 items-center justify-end gap-2 lan-btn lan-btn--solid rounded-[30px] bg-green px-6 py-4 text-center font-ui text-[16px] leading-[18px] font-bold whitespace-nowrap text-white uppercase"><?php echo esc_html( $lan_label ); ?></a>
	</div>
	<button type="button" class="flex shrink-0 items-center justify-end rounded-[30px] bg-green p-4 lg:hidden" data-lan-menu-open aria-controls="lan-menu" aria-expanded="false" aria-label="<?php esc_attr_e( 'Відкрити меню', 'lan' ); ?>">
		<img src="<?php echo lan_asset( 'img/mobile/burger.svg' ); ?>" alt="" class="block size-5">
	</button>
</div>

<div id="lan-menu" class="lan-menu fixed inset-0 z-[9990] hidden overflow-y-auto bg-beige-light lg:!hidden" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'Меню', 'lan' ); ?>">
	<div class="relative mx-auto min-h-full max-w-[450px]">
		<div class="box-border flex h-20 items-center justify-between border-b border-yellow px-5">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="relative block h-[79px] w-[91px] shrink-0 overflow-clip" aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>"><?php echo $lan_logo; // phpcs:ignore WordPress.Security.EscapeOutput ?></a>
			<button type="button" class="flex shrink-0 items-center justify-end rounded-[30px] bg-green p-4" data-lan-menu-close aria-label="<?php esc_attr_e( 'Закрити меню', 'lan' ); ?>">
				<img src="<?php echo lan_asset( 'img/mobile/close.svg' ); ?>" alt="" class="block size-5">
			</button>
		</div>
		<nav class="absolute top-[160px] left-20 flex flex-col items-start gap-10 font-ui text-[20px] leading-[26px] font-bold whitespace-nowrap text-green" aria-label="<?php esc_attr_e( 'Мобільне меню', 'lan' ); ?>">
			<?php foreach ( lan_nav_items( 'header' ) as $lan_item ) : ?>
				<a class="-my-[9px] py-[9px]" href="<?php echo esc_url( $lan_item['url'] ); ?>"<?php echo $lan_item['current'] ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $lan_item['label'] ); ?></a>
			<?php endforeach; ?>
		</nav>
		<?php if ( $lan_phone ) : ?>
			<a href="<?php echo esc_url( 'tel:' . $lan_phone ); ?>" class="lan-btn lan-btn--solid absolute top-[464px] left-20 flex items-center justify-center gap-2 rounded-[30px] bg-green px-6 py-4 text-center font-ui text-[16px] leading-[18px] font-bold whitespace-nowrap text-white uppercase">Зателефонувати</a>
		<?php endif; ?>
		<div class="absolute top-[554px] left-20 w-[308px] max-w-[calc(100%-100px)] text-[16px] text-ink">
			<?php if ( $lan_address ) : ?>
				<p class="mb-3 leading-6"><?php echo nl2br( esc_html( $lan_address ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></p>
			<?php endif; ?>
			<?php if ( $lan_email ) : ?>
				<p class="mb-3 leading-6"><a href="mailto:<?php echo esc_attr( $lan_email ); ?>"><?php echo esc_html( $lan_email ); ?></a></p>
			<?php endif; ?>
			<?php if ( $lan_phone_d ) : ?>
				<p class="leading-6"><a href="<?php echo esc_url( 'tel:' . $lan_phone ); ?>"><?php echo esc_html( $lan_phone_d ); ?></a></p>
			<?php endif; ?>
		</div>
		<div class="h-[778px]" aria-hidden="true"></div>
	</div>
</div>
