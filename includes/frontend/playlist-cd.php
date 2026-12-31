<?php
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Lecteur des pistes du CD d'un numéro, sur la page du numéro (élément Elementor
 * « Pistes du CD », voir includes/elementor/widgets/playlist-cd.php).
 *
 * La page du numéro est reliée à la page du CD par le champ Pods « page_cd ». La page du CD
 * porte la playlist dans son champ Pods « playlist », que lit le lecteur Cue. L'élément
 * reprend cette playlist avec le même lecteur que la page du CD.
 *
 * Voir docs/playlist-cd.md.
 */

/**
 * Identifiant d'un contenu relié par un champ Pods, quelle que soit la forme de la valeur
 * (nombre, tableau avec « ID », objet, liste de contenus : on prend le premier).
 *
 * @param mixed $value Valeur renvoyée par pods_field().
 * @return int Identifiant, ou 0 si le champ est vide.
 */
function on_playlist_cd_value_to_id($value)
{
    if (is_object($value)) {
        $value = isset($value->ID) ? $value->ID : 0;
    } elseif (is_array($value)) {
        $value = isset($value['ID']) ? $value['ID'] : reset($value);
        if (is_array($value) || is_object($value)) {
            return on_playlist_cd_value_to_id($value);
        }
    }
    return is_numeric($value) ? (int) $value : 0;
}

/**
 * Lecteur de pistes du CD relié à la page du numéro, ou '' s'il n'y a rien à afficher
 * (pas de CD relié, CD non publié, pas de playlist, ou Cue absent).
 *
 * @param int $page_id Page du numéro ; 0 : la page affichée (ou prévisualisée dans l'éditeur).
 * @return string
 */
function on_playlist_cd_html($page_id = 0)
{
    $page_id = $page_id ? (int) $page_id : (int) get_the_ID();
    if (!$page_id || !function_exists('pods_field') || !shortcode_exists('cue')) {
        return '';
    }
    $cd_id = on_playlist_cd_value_to_id(pods_field(get_post_type($page_id), $page_id, 'page_cd', true));
    if (!$cd_id || get_post_status($cd_id) !== 'publish') {
        return '';
    }
    $playlist_id = on_playlist_cd_value_to_id(pods_field(get_post_type($cd_id), $cd_id, 'playlist', true));
    if (!$playlist_id) {
        return '';
    }
    return '<div class="on-playlist-cd">' . do_shortcode('[cue id="' . $playlist_id . '"]') . '</div>';
}
