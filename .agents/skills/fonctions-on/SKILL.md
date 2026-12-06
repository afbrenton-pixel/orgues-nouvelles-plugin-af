---
name: fonctions-on
description: Convention de nommage du plugin orgues-nouvelles-plugin. À utiliser avant d'écrire ou de renommer une fonction, une classe, une constante ou un nom de filtre PHP : tout ce que le plugin déclare commence par on_ (ON_ pour les classes et constantes).
---

# Nommage : tout commence par `on_`

Le plugin partage PHP avec WordPress, WooCommerce, Pods, Elementor et d'autres extensions. Le préfixe évite les collisions et montre d'un coup d'oeil ce qui vient du plugin.

## Règles
- **Fonctions** : `on_` + un nom en minuscules avec des tirets bas, par sujet (`on_usage_download_url`, `on_vignettes_duplicate_meta`).
- **Classes** : `ON_` + mots en majuscule initiale séparés par des tirets bas (`ON_Online_Reader`, `ON_Gratuite_Form_Action`).
- **Constantes** : `ON_` en majuscules (`ON_VIGNETTES_CPT`).
- **Filtres et actions que le plugin déclare** : `on_` + sujet.
- **Fichiers** : un sujet par fichier, en minuscules avec des tirets, dans le dossier du module (`includes/vignettes/creation-en-masse.php`).
- **Meta et options** : préfixe `_on_` pour les données internes (`_on_student_proof_approved_at`).

## À respecter
- Une fonction qui existe peut être déclarée par une autre version du fichier : entourer la déclaration de `if (!function_exists('on_...')) { ... }` comme le reste du code.
- Les fonctions sans préfixe que l'on voit dans `includes/` sont des appels à WordPress, WooCommerce, Pods ou Elementor, jamais des fonctions du plugin. Ne pas en créer.
- Renommer une fonction du plugin : chercher toutes ses utilisations, y compris dans les modèles Elementor (balise « Custom Callback ») et dans `docs/`.

Skills liées : `chargement-fichiers`, `fonctionnalite-prete`.
