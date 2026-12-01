<?php
/**
 * Free student subscription: "Justificatif" column in the list of requests.
 *
 * A link (opens in a new tab) to the proof of date of birth, so that several proofs can be opened from the list
 * without entering each request. It is the same protected link as the "Voir le justificatif" button of the request
 * (administrators only, personal one-time-key link, every opening is recorded), and it shows nothing once the
 * proof has been deleted. Admin Columns lists this column among the available ones.
 */

defined( 'ABSPATH' ) || exit;

/** Content of the cell. Pure. @param string $url Protected link, '' when no proof is kept. @param int $deleted Deletion timestamp, 0 if none. */
function on_gratuite_proof_column_html( $url, $deleted = 0 ) {
    if ( '' !== (string) $url ) {
        return '<a href="' . esc_url( $url ) . '" target="_blank" rel="noopener">' . esc_html__( 'Voir le justificatif', 'orgues-nouvelles' ) . '</a>';
    }
    return $deleted ? esc_html__( 'Supprimé', 'orgues-nouvelles' ) : '—';
}

function on_gratuite_add_proof_column( $columns ) {
    $columns['on_gratuite_justificatif'] = __( 'Justificatif', 'orgues-nouvelles' );
    return $columns;
}

function on_gratuite_render_proof_column( $column, $post_id ) {
    if ( 'on_gratuite_justificatif' !== $column ) {
        return;
    }
    $url = '';
    if ( current_user_can( on_gratuite_capability() ) && on_gratuite_proof_path( $post_id ) ) {
        $url = wp_nonce_url( admin_url( 'admin-post.php?action=on_gratuite_voir_justificatif&post_id=' . (int) $post_id ), 'on_gratuite_voir_' . (int) $post_id );
    }
    echo on_gratuite_proof_column_html( $url, (int) get_post_meta( $post_id, ON_GRATUITE_META_DELETED, true ) ); // phpcs:ignore WordPress.Security.EscapeOutput -- built and escaped above.
}

add_action( 'init', static function () {
    $type = on_gratuite_post_type();
    add_filter( "manage_{$type}_posts_columns", 'on_gratuite_add_proof_column' );
    add_action( "manage_{$type}_posts_custom_column", 'on_gratuite_render_proof_column', 10, 2 );
} );
