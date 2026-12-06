<?php

use PHPUnit\Framework\TestCase;

/**
 * Visibilité aux magazines : choix « Seulement les visiteurs non connectés ».
 *
 * Chaque test tourne dans son propre processus : les fonctions WordPress simulées ici
 * ne doivent pas se mélanger à celles des autres fichiers de test.
 *
 * @runTestsInSeparateProcesses
 * @preserveGlobalState disabled
 */
class RestrictMagazinesTest extends TestCase {
	protected function setUp(): void {
		require_once __DIR__ . '/wp-stubs.php';
		if ( ! function_exists( 'is_user_logged_in' ) ) {
			function is_user_logged_in() { return ! empty( $GLOBALS['on_test_connecte'] ); }
		}
		if ( ! function_exists( 'is_preview' ) ) {
			function is_preview() { return ! empty( $GLOBALS['on_test_apercu'] ); }
		}
		if ( ! function_exists( 'pods_field' ) ) {
			function pods_field( $name, $single = false ) { return $GLOBALS['on_test_numero'] ?? ''; }
		}
		require_once dirname( __DIR__ ) . '/includes/products/restrict-magazines.php';
		$GLOBALS['on_test_connecte'] = false;
		$GLOBALS['on_test_apercu']   = false;
		$GLOBALS['on_test_numero']   = '';
	}

	private function element( $condition ) {
		return new class( $condition ) {
			private $condition;
			public function __construct( $condition ) {
				$this->condition = $condition;
			}
			public function get_settings( $key ) {
				return ON_VISIBILITY_CONDITION === $key ? $this->condition : null;
			}
		};
	}

	public function test_logged_out_visitor_sees_the_element() {
		$this->assertTrue( on_retrict_magazines_elementor_should_render_element( true, $this->element( 'visible_only_logged_out' ) ) );
		$this->assertSame( '<a>Se connecter</a>', on_retrict_magazines_elementor_maybe_render_content_restricted_message_instead( '<a>Se connecter</a>', $this->element( 'visible_only_logged_out' ) ) );
	}

	public function test_logged_in_visitor_does_not_see_the_element() {
		$GLOBALS['on_test_connecte'] = true;
		$this->assertFalse( on_retrict_magazines_elementor_should_render_element( true, $this->element( 'visible_only_logged_out' ) ) );
		$this->assertSame( '', on_retrict_magazines_elementor_maybe_render_content_restricted_message_instead( '<a>Se connecter</a>', $this->element( 'visible_only_logged_out' ) ) );
	}

	public function test_page_number_is_not_needed() {
		// Sans champ « numero » sur la page, le choix fonctionne quand même.
		$GLOBALS['on_test_numero'] = '';
		$this->assertTrue( on_retrict_magazines_elementor_should_render_element( true, $this->element( 'visible_only_logged_out' ) ) );
	}

	public function test_an_element_already_hidden_stays_hidden() {
		$this->assertFalse( on_retrict_magazines_elementor_should_render_element( false, $this->element( 'visible_only_logged_out' ) ) );
	}

	public function test_other_choices_are_not_handled_by_this_choice() {
		// Les autres réglages gardent leur logique : la fonction du choix « non connectés » les laisse passer.
		$this->assertNull( on_retrict_magazines_logged_out_visible( 'visible_only_subscribers' ) );
		$this->assertNull( on_retrict_magazines_logged_out_visible( 'hidden_for_subscribers' ) );
		$this->assertTrue( on_retrict_magazines_elementor_should_render_element( true, $this->element( 'visible_to_everyone' ) ) );
	}

	public function test_logged_out_choice_is_translated() {
		$this->assertStringContainsString( 'Seulement les visiteurs non connectés', file_get_contents( dirname( __DIR__ ) . '/languages/orgues-nouvelles.pot' ) );
	}

	public function test_elementor_not_initialised_does_not_break() {
		// Classe Elementor présente mais instance vide (WP-CLI, REST) : pas d'erreur fatale.
		eval( 'namespace Elementor; class Plugin { public static $instance = null; }' );
		$this->assertTrue( on_retrict_magazines_elementor_should_render_element( true, $this->element( 'visible_only_logged_out' ) ) );
		$GLOBALS['on_test_connecte'] = true;
		$this->assertFalse( on_retrict_magazines_elementor_should_render_element( true, $this->element( 'visible_only_logged_out' ) ) );
	}

	public function test_elementor_editor_keeps_the_element_visible() {
		$GLOBALS['on_test_connecte'] = true;
		eval( 'namespace Elementor; class Plugin { public static $instance; } class Test_Editor { public function is_edit_mode() { return true; } }' );
		$instance         = new \stdClass();
		$instance->editor = new \Elementor\Test_Editor();
		\Elementor\Plugin::$instance = $instance;
		$this->assertTrue( on_retrict_magazines_elementor_should_render_element( true, $this->element( 'visible_only_logged_out' ) ) );
	}
}
