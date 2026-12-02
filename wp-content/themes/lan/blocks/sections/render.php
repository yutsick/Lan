<?php
/**
 * Page sections: single ACF Flexible Content field `page_sections`.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$lan_post_id = get_queried_object_id();
?>
<main id="main" class="lan-main">
	<?php
	if ( lan_have_rows( 'page_sections', $lan_post_id ) ) {
		while ( lan_have_rows( 'page_sections', $lan_post_id ) ) {
			lan_the_row();
			lan_render_section( lan_get_row_layout() );
		}
	}
	?>
</main>
