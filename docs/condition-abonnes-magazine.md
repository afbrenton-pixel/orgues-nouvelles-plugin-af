# Condition d'affichage Elementor « Abonnés Magazine »

Elementor Pro propose des **conditions d'affichage** sur chaque élément (onglet Avancé, « Conditions d'affichage »). Le plugin y ajoute la condition **Abonnés Magazine**, dans le groupe « Orgues Nouvelles ».

## Utilisation
1. Ouvrir un élément Elementor, onglet Avancé, « Conditions d'affichage », ajouter une condition.
2. Choisir « Orgues Nouvelles » puis « Abonnés Magazine ».
3. Choisir **Est** ou **N'est pas**, puis une ou plusieurs formules (ON, ONED, ONEDA). Sans formule : toutes.

L'élément s'affiche si la personne connectée a accès (ou n'a pas accès avec « N'est pas ») au numéro de la page, selon les formules choisies. Sur une page sans numéro, l'élément s'affiche toujours, comme avec l'ancienne section.

## Règle d'accès
Même règle que l'ancienne section « Abonnés Magazines » : `on_magazine_acces_autorise()` dans `includes/products/restrict-magazines.php`, qui s'appuie sur `on_liste_numeros()`. Les deux mécanismes donnent donc le même résultat.

## Transition
L'ancienne section « Abonnés Magazines » (onglet Avancé) est **conservée**. Elle n'est pas migrée automatiquement : les éléments existants gardent leur réglage jusqu'à ce qu'on les repasse sur la condition. Le message « Vous n'avez pas accès à ce contenu » reste propre à l'ancienne section, les conditions d'affichage masquent seulement l'élément.

## Fichiers
- `includes/elementor/conditions/abonnes-magazine.php` : la classe de la condition (chargée seulement quand Elementor Pro est actif).
- `includes/products/restrict-magazines.php` : règle d'accès partagée et enregistrement.
- `tests/ConditionAbonnesMagazineTest.php` : tests de la règle.
