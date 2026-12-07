<?php
/**
 * 404 page. NOT in the Figma mockup — built from the same tokens/patterns as other pages
 * (h2 Literata 40/54 / 32/48 mobile, p 18/28 / 16/24, outline button 20/20 / 16/16).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<main id="main" class="lan-main">
	<section class="lan-404 mx-auto mt-10 mb-20 flex max-w-[1440px] flex-col items-center px-5 text-center lg:mt-[120px] lg:mb-[120px] lg:px-[120px]">
		<p class="font-heading text-[38px] leading-[48px] font-bold text-yellow lg:text-[54px] lg:leading-[66px]">404</p>
		<h1 class="mt-4 font-heading text-[32px] leading-[48px] font-bold text-green lg:text-[40px] lg:leading-[54px]">Сторінку не знайдено</h1>
		<p class="mt-6 max-w-[592px] text-[16px] leading-6 text-ink lg:text-[18px] lg:leading-[28px]">Можливо, адресу введено з помилкою або сторінку було переміщено. Поверніться на головну і спробуйте ще раз.</p>
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="mt-10 inline-flex w-full items-center justify-center gap-2 lan-btn lan-btn--green rounded-[47.273px] border-2 border-green px-14 py-[18px] text-center font-ui text-[16px] leading-4 font-bold whitespace-nowrap text-green uppercase lg:w-auto lg:py-[26px] lg:text-[20px] lg:leading-[20px]">На головну</a>
	</section>
</main>
