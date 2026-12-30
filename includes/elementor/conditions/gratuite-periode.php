<?php
/**
 * Condition d'affichage Elementor Pro « Offre gratuité -26 ans » : l'offre est ouverte, pas encore ouverte ou terminée.
 * Chargé uniquement par on_gratuite_register_period_condition() quand Elementor Pro est actif.
 */

if (!defined('ABSPATH')) {
    exit;
}

use Elementor\Controls_Manager;
use ElementorPro\Modules\DisplayConditions\Conditions\Base\Condition_Base;

class ON_Condition_Gratuite_Periode extends Condition_Base
{
    public function get_name()
    {
        return 'on_gratuite_periode';
    }

    public function get_label()
    {
        return __('Offre gratuité -26 ans', 'orgues-nouvelles');
    }

    public function get_group()
    {
        return 'orgues_nouvelles';
    }

    public function get_options()
    {
        $this->add_control('comparator', array(
            'type' => Controls_Manager::SELECT,
            'options' => array(
                'is' => __('Est', 'orgues-nouvelles'),
                'is_not' => __("N'est pas", 'orgues-nouvelles'),
            ),
            'default' => 'is',
        ));

        $this->add_control('etat', array(
            'type' => Controls_Manager::SELECT,
            'label' => __('Offre', 'orgues-nouvelles'),
            'options' => array(
                'open' => __('ouverte', 'orgues-nouvelles'),
                'not_yet' => __('pas encore ouverte', 'orgues-nouvelles'),
                'closed' => __('terminée', 'orgues-nouvelles'),
            ),
            'default' => 'open',
        ));
    }

    /**
     * @param array $args Valeurs des contrôles (comparator, etat).
     * @return bool
     */
    public function check($args): bool
    {
        if (!is_array($args)) {
            return true;
        }
        return on_gratuite_period_condition_matches(
            on_gratuite_period_state(),
            isset($args['etat']) ? $args['etat'] : 'open',
            isset($args['comparator']) ? $args['comparator'] : 'is'
        );
    }
}
