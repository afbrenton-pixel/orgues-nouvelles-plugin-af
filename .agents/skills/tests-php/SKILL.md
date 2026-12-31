---
name: tests-php
description: Écrire et lancer les tests PHPUnit du plugin orgues-nouvelles-plugin. À utiliser pour tout ajout ou correction de code PHP, et pour comprendre un test qui échoue en local ou en CI.
---

# Tests PHP (PHPUnit)

Tout ajout ou correction de code PHP vient avec un test. La CI (`.github/workflows/tests.yml`) lance la suite à chaque PR et à chaque push sur `main`.

## Lancer
```bash
composer install
vendor/bin/phpunit                      # toute la suite
vendor/bin/phpunit tests/MonTest.php    # un fichier
```
- Sodium et mbstring sont nécessaires (module gratuité : stockage privé des justificatifs).
- Les tests de `ElementorImageLightboxTest` ont besoin des fichiers de l'API HTML de WordPress. Pour les lancer : pointer `ON_WP_ROOT` vers un dossier qui contient `wp-includes/` (la CI le télécharge).

## Écrire un test
- Un fichier `tests/NomDuSujetTest.php`, une classe qui étend `PHPUnit\Framework\TestCase`, des méthodes `test_...` qui disent le comportement (`test_url_keeps_the_current_search_parameters`).
- Les tests tournent **sans WordPress**. Charger le fichier testé avec `require_once dirname( __DIR__ ) . '/includes/...'` et simuler les fonctions WordPress nécessaires.
- Fonctions WordPress courantes (`__`, `esc_html`, `absint`, `add_filter`, `apply_filters`…) : `tests/wp-stubs.php` (`require_once __DIR__ . '/wp-stubs.php';`). Chaque fonction y est déclarée seulement si elle n'existe pas.
- Le fichier testé commence par la garde `ABSPATH` : `wp-stubs.php` la définit avant le chargement.
- Fonctions d'une extension (WooCommerce, Pods, Elementor) : les simuler dans le test, avec la même signature que l'original, sous `if ( ! function_exists( ... ) )`.
- Cas à couvrir : le cas normal, le cas vide ou absent, l'entrée mal formée, et pour un bug, un test qui échoue sans le correctif.

## Pièges connus
- **Fonctions simulées qui se mélangent** : toutes les fonctions déclarées au chargement d'un fichier de test existent pour toute la suite, et la première déclaration gagne. Si ton test simule une fonction autrement qu'un autre fichier (`get_post_meta`, `apply_filters`), mets sur la classe :
  ```php
  /**
   * @runTestsInSeparateProcesses
   * @preserveGlobalState disabled
   */
  ```
  Chaque test tourne alors dans son propre processus, donc ses fonctions simulées ne gênent pas les autres fichiers. Dans les tests actuels (`tests/VignettesDuplicationTest.php`, `tests/RessourcesFunctionsTest.php`), les fonctions simulées sont déclarées en haut du fichier sous `if ( ! function_exists( ... ) )`, et `setUp()` remet à zéro les données qu'elles lisent (`$GLOBALS`). Garder ce schéma.
- **Un test passe seul et échoue dans la suite** (ou l'inverse) : c'est presque toujours ce mélange. Lancer le fichier seul puis la suite complète.
- **`GLOB_BRACE`** n'existe pas partout : utiliser `scandir`.
- **Textes** : tout texte écrit en français dans `__()` doit avoir sa traduction anglaise dans `languages/orgues-nouvelles-en_GB.mo` (voir `docs/gratuite.md`, section traductions), sinon `GratuiteTranslationsTest` échoue.

## Avant de déclarer terminé
- [ ] `vendor/bin/phpunit` passe en entier.
- [ ] Le test nouveau échoue si on retire le code testé.
- [ ] `php -l` sur chaque fichier modifié.
- [ ] CI verte sur la PR.

Skills liées : `chargement-fichiers`, `commentaires-francais`, `fonctionnalite-prete`.
