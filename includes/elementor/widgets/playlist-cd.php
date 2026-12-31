<?php
/**
 * Élément Elementor « Pistes du CD ».
 *
 * Affiche, sur la page d'un numéro, le lecteur de pistes du CD relié par le champ Pods
 * « page_cd » (voir includes/frontend/playlist-cd.php). Dans l'éditeur Elementor, le
 * lecteur du numéro prévisualisé s'affiche ; sans CD à afficher, une note le dit
 * (dans l'éditeur seulement : sur le site, l'élément n'affiche rien).
 *
 * Voir docs/playlist-cd.md.
 */

if (!defined('ABSPATH')) {
    exit;
}

use Elementor\Widget_Base;

class ON_Playlist_CD extends Widget_Base
{
    public function get_name()
    {
        return 'playlist-cd';
    }

    public function get_title()
    {
        return __('Pistes du CD', 'orgues-nouvelles');
    }

    public function get_icon()
    {
        return 'eicon-play';
    }

    public function get_categories()
    {
        return array('general');
    }

    public function get_keywords()
    {
        return array('cd', 'pistes', 'playlist', 'audio', 'lecteur', 'numéro');
    }

    protected function render()
    {
        $html = on_playlist_cd_html();
        if ($html === '' && \Elementor\Plugin::$instance->editor->is_edit_mode()) {
            $html = '<p class="on-playlist-cd-vide">' . esc_html__('Aucun lecteur à afficher : la page n\'a pas de CD relié (champ « page_cd »), ou la page du CD n\'est pas publiée, ou elle n\'a pas de playlist.', 'orgues-nouvelles') . '</p>';
        }
        echo $html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- HTML produit par on_playlist_cd_html() et le lecteur Cue.
    }
}
