<?php

use PHPUnit\Framework\TestCase;

if ( ! defined( 'ABSPATH' ) ) { define( 'ABSPATH', sys_get_temp_dir() . '/' ); }
if ( ! function_exists( 'esc_url' ) ) { function esc_url( $v ) { return htmlspecialchars( (string) $v, ENT_QUOTES ); } }
if ( ! function_exists( 'esc_html__' ) ) { function esc_html__( $v ) { return htmlspecialchars( (string) $v, ENT_QUOTES ); } }
if ( ! function_exists( 'add_action' ) ) { function add_action() {} }
require_once dirname( __DIR__ ) . '/includes/gratuite/proof-column.php';

class GratuiteProofColumnTest extends TestCase {
    public function test_link_opens_in_a_new_tab() {
        $html = on_gratuite_proof_column_html( 'https://x/wp-admin/admin-post.php?a=1&b=2' );
        $this->assertStringContainsString( 'target="_blank"', $html );
        $this->assertStringContainsString( 'rel="noopener"', $html );
        $this->assertStringContainsString( 'a=1&amp;b=2', $html );
    }

    public function test_deleted_proof_shows_no_link() {
        $this->assertSame( 'Supprimé', on_gratuite_proof_column_html( '', 1700000000 ) );
        $this->assertStringNotContainsString( '<a', on_gratuite_proof_column_html( '', 0 ) );
    }
}
