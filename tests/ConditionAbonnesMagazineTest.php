<?php

use PHPUnit\Framework\TestCase;

/** Pod simulé : renvoie les listes de numéros de l'utilisateur. */
class ON_Test_Pod {
	private $type;
	private $id;
	public function __construct( $type, $id ) { $this->type = $type; $this->id = $id; }
	public function get_field( $name ) {
		if ( 'user' === $this->type ) {
			$ids = $GLOBALS['on_test_user_fields'][ $name ] ?? array();
			return array_map( function ( $numero ) { return array( 'ID' => $numero ); }, $ids );
		}
		return $this->id; // Pour un magazine, l'ID de test est son numéro.
	}
}

/**
 * Règle partagée par l'ancienne section « Abonnés Magazines » et la condition d'affichage Elementor.
 *
 * @runTestsInSeparateProcesses
 * @preserveGlobalState disabled
 */
class ConditionAbonnesMagazineTest extends TestCase {

	/**
	 * Déclare les fonctions simulées et charge le fichier testé. Fait dans le processus du test
	 * (et non à la collecte) pour ne pas gêner les autres fichiers de test.
	 */
	private function load_code() {
		if ( ! defined( 'ABSPATH' ) ) { define( 'ABSPATH', sys_get_temp_dir() . '/' ); }
		if ( ! function_exists( '__' ) ) { function __( $text, $domain = 'default' ) { return $text; } }
		if ( ! function_exists( 'add_action' ) ) { function add_action() {} }
		if ( ! function_exists( 'add_filter' ) ) { function add_filter() {} }
		if ( ! function_exists( 'get_current_user_id' ) ) { function get_current_user_id() { return 7; } }
		if ( ! function_exists( 'pods_field' ) ) {
			function pods_field( $name, $single = false ) { return $GLOBALS['on_test_pods'][ $name ] ?? ''; }
		}
		if ( ! function_exists( 'pods' ) ) {
			function pods( $type, $id ) { return new ON_Test_Pod( $type, $id ); }
		}
		require_once dirname( __DIR__ ) . '/includes/core/orgues-nouvelles.php';
		require_once dirname( __DIR__ ) . '/includes/products/restrict-magazines.php';
	}

	protected function setUp(): void {
		$this->load_code();
		$GLOBALS['on_test_pods']        = array();
		$GLOBALS['on_test_user_fields'] = array();
	}

	public function test_access_is_unknown_without_issue_number() {
		$this->assertNull( on_magazine_acces_autorise( array( 'on' ) ) );
	}

	public function test_access_is_granted_when_issue_is_in_user_list() {
		$GLOBALS['on_test_pods']['numero']           = 71;
		$GLOBALS['on_test_user_fields']['magazines'] = array( 70, 71 );
		$this->assertTrue( on_magazine_acces_autorise( array( 'on' ) ) );
	}

	public function test_access_is_refused_when_issue_is_missing() {
		$GLOBALS['on_test_pods']['numero']           = 72;
		$GLOBALS['on_test_user_fields']['magazines'] = array( 70, 71 );
		$this->assertFalse( on_magazine_acces_autorise( array( 'on' ) ) );
	}

	public function test_selected_formula_limits_the_issues_counted() {
		$GLOBALS['on_test_pods']['numero']           = 71;
		$GLOBALS['on_test_user_fields']['magazines'] = array( 71 );
		$this->assertFalse( on_magazine_acces_autorise( array( 'oneda' ) ) );
		$GLOBALS['on_test_user_fields']['journals'] = array( 71 );
		$this->assertTrue( on_magazine_acces_autorise( array( 'oneda' ) ) );
	}

	public function test_empty_selection_means_every_formula() {
		$GLOBALS['on_test_pods']['numero']          = 71;
		$GLOBALS['on_test_user_fields']['journals'] = array( 71 );
		$this->assertTrue( on_magazine_acces_autorise( '' ) );
		$this->assertTrue( on_magazine_acces_autorise( array() ) );
	}

	public function test_comparator_is_and_is_not() {
		$this->assertTrue( on_condition_abonnes_resultat( 'is', true ) );
		$this->assertFalse( on_condition_abonnes_resultat( 'is', false ) );
		$this->assertFalse( on_condition_abonnes_resultat( 'is_not', true ) );
		$this->assertTrue( on_condition_abonnes_resultat( 'is_not', false ) );
	}
}
