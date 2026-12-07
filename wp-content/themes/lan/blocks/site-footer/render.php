<?php
/**
 * Site footer — Figma desktop 62:378 (1440×233) / mobile 99:7936 (450×501). Bg Beige.
 * Note: Figma sets this text in DM Sans; project decision is Manrope for all body text.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$lan_copyright = lan_option( 'footer_copyright' ) ?: 'Copyright © 2026 | All Rights Reserved';
?>
<div class="bg-beige">
	<div class="lan-footer relative mx-auto flex max-w-[1440px] flex-col items-center pt-10 pb-5 lg:block lg:h-[233px] lg:p-0">
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="relative block h-[79px] w-[91px] shrink-0 overflow-clip lg:absolute lg:top-[40px] lg:left-[120px]" aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>">
			<img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/logo.png' ) ); ?>" alt="" class="absolute top-[calc(50%+0.5px)] left-1/2 h-[94px] w-[107px] max-w-none -translate-x-1/2 -translate-y-1/2 object-cover">
		</a>
		<nav class="mt-10 flex flex-col items-center gap-10 text-center text-[18px] leading-[18px] whitespace-nowrap text-green lg:absolute lg:top-[71px] lg:left-[802px] lg:mt-0 lg:flex-row lg:justify-end lg:gap-[33px]" aria-label="<?php esc_attr_e( 'Меню у футері', 'lan' ); ?>">
			<?php foreach ( lan_nav_items( 'footer' ) as $lan_item ) : ?>
				<a class="-my-3 py-3 lg:m-0 lg:p-0" href="<?php echo esc_url( $lan_item['url'] ); ?>"><?php echo esc_html( $lan_item['label'] ); ?></a>
			<?php endforeach; ?>
		</nav>
		<img src="<?php echo lan_asset( 'img/mobile/footer-divider-m.svg' ); ?>" alt="" class="mt-20 block h-px w-full max-w-none lg:hidden">
		<img src="<?php echo lan_asset( 'img/footer-divider.svg' ); ?>" alt="" class="hidden h-px max-w-none lg:absolute lg:top-[143px] lg:left-[110px] lg:block lg:w-[1220px]">
		<p class="mt-[31px] text-center text-[18px] leading-[18px] whitespace-nowrap text-olive lg:absolute lg:top-[175px] lg:left-[720px] lg:mt-0 lg:-translate-x-1/2"><?php echo esc_html( $lan_copyright ); ?></p>
		<p class="mt-4 text-center text-[16px] leading-4 whitespace-nowrap text-olive lg:absolute lg:top-[201px] lg:left-[720px] lg:mt-0 lg:-translate-x-1/2">Developed by <a href="https://fajta.com.ua/" target="_blank" rel="noopener" class="underline decoration-transparent underline-offset-4 transition-colors duration-300 hover:decoration-current">Fajta</a></p>
	</div>
</div>
