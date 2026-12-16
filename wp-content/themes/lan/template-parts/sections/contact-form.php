<?php
/**
 * Section: contact_form — desktop Main 62:823 (form), 62:330/331 (text), 62:399 (landscape); mobile 99:7705/7706/7708/7752.
 * Form field fonts are Inter (Figma variable "font family/Font 2").
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$lan_title   = lan_get_sub_field( 'title' );
$lan_text    = lan_get_sub_field( 'text' );
$lan_variant = lan_get_sub_field( 'variant' ) ?: 'home';

// Contacts page: address, email and phone come from "Налаштування сайту" (single source), not from the section text.
if ( 'contacts' === $lan_variant ) {
	$lan_phone_opt = lan_option( 'cta_phone' );
	$lan_contacts  = array_filter( array( lan_option( 'contact_address' ), lan_option( 'contact_email' ), $lan_phone_opt ? lan_format_phone( $lan_phone_opt ) : '' ) );
	if ( $lan_contacts ) {
		$lan_text = implode( "\n\n", $lan_contacts );
	}
}

// Desktop (Figma): Main 62:399 (landscape y+391, section 581) / Products 64:1172 (y+526, section 716, overlaps next block by 40)
// / Contacts 64:3715 (landscape 1320×315 at y+401, section 716, 89 px below the header, text gap 16, bottom margin 40).
$lan_layouts = array(
	'home'     => array( 'section' => 'mt-20 lg:mt-[120px] lg:h-[581px]', 'top' => 391, 'h' => 'lg:h-[190px]', 'art' => 'img/home/landscape-home.svg', 'gap' => 'lg:mt-6', 'tag' => 'h2' ),
	'tall'     => array( 'section' => 'mt-20 lg:mt-[120px] lg:h-[716px] lg:-mb-10', 'top' => 526, 'h' => 'lg:h-[190px]', 'art' => 'img/products/landscape-products.svg', 'gap' => 'lg:mt-6', 'tag' => 'h2' ),
	'contacts' => array( 'section' => 'mt-10 lg:mt-[89px] lg:mb-10 lg:h-[716px]', 'top' => 401, 'h' => 'lg:h-[315px]', 'art' => 'img/contacts/landscape-contacts.svg', 'gap' => 'lg:mt-4', 'tag' => 'h1' ),
);
$lan_layout = $lan_layouts[ $lan_variant ] ?? $lan_layouts['home'];

$lan_label = 'flex gap-1 pb-[0.59px] font-form text-[14px] leading-[19.6px] whitespace-nowrap text-green';
$lan_input = 'block w-full rounded-[30px] border border-yellow bg-beige-light pt-[10px] pr-[14px] pb-[11px] pl-3 font-form text-[15.1px] leading-[normal] text-olive placeholder:text-olive focus:outline-none';
$lan_tag   = $lan_layout['tag'];
?>
<section id="contacts" class="lan-contact relative mx-auto flex max-w-full flex-col px-5 <?php echo esc_attr( $lan_layout['section'] ); ?> lg:block lg:w-[1440px] lg:px-0">
	<?php // Desktop landscape (behind the form). ?>
	<img src="<?php echo lan_asset( $lan_layout['art'] ); ?>" alt="" aria-hidden="true" class="pointer-events-none absolute left-[60px] hidden w-[1320px] max-w-none lg:block <?php echo esc_attr( $lan_layout['h'] ); ?>" style="top:<?php echo (int) $lan_layout['top']; ?>px">
	<div class="lg:absolute lg:top-[40px] lg:left-[120px] lg:w-[592px]">
		<<?php echo esc_attr( $lan_tag ); ?> data-anim="fade-up" class="font-heading text-[32px] leading-[48px] font-bold text-green lg:text-[40px] lg:leading-[54px]"><?php echo esc_html( $lan_title ); ?></<?php echo esc_attr( $lan_tag ); ?>>
		<div data-anim="fade" class="mt-6 text-[16px] text-ink lg:text-[18px] <?php echo esc_attr( $lan_layout['gap'] ); ?>">
			<?php foreach ( preg_split( '/(?:\r?\n){2,}/', trim( (string) $lan_text ) ) as $lan_p ) : ?>
				<p class="mb-3 leading-6 last:mb-0 lg:leading-[28px]"><?php echo nl2br( esc_html( trim( $lan_p ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></p>
			<?php endforeach; ?>
		</div>
	</div>
	<form data-lan-form data-anim="fade" data-endpoint="<?php echo esc_url( rest_url( 'lan/v1/contact' ) ); ?>" data-success="<?php esc_attr_e( 'Дякуємо! Ми зв’яжемося з вами найближчим часом.', 'lan' ); ?>" data-error="<?php esc_attr_e( 'Не вдалося надіслати. Спробуйте пізніше.', 'lan' ); ?>" novalidate class="mt-10 flex w-full flex-col items-center gap-6 rounded-[24px] border border-yellow bg-beige px-10 py-6 lg:absolute lg:top-0 lg:left-[780px] lg:mt-0 lg:w-[480px]">
		<div class="relative flex w-full flex-col items-start gap-4">
			<label class="flex w-full flex-col items-start gap-1">
				<span class="<?php echo esc_attr( $lan_label ); ?>"><span>Як до вас звертатися?</span><span>*</span></span>
				<input type="text" name="name" required autocomplete="name" placeholder="Ваше ім’я" class="<?php echo esc_attr( $lan_input ); ?>">
			</label>
			<label class="flex w-full flex-col items-start gap-1">
				<span class="<?php echo esc_attr( $lan_label ); ?>"><span>Email</span><span>*</span></span>
				<input type="email" name="email" required autocomplete="email" placeholder="example@mail.com" class="<?php echo esc_attr( $lan_input ); ?>">
			</label>
			<label class="flex w-full flex-col items-start gap-1">
				<span class="<?php echo esc_attr( $lan_label ); ?>"><span>Номер телефону</span><span>*</span></span>
				<input type="tel" name="phone" required autocomplete="tel" placeholder="+38 XXX XX XX XXX" class="<?php echo esc_attr( $lan_input ); ?>">
			</label>
			<label class="flex w-full flex-col items-start gap-1">
				<span class="<?php echo esc_attr( $lan_label ); ?>"><span>Ваше повідомлення</span></span>
				<textarea name="message" placeholder="Наприклад, пропозиція співпраці" class="<?php echo esc_attr( str_replace( 'rounded-[30px]', 'rounded-[20px]', $lan_input ) ); ?> h-[120px] resize-none"></textarea>
			</label>
			<label class="flex w-full items-center">
				<input type="checkbox" name="consent" required class="mr-3 size-4 shrink-0 appearance-none border border-green checked:bg-green">
				<span class="min-w-px flex-1 font-form text-[12.4px] leading-[24px] text-olive lg:text-[15.4px]">Я даю дозвіл на обробку особистих даних</span>
			</label>
			<input type="text" name="website" tabindex="-1" autocomplete="off" aria-hidden="true" class="absolute -left-[9999px] size-0 opacity-0">
		</div>
		<button type="submit" class="flex h-12 w-full items-center justify-center gap-2 lan-btn lan-btn--green rounded-[47.273px] border-2 border-green px-14 text-center font-ui text-[16px] leading-4 font-bold whitespace-nowrap text-green uppercase lg:h-auto lg:w-[398px] lg:py-[14px] lg:text-[20px] lg:leading-[20px]">Надіслати</button>
		<p data-lan-form-status role="status" aria-live="polite" class="w-full text-center font-form text-[14px] leading-[19.6px] text-green empty:hidden"></p>
	</form>
	<?php // Mobile landscape (Figma 99:7752 art 1320×190), shown at half size (660×95), clipped by the viewport, 20 px under the form. ?>
	<div class="mt-5 -mx-5 overflow-hidden lg:hidden" aria-hidden="true">
		<img src="<?php echo lan_asset( 'img/mobile/landscape-m.svg' ); ?>" alt="" class="block h-[95px] w-[660px] max-w-none">
	</div>
</section>
