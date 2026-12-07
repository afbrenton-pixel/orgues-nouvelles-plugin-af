<?php
/**
 * Pages « Voir en ligne » (archives) d'AcyMailing : balise viewport.
 *
 * AcyMailing envoie ces pages sans en-tête HTML, donc sans la balise
 * <meta name="viewport">. Sur téléphone, le navigateur affiche alors la page
 * à une largeur d'ordinateur (environ 980 px) et les règles « mobile » de la
 * newsletter (une colonne) ne se déclenchent jamais. Cette balise est ajoutée
 * uniquement sur les adresses d'archive (page=acymailing_front, ctrl=archive,
 * task=view), anciennes et futures newsletters comprises, en français comme
 * en anglais.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Indique si les paramètres d'adresse correspondent à une archive AcyMailing.
 *
 * @param array $params Paramètres de l'adresse (en général $_GET).
 */
function on_acymailing_archive_is_request( array $params ): bool {
	$value = static function ( string $key ) use ( $params ): string {
		return isset( $params[ $key ] ) && is_string( $params[ $key ] ) ? $params[ $key ] : '';
	};

	return 'acymailing_front' === $value( 'page' )
		&& 'archive' === $value( 'ctrl' )
		&& 'view' === $value( 'task' );
}

/**
 * Écrit la balise viewport tout au début de la page d'archive.
 */
function on_acymailing_archive_print_viewport(): void {
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- simple lecture de l'adresse, rien n'est modifié.
	if ( ! on_acymailing_archive_is_request( $_GET ) ) {
		return;
	}
	echo '<meta name="viewport" content="width=device-width, initial-scale=1">' . "\n";
}

// Priorité 1 : avant qu'AcyMailing n'écrive la page d'archive et ne l'arrête.
add_action( 'init', 'on_acymailing_archive_print_viewport', 1 );
