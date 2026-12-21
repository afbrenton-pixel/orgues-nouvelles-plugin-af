<?php

use PHPUnit\Framework\TestCase;

/**
 * Fonctions des ressources et du titre de numéro, appelées par les balises dynamiques
 * (on_url_ressources, on_lien_ressources, on_magazine_title).
 *
 * Chaque test tourne dans son propre processus : les fonctions WordPress simulées ici
 * ne doivent pas se mélanger à celles des autres fichiers de test.
 *
 * @runTestsInSeparateProcesses
 * @preserveGlobalState disabled
 */
class RessourcesFunctionsTest extends TestCase {
	protected function setUp(): void {
		if ( ! defined( 'ABSPATH' ) ) { define( 'ABSPATH', sys_get_temp_dir() . '/' ); }
		if ( ! function_exists( 'wp_kses_post' ) ) { function wp_kses_post( $text ) { return $text; } }
		if ( ! function_exists( 'pods_field' ) ) {
			function pods_field( $name, $single = false ) { return $GLOBALS['on_test_pods'][ $name ] ?? ''; }
		}
		if ( ! function_exists( 'get_permalink' ) ) { function get_permalink() { return 'https://example.test/ressource/'; } }
		if ( ! function_exists( 'get_post_type' ) ) { function get_post_type() { return $GLOBALS['on_test_type'] ?? 'post'; } }
		if ( ! function_exists( 'get_the_title' ) ) { function get_the_title() { return 'Titre de la page'; } }
		require_once dirname( __DIR__ ) . '/includes/frontend/url-ressources.php';
		$_GET = array();
		$GLOBALS['on_test_pods'] = array();
		$GLOBALS['on_test_type'] = 'post';
	}

	public function test_url_without_search_is_unchanged() {
		$this->assertSame( '/resource-kind/audio/', on_url_ressources( '/resource-kind/audio/' ) );
	}

	public function test_url_keeps_the_current_search_parameters() {
		$_GET = array( 's' => 'orgue', 'numero' => '74', 'autre' => 'ignoré' );
		$this->assertSame( '/resource-kind/audio/?numero=74&s=orgue', on_url_ressources( '/resource-kind/audio/' ) );
	}

	public function test_url_parameters_are_encoded() {
		$_GET = array( 's' => 'a&b=c d' );
		$this->assertSame( '/x/?s=a%26b%3Dc+d', on_url_ressources( '/x/' ) );
	}

	public function test_link_uses_the_pods_field_when_filled() {
		$GLOBALS['on_test_pods']['lien'] = 'https://exemple.org/page';
		$this->assertSame( 'https://exemple.org/page', on_lien_ressources() );
	}

	public function test_link_falls_back_to_the_permalink() {
		$this->assertSame( 'https://example.test/ressource/', on_lien_ressources() );
	}

	public function test_magazine_title_depends_on_the_content_type() {
		$GLOBALS['on_test_pods']['numero'] = 74;
		$cases = array(
			'magazine'  => 'Orgues Nouvelles n°74',
			'cd'        => 'CD n°74',
			'partition' => 'Cahier de Partitions n°74',
			'post'      => 'Titre de la page',
		);
		foreach ( $cases as $type => $expected ) {
			$GLOBALS['on_test_type'] = $type;
			$this->assertSame( $expected, on_magazine_title(), $type );
		}
	}
}
