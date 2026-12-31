<?php
if (!defined('ABSPATH')) {
    exit;
}

use Elementor\Controls_Manager;
use ElementorPro\Modules\DynamicTags\Module;

/**
 * Balises dédiées aux trois fonctions que le site appelait par « Custom Callback ».
 * Elles remplacent ces appels : pas de nom de fonction à saisir dans Elementor.
 */

/**
 * « Lien de la ressource » : champ Pods « lien » s'il est rempli, sinon adresse de la page.
 * Remplace Custom Callback + on_lien_ressources.
 */
class ON_Dynamic_Tag_Lien_Ressources extends \Elementor\Core\DynamicTags\Tag
{
    public function get_name()
    {
        return 'on-lien-ressources';
    }

    public function get_title()
    {
        return __('Lien de la ressource', 'orgues-nouvelles');
    }

    public function get_group()
    {
        return [Module::SITE_GROUP];
    }

    public function get_categories()
    {
        return [Module::TEXT_CATEGORY, Module::URL_CATEGORY];
    }

    protected function register_controls()
    {
    }

    public function render()
    {
        if (!function_exists('on_lien_ressources')) {
            return;
        }
        echo wp_kses_post((string) on_lien_ressources());
    }
}

/**
 * « Titre du numéro » : « Orgues Nouvelles n°74 », « CD n°74 » ou « Cahier de Partitions n°74 ».
 * Remplace Custom Callback + on_magazine_title.
 */
class ON_Dynamic_Tag_Magazine_Title extends \Elementor\Core\DynamicTags\Tag
{
    public function get_name()
    {
        return 'on-magazine-title';
    }

    public function get_title()
    {
        return __('Titre du numéro', 'orgues-nouvelles');
    }

    public function get_group()
    {
        return [Module::SITE_GROUP];
    }

    public function get_categories()
    {
        return [Module::TEXT_CATEGORY];
    }

    protected function register_controls()
    {
    }

    public function render()
    {
        if (!function_exists('on_magazine_title')) {
            return;
        }
        echo wp_kses_post((string) on_magazine_title());
    }
}

/**
 * « Adresse avec la recherche » : ajoute à une adresse les paramètres de recherche en cours
 * (numero, page, s, id, post_type). Remplace Custom Callback + on_url_ressources.
 */
class ON_Dynamic_Tag_Url_Ressources extends \Elementor\Core\DynamicTags\Tag
{
    public function get_name()
    {
        return 'on-url-ressources';
    }

    public function get_title()
    {
        return __('Adresse avec la recherche', 'orgues-nouvelles');
    }

    public function get_group()
    {
        return [Module::SITE_GROUP];
    }

    public function get_categories()
    {
        return [Module::TEXT_CATEGORY, Module::URL_CATEGORY];
    }

    public function get_panel_template_setting_key()
    {
        return 'url';
    }

    protected function register_controls()
    {
        $this->add_control('url', [
            'label' => __('Adresse', 'orgues-nouvelles'),
            'type' => Controls_Manager::TEXT,
            'dynamic' => ['active' => true],
        ]);
    }

    public function render()
    {
        if (!function_exists('on_url_ressources')) {
            return;
        }
        $url = (string) $this->get_settings_for_display('url');
        echo wp_kses_post((string) on_url_ressources($url));
    }
}
