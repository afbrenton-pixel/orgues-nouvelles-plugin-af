<?php
/**
 * Orgues-Nouvelles Plugin
 *
 * @link              https://github.com/patou/orgues-nouvelles-plugin/
 * @since             1.0.0
 * @package           Orgues-Nouvelles Plugin
 *
 * @wordpress-plugin
 * Plugin Name:       Orgues-Nouvelles Plugin
 * Plugin URI:        https://github.com/patou/orgues-nouvelles-plugin/
 * Description:       Plugin pour ajouter des fonctionnalités au site orgues nouvelles.
 * Version:           1.0.1
 * Author:            Patrice de Saint Steban
 * Author URI:        https://patou.dev
 * License:           Apache-2.0
 * License URI:       http://www.apache.org/licenses/LICENSE-2.0
 * Text Domain:       orgues-nouvelles
 * Domain Path:       /languages
 */

define( 'ORGUES_NOUVELLES_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );

function on_load_plugin() {
    load_plugin_textdomain( 'orgues-nouvelles', false, dirname( plugin_basename( __FILE__ ) ) . '/languages/' );
    
    if ( ! function_exists( 'is_plugin_active' ) ) {
        require_once ABSPATH . 'wp-admin/includes/plugin.php';
    }

    // Charger le fichier core (PRIORITÉ 1 - nécessaire pour tous les autres fichiers)
    require_once(__DIR__ . '/includes/core/orgues-nouvelles.php');
    require_once(__DIR__ . '/includes/core/subscription-formule-choices.php');
    
    // Charger les modules WooCommerce Subscriptions (si le plugin est actif)
    if (is_plugin_active('woocommerce-subscriptions/woocommerce-subscriptions.php')) {
        require_once(__DIR__ . '/includes/subscriptions/bootstrap.php');
        require_once(__DIR__ . '/includes/subscriptions/update-subscriptions-price.php');
        if (defined('WP_CLI') && WP_CLI) {
            require_once(__DIR__ . '/includes/subscriptions/wp-cli-sync-memberships.php');
        }
    }

    // Charger l'intégration AcyMailing (déclencheurs WooCommerce Subscriptions)
    if (is_plugin_active('acymailing/index.php') && is_plugin_active('woocommerce-subscriptions/woocommerce-subscriptions.php')) {
        require_once(__DIR__ . '/includes/acymailing/bootstrap.php');
    }
    
    // Charger les modules de gestion des commandes WooCommerce
    if (is_plugin_active('woocommerce/woocommerce.php')) {
        require_once(__DIR__ . '/includes/orders/complete-order.php');
        require_once(__DIR__ . '/includes/orders/check-abonnement-france.php');
        require_once(__DIR__ . '/includes/orders/require-shipping-formule-on.php');
        require_once(__DIR__ . '/includes/orders/student-proof-status.php');
        require_once(__DIR__ . '/includes/orders/justificatif-etudiant.php');
        require_once(__DIR__ . '/includes/orders/phone-orders.php');
        require_once(__DIR__ . '/includes/orders/email-subscription-info.php');
        require_once(__DIR__ . '/includes/orders/custom-export-type-filter.php');
        require_once(__DIR__ . '/includes/orders/subscription-link-button.php');
    }

    // Charger le module gratuité -26 ans (stockage privé des justificatifs, autorisations)
    if (is_plugin_active('woocommerce/woocommerce.php')) {
        require_once(__DIR__ . '/includes/gratuite/bootstrap.php');
    }

    // Charger les modules de gestion des produits (WooCommerce seul)
    if (is_plugin_active('woocommerce/woocommerce.php')) {
        require_once(__DIR__ . '/includes/products/check-download-product.php');
        require_once(__DIR__ . '/includes/products/direct-download-free.php');
        // Compteur de lectures et de téléchargements (voir docs/comptage-usage.md)
        require_once(__DIR__ . '/includes/usage/table.php');
        require_once(__DIR__ . '/includes/usage/count.php');
        require_once(__DIR__ . '/includes/usage/rest-api.php');
        require_once(__DIR__ . '/includes/usage/dynamic-tags.php');
        require_once(__DIR__ . '/includes/usage/situation.php');
        require_once(__DIR__ . '/includes/usage/download-message.php');
    }
    
    // Charger les modules de gestion des produits (WooCommerce + Pods)
    if (is_plugin_active('woocommerce/woocommerce.php') && is_plugin_active('pods/init.php')) {
        require_once(__DIR__ . '/includes/products/product-free-for-plans.php');
        require_once(__DIR__ . '/includes/products/restrict-magazines.php');
        require_once(__DIR__ . '/includes/products/read-online.php');
        // Revues : recherche de la page d'un numéro et renvoi des pages produits (docs/revues-grille.md)
        require_once(__DIR__ . '/includes/elementor/widgets/revues-grille.php');
        require_once(__DIR__ . '/includes/products/revues-redirect.php');
    }

    // Charger les modules Pods transverses.
    if (is_plugin_active('pods/init.php')) {
        require_once(__DIR__ . '/includes/core/pods-pick-field-labels.php');
        require_once(__DIR__ . '/includes/vignettes/terms.php');
        require_once(__DIR__ . '/includes/vignettes/auto-create.php');
        require_once(__DIR__ . '/includes/vignettes/query.php');
        require_once(__DIR__ . '/includes/vignettes/dynamic-tag.php');
        require_once(__DIR__ . '/includes/vignettes/player.php');
        require_once(__DIR__ . '/includes/vignettes/affichage.php');
        require_once(__DIR__ . '/includes/vignettes/creation-en-masse.php');
        require_once(__DIR__ . '/includes/vignettes/duplication.php');
        require_once(__DIR__ . '/includes/frontend/playlist-cd.php');
    }
    
    // Charger les modules frontend
    require_once(__DIR__ . '/includes/frontend/shortcode.php');
    if (is_plugin_active('elementor/elementor.php')) {
        require_once(__DIR__ . '/includes/frontend/elementor-image-lightbox.php');
        require_once(__DIR__ . '/includes/elementor/dynamic-tags/bootstrap.php');
        require_once(__DIR__ . '/includes/elementor/conditions/cookie.php');
    }
    if (is_plugin_active('woocommerce/woocommerce.php')) {
        require_once(__DIR__ . '/includes/frontend/form-login.php');
    }
    if (is_plugin_active('woocommerce/woocommerce.php') && is_plugin_active('pods/init.php')) {
        require_once(__DIR__ . '/includes/frontend/mon-compte.php');
        require_once(__DIR__ . '/includes/frontend/subscription-shipping.php');
        require_once(__DIR__ . '/includes/frontend/subscription-address-sync.php');
    }
    if (is_plugin_active('polylang-pro/polylang.php') || is_plugin_active('polylang/polylang.php')) {
        require_once(__DIR__ . '/includes/frontend/search.php');
        require_once(__DIR__ . '/includes/frontend/url-ressources.php');
    }
    
    // Charger les modules admin
    require_once(__DIR__ . '/includes/admin/on-admin.php');
    if (is_plugin_active('woocommerce/woocommerce.php')) {
        require_once(__DIR__ . '/includes/admin/edit-compte-gestionnaire.php');
    }
    
    // Charger les modules de contenu
    require_once(__DIR__ . '/includes/content/on-last-magazine.php');
    require_once(__DIR__ . '/includes/content/last-post-menu-item.php');
    require_once(__DIR__ . '/includes/content/video-thumbnail.php');

    add_action('admin_enqueue_scripts', 'on_admin_script');
    add_action('wp_enqueue_scripts', 'on_css_script');
    add_action( 'elementor/widgets/register', 'on_register_elementor_widget' );   
}

function on_admin_script($hook)
{
    wp_enqueue_style('on-style', plugin_dir_url(__FILE__) . 'assets/css/admin.css');
    /**if ($hook == 'user-edit.php') {
        wp_enqueue_style('on-edit-user-style', plugin_dir_url(__FILE__) . 'assets/css/edit-user.css');

        // Enqueue le script
        wp_enqueue_script('on-edit-user-script', plugin_dir_url(__FILE__) . 'assets/js/script.js', array(), null, true);
    }*/
}

function on_css_script($hook)
{
    wp_enqueue_style('on-style', plugin_dir_url(__FILE__) . 'assets/css/style.css');
}


function on_register_elementor_widget( $widgets_manager ) {
    require_once(__DIR__ . '/includes/elementor/widgets/search-form-url.php');
    require_once(__DIR__ . '/includes/elementor/widgets/search-result-content.php');
	$widgets_manager->register( new \Search_Form_URL() );
    $widgets_manager->register( new \Search_Result_Content());
    // Revues hors abonnement : choix d'achat par numéro et total (voir docs/revues-grille.md)
    if (class_exists('WooCommerce')) {
        require_once(__DIR__ . '/includes/elementor/widgets/revues-choix.php');
        require_once(__DIR__ . '/includes/elementor/widgets/revues-total.php');
        $widgets_manager->register( new \ON_Revues_Choix() );
        $widgets_manager->register( new \ON_Revues_Total() );
    }
    // Lecteur PDF en ligne (voir docs/lecture-en-ligne.md)
    if (function_exists('on_usage_page_product')) {
        require_once(__DIR__ . '/includes/elementor/widgets/online-reader.php');
        $widgets_manager->register( new \ON_Online_Reader() );
    }
    // Pistes du CD d'un numéro (voir docs/playlist-cd.md)
    if (function_exists('on_playlist_cd_html')) {
        require_once(__DIR__ . '/includes/elementor/widgets/playlist-cd.php');
        $widgets_manager->register( new \ON_Playlist_CD() );
    }
}

/** Fichiers du lecteur PDF en ligne : chargés seulement par l'élément (get_*_depends). */
function on_register_online_reader_assets() {
    $dir = plugin_dir_path( __FILE__ );
    $url = plugin_dir_url( __FILE__ );
    wp_register_style( 'on-online-reader-fonts', 'https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600&family=Source+Sans+3:wght@400;600&display=swap', array(), null );
    wp_register_style( 'on-online-reader', $url . 'assets/css/online-reader.css', array( 'on-online-reader-fonts' ), (string) @filemtime( $dir . 'assets/css/online-reader.css' ) );
    wp_register_script( 'on-pdfjs', 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js', array(), '3.11.174', true );
    wp_register_script( 'on-online-reader', $url . 'assets/js/online-reader.js', array( 'on-pdfjs' ), (string) @filemtime( $dir . 'assets/js/online-reader.js' ), true );
}
add_action( 'wp_enqueue_scripts', 'on_register_online_reader_assets', 5 );
add_action( 'elementor/editor/after_enqueue_scripts', 'on_register_online_reader_assets', 5 );
add_action( 'elementor/frontend/after_register_scripts', 'on_register_online_reader_assets' );
add_action( 'elementor/frontend/after_register_styles', 'on_register_online_reader_assets' );

/** Fichiers de la grille des revues : chargés seulement par l'élément (get_*_depends). */
function on_register_revues_grille_assets() {
    $dir = plugin_dir_path( __FILE__ );
    $url = plugin_dir_url( __FILE__ );
    wp_register_style( 'on-revues-grille', $url . 'assets/css/revues-grille.css', array(), (string) @filemtime( $dir . 'assets/css/revues-grille.css' ) );
    wp_register_script( 'on-revues-grille', $url . 'assets/js/revues-grille.js', array(), (string) @filemtime( $dir . 'assets/js/revues-grille.js' ), true );
}
add_action( 'wp_enqueue_scripts', 'on_register_revues_grille_assets', 5 );
add_action( 'elementor/editor/after_enqueue_scripts', 'on_register_revues_grille_assets', 5 );
add_action( 'elementor/frontend/after_register_scripts', 'on_register_revues_grille_assets' );
add_action( 'elementor/frontend/after_register_styles', 'on_register_revues_grille_assets' );

add_action( 'plugins_loaded', 'on_load_plugin' );
