<?php
/**
 * Free student subscription: request made from another account ("parent").
 *
 * - The person who is logged in and files a request for someone else gets an e-mail at once, with the address the
 *   confirmation link was sent to (a typing error there would leave the request unconfirmed, and nobody would know).
 * - The fiche shows who made the request (metabox "Demande faite par un autre compte").
 *
 * The requester is stored in the field `demandeur_id` since the first version (user ID); nothing new is stored.
 */
defined( 'ABSPATH' ) || exit;

/**
 * Whether the requester must be told that the request was filed.
 *
 * @param array  $d               Request data { email, pour_autre, demandeur_id }.
 * @param string $requester_email Address of the requester's account ('' when the account no longer exists).
 */
function on_gratuite_requester_notice_applies( array $d, $requester_email ) {
    if ( empty( $d['pour_autre'] ) || empty( $d['demandeur_id'] ) || '' === (string) $requester_email ) {
        return false;
    }
    // A request typed with the requester's own address is not "for another person".
    return strtolower( trim( (string) $requester_email ) ) !== strtolower( trim( (string) ( $d['email'] ?? '' ) ) );
}

/** "Prénom NOM" of the person the request is for. */
function on_gratuite_person_name( array $d ) {
    return trim( $d['prenom'] . ' ' . mb_strtoupper( $d['nom'], 'UTF-8' ) );
}

/**
 * The account that filed this request for another person, or null (request made by the person herself, no requester,
 * account deleted, or the same address). Used by the acceptance e-mail, by the e-mail sent at request time and by the fiche.
 *
 * @return array|null { user: WP_User, email, first_name }
 */
function on_gratuite_requester_of( array $d ) {
    if ( empty( $d['pour_autre'] ) || empty( $d['demandeur_id'] ) ) {
        return null;
    }
    $user = get_userdata( (int) $d['demandeur_id'] );
    if ( ! $user || ! on_gratuite_requester_notice_applies( $d, $user->user_email ) ) {
        return null;
    }
    return array( 'user' => $user, 'email' => $user->user_email, 'first_name' => $user->first_name ?: $user->display_name );
}

/**
 * Text of the e-mail to the requester, in the language of the request.
 *
 * @param string $lang            'fr' or 'en'.
 * @param string $requester_first First name of the requester (or their display name).
 * @param string $first_name      First name of the beneficiary.
 * @param string $full_name       "Prénom NOM" of the beneficiary.
 * @param string $email           Address the confirmation link was sent to.
 * @param int    $days            Days during which the link is valid.
 * @param string $form_url        Page of the form.
 * @return array { subject, body }
 */
function on_gratuite_requester_notice_mail( $lang, $requester_first, $first_name, $full_name, $email, $days, $form_url ) {
    return on_gratuite_in_lang( $lang, static function () use ( $requester_first, $first_name, $full_name, $email, $days, $form_url ) {
        /* translators: %s: first name of the person the request was made for. */
        $subject = sprintf( __( 'Orgues Nouvelles : demande d\'abonnement gratuit déposée pour %s', 'orgues-nouvelles' ), $first_name );
        /* translators: %s: first name of the requester. */
        $body = sprintf( __( 'Bonjour %s,', 'orgues-nouvelles' ), $requester_first ) . "\n\n"
            /* translators: %s: full name of the person the request was made for. */
            . sprintf( __( 'Vous venez de déposer, depuis votre compte, une demande d\'abonnement numérique gratuit à Orgues Nouvelles (offre pour les jeunes jusqu\'à 26 ans) pour %s.', 'orgues-nouvelles' ), $full_name ) . "\n\n"
            /* translators: %s: address the confirmation link was sent to. */
            . sprintf( __( 'Un e-mail de confirmation vient d\'être envoyé à l\'adresse suivante : %s', 'orgues-nouvelles' ), $email ) . "\n\n"
            /* translators: %d: number of days. */
            . sprintf( __( 'Cette personne doit cliquer sur le lien qu\'il contient dans les %d jours, sans quoi la demande et le document envoyé seront supprimés. Pensez à lui dire de vérifier ses courriers indésirables (spam).', 'orgues-nouvelles' ), (int) $days ) . "\n\n"
            . __( 'Si cette adresse contient une erreur, la personne ne recevra pas le message : refaites alors une demande depuis le formulaire, en corrigeant l\'adresse :', 'orgues-nouvelles' ) . "\n"
            . $form_url . "\n\n"
            . __( 'Si vous n\'êtes pas à l\'origine de cette demande, ignorez simplement ce message.', 'orgues-nouvelles' ) . "\n\n"
            . __( 'Bien cordialement,', 'orgues-nouvelles' ) . "\n"
            . 'Orgues Nouvelles';
        return array( 'subject' => $subject, 'body' => $body );
    } );
}

/**
 * Tell the requester that the request was filed. Never blocks the request: a failure is simply ignored.
 *
 * @return bool Whether an e-mail was handed to wp_mail().
 */
function on_gratuite_send_requester_notice( $post_id, array $d ) {
    $requester = on_gratuite_requester_of( $d );
    if ( ! $requester ) {
        return false;
    }
    $mail = on_gratuite_requester_notice_mail(
        $d['langue'],
        $requester['first_name'],
        $d['prenom'],
        on_gratuite_person_name( $d ),
        $d['email'],
        (int) on_gratuite_settings()['confirm_days'],
        on_gratuite_form_url( $d['langue'] )
    );
    return (bool) wp_mail( $requester['email'], $mail['subject'], $mail['body'], array( 'Content-Type: text/plain; charset=UTF-8' ) );
}

/**
 * Block of the "Compte et abonnement" box of the fiche: who made the request, when it was made for another person.
 * (Printed by on_gratuite_render_subscription_metabox(): there is no second box.)
 */
function on_gratuite_render_requester_block( $post_id ) {
    if ( ! get_post_meta( $post_id, 'pour_autre', true ) ) {
        return;
    }
    $id        = (int) get_post_meta( $post_id, 'demandeur_id', true );
    $requester = $id ? get_userdata( $id ) : false;
    echo '<hr><p><strong>' . esc_html__( 'Demande faite par un autre compte', 'orgues-nouvelles' ) . '</strong></p>';
    if ( ! $requester ) {
        printf( '<p>%s</p>', esc_html( sprintf( __( 'Compte du demandeur introuvable (n° %d).', 'orgues-nouvelles' ), $id ) ) );
        return;
    }
    printf( '<p>%s</p>', esc_html( trim( $requester->first_name . ' ' . $requester->last_name ) ?: $requester->display_name ) );
    printf( '<p><a href="%s">%s</a></p>', esc_url( 'mailto:' . $requester->user_email ), esc_html( $requester->user_email ) );
    printf( '<p><a href="%s">%s</a></p>', esc_url( get_edit_user_link( $id ) ), esc_html( sprintf( __( 'Compte n° %d', 'orgues-nouvelles' ), $id ) ) );
    // Only useful while the person has not confirmed: afterwards the request moves on by itself.
    if ( 'a_confirmer' === (string) get_post_meta( $post_id, 'statut', true ) ) {
        echo '<p class="description">' . esc_html__( 'À recontacter si la personne ne confirme pas sa demande.', 'orgues-nouvelles' ) . '</p>';
    }
}
