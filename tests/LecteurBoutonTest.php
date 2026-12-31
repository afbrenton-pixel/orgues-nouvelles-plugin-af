<?php

use PHPUnit\Framework\TestCase;

/**
 * Bouton d'ouverture du lecteur PDF en ligne : le texte du bouton est celui du réglage,
 * sans flèche « > » ajoutée par le code.
 */
class LecteurBoutonTest extends TestCase {
	public function test_open_button_text_has_no_added_arrow() {
		$code = file_get_contents( dirname( __DIR__ ) . '/includes/elementor/widgets/online-reader.php' );
		$this->assertSame( 1, preg_match( '/class="on-rd-open"(?:\?>|[^>])*?>(.*?)<\/button>/s', $code, $m ), 'bouton d\'ouverture introuvable' );
		// Le contenu capturé est bien le texte du bouton, pas la fin d'un attribut.
		$this->assertStringStartsWith( '<?php echo esc_html', ltrim( $m[1] ) );
		$this->assertStringNotContainsString( '&gt;', $m[1] );
		// Le texte du bouton est directement suivi de la fermeture de la balise.
		$this->assertMatchesRegularExpression( '/esc_html\(\$btn\); \?>$/', rtrim( $m[1] ) );
	}
}
