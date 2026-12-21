<?php
/**
 * Condition d'affichage Elementor Pro « Abonnés Magazine ».
 *
 * Remplace à terme la section « Abonnés Magazines » de l'onglet Avancé.
 * Chargé uniquement par on_register_condition_abonnes_magazine() quand Elementor Pro est actif.
 */

if (!defined('ABSPATH')) {
    exit;
}

use Elementor\Controls_Manager;
use ElementorPro\Modules\DisplayConditions\Conditions\Base\Condition_Base;

class ON_Condition_Abonnes_Magazine extends Condition_Base
{
    public function get_name()
    {
        return 'on_abonnes_magazine';
    }

    public function get_label()
    {
        return __('Abonnés Magazine', 'orgues-nouvelles');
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

        $this->add_control('formules', array(
            'type' => Controls_Manager::SELECT2,
            'label' => __('Formules', 'orgues-nouvelles'),
            'options' => function_exists('get_membership_plans_options') ? get_membership_plans_options() : array(),
            'multiple' => true,
            'label_block' => true,
            'default' => array(),
        ));
    }

    /**
     * Vrai quand l'abonné respecte la condition. Sans numéro sur la page, on affiche (comme l'ancienne section).
     *
     * @param array $args Valeurs des contrôles (comparator, formules).
     * @return bool
     */
    public function check($args): bool
    {
        if (!is_array($args)) {
            return true;
        }
        $autorise = on_magazine_acces_autorise(isset($args['formules']) ? $args['formules'] : array());
        if ($autorise === null) {
            return true;
        }
        return on_condition_abonnes_resultat(isset($args['comparator']) ? $args['comparator'] : 'is', $autorise);
    }
}
