<?php
/**
 * Fonctions WordPress simulées, partagées par les tests qui ne chargent pas WordPress.
 * Chaque fonction n'est déclarée que si elle n'existe pas déjà.
 */

if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', sys_get_temp_dir() . '/' );
}
if ( ! function_exists( '__' ) ) {
	function __( $text, $domain = 'default' ) { return $text; }
}
if ( ! function_exists( '_e' ) ) {
	function _e( $text, $domain = 'default' ) { echo $text; }
}
if ( ! function_exists( 'esc_html' ) ) {
	function esc_html( $text ) { return htmlspecialchars( (string) $text, ENT_QUOTES, 'UTF-8' ); }
}
if ( ! function_exists( 'esc_attr' ) ) {
	function esc_attr( $text ) { return htmlspecialchars( (string) $text, ENT_QUOTES, 'UTF-8' ); }
}
if ( ! function_exists( 'absint' ) ) {
	function absint( $value ) { return abs( (int) $value ); }
}
if ( ! function_exists( 'add_action' ) ) {
	function add_action() {}
}
if ( ! function_exists( 'add_filter' ) ) {
	function add_filter( $hook, $callback, $priority = 10, $args = 1 ) {
		$GLOBALS['on_test_wp_filters'][ $hook ][ $priority ][] = $callback;
		return true;
	}
}
if ( ! function_exists( 'remove_filter' ) ) {
	function remove_filter( $hook, $callback, $priority = 10 ) {
		foreach ( $GLOBALS['on_test_wp_filters'][ $hook ][ $priority ] ?? array() as $index => $registered ) {
			if ( $registered === $callback ) {
				unset( $GLOBALS['on_test_wp_filters'][ $hook ][ $priority ][ $index ] );
			}
		}
		return true;
	}
}
if ( ! function_exists( 'esc_url' ) ) {
	function esc_url( $url ) { return htmlspecialchars( (string) $url, ENT_QUOTES, 'UTF-8' ); }
}
if ( ! function_exists( 'apply_filters' ) ) {
	/** Appelle les filtres posés par add_filter(). */
	function apply_filters( $hook, $value ) {
		$args = func_get_args();
		array_shift( $args );
		$registered = $GLOBALS['on_test_wp_filters'][ $hook ] ?? array();
		ksort( $registered );
		foreach ( $registered as $callbacks ) {
			foreach ( $callbacks as $callback ) {
				$args[0] = $value = call_user_func_array( $callback, $args );
			}
		}
		return $value;
	}
}
if ( ! function_exists( 'sanitize_key' ) ) {
	function sanitize_key( $key ) { return preg_replace( '/[^a-z0-9_\-]/', '', strtolower( (string) $key ) ); }
}
if ( ! function_exists( 'current_time' ) ) {
	function current_time( $type, $gmt = 0 ) { return 'timestamp' === $type ? time() : gmdate( 'Y-m-d H:i:s' ); }
}
