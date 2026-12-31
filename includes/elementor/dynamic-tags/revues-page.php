<?php
if (!defined('ABSPATH')) {
    exit;
}

use ElementorPro\Modules\DynamicTags\Module;

/**
 * Balise « Page du numéro » : sur un produit revue, l'adresse de la page de ce numéro
 * (lien de la couverture dans la grille). Vide si cette page n'existe pas.
 */
class ON_Dynamic_Tag_Revues_Page extends \Elementor\Core\DynamicTags\Data_Tag
{
    public function get_name()
    {
        return 'on-revues-page-numero';
    }

    public function get_title()
    {
        return __('Page du numéro', 'orgues-nouvelles');
    }

    public function get_group()
    {
        return [Module::SITE_GROUP];
    }

    public function get_categories()
    {
        return [Module::URL_CATEGORY];
    }

    protected function register_controls()
    {
    }

    public function get_value(array $options = [])
    {
        $id = get_the_ID();
        return esc_url_raw(on_revues_grille_url_page(get_post_meta($id, 'numero', true), on_revues_grille_langue($id)));
    }
}
