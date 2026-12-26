<?php
/**
 * Free student subscription: the promotional period on the form page, with Elementor's own tools.
 *
 * - Display condition "Offre gratuité -26 ans" (group "Orgues Nouvelles"): the offer is open / not open yet / over.
 *   It is put on the form widget (shown only while the offer is open) and on one text widget per case.
 * - Dynamic tag "Date de l'offre gratuité -26 ans" (group Site): prints the start or the end date of the offer, from the
 *   settings page, in the language of the page. The text before and after the date is typed in the widget (Elementor's
 *   "Before" and "After" fields), in each language page: nothing to translate here.
 * The form already refuses a request out of period on the server: this is only what the visitor sees.
 */
defined( 'ABSPATH' ) || exit;

/** State of the offer today: 'open', 'not_yet' or 'closed' (dates of the settings page, site time zone). */
function on_gratuite_period_state() {
    $s = on_gratuite_settings();
    return on_gratuite_promo_state( (string) ( $s['promo_start'] ?? '' ), (string) ( $s['promo_end'] ?? '' ), on_gratuite_today() );
}

/** Does the offer match the condition ("is" / "is not" one of the states)? */
function on_gratuite_period_condition_matches( $state, $wanted, $comparator ) {
    $match = (string) $state === (string) $wanted;
    return 'is_not' === $comparator ? ! $match : $match;
}

/**
 * Date of the offer as a text, in the language of the page (same format as the acceptance e-mail: 9 November 2026).
 *
 * @param string $which 'start' or 'end'.
 * @return string '' when the date is not set.
 */
function on_gratuite_period_date_label( $which ) {
    $s    = on_gratuite_settings();
    $date = on_gratuite_parse_date( (string) ( 'start' === $which ? ( $s['promo_start'] ?? '' ) : ( $s['promo_end'] ?? '' ) ) );
    if ( ! $date ) {
        return '';
    }
    return wp_date( __( 'j F Y', 'orgues-nouvelles' ), $date->setTime( 12, 0 )->getTimestamp() );
}

/** Registers the display condition (Elementor Pro): the class extends one of Elementor Pro, its file is loaded only here. */
function on_gratuite_register_period_condition( $conditions_manager ) {
    if ( ! class_exists( '\\ElementorPro\\Modules\\DisplayConditions\\Conditions\\Base\\Condition_Base' ) ) {
        return;
    }
    require_once dirname( __DIR__ ) . '/elementor/conditions/gratuite-periode.php';
    $conditions_manager->register_condition_instance( new \ON_Condition_Gratuite_Periode() );
}
add_action( 'elementor/display_conditions/register', 'on_gratuite_register_period_condition' );

/** Registers the dynamic tag. */
function on_gratuite_register_period_tag( $dynamic_tags ) {
    if ( ! class_exists( '\\ElementorPro\\Modules\\DynamicTags\\Module' ) || ! class_exists( '\\Elementor\\Core\\DynamicTags\\Tag' ) ) {
        return;
    }
    require_once dirname( __DIR__ ) . '/elementor/dynamic-tags/gratuite-date.php';
    $dynamic_tags->register( new \ON_Dynamic_Tag_Gratuite_Date() );
}
add_action( 'elementor/dynamic_tags/register', 'on_gratuite_register_period_tag' );
