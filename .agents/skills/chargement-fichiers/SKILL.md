---
name: chargement-fichiers
description: Règle de chargement des fichiers PHP du plugin orgues-nouvelles-plugin. À utiliser quand on ajoute un fichier dans includes/ ou qu'on le relie à orgues-nouvelles-plugin.php : le require_once est protégé par le test que le plugin dont le fichier dépend est actif.
---

# Charger un fichier : protégé par le test « le plugin existe »

Le site peut tourner sans WooCommerce, Pods, Elementor ou Polylang (environnement de test, extension désactivée). Un fichier qui appelle une de leurs fonctions ou classes ne doit être chargé que si l'extension est active, sinon le site affiche une erreur fatale.

## Règle
Dans `orgues-nouvelles-plugin.php`, fonction `on_load_plugin()` : chaque `require_once(__DIR__ . '/includes/...')` d'un fichier qui dépend d'une extension se place dans le test `is_plugin_active(...)` de **toutes** les extensions dont il dépend.

| Dépendance | Test |
| --- | --- |
| WooCommerce | `is_plugin_active('woocommerce/woocommerce.php')` |
| Pods | `is_plugin_active('pods/init.php')` |
| Elementor | `is_plugin_active('elementor/elementor.php')` |
| WooCommerce Subscriptions | `is_plugin_active('woocommerce-subscriptions/woocommerce-subscriptions.php')` |
| AcyMailing | `is_plugin_active('acymailing/index.php')` |
| Polylang | `is_plugin_active('polylang-pro/polylang.php') \|\| is_plugin_active('polylang/polylang.php')` |

Plusieurs dépendances : les combiner avec `&&` (exemples : WooCommerce et Pods pour `includes/products/restrict-magazines.php`, AcyMailing et WooCommerce Subscriptions pour `includes/acymailing/bootstrap.php`).

Seuls les fichiers qui n'utilisent que WordPress se chargent sans test (`includes/frontend/shortcode.php`).

## Dans le fichier lui-même
- Première instruction après `<?php` : `if (!defined('ABSPATH')) { exit; }`.
- Une classe qui étend une classe d'une extension (`\Elementor\Core\DynamicTags\Tag`, `\Elementor\Widget_Base`) se déclare au moment où l'extension la charge (crochet `elementor/widgets/register`, `elementor/dynamic_tags/register`) ou dans un fichier chargé seulement quand l'extension est active. Jamais au chargement du plugin, sinon PHP cherche une classe qui n'existe pas encore.
- Dans les fonctions du plugin qui manipulent une extension (pas seulement dans les crochets), tester l'existence de la fonction ou de la classe optionnelle avec `function_exists()` ou `class_exists()` avant de s'en servir (voir `includes/usage/count.php`, qui teste `function_exists('pods_field')`).

## Vérifier
- [ ] Le `require_once` est dans le bon bloc `is_plugin_active`.
- [ ] Le fichier commence par la garde `ABSPATH`.
- [ ] `php -l` passe sur le fichier.
- [ ] Le test PHP du fichier le charge avec `require_once` après avoir simulé les fonctions de l'extension (skill `tests-php`).
- [ ] Désactiver l'extension sur le site de test : le site reste utilisable.

Skills liées : `fonctions-on`, `tests-php`.
