<?php

use PHPUnit\Framework\TestCase;

if ( ! defined( 'ABSPATH' ) ) { define( 'ABSPATH', sys_get_temp_dir() . '/' ); }
if ( ! function_exists( 'add_action' ) ) { function add_action() {} }

require_once dirname( __DIR__ ) . '/includes/acymailing/archive-viewport.php';

class AcymailingArchiveViewportTest extends TestCase {
	public function test_archive_page_is_recognised_in_both_languages() {
		$fr = array( 'page' => 'acymailing_front', 'ctrl' => 'archive', 'task' => 'view', 'id' => '90', 'noheader' => '1' );
		$en = array( 'page' => 'acymailing_front', 'ctrl' => 'archive', 'task' => 'view', 'id' => '91', 'userid' => '22334-CLE', 'language' => 'en-GB' );
		$this->assertTrue( on_acymailing_archive_is_request( $fr ) );
		$this->assertTrue( on_acymailing_archive_is_request( $en ) );
	}

	public function test_other_pages_are_left_alone() {
		$this->assertFalse( on_acymailing_archive_is_request( array() ) );
		$this->assertFalse( on_acymailing_archive_is_request( array( 'page' => 'acymailing_front', 'ctrl' => 'archive' ) ) );
		$this->assertFalse( on_acymailing_archive_is_request( array( 'page' => 'acymailing_front', 'ctrl' => 'frontusers', 'task' => 'unsubscribe' ) ) );
		$this->assertFalse( on_acymailing_archive_is_request( array( 'page' => 'autre', 'ctrl' => 'archive', 'task' => 'view' ) ) );
		$this->assertFalse( on_acymailing_archive_is_request( array( 'page' => array( 'acymailing_front' ), 'ctrl' => 'archive', 'task' => 'view' ) ) );
	}

	public function test_viewport_tag_is_printed_only_on_archive_pages() {
		$_GET = array( 'page' => 'acymailing_front', 'ctrl' => 'archive', 'task' => 'view', 'id' => '90' );
		ob_start();
		on_acymailing_archive_print_viewport();
		$this->assertStringContainsString( 'name="viewport"', ob_get_clean() );

		$_GET = array( 'page' => 'acymailing_front', 'ctrl' => 'frontusers' );
		ob_start();
		on_acymailing_archive_print_viewport();
		$this->assertSame( '', ob_get_clean() );
		$_GET = array();
	}
}
