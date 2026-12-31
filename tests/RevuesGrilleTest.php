<?php

use PHPUnit\Framework\TestCase;

if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}
if ( ! class_exists( '\Elementor\Widget_Base' ) ) {
	eval( 'namespace Elementor { class Widget_Base {} class Controls_Manager {} class Group_Control_Border {} class Group_Control_Typography {} }' );
}
require_once dirname( __DIR__ ) . '/includes/elementor/widgets/revues-grille.php';

/**
 * Grille des revues : rattachement par les champs numero et type_magazine.
 */
class RevuesGrilleTest extends TestCase {
	private function produit( $numero, $type, $achetable = true, $nom = '' ) {
		return new class( $numero, $type, $achetable, $nom ) {
			private $meta;
			private $achetable;
			public $nom;
			public function __construct( $numero, $type, $achetable, $nom ) {
				$this->meta      = array( 'numero' => $numero, 'type_magazine' => $type );
				$this->achetable = $achetable;
				$this->nom       = $nom;
			}
			public function get_meta( $cle ) {
				return $this->meta[ $cle ];
			}
			public function is_purchasable() {
				return $this->achetable;
			}
		};
	}

	public function test_regroupe_par_numero_et_type_du_plus_recent_au_plus_ancien() {
		$papier = $this->produit( '72', 'papier' );
		$cahier = $this->produit( '73', 'cahier' );
		$numeros = on_revues_grille_grouper( array( $papier, $cahier ) );
		$this->assertSame( array( 73, 72 ), array_keys( $numeros ) );
		$this->assertSame( $papier, $numeros[72]['papier'] );
		$this->assertSame( $cahier, $numeros[73]['cahier'] );
		$this->assertNull( $numeros[73]['papier'] );
	}

	public function test_le_premier_produit_garde_la_place() {
		$a = $this->produit( '69', 'numerique', true, 'ONED69' );
		$b = $this->produit( '69', 'numerique', true, 'ancien' );
		$this->assertSame( $a, on_revues_grille_grouper( array( $a, $b ) )[69]['numerique'] );
	}

	public function test_ignore_les_produits_incomplets_ou_non_achetables() {
		$this->assertSame( array(), on_revues_grille_grouper( array(
			$this->produit( '', 'papier' ),
			$this->produit( '70', '' ),
			$this->produit( '70', 'autre' ),
			$this->produit( '70', 'papier', false ),
		) ) );
	}

	public function test_produit_principal() {
		$n = array( 'papier' => null, 'numerique' => 'N', 'cahier' => 'C' );
		$this->assertSame( 'N', on_revues_grille_principal( $n ) );
	}

	public function test_pas_de_page_pour_les_anciens_numeros() {
		$this->assertSame( 59, on_revues_grille_page_min() );
		$this->assertSame( '', on_revues_grille_url_page( 58 ) );
		$this->assertSame( '', on_revues_grille_url_page( '' ) );
	}
}
