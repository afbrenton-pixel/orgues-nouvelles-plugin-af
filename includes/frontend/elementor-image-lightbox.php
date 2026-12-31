<?php
/**
 * Use Elementor's lightbox for Gutenberg images configured to expand.
 */

/**
 * Replace the Gutenberg lightbox with an Elementor-compatible image link.
 *
 * @param string   $content        Rendered image block.
 * @param array    $block          Parsed block.
 * @param WP_Block $block_instance Block instance.
 * @return string Rendered image block.
 */
function on_elementor_image_lightbox( $content, $block, $block_instance ) {
	if ( is_admin() || is_feed() || ! function_exists( 'block_core_image_get_lightbox_settings' ) ) {
		return $content;
	}

	$settings = block_core_image_get_lightbox_settings( $block_instance->parsed_block );
	if ( true !== ( $settings['enabled'] ?? false ) || ( $block['attrs']['linkDestination'] ?? 'none' ) !== 'none' ) {
		return $content;
	}

	$processor = new WP_HTML_Tag_Processor( $content );
	if ( $processor->next_tag( 'a' ) ) {
		return $content;
	}
	$processor = new class( $content ) extends WP_HTML_Tag_Processor {
		public function on_image_span() {
			$this->set_bookmark( 'on-image' );
			return $this->bookmarks['on-image'];
		}
	};
	if ( ! $processor->next_tag( 'img' ) ) {
		return $content;
	}

	$url = ! empty( $block['attrs']['id'] ) ? wp_get_attachment_image_url( $block['attrs']['id'], 'full' ) : false;
	if ( ! $url ) {
		$url = $processor->get_attribute( 'src' );
	}
	if ( ! is_string( $url ) || ! preg_match( '/^[^?]+\.(png|jpe?g|gif|svg|webp|avif)(\?.*)?$/i', $url ) ) {
		return $content;
	}
	$url = esc_url( $url );
	if ( '' === $url ) {
		return $content;
	}

	$span = $processor->on_image_span();
	$link = '<a href="' . $url . '" data-elementor-open-lightbox="yes">'
		. substr( $content, $span->start, $span->length ) . '</a>';

	remove_filter( 'render_block_core/image', 'block_core_image_render_lightbox', 15 );
	add_action( 'wp_footer', 'on_enqueue_elementor_image_lightbox', 11 );

	return substr_replace( $content, $link, $span->start, $span->length );
}
add_filter( 'render_block_core/image', 'on_elementor_image_lightbox', 14, 3 );

/**
 * Load Elementor's frontend even on pages without Elementor content.
 */
function on_enqueue_elementor_image_lightbox() {
	$frontend = \Elementor\Plugin::$instance->frontend;
	if ( ! $frontend->has_elementor_in_page() ) {
		$frontend->enqueue_scripts();
	}
	wp_enqueue_script( 'elementor-frontend' );
}
