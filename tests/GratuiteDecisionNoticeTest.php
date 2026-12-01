<?php

use PHPUnit\Framework\TestCase;

if ( ! defined( 'ABSPATH' ) ) { define( 'ABSPATH', sys_get_temp_dir() . '/' ); }

if ( ! function_exists( '__' ) ) { function __( $v ) { return $v; } }
require_once dirname( __DIR__ ) . '/includes/gratuite/decision-notice.php';

class GratuiteDecisionNoticeTest extends TestCase {
    private function data() {
        return array( 'nom' => 'Dupont', 'prenom' => 'Léa', 'email' => 'lea@example.org', 'type_demande' => 'premiere', 'langue' => 'fr' );
    }

    public function test_accepted_notice_has_the_end_date_the_decider_and_the_mail_status() {
        $n    = on_gratuite_decision_notice_lines( 'accepted', $this->data(), array( 'end_date' => '1 décembre 2027' ), 'Anne-Françoise', true, 'https://x/f' );
        $text = implode( "\n", $n['lines'] );
        $this->assertSame( '[Gratuité -26 ans] Demande acceptée : DUPONT Léa', $n['subject'] );
        $this->assertStringContainsString( 'ACCEPTÉE', $text );
        $this->assertStringContainsString( 'jusqu\'au : 1 décembre 2027', $text );
        $this->assertStringContainsString( 'Décidé par : Anne-Françoise', $text );
        $this->assertStringContainsString( 'envoyé à la personne : oui', $text );
        $this->assertStringContainsString( 'https://x/f', $text );
    }

    public function test_refused_notice_has_the_reason_and_warns_when_the_mail_failed() {
        $n    = on_gratuite_decision_notice_lines( 'refused', $this->data(), array( 'reason' => 'Justificatif illisible' ), '', false, 'https://x/f' );
        $text = implode( "\n", $n['lines'] );
        $this->assertSame( '[Gratuité -26 ans] Demande refusée : DUPONT Léa', $n['subject'] );
        $this->assertStringContainsString( 'Motif : Justificatif illisible', $text );
        $this->assertStringContainsString( 'Décidé par : inconnu', $text );
        $this->assertStringContainsString( 'NON', $text );
    }
}
