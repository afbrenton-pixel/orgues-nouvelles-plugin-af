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
 * Grille des revues : reconnaissance du numéro dans le nom d'un produit.
 */
class RevuesGrilleTest extends TestCase {
	public function names() {
		return array(
			'papier'                  => array( 'Orgues Nouvelles n°74', 'Orgues Nouvelles n°', 74 ),
			'numéro à un chiffre'     => array( 'Orgues Nouvelles n°7', 'Orgues Nouvelles n°', 7 ),
			'numérique'               => array( 'ONED74', 'ONED', 74 ),
			'zéros devant'            => array( 'ONED074', 'ONED', 74 ),
			'casse ignorée'           => array( 'oned9', 'ONED', 9 ),
			'cahier'                  => array( 'CahPart73', 'CahPart', 73 ),
			'anglais : numérique'     => array( 'Orgues-Nouvelles 74 Download', 'Orgues-Nouvelles', 74 ),
			'anglais : cahier'        => array( 'Orgues Nouvelles Music Booklet 74', 'Orgues Nouvelles Music Booklet', 74 ),
			'ONEDA n\'est pas ONED'   => array( 'ONEDA74', 'ONED', 0 ),
			'autre produit'           => array( 'Calendrier 2027', 'ONED', 0 ),
			'début de nom vide'       => array( 'ONED74', '', 0 ),
		);
	}

	/**
	 * @dataProvider names
	 */
	public function test_numero_du_nom( $name, $prefix, $expected ) {
		$this->assertSame( $expected, on_revues_grille_numero_du_nom( $name, $prefix ) );
	}

	/**
	 * Le type se lit sur le produit (téléchargeable / virtuel), jamais dans son nom.
	 */
	public function test_numerique_se_lit_sur_le_produit() {
		$produit = function ( $telechargeable, $virtuel ) {
			return new class( $telechargeable, $virtuel ) {
				private $d;
				private $v;
				public function __construct( $d, $v ) {
					$this->d = $d;
					$this->v = $v;
				}
				public function is_downloadable() {
					return $this->d;
				}
				public function is_virtual() {
					return $this->v;
				}
			};
		};
		$this->assertFalse( on_revues_grille_est_numerique( $produit( false, false ) ), 'papier : produit physique' );
		$this->assertTrue( on_revues_grille_est_numerique( $produit( true, true ) ), 'numérique téléchargeable' );
		$this->assertTrue( on_revues_grille_est_numerique( $produit( false, true ) ), 'virtuel' );
	}
}
