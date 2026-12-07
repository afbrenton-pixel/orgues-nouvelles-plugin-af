<?php

use PHPUnit\Framework\TestCase;

/**
 * Lecteur des pistes du CD relié à la page d'un numéro (élément Elementor « Pistes du CD »).
 *
 * Chaque test tourne dans son propre processus : les fonctions WordPress simulées ici
 * ne doivent pas se mélanger à celles des autres fichiers de test.
 *
 * @runTestsInSeparateProcesses
 * @preserveGlobalState disabled
 */
class PlaylistCdTest extends TestCase {
	protected function setUp(): void {
		require_once __DIR__ . '/wp-stubs.php';
		if ( ! function_exists( 'shortcode_exists' ) ) { function shortcode_exists( $tag ) { return ! empty( $GLOBALS['on_test_cue'] ); } }
		if ( ! function_exists( 'do_shortcode' ) ) { function do_shortcode( $code ) { return '[rendu ' . $code . ']'; } }
		if ( ! function_exists( 'get_the_ID' ) ) { function get_the_ID() { return $GLOBALS['on_test_page'] ?? 0; } }
		if ( ! function_exists( 'get_post_type' ) ) { function get_post_type( $id ) { return 'page'; } }
		if ( ! function_exists( 'get_post_status' ) ) { function get_post_status( $id ) { return $GLOBALS['on_test_status'][ $id ] ?? false; } }
		if ( ! function_exists( 'pods_field' ) ) {
			function pods_field( $type, $id, $field, $single = false ) { return $GLOBALS['on_test_pods'][ $id ][ $field ] ?? ''; }
		}
		require_once dirname( __DIR__ ) . '/includes/frontend/playlist-cd.php';
		$GLOBALS['on_test_cue']    = true;
		$GLOBALS['on_test_page']   = 10;
		$GLOBALS['on_test_status'] = array( 20 => 'publish' );
		$GLOBALS['on_test_pods']   = array(
			10 => array( 'page_cd' => 20 ),
			20 => array( 'playlist' => 30 ),
		);
	}

	public function test_renders_the_player_of_the_related_cd() {
		$this->assertSame( '<div class="on-playlist-cd">[rendu [cue id="30"]]</div>', on_playlist_cd_html() );
	}

	public function test_renders_the_player_for_a_given_page() {
		$GLOBALS['on_test_page'] = 0;
		$this->assertSame( '<div class="on-playlist-cd">[rendu [cue id="30"]]</div>', on_playlist_cd_html( 10 ) );
	}

	public function test_nothing_without_any_page() {
		$GLOBALS['on_test_page'] = 0;
		$this->assertSame( '', on_playlist_cd_html() );
	}

	public function test_nothing_without_related_cd() {
		$GLOBALS['on_test_pods'][10] = array();
		$this->assertSame( '', on_playlist_cd_html() );
	}

	public function test_nothing_when_the_cd_page_is_not_published() {
		$GLOBALS['on_test_status'] = array( 20 => 'draft' );
		$this->assertSame( '', on_playlist_cd_html() );
	}

	public function test_nothing_without_playlist() {
		$GLOBALS['on_test_pods'][20] = array();
		$this->assertSame( '', on_playlist_cd_html() );
	}

	public function test_nothing_when_cue_is_not_active() {
		$GLOBALS['on_test_cue'] = false;
		$this->assertSame( '', on_playlist_cd_html() );
	}

	public function test_nothing_outside_a_page() {
		$GLOBALS['on_test_page'] = 0;
		$this->assertSame( '', on_playlist_cd_html() );
	}

	public function test_relation_value_shapes() {
		$this->assertSame( 5, on_playlist_cd_value_to_id( 5 ) );
		$this->assertSame( 5, on_playlist_cd_value_to_id( '5' ) );
		$this->assertSame( 5, on_playlist_cd_value_to_id( array( 'ID' => 5, 'post_title' => 'x' ) ) );
		$this->assertSame( 5, on_playlist_cd_value_to_id( array( array( 'ID' => 5 ), array( 'ID' => 6 ) ) ) );
		$this->assertSame( 5, on_playlist_cd_value_to_id( array( 5, 6 ) ) );
		$this->assertSame( 5, on_playlist_cd_value_to_id( (object) array( 'ID' => 5 ) ) );
		$this->assertSame( 0, on_playlist_cd_value_to_id( '' ) );
		$this->assertSame( 0, on_playlist_cd_value_to_id( array() ) );
		$this->assertSame( 0, on_playlist_cd_value_to_id( null ) );
	}
}
