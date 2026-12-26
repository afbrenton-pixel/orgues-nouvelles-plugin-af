<?php
if (!defined('ABSPATH')) {
    exit;
}

use Elementor\Controls_Manager;
use ElementorPro\Modules\DynamicTags\Module;

/**
 * Balise « Date de l'offre gratuité -26 ans » : date de début ou de fin de l'offre (page de réglages), dans la langue
 * de la page. Le texte avant et après se saisit dans les champs « Avant » et « Après » de la balise.
 */
class ON_Dynamic_Tag_Gratuite_Date extends \Elementor\Core\DynamicTags\Tag
{
    public function get_name()
    {
        return 'on-gratuite-date';
    }

    public function get_title()
    {
        return __("Date de l'offre gratuité -26 ans", 'orgues-nouvelles');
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
        $this->add_control('quand', [
            'label' => __('Date', 'orgues-nouvelles'),
            'type' => Controls_Manager::SELECT,
            'options' => [
                'start' => __("Début de l'offre", 'orgues-nouvelles'),
                'end' => __("Fin de l'offre", 'orgues-nouvelles'),
            ],
            'default' => 'end',
        ]);
    }

    public function render()
    {
        if (!function_exists('on_gratuite_period_date_label')) {
            return;
        }
        $quand = 'start' === $this->get_settings('quand') ? 'start' : 'end';
        echo esc_html(on_gratuite_period_date_label($quand));
    }
}
