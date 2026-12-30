<?php
/** In-memory stand-ins for WordPress, WooCommerce and WooCommerce Subscriptions, for GratuiteProvisionResumeTest. */
$GLOBALS['fake_meta'] = array();
$GLOBALS['fake_orders'] = array();
$GLOBALS['fake_subscriptions'] = array();
$GLOBALS['fake_next_id'] = 1000;
$GLOBALS['fake_crash_at'] = '';
$GLOBALS['fake_accounts_created'] = 0;

function fake_crash( $where ) {
    if ( $GLOBALS['fake_crash_at'] === $where ) {
        throw new RuntimeException( $where );
    }
}

class WP_Error {
    public $code; public $message;
    public function __construct( $code = '', $message = '' ) { $this->code = $code; $this->message = $message; }
    public function get_error_message() { return $this->message; }
    public function get_error_code() { return $this->code; }
}
if ( ! function_exists( 'is_wp_error' ) ) { function is_wp_error( $v ) { return $v instanceof WP_Error; } }

class WC_Order_Item_Fee {
    public $name; public $amount; public $meta = array();
    public function set_name( $v ) { $this->name = $v; }
    public function set_amount( $v ) { $this->amount = $v; }
    public function set_total( $v ) {}
    public function set_tax_status( $v ) {}
    public function add_meta_data( $k, $v, $u = false ) { $this->meta[ $k ] = $v; }
}

class Fake_Order {
    public $id; public $items = array(); public $status = 'auto-draft'; public $meta = array();
    public function __construct() { $this->id = ++$GLOBALS['fake_next_id']; }
    public function get_id() { return $this->id; }
    public function has_status( $s ) { return $this->status === $s; }
    public function update_status( $s, $note = '' ) { $this->status = $s; }
    public function set_status( $s ) { $this->status = $s; }
    public function update_meta_data( $k, $v ) { $this->meta[ $k ] = $v; }
    public function delete_meta_data( $k ) { unset( $this->meta[ $k ] ); }
    public function add_product( $p, $q = 1 ) { $this->items[] = 'product'; }
    public function add_item( $i ) { $this->items[] = 'fee'; }
    public function remove_order_items() { $this->items = array(); }
    public function set_billing_first_name( $v ) {}
    public function set_billing_last_name( $v ) {}
    public function set_billing_email( $v ) {}
    public function calculate_totals( $t = true ) {}
    public function add_order_note( $n ) {}
    public function save() { fake_crash( 'order_save' ); }
}
class Fake_Subscription extends Fake_Order {
    public function save() { fake_crash( 'subscription_save' ); }
    public function update_dates( $d ) {}
}
class Fake_Variation { public function get_price() { return '25'; } }

if ( ! function_exists( 'wc_create_order' ) ) { function wc_create_order( $args = array() ) { $o = new Fake_Order(); $GLOBALS['fake_orders'][ $o->id ] = $o; return $o; } }
if ( ! function_exists( 'wc_get_order' ) ) { function wc_get_order( $id ) { return $GLOBALS['fake_orders'][ (int) $id ] ?? false; } }
if ( ! function_exists( 'wc_get_product' ) ) { function wc_get_product( $id ) { return new Fake_Variation(); } }
function wcs_create_subscription( $args ) {
    fake_crash( 'create_subscription' );
    $s = new Fake_Subscription();
    $s->parent = (int) $args['order_id'];
    $GLOBALS['fake_subscriptions'][ $s->id ] = $s;
    return $s;
}
if ( ! function_exists( 'wcs_get_subscription' ) ) { function wcs_get_subscription( $id ) { return $GLOBALS['fake_subscriptions'][ (int) $id ] ?? false; } }
function wcs_get_subscriptions_for_order( $order, $args = array() ) {
    return array_filter( $GLOBALS['fake_subscriptions'], static function ( $s ) use ( $order ) { return $s->parent === $order->get_id(); } );
}
if ( ! function_exists( 'wcs_copy_order_address' ) ) { function wcs_copy_order_address( $a, $b ) {} }

if ( ! function_exists( 'get_post_type' ) ) { function get_post_type( $id ) { return 'on_abon_autorisation'; } }
if ( ! function_exists( 'get_post_meta' ) ) { function get_post_meta( $id, $key, $single = false ) { return $GLOBALS['fake_meta'][ $id ][ $key ] ?? ''; } }
function update_post_meta( $id, $key, $value ) {
    if ( 'abonnement_id' === $key ) { fake_crash( 'before_record' ); }
    $GLOBALS['fake_meta'][ $id ][ $key ] = $value;
    return true;
}
if ( ! function_exists( 'delete_post_meta' ) ) { function delete_post_meta( $id, $key ) { unset( $GLOBALS['fake_meta'][ $id ][ $key ] ); return true; } }
function get_user_by( $field, $value ) {
    if ( $GLOBALS['fake_accounts_created'] ) { return (object) array( 'ID' => 55 ); }
    $GLOBALS['fake_accounts_created'] = 1;
    return false;
}
if ( ! function_exists( 'get_userdata' ) ) { function get_userdata( $id ) { return (object) array( 'ID' => $id, 'first_name' => 'A', 'last_name' => 'B', 'user_email' => 'x@example.org' ); } }
if ( ! function_exists( 'wc_create_new_customer' ) ) { function wc_create_new_customer( $email, $login, $pass ) { return 55; } }
if ( ! function_exists( 'update_user_meta' ) ) { function update_user_meta() {} }
if ( ! function_exists( 'wp_update_user' ) ) { function wp_update_user() {} }
if ( ! function_exists( 'username_exists' ) ) { function username_exists() { return false; } }
if ( ! function_exists( 'get_users' ) ) { function get_users() { return array(); } }
if ( ! function_exists( 'get_posts' ) ) { function get_posts() { return array(); } }
if ( ! function_exists( 'add_filter' ) ) { function add_filter() {} }
if ( ! function_exists( 'add_action' ) ) { function add_action() {} }
if ( ! function_exists( 'remove_filter' ) ) { function remove_filter() {} }
if ( ! function_exists( 'apply_filters' ) ) { function apply_filters( $tag, $value ) { return $value; } }
if ( ! function_exists( 'get_option' ) ) { function get_option( $name, $default = false ) { return $default; } }
if ( ! function_exists( 'switch_to_locale' ) ) { function switch_to_locale() { return false; } }

foreach ( array( 'settings', 'private-proof-storage', 'i18n', 'request-rules', 'subscription-rules', 'confirmation', 'subscription' ) as $f ) {
    require_once dirname( __DIR__ ) . '/includes/gratuite/' . $f . '.php';
}
