<?php

use PHPUnit\Framework\TestCase;

if ( ! defined( 'ABSPATH' ) ) { define( 'ABSPATH', sys_get_temp_dir() . '/' ); }
if ( ! function_exists( 'apply_filters' ) ) {
    function apply_filters( $tag, $value ) { return $GLOBALS['on_gratuite_test_filters'][ $tag ] ?? $value; }
}
if ( ! function_exists( 'add_action' ) ) { function add_action() {} }
if ( ! function_exists( 'wp_date' ) ) {
    function wp_date( $format, $timestamp = null ) { return gmdate( $format, $timestamp ); }
}

require_once __DIR__ . '/gratuite-i18n-stubs.php';
require_once dirname( __DIR__ ) . '/includes/gratuite/settings.php';
require_once dirname( __DIR__ ) . '/includes/gratuite/i18n.php';
require_once dirname( __DIR__ ) . '/includes/gratuite/request-rules.php';
require_once dirname( __DIR__ ) . '/includes/gratuite/period-elementor.php';

class GratuitePeriodElementorTest extends TestCase {
    protected function setUp(): void {
        unset( $GLOBALS['on_gratuite_test_filters']['on_gratuite_settings'] );
    }

    protected function tearDown(): void {
        unset( $GLOBALS['on_gratuite_test_filters']['on_gratuite_settings'] ); // Settings are global to the whole test run.
    }

    private function dates( $start, $end ) {
        $GLOBALS['on_gratuite_test_filters']['on_gratuite_settings'] = array_merge( on_gratuite_settings(), array( 'promo_start' => $start, 'promo_end' => $end ) );
    }

    public function test_the_condition_is_or_is_not_one_of_the_states() {
        $this->assertTrue( on_gratuite_period_condition_matches( 'open', 'open', 'is' ) );
        $this->assertFalse( on_gratuite_period_condition_matches( 'closed', 'open', 'is' ) );
        $this->assertTrue( on_gratuite_period_condition_matches( 'closed', 'open', 'is_not' ) );
        $this->assertFalse( on_gratuite_period_condition_matches( 'open', 'open', 'is_not' ) );
        $this->assertTrue( on_gratuite_period_condition_matches( 'not_yet', 'not_yet', 'is' ) );
    }

    public function test_the_state_follows_the_dates_of_the_settings_page() {
        $this->dates( '2020-01-01', '2020-02-01' );
        $this->assertSame( 'closed', on_gratuite_period_state() );
        $this->dates( '2999-01-01', '2999-02-01' );
        $this->assertSame( 'not_yet', on_gratuite_period_state() );
    }

    public function test_the_date_label_comes_from_the_settings_and_is_empty_when_not_set() {
        $this->dates( '2026-12-01', '2027-03-31' );
        $this->assertSame( '31 March 2027', on_gratuite_period_date_label( 'end' ) );
        $this->assertSame( '1 December 2026', on_gratuite_period_date_label( 'start' ) );
        $this->dates( '', '' );
        $this->assertSame( '', on_gratuite_period_date_label( 'end' ) );
    }
}
