<?php

use PHPUnit\Framework\TestCase;

if ( ! defined( 'ABSPATH' ) ) { define( 'ABSPATH', sys_get_temp_dir() . '/' ); }
if ( ! function_exists( 'add_action' ) ) {
    function add_action() {}
}

if ( ! function_exists( 'get_userdata' ) ) {
    function get_userdata( $id ) {
        return $GLOBALS['on_test_users'][ (int) $id ] ?? false;
    }
}
if ( ! function_exists( 'mb_strtoupper' ) ) {
    function mb_strtoupper( $s ) { return strtoupper( $s ); }
}

require_once __DIR__ . '/gratuite-i18n-stubs.php';
require_once dirname( __DIR__ ) . '/includes/gratuite/i18n.php';
require_once dirname( __DIR__ ) . '/includes/gratuite/requester-notice.php';

class GratuiteRequesterNoticeTest extends TestCase {
    public function test_the_requester_is_told_when_the_request_is_for_another_person() {
        $d = array( 'pour_autre' => '1', 'demandeur_id' => '12', 'email' => 'fils@example.org' );
        $this->assertTrue( on_gratuite_requester_notice_applies( $d, 'parent@example.org' ) );
    }

    public function test_nobody_is_told_for_a_request_made_by_the_person_herself() {
        $this->assertFalse( on_gratuite_requester_notice_applies( array( 'pour_autre' => '0', 'demandeur_id' => '12', 'email' => 'a@example.org' ), 'parent@example.org' ) );
        $this->assertFalse( on_gratuite_requester_notice_applies( array( 'pour_autre' => '1', 'demandeur_id' => '0', 'email' => 'a@example.org' ), 'parent@example.org' ) );
    }

    public function test_nobody_is_told_when_the_requester_account_has_no_address() {
        $d = array( 'pour_autre' => '1', 'demandeur_id' => '12', 'email' => 'a@example.org' );
        $this->assertFalse( on_gratuite_requester_notice_applies( $d, '' ) );
    }

    public function test_the_same_address_typed_in_another_case_is_not_another_person() {
        $d = array( 'pour_autre' => '1', 'demandeur_id' => '12', 'email' => ' Parent@Example.org ' );
        $this->assertFalse( on_gratuite_requester_notice_applies( $d, 'parent@example.org' ) );
    }

    public function test_french_mail_shows_the_address_the_delay_and_how_to_try_again() {
        $m = on_gratuite_requester_notice_mail( 'fr', 'Claire', 'Luc', 'Luc DUPONT', 'luc@example.org', 7, 'https://example.org/formulaire/' );
        $this->assertStringContainsString( 'Luc', $m['subject'] );
        $this->assertStringContainsString( 'Bonjour Claire,', $m['body'] );
        $this->assertStringContainsString( 'Luc DUPONT', $m['body'] );
        $this->assertStringContainsString( "luc@example.org", $m['body'] );
        $this->assertStringContainsString( 'dans les 7 jours', $m['body'] );
        $this->assertStringContainsString( 'courriers indésirables', $m['body'] );
        $this->assertStringContainsString( 'refaites alors une demande', $m['body'] );
        $this->assertStringContainsString( 'https://example.org/formulaire/', $m['body'] );
    }

    public function test_english_mail_is_translated_in_every_part() {
        $m = on_gratuite_requester_notice_mail( 'en', 'Claire', 'Luc', 'Luc DUPONT', 'luc@example.org', 7, 'https://example.org/form/' );
        $this->assertStringContainsString( 'Luc', $m['subject'] );
        foreach ( array( 'Bonjour', 'Vous venez', 'courriers', 'refaites', 'Bien cordialement', 'demande' ) as $french ) {
            $this->assertStringNotContainsString( $french, $m['subject'] . $m['body'], "French text left: $french" );
        }
        $this->assertStringContainsString( 'Hello Claire,', $m['body'] );
        $this->assertStringContainsString( 'luc@example.org', $m['body'] );
        $this->assertStringContainsString( 'https://example.org/form/', $m['body'] );
        $this->assertStringContainsString( '7 days', $m['body'] );
    }

    public function test_the_mail_never_talks_about_the_proof_document_content() {
        $m = on_gratuite_requester_notice_mail( 'fr', 'Claire', 'Luc', 'Luc DUPONT', 'luc@example.org', 7, 'https://example.org/f/' );
        $this->assertStringNotContainsString( 'date de naissance', $m['body'] );
    }

    private function user( $email, $first = '', $display = 'Parent' ) {
        return (object) array( 'user_email' => $email, 'first_name' => $first, 'display_name' => $display );
    }

    public function test_requester_of_gives_the_account_the_decision_e_mail_and_the_notice_share() {
        $GLOBALS['on_test_users'] = array( 12 => $this->user( 'parent@example.org', 'Claire' ), 13 => $this->user( 'x@example.org', '', 'Nom affiché' ) );
        $d = array( 'pour_autre' => '1', 'demandeur_id' => '12', 'email' => 'fils@example.org' );
        $r = on_gratuite_requester_of( $d );
        $this->assertSame( 'parent@example.org', $r['email'] );
        $this->assertSame( 'Claire', $r['first_name'] );
        $d['demandeur_id'] = '13';
        $this->assertSame( 'Nom affiché', on_gratuite_requester_of( $d )['first_name'] );
    }

    public function test_requester_of_is_null_when_nobody_must_be_told() {
        $GLOBALS['on_test_users'] = array( 12 => $this->user( 'parent@example.org', 'Claire' ) );
        $this->assertNull( on_gratuite_requester_of( array( 'pour_autre' => '0', 'demandeur_id' => '12', 'email' => 'a@example.org' ) ) );
        $this->assertNull( on_gratuite_requester_of( array( 'pour_autre' => '1', 'demandeur_id' => '99', 'email' => 'a@example.org' ) ) );
        $this->assertNull( on_gratuite_requester_of( array( 'pour_autre' => '1', 'demandeur_id' => '12', 'email' => ' PARENT@example.org ' ) ) );
    }

    public function test_person_name_is_first_name_and_upper_case_last_name() {
        $this->assertSame( 'Lola VERDIER', on_gratuite_person_name( array( 'prenom' => 'Lola', 'nom' => 'Verdier' ) ) );
    }
}
