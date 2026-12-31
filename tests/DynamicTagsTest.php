<?php

use PHPUnit\Framework\TestCase;

/**
 * Balises dynamiques reprises de « Dynamic Tags » : liste des fonctions autorisées
 * et garde contre l'ancien plugin.
 *
 * Chaque test tourne dans son propre processus : les fonctions WordPress simulées
 * et la classe de l'ancien plugin ne gênent pas les autres tests.
 *
 * @runTestsInSeparateProcesses
 * @preserveGlobalState disabled
 */
class DynamicTagsTest extends TestCase {
	protected function setUp(): void {
		if ( ! defined( 'ABSPATH' ) ) {
			define( 'ABSPATH', __DIR__ . '/' );
		}
		if ( ! function_exists( 'add_action' ) ) { function add_action() {} }
		if ( ! function_exists( 'apply_filters' ) ) {
			function apply_filters( $hook, $value ) {
				return isset( $GLOBALS['on_test_filters'][ $hook ] ) ? call_user_func( $GLOBALS['on_test_filters'][ $hook ], $value ) : $value;
			}
		}
		require_once dirname( __DIR__ ) . '/includes/elementor/dynamic-tags/bootstrap.php';
	}

	protected function tearDown(): void {
		unset( $GLOBALS['on_test_filters'] );
	}

	public function test_allowed_callbacks_are_the_three_functions_used_by_the_site() {
		$this->assertSame(
			array( 'on_lien_ressources', 'on_magazine_title', 'on_url_ressources' ),
			on_dynamic_tags_allowed_callbacks()
		);
	}

	public function test_allowed_callbacks_can_be_extended_by_filter() {
		$GLOBALS['on_test_filters']['on_dynamic_tags_allowed_callbacks'] = function ( $list ) {
			$list[] = 'ma_fonction';
			return $list;
		};
		$this->assertContains( 'ma_fonction', on_dynamic_tags_allowed_callbacks() );
		$this->assertNotContains( 'system', on_dynamic_tags_allowed_callbacks() );
	}

	public function test_register_does_nothing_without_elementor_pro() {
		$manager = new class() {
			public $registered = array();
			public function register( $tag ) { $this->registered[] = $tag; }
		};
		on_dynamic_tags_register( $manager );
		$this->assertSame( array(), $manager->registered );
	}

	public function test_register_does_nothing_when_old_plugin_is_active() {
		$this->assertFalse( on_dynamic_tags_old_plugin_active() );
		eval( 'namespace DynamicTags\Lib { class DynamicTags {} }' );
		$this->assertTrue( on_dynamic_tags_old_plugin_active() );
		$manager = new class() {
			public $registered = array();
			public function register( $tag ) { $this->registered[] = $tag; }
		};
		on_dynamic_tags_register( $manager );
		$this->assertSame( array(), $manager->registered );
	}
}
