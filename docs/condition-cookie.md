# Condition d'affichage Elementor « Cookie »

Dans les **conditions d'affichage** d'Elementor Pro (onglet Avancé d'un élément), le plugin ajoute la condition **Cookie**, groupe « Orgues Nouvelles ». Elle sert par exemple à afficher un bloc seulement après l'acceptation du bandeau de cookies.

## Réglages
- **Nom du cookie** : le nom exact, tel que le navigateur l'envoie.
- **Opérateur** : Est, N'est pas, Contient, Ne contient pas, Existe, N'existe pas.
- **Valeur** : comparée à celle du cookie (masquée pour Existe et N'existe pas). La casse compte.

Sans nom de cookie, la condition ne filtre rien. « N'est pas » et « Ne contient pas » sont vrais quand le cookie n'existe pas.

## Attention au cache
Le cookie est lu **côté serveur** à chaque affichage de la page. Une page servie par un cache de pages (WP Rocket ou autre) fige le résultat du premier visiteur. Il faut exclure la page du cache, ou faire varier le cache selon ce cookie, sinon la condition ne réagit pas au changement.

## Fichiers
- `includes/elementor/conditions/cookie.php` : règle de comparaison et enregistrement.
- `includes/elementor/conditions/cookie-condition.php` : classe de la condition (chargée seulement avec Elementor Pro).
- `tests/ConditionCookieTest.php` : tests de la règle.
