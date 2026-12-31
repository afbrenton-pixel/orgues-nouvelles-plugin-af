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
 * Page du CD publiée reliée à la page du numéro par le champ « page_cd », ou 0.
 *
 * @param int $page_id Page du numéro ; 0 : la page affichée.
 * @return int
 */
function on_playlist_cd_id($page_id = 0)
{
    $page_id = $page_id ? (int) $page_id : (int) get_the_ID();
    if (!$page_id || !function_exists('pods_field')) {
        return 0;
    }
    $cd_id = on_playlist_cd_value_to_id(pods_field(get_post_type($page_id), $page_id, 'page_cd', true));
    return ($cd_id && get_post_status($cd_id) === 'publish') ? $cd_id : 0;
}

/**
 * Verso de la jaquette du CD (champ « image_sommaire » de la page du CD), cliquable pour
 * l'agrandir.
 *
 * @param int $page_id Page du numéro ; 0 : la page affichée.
 * @return string '' sans CD ou sans image.
 */
function on_playlist_cd_verso_html($page_id = 0)
{
    $cd_id = on_playlist_cd_id($page_id);
    if (!$cd_id) {
        return '';
    }
    $image = on_playlist_cd_value_to_id(pods_field(get_post_type($cd_id), $cd_id, 'image_sommaire', true));
    $full = $image ? wp_get_attachment_url($image) : '';
    return $full ? '<a class="on-playlist-cd-verso" href="' . esc_url($full) . '">' . wp_get_attachment_image($image, 'large') . '</a>' : '';
}

/**
 * « Détails des pistes » : le texte de la page du CD, replié par défaut.
 *
 * @param int $page_id Page du numéro ; 0 : la page affichée.
 * @return string '' sans CD ou sans texte.
 */
function on_playlist_cd_details_html($page_id = 0)
{
    $cd_id = on_playlist_cd_id($page_id);
    $texte = $cd_id ? trim((string) get_post_field('post_content', $cd_id)) : '';
    if ($texte === '') {
        return '';
    }
    return '<details class="on-playlist-details"><summary><strong>' . esc_html__('Détails des pistes', 'orgues-nouvelles') . '</strong></summary>'
        . wpautop(wp_kses_post($texte)) . '</details>';
}

/**
 * Page du cahier de partitions reliée à la page d'un numéro (champ « page_partitions »).
 *
 * @param int $page_id Page du numéro ; 0 : la page affichée.
 * @return int 0 sans cahier relié.
 */
function on_playlist_cd_cahier_id($page_id = 0)
{
    $page_id = $page_id ? (int) $page_id : (int) get_the_ID();
    if (!$page_id || !function_exists('pods_field')) {
        return 0;
    }
    return on_playlist_cd_value_to_id(pods_field(get_post_type($page_id), $page_id, 'page_partitions', true));
}

/**
 * Sommaire du cahier de partitions sur la page du numéro : le texte de la page du cahier
 * (champ « page_partitions »), replié par défaut.
 *
 * @param int $page_id Page du numéro ; 0 : la page affichée.
 * @return string '' sans cahier relié ou sans texte.
 */
function on_playlist_cd_cahier_sommaire_html($page_id = 0)
{
    $page_id = $page_id ? (int) $page_id : (int) get_the_ID();
    if (!$page_id || !function_exists('pods_field')) {
        return '';
    }
    $cahier = on_playlist_cd_cahier_id($page_id);
    $texte = $cahier ? trim((string) get_post_field('post_content', $cahier)) : '';
    if ($texte === '') {
        return '';
    }
    return '<details class="on-playlist-details"><summary><strong>' . esc_html__('Sommaire du cahier', 'orgues-nouvelles') . '</strong></summary>'
        . wpautop(wp_kses_post($texte)) . '</details>';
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
    $cd_id = on_playlist_cd_id($page_id);
    if (!$cd_id || !shortcode_exists('cue')) {
        return '';
    }
    $playlist_id = on_playlist_cd_value_to_id(pods_field(get_post_type($cd_id), $cd_id, 'playlist', true));
    if (!$playlist_id) {
        return '';
    }
    return '<div class="on-playlist-cd">' . do_shortcode('[cue id="' . $playlist_id . '"]') . '</div>';
}
