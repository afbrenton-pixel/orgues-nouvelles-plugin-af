<?php
/**
 * Page « Revues hors abonnement » : choix papier / numérique / cahier par numéro
 * et un seul bouton « Ajouter au panier ».
 *
 * La page se compose dans Elementor avec trois éléments :
 *   - une « Grille de boucle » (Loop Grid) sur les produits « Revues hors abonnement »,
 *     dont le modèle (image, titre…) se dessine librement ;
 *   - dans ce modèle, l'élément « Choix d'achat du numéro » (ce fichier + revues-choix.php) :
 *     les cases à cocher du numéro, avec leurs prix lus dans WooCommerce ;
 *   - sous la grille, l'élément « Total du choix » (revues-total.php) et un bouton
 *     Elementor ordinaire à qui l'on donne la classe CSS « on-revues-add » : un clic ajoute
 *     tous les choix au panier, puis ouvre le panier (assets/js/revues-grille.js).
 *
 * Le plugin ne gère que la logique : quels produits vont avec quel numéro, les prix
 * (jamais écrits à la main) et l'ajout au panier. Tout ce qui se voit (libellés,
 * couleurs, polices, tailles, bouton, barre collante) se règle dans Elementor.
 *
 * Un produit est rattaché à un numéro par ses champs Pods, jamais par son nom :
 *   - `numero`        : le numéro de la revue ;
 *   - `type_magazine` : papier, numerique ou cahier.
 * La langue (Polylang) sépare les éditions française et anglaise. Le filtre
 * `on_revues_grille_numeros` permet d'ajuster la liste.
 */

if (!defined('ABSPATH')) {
    exit;
}


/**
 * Range des produits par numéro et par type. Le premier produit rencontré garde la place.
 *
 * @param array $produits Objets produit (get_meta, is_purchasable).
 * @return array<int,array{papier:?object,numerique:?object,cahier:?object}> du plus récent au plus ancien
 */
function on_revues_grille_grouper($produits)
{
    $numeros = array();
    foreach ((array) $produits as $p) {
        $n = (int) $p->get_meta('numero');
        $type = (string) $p->get_meta('type_magazine');
        if ($n <= 0 || !in_array($type, array('papier', 'numerique', 'cahier'), true) || !$p->is_purchasable()) {
            continue;
        }
        if (!isset($numeros[$n])) {
            $numeros[$n] = array('papier' => null, 'numerique' => null, 'cahier' => null);
        }
        if ($numeros[$n][$type] === null) {
            $numeros[$n][$type] = $p;
        }
    }
    krsort($numeros);
    return $numeros;
}

/**
 * Produits publiés d'une langue, regroupés par numéro.
 *
 * @param string $lang fr ou en.
 * @return array<int,array{papier:?WC_Product,numerique:?WC_Product,cahier:?WC_Product}>
 */
function on_revues_grille_numeros($lang = 'fr')
{
    static $cache = array();
    if (!function_exists('wc_get_product')) {
        return array();
    }
    if (isset($cache[$lang])) {
        return $cache[$lang];
    }
    $ids = get_posts(array(
        'post_type'      => 'product',
        'post_status'    => 'publish',
        'posts_per_page' => -1,
        'fields'         => 'ids',
        'orderby'        => 'ID',
        'order'          => 'DESC',
        'lang'           => $lang,
        'meta_query'     => array(array(
            'key'     => 'type_magazine',
            'value'   => array('papier', 'numerique', 'cahier'),
            'compare' => 'IN',
        )),
    ));
    $produits = array_filter(array_map('wc_get_product', $ids));

    $cache[$lang] = apply_filters('on_revues_grille_numeros', on_revues_grille_grouper($produits), $lang);
    return $cache[$lang];
}


/**
 * Premier numéro dont la page remplace les pages produits. Les pages des numéros plus
 * anciens n'ont pas encore les cases d'achat.
 */
function on_revues_grille_page_min()
{
    $min = 59;
    return function_exists('apply_filters') ? (int) apply_filters('on_revues_page_numero_min', $min) : $min;
}

/**
 * Adresse de la page d'un numéro (type « magazine »), cherchée par son champ `numero`.
 *
 * @return string Vide si le numéro est trop ancien ou n'a pas de page dans cette langue.
 */
function on_revues_grille_url_page($numero, $lang = 'fr')
{
    static $cache = array();
    $numero = (int) $numero;
    if ($numero < on_revues_grille_page_min()) {
        return '';
    }
    $key = $lang . ':' . $numero;
    if (!isset($cache[$key])) {
        $ids = get_posts(array(
            'post_type'      => 'magazine',
            'post_status'    => 'publish',
            'posts_per_page' => 1,
            'fields'         => 'ids',
            'lang'           => $lang,
            'meta_key'       => 'numero',
            'meta_value'     => (string) $numero,
        ));
        $cache[$key] = $ids ? (string) get_permalink($ids[0]) : '';
    }
    return $cache[$key];
}

/** Langue Polylang d'un contenu, « fr » par défaut. */
function on_revues_grille_langue($post_id)
{
    return function_exists('pll_get_post_language') ? (pll_get_post_language($post_id) ?: 'fr') : 'fr';
}


/**
 * Produit « principal » d'un numéro : papier, sinon numérique, sinon cahier.
 */
function on_revues_grille_principal($entry)
{
    return $entry['papier'] ?: ($entry['numerique'] ?: $entry['cahier']);
}

/**
 * Requête de la « Grille de boucle » : un seul produit par numéro, du plus récent au plus ancien.
 * Dans la grille, mettre l'« ID de requête » : revues_numeros (français) ou revues_numeros_en (anglais).
 */
function on_revues_grille_requete($lang)
{
    return function ($query) use ($lang) {
        // Charger les produits lance d'autres requêtes WordPress : sans cette garde, elles
        // rappellent ce filtre sans fin.
        static $en_cours = false;
        if ($en_cours) {
            return;
        }
        $en_cours = true;
        $ids = array();
        foreach (on_revues_grille_numeros($lang) as $entry) {
            $ids[] = (int) on_revues_grille_principal($entry)->get_id();
        }
        $en_cours = false;
        $query->set('post__in', $ids ? $ids : array(0));
        $query->set('orderby', 'post__in');
        $query->set('posts_per_page', -1);
        $query->set('nopaging', true);
        $query->set('tax_query', array());
    };
}
if (function_exists('add_action')) {
    add_action('elementor/query/revues_numeros', on_revues_grille_requete('fr'));
    add_action('elementor/query/revues_numeros_en', on_revues_grille_requete('en'));
}
