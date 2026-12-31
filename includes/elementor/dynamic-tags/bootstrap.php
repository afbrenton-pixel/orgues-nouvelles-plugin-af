<?php
/**
 * Balises dynamiques Elementor reprises du plugin « Dynamic Tags » (fork RTO).
 *
 * Seules les balises réellement utilisées par le site sont reprises, avec le
 * même nom interne : les modèles et pages Elementor existants continuent donc
 * de fonctionner sans être modifiés.
 *
 *  - dynamic-tags-cookies                : valeur d'un cookie
 *  - dynamic-tags-current-url            : adresse de la page affichée
 *  - dynamic-tags-post-type              : type de contenu de la page affichée
 *  - dynamic-tags-custom-callback        : appelle une fonction PHP du plugin (gardée pour compatibilité)
 *  - on-lien-ressources, on-magazine-title, on-url-ressources : balises dédiées aux trois fonctions
 *    utilisées par le site via Custom Callback
 *  - dynamic-tags-pods-relation-permalink : lien de l'élément lié par un champ Pods de relation
 *  - on-revues-page-numero : page du numéro d'un produit revue (grille des revues)
 *
 * Si l'ancien plugin « Dynamic Tags » est encore actif, rien n'est enregistré
 * ici, pour ne pas déclarer deux fois la même balise. Voir docs/dynamic-tags.md.
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * L'ancien plugin est-il chargé ?
 *
 * @return bool
 */
function on_dynamic_tags_old_plugin_active()
{
    return class_exists('DynamicTags\\Lib\\DynamicTags', false);
}

/**
 * Fonctions que la balise « Custom Callback » a le droit d'appeler.
 *
 * L'ancienne balise appelait n'importe quelle fonction PHP saisie dans
 * Elementor. Ici, seule une liste de fonctions du plugin est acceptée.
 * Pour en ajouter une : filtre « on_dynamic_tags_allowed_callbacks ».
 *
 * @return string[]
 */
function on_dynamic_tags_allowed_callbacks()
{
    return (array) apply_filters('on_dynamic_tags_allowed_callbacks', [
        'on_lien_ressources',
        'on_magazine_title',
        'on_url_ressources',
    ]);
}

/**
 * Déclare les balises auprès d'Elementor.
 *
 * @param \Elementor\Core\DynamicTags\Manager $dynamic_tags Gestionnaire de balises.
 */
function on_dynamic_tags_register($dynamic_tags)
{
    if (on_dynamic_tags_old_plugin_active()) {
        return;
    }
    if (!class_exists('\\ElementorPro\\Modules\\DynamicTags\\Module') || !class_exists('\\Elementor\\Core\\DynamicTags\\Tag')) {
        return;
    }

    $dir = __DIR__ . '/';
    require_once $dir . 'cookies.php';
    require_once $dir . 'current-url.php';
    require_once $dir . 'post-type.php';
    require_once $dir . 'custom-callback.php';
    require_once $dir . 'ressources-tags.php';

    $dynamic_tags->register(new ON_Dynamic_Tag_Cookies());
    $dynamic_tags->register(new ON_Dynamic_Tag_Current_Url());
    $dynamic_tags->register(new ON_Dynamic_Tag_Post_Type());
    $dynamic_tags->register(new ON_Dynamic_Tag_Custom_Callback());
    $dynamic_tags->register(new ON_Dynamic_Tag_Lien_Ressources());
    $dynamic_tags->register(new ON_Dynamic_Tag_Magazine_Title());
    $dynamic_tags->register(new ON_Dynamic_Tag_Url_Ressources());

    require_once __DIR__ . '/../widgets/revues-grille.php';
    require_once $dir . 'revues-page.php';
    $dynamic_tags->register(new ON_Dynamic_Tag_Revues_Page());

    // Demande les balises Pods d'Elementor Pro (module Pods actif seulement avec Pods).
    if (function_exists('pods_api') && class_exists('\\ElementorPro\\Modules\\DynamicTags\\Pods\\Tags\\Pods_URL')) {
        require_once $dir . 'pods-relation-permalink.php';
        $dynamic_tags->register(new ON_Dynamic_Tag_Pods_Relation_Permalink());
    }
}
add_action('elementor/dynamic_tags/register', 'on_dynamic_tags_register');
