<?php

use PHPUnit\Framework\TestCase;

/**
 * Règles de la condition d'affichage Elementor « Cookie ».
 *
 * @runTestsInSeparateProcesses
 * @preserveGlobalState disabled
 */
class ConditionCookieTest extends TestCase {

	protected function setUp(): void {
		// Stubs et fichier testé chargés dans le processus du test, pour ne pas gêner les autres fichiers de test.
		if ( ! defined( 'ABSPATH' ) ) { define( 'ABSPATH', sys_get_temp_dir() . '/' ); }
		if ( ! function_exists( '__' ) ) { function __( $text, $domain = 'default' ) { return $text; } }
		if ( ! function_exists( 'add_action' ) ) { function add_action() {} }
		require_once dirname( __DIR__ ) . '/includes/elementor/conditions/cookie.php';
		$_COOKIE = array();
	}

	public function test_exists_and_not_exists() {
		$this->assertTrue( on_condition_cookie_compare( 'exists', 'x', '' ) );
		$this->assertFalse( on_condition_cookie_compare( 'exists', null, '' ) );
		$this->assertTrue( on_condition_cookie_compare( 'not_exists', null, '' ) );
		$this->assertFalse( on_condition_cookie_compare( 'not_exists', 'x', '' ) );
	}

	public function test_exists_is_true_for_an_empty_cookie() {
		$this->assertTrue( on_condition_cookie_compare( 'exists', '', '' ) );
	}

	public function test_is_and_is_not() {
		$this->assertTrue( on_condition_cookie_compare( 'is', 'oui', 'oui' ) );
		$this->assertFalse( on_condition_cookie_compare( 'is', 'non', 'oui' ) );
		$this->assertFalse( on_condition_cookie_compare( 'is', null, 'oui' ) );
		$this->assertTrue( on_condition_cookie_compare( 'is_not', 'non', 'oui' ) );
		$this->assertTrue( on_condition_cookie_compare( 'is_not', null, 'oui' ) );
		$this->assertFalse( on_condition_cookie_compare( 'is_not', 'oui', 'oui' ) );
	}

	public function test_contains_and_not_contain() {
		$this->assertTrue( on_condition_cookie_compare( 'contains', 'a,b,c', 'b' ) );
		$this->assertFalse( on_condition_cookie_compare( 'contains', 'a,c', 'b' ) );
		$this->assertFalse( on_condition_cookie_compare( 'contains', null, 'b' ) );
		$this->assertTrue( on_condition_cookie_compare( 'not_contain', 'a,c', 'b' ) );
		$this->assertTrue( on_condition_cookie_compare( 'not_contain', null, 'b' ) );
		$this->assertFalse( on_condition_cookie_compare( 'not_contain', 'a,b', 'b' ) );
	}

	public function test_unknown_operator_is_false() {
		$this->assertFalse( on_condition_cookie_compare( 'bizarre', 'x', 'x' ) );
	}

	public function test_value_is_read_from_request_cookies() {
		$_COOKIE['cookie_ok'] = 'oui';
		$this->assertSame( 'oui', on_condition_cookie_valeur( 'cookie_ok' ) );
		$this->assertNull( on_condition_cookie_valeur( 'absent' ) );
		$this->assertNull( on_condition_cookie_valeur( '  ' ) );
	}

	public function test_array_cookie_is_ignored() {
		$_COOKIE['liste'] = array( 'a' );
		$this->assertNull( on_condition_cookie_valeur( 'liste' ) );
	}
}
