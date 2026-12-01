<?php
/**
 * Free student subscription: e-mail to the team when a request is accepted or refused.
 *
 * The decision e-mail goes to the person; the team (notify_email setting) is told too, so that colleagues know
 * a request has been dealt with, by whom, and whether the person's e-mail could be sent.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Subject and lines of the e-mail to the team. Pure: never contains the proof or a link to it.
 *
 * @param string $kind        'accepted' or 'refused'.
 * @param array  $d           Request data (on_gratuite_request_data()).
 * @param array  $extra       'end_date' (accepted, readable date) or 'reason' (refused).
 * @param string $decider     Name of the administrator who decided.
 * @param bool   $mail_sent   Whether the e-mail to the person was handed to the mailer.
 * @param string $fiche_url   Link to the request in the administration.
 * @return array { subject, lines }
 */
function on_gratuite_decision_notice_lines( $kind, array $d, array $extra, $decider, $mail_sent, $fiche_url ) {
    $accepted = 'accepted' === $kind;
    $name     = mb_strtoupper( (string) $d['nom'] ) . ' ' . $d['prenom'];
    $subject  = sprintf( '[Gratuité -26 ans] Demande %s : %s', $accepted ? 'acceptée' : 'refusée', $name );

    $lines = array(
        $accepted ? 'Une demande de gratuité a été ACCEPTÉE.' : 'Une demande de gratuité a été REFUSÉE.',
        '',
        'Nom : ' . $name,
        'E-mail : ' . $d['email'],
        'Type : ' . ( 'renouvellement' === ( $d['type_demande'] ?? '' ) ? 'renouvellement annuel' : 'première demande' ),
        'Langue : ' . ( 'en' === ( $d['langue'] ?? '' ) ? __( 'anglais', 'orgues-nouvelles' ) : __( 'français', 'orgues-nouvelles' ) ),
    );
    if ( $accepted && ! empty( $extra['end_date'] ) ) {
        $lines[] = 'Abonnement offert jusqu\'au : ' . $extra['end_date'];
    }
    if ( ! $accepted && ! empty( $extra['reason'] ) ) {
        $lines[] = 'Motif : ' . $extra['reason'];
    }
    $lines[] = 'Décidé par : ' . ( '' !== (string) $decider ? $decider : 'inconnu' );
    $lines[] = $mail_sent
        ? 'E-mail envoyé à la personne : oui.'
        : 'E-mail envoyé à la personne : NON, il n\'a pas pu partir (à vérifier dans WooCommerce > Réglages > E-mails).';
    $lines[] = '';
    $lines[] = 'Fiche : ' . $fiche_url;

    return array( 'subject' => $subject, 'lines' => $lines );
}

/**
 * Tell the team about a decision. Called after the decision is applied and the order e-mails are no longer held back.
 * A failure here never changes the decision. @return bool
 */
function on_gratuite_notify_team_decision( $kind, $post_id, array $extra, $user_id, $mail_sent ) {
    $to = on_gratuite_settings()['notify_email'];
    if ( ! is_email( $to ) ) {
        return false;
    }
    $user   = get_userdata( (int) $user_id );
    $notice = on_gratuite_decision_notice_lines(
        $kind,
        on_gratuite_request_data( $post_id ),
        $extra,
        $user ? $user->display_name : '',
        (bool) $mail_sent,
        admin_url( 'post.php?post=' . (int) $post_id . '&action=edit' )
    );
    return (bool) wp_mail( $to, $notice['subject'], implode( "\n", $notice['lines'] ), array( 'Content-Type: text/plain; charset=UTF-8' ) );
}
