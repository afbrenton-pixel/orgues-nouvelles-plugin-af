<?php
/**
 * Classe de la condition d'affichage Elementor Pro « Cookie ».
 * Chargé uniquement par on_register_condition_cookie() quand Elementor Pro est actif.
 */

if (!defined('ABSPATH')) {
    exit;
}

use Elementor\Controls_Manager;
use ElementorPro\Modules\DisplayConditions\Conditions\Base\Condition_Base;

class ON_Condition_Cookie extends Condition_Base
{
    public function get_name()
    {
        return 'on_cookie';
    }

    public function get_label()
    {
        return __('Cookie', 'orgues-nouvelles');
    }

    public function get_group()
    {
        return 'orgues_nouvelles';
    }

    public function get_options()
    {
        $this->add_control('nom', array(
            'type' => Controls_Manager::TEXT,
            'label' => __('Nom du cookie', 'orgues-nouvelles'),
            'label_block' => true,
        ));

        $this->add_control('comparator', array(
            'type' => Controls_Manager::SELECT,
            'options' => on_condition_cookie_operateurs(),
            'default' => 'is',
        ));

        $this->add_control('valeur', array(
            'type' => Controls_Manager::TEXT,
            'label' => __('Valeur', 'orgues-nouvelles'),
            'label_block' => true,
            'condition' => array(
                'comparator!' => array('exists', 'not_exists'),
            ),
        ));
    }

    /**
     * @param array $args Valeurs des contrôles (nom, comparator, valeur).
     * @return bool
     */
    public function check($args): bool
    {
        if (!is_array($args)) {
            return true;
        }
        $nom = isset($args['nom']) ? $args['nom'] : '';
        // Sans nom de cookie, la condition ne filtre rien.
        if (trim((string) $nom) === '') {
            return true;
        }
        return on_condition_cookie_compare(
            isset($args['comparator']) ? $args['comparator'] : 'is',
            on_condition_cookie_valeur($nom),
            isset($args['valeur']) ? $args['valeur'] : ''
        );
    }
}
