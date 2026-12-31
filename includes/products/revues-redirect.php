<?php
/**
 * Revues sans pages produits : la page d'un produit revue renvoie vers la page de son
 * numéro, la page du CD aussi (ses pistes y sont), et la catégorie « Revues à télécharger »
 * vers « Revues hors abonnement ».
 * Redirections temporaires (302) tant que la décision n'est pas prise.
 */

if (!defined('ABSPATH')) {
    exit;
}

function on_revues_redirection()
{
    if (is_admin() || is_preview()) {
        return;
    }
    $url = '';
    if (function_exists('is_product') && is_product()) {
        $id = get_queried_object_id();
        if (get_post_meta($id, 'type_magazine', true)) {
            $url = on_revues_grille_url_page(get_post_meta($id, 'numero', true), on_revues_grille_langue($id));
        }
    } elseif (function_exists('is_singular') && is_singular('cd')) {
        $id = get_queried_object_id();
        $url = on_revues_grille_url_page(get_post_meta($id, 'numero', true), on_revues_grille_langue($id));
    } elseif (function_exists('is_product_category') && is_product_category('telechargements')) {
        $cible = get_term_by('slug', 'magazine', 'product_cat');
        $lien = $cible ? get_term_link($cible) : '';
        $url = is_string($lien) ? $lien : '';
    }
    if ($url !== '') {
        wp_safe_redirect($url, 302);
        exit;
    }
}
add_action('template_redirect', 'on_revues_redirection', 20);
