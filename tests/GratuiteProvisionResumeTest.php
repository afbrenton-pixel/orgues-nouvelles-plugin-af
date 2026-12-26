<?php
/**
 * Acceptance is idempotent: interrupted at any step, the next call resumes the work and creates nothing twice.
 * WooCommerce and WooCommerce Subscriptions are replaced by small in-memory fakes (separate process: the fakes
 * define global functions that other tests must not see).
 *
 * @runTestsInSeparateProcesses
 * @preserveGlobalState disabled
 */

use PHPUnit\Framework\TestCase;

class GratuiteProvisionResumeTest extends TestCase {
    public static function setUpBeforeClass(): void {
        if ( ! defined( 'ABSPATH' ) ) { define( 'ABSPATH', sys_get_temp_dir() . '/' ); }
    }

    private function load_fakes() {
        if ( ! defined( 'ABSPATH' ) ) { define( 'ABSPATH', sys_get_temp_dir() . '/' ); }
        require_once __DIR__ . '/gratuite-provision-fakes.php';
    }

    /** Runs provision() once with a crash at $crash_at, then again without crash, and checks nothing is doubled. */
    private function check( $crash_at ) {
        $this->load_fakes();
        $GLOBALS['fake_meta'][99] = array( 'statut' => 'en_attente', 'prenom' => 'Lola', 'nom' => 'Verdier', 'email' => 'lola@example.org', 'langue' => 'fr', 'pour_autre' => '0', 'demandeur_id' => '0', 'date_naissance' => '2008-01-01', 'type_demande' => 'premiere', 'age_demande' => '18' );
        $GLOBALS['fake_crash_at'] = $crash_at;
        if ( $crash_at ) {
            try {
                on_gratuite_provision( 99 );
                $this->fail( 'The fake crash did not happen: ' . $crash_at );
            } catch ( RuntimeException $e ) {
                $this->assertSame( $crash_at, $e->getMessage() );
            }
            $this->assertEmpty( $GLOBALS['fake_meta'][99]['abonnement_id'] ?? 0, 'An interrupted creation is never recorded as finished.' );
        }
        $GLOBALS['fake_crash_at'] = '';
        $r = on_gratuite_provision( 99 );
        $this->assertIsArray( $r, is_wp_error( $r ) ? $r->get_error_message() : '' );

        $this->assertCount( 1, $GLOBALS['fake_orders'], 'One order only.' );
        $this->assertCount( 1, $GLOBALS['fake_subscriptions'], 'One subscription only.' );
        $order = reset( $GLOBALS['fake_orders'] );
        $sub   = reset( $GLOBALS['fake_subscriptions'] );
        $this->assertCount( 2, $order->items, 'Order: the product and the free line, once each.' );
        $this->assertCount( 2, $sub->items, 'Subscription: the product and the free line, once each.' );
        $this->assertSame( $sub->get_id(), (int) $GLOBALS['fake_meta'][99]['abonnement_id'] );
        $this->assertSame( $order->get_id(), (int) $GLOBALS['fake_meta'][99]['commande_id'] );
        $this->assertSame( 1, $GLOBALS['fake_accounts_created'] ?? 0, 'One account only.' );
        $this->assertSame( array( 'rien' ), array( 'rien' ) );
        // Finished: a third call leaves everything alone.
        $again = on_gratuite_provision( 99 );
        $this->assertTrue( is_wp_error( $again ) );
        $this->assertCount( 1, $GLOBALS['fake_orders'] );
    }

    public function test_without_interruption() {
        $this->check( '' );
    }

    public function test_interrupted_while_the_order_is_built() {
        $this->check( 'order_save' );
    }

    public function test_interrupted_right_after_the_order() {
        $this->check( 'create_subscription' );
    }

    public function test_interrupted_while_the_subscription_is_built() {
        $this->check( 'subscription_save' );
    }

    public function test_interrupted_before_the_subscription_is_recorded_as_finished() {
        $this->check( 'before_record' );
    }
}
