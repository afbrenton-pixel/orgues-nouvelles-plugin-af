<?php

use PHPUnit\Framework\TestCase;

if ( ! function_exists( 'add_filter' ) ) { function add_filter() {} }
if ( ! function_exists( 'add_action' ) ) { function add_action() {} }
if ( ! function_exists( 'remove_filter' ) ) {
	function remove_filter( $hook, $callback, $priority ) {
		$GLOBALS['on_test_removed_lightbox'] = array( $hook, $callback, $priority );
	}
}
if ( ! function_exists( 'is_admin' ) ) { function is_admin() { return false; } }
if ( ! function_exists( 'is_feed' ) ) { function is_feed() { return false; } }
if ( ! function_exists( 'block_core_image_get_lightbox_settings' ) ) {
	function block_core_image_get_lightbox_settings( $block ) {
		return $block['attrs']['lightbox'] ?? $GLOBALS['on_test_global_lightbox'];
	}
}
if ( ! function_exists( 'wp_get_attachment_image_url' ) ) {
	function wp_get_attachment_image_url( $id, $size ) {
		return $GLOBALS['on_test_image_urls'][ $id ] ?? false;
	}
}
if ( ! function_exists( 'esc_url' ) ) {
	function esc_url( $url ) { return htmlspecialchars( $url, ENT_QUOTES, 'UTF-8' ); }
}

// Racine de WordPress : variable ON_WP_ROOT (utilisée par la CI), sinon le site qui contient le plugin.
$on_wp_root      = getenv( 'ON_WP_ROOT' ) ?: dirname( __DIR__, 4 );
$on_html_api_dir = $on_wp_root . '/wp-includes/html-api/';
if ( file_exists( $on_html_api_dir . 'class-wp-html-tag-processor.php' )
	&& file_exists( dirname( $on_html_api_dir ) . '/class-wp-token-map.php' )
	&& file_exists( $on_html_api_dir . 'html5-named-character-references.php' ) ) {
	require_once dirname( $on_html_api_dir ) . '/class-wp-token-map.php';
	require_once $on_html_api_dir . 'html5-named-character-references.php';
	require_once $on_html_api_dir . 'class-wp-html-span.php';
	require_once $on_html_api_dir . 'class-wp-html-attribute-token.php';
	if ( file_exists( $on_html_api_dir . 'class-wp-html-text-replacement.php' ) ) {
		require_once $on_html_api_dir . 'class-wp-html-text-replacement.php';
	}
	require_once $on_html_api_dir . 'class-wp-html-decoder.php';
	require_once $on_html_api_dir . 'class-wp-html-tag-processor.php';
}
require_once dirname( __DIR__ ) . '/includes/frontend/elementor-image-lightbox.php';

class ElementorImageLightboxTest extends TestCase {
	protected function setUp(): void {
		if ( ! class_exists( 'WP_HTML_Tag_Processor' ) ) {
			$this->markTestSkipped( 'WordPress HTML API is not available.' );
		}
		$GLOBALS['on_test_global_lightbox'] = array( 'enabled' => false );
		$GLOBALS['on_test_image_urls'] = array( 12 => 'https://example.org/full.jpg' );
		$GLOBALS['on_test_removed_lightbox'] = null;
	}

	private function render_image( $html, $attrs ) {
		$block = array( 'attrs' => $attrs );
		return on_elementor_image_lightbox( $html, $block, (object) array( 'parsed_block' => $block ) );
	}

	public function test_enabled_image_uses_full_image_and_keeps_caption() {
		$html = '<figure><!-- <img src="fake.jpg"> --><img src="thumb.jpg" alt="a > b"><figcaption>Légende</figcaption></figure>';
		$result = $this->render_image( $html, array( 'id' => 12, 'lightbox' => array( 'enabled' => true ) ) );
		$this->assertSame( '<figure><!-- <img src="fake.jpg"> --><a href="https://example.org/full.jpg" data-elementor-open-lightbox="yes"><img src="thumb.jpg" alt="a > b"></a><figcaption>Légende</figcaption></figure>', $result );
		$this->assertSame( array( 'render_block_core/image', 'block_core_image_render_lightbox', 15 ), $GLOBALS['on_test_removed_lightbox'] );
	}

	public function test_global_setting_uses_image_source_when_attachment_is_missing() {
		$GLOBALS['on_test_global_lightbox'] = array( 'enabled' => true );
		$result = $this->render_image( '<figure><img src="https://example.org/photo.png?x=1&amp;y=2"></figure>', array() );
		$this->assertStringContainsString( 'href="https://example.org/photo.png?x=1&amp;y=2" data-elementor-open-lightbox="yes"', $result );
	}

	public function test_disabled_and_already_linked_images_are_unchanged() {
		$html = '<figure><img src="photo.jpg"></figure>';
		$this->assertSame( $html, $this->render_image( $html, array( 'lightbox' => array( 'enabled' => false ) ) ) );
		$this->assertSame( $html, $this->render_image( $html, array( 'linkDestination' => 'custom', 'lightbox' => array( 'enabled' => true ) ) ) );
		$linked = '<figure><a href="/page"><img src="photo.jpg"></a></figure>';
		$this->assertSame( $linked, $this->render_image( $linked, array( 'lightbox' => array( 'enabled' => true ) ) ) );
		$this->assertNull( $GLOBALS['on_test_removed_lightbox'] );
	}

	public function test_unsupported_image_url_keeps_gutenberg_lightbox() {
		$html = '<figure><img src="https://example.org/image?id=1"></figure>';
		$this->assertSame( $html, $this->render_image( $html, array( 'lightbox' => array( 'enabled' => true ) ) ) );
		$this->assertNull( $GLOBALS['on_test_removed_lightbox'] );
	}
}
