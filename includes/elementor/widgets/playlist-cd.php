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

    protected function register_controls()
    {
        $this->start_controls_section('on_playlist_cd', array('label' => __('Pistes du CD', 'orgues-nouvelles')));
        $this->add_control('contenu', array(
            'label'   => __('Contenu', 'orgues-nouvelles'),
            'type'    => \Elementor\Controls_Manager::SELECT,
            'default' => 'lecteur',
            'options' => array(
                'lecteur' => __('Lecteur', 'orgues-nouvelles'),
                'verso'   => __('Verso de la jaquette', 'orgues-nouvelles'),
                'details' => __('Détails des pistes', 'orgues-nouvelles'),
                'cahier'  => __('Sommaire du cahier de partitions', 'orgues-nouvelles'),
            ),
        ));
        $this->end_controls_section();
    }

    protected function render()
    {
        if ($this->get_settings_for_display('contenu') === 'verso') {
            echo on_playlist_cd_verso_html(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- adresses échappées, image produite par WordPress.
            return;
        }
        if ($this->get_settings_for_display('contenu') === 'cahier') {
            echo on_playlist_cd_cahier_sommaire_html(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- texte filtré par wp_kses_post.
            return;
        }
        if ($this->get_settings_for_display('contenu') === 'details') {
            echo on_playlist_cd_details_html(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- texte filtré par wp_kses_post().
            return;
        }
        $html = on_playlist_cd_html();
        if ($html === '' && \Elementor\Plugin::$instance->editor->is_edit_mode()) {
            $html = '<p class="on-playlist-cd-vide">' . esc_html__('Aucun lecteur à afficher : la page n\'a pas de CD relié (champ « page_cd »), ou la page du CD n\'est pas publiée, ou elle n\'a pas de playlist.', 'orgues-nouvelles') . '</p>';
        }
        echo $html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- HTML produit par on_playlist_cd_html() et le lecteur Cue.
    }
}
