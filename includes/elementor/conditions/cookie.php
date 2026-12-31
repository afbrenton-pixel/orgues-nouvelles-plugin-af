<?php
/**
 * Condition d'affichage Elementor Pro « Cookie » : teste un cookie du visiteur
 * (par exemple l'acceptation du bandeau de cookies).
 *
 * Ce fichier porte la règle de comparaison et l'enregistrement. La classe, qui étend une
 * classe d'Elementor Pro, est dans cookie-condition.php et n'est chargée qu'à l'enregistrement.
 */

if (!defined('ABSPATH')) {
    exit;
}

if (!function_exists('on_condition_cookie_operateurs')) {
    /**
     * Opérateurs proposés, avec leur libellé.
     *
     * @return array Clé de l'opérateur => libellé.
     */
    function on_condition_cookie_operateurs()
    {
        return array(
            'is' => __('Est', 'orgues-nouvelles'),
            'is_not' => __("N'est pas", 'orgues-nouvelles'),
            'contains' => __('Contient', 'orgues-nouvelles'),
            'not_contain' => __('Ne contient pas', 'orgues-nouvelles'),
            'exists' => __('Existe', 'orgues-nouvelles'),
            'not_exists' => __("N'existe pas", 'orgues-nouvelles'),
        );
    }
}

if (!function_exists('on_condition_cookie_compare')) {
    /**
     * Compare le cookie du visiteur à la valeur attendue.
     *
     * @param string      $operateur Clé d'opérateur (voir on_condition_cookie_operateurs()).
     * @param string|null $actuelle  Valeur du cookie, ou null s'il n'existe pas.
     * @param string      $attendue  Valeur saisie dans la condition.
     * @return bool
     */
    function on_condition_cookie_compare($operateur, $actuelle, $attendue)
    {
        $existe = $actuelle !== null;
        $actuelle = (string) $actuelle;
        $attendue = (string) $attendue;
        switch ($operateur) {
            case 'exists':
                return $existe;
            case 'not_exists':
                return !$existe;
            case 'is':
                return $existe && $actuelle === $attendue;
            case 'is_not':
                return !$existe || $actuelle !== $attendue;
            case 'contains':
                return $existe && $attendue !== '' && strpos($actuelle, $attendue) !== false;
            case 'not_contain':
                return !$existe || $attendue === '' || strpos($actuelle, $attendue) === false;
        }
        return false;
    }
}

if (!function_exists('on_condition_cookie_valeur')) {
    /**
     * Valeur du cookie envoyé par le visiteur, ou null s'il est absent.
     *
     * @param string $nom Nom du cookie.
     * @return string|null
     */
    function on_condition_cookie_valeur($nom)
    {
        $nom = trim((string) $nom);
        if ($nom === '' || !isset($_COOKIE[$nom]) || !is_string($_COOKIE[$nom])) {
            return null;
        }
        $valeur = $_COOKIE[$nom];
        return function_exists('wp_unslash') ? wp_unslash($valeur) : $valeur;
    }
}

if (!function_exists('on_register_condition_cookie')) {
    /**
     * Enregistre la condition quand Elementor Pro propose les conditions d'affichage.
     *
     * @param object $conditions_manager Gestionnaire de conditions d'Elementor Pro.
     */
    function on_register_condition_cookie($conditions_manager)
    {
        if (!class_exists('\\ElementorPro\\Modules\\DisplayConditions\\Conditions\\Base\\Condition_Base')) {
            return;
        }
        require_once __DIR__ . '/cookie-condition.php';
        $conditions_manager->register_condition_instance(new \ON_Condition_Cookie());
    }
    add_action('elementor/display_conditions/register', 'on_register_condition_cookie');

    /**
     * Groupe « Orgues Nouvelles » dans la liste des conditions d'affichage.
     *
     * @param object $conditions_manager Gestionnaire de conditions d'Elementor Pro.
     */
    function on_register_condition_group_cookie($conditions_manager)
    {
        $conditions_manager->add_group('orgues_nouvelles', array(
            'label' => __('Orgues Nouvelles', 'orgues-nouvelles'),
        ));
    }
    add_action('elementor/display_conditions/register_groups', 'on_register_condition_group_cookie');
}
