---
name: modifier-existant
description: Modifier un comportement existant du plugin orgues-nouvelles-plugin. À utiliser quand on veut changer ce que fait déjà le plugin : on modifie les fichiers concernés, on ne crée pas un nouveau fichier qui se branche par un hook pour réécrire leur comportement.
---

# Modifier le fichier concerné, pas le contourner par un hook

Quand un comportement existe déjà dans un fichier du plugin, le changement va **directement dans ce fichier**. Créer un nouveau fichier qui s'accroche par un filtre ou une action pour réécrire le résultat du premier éparpille la logique : il faut lire deux fichiers, dans le bon ordre, pour comprendre ce qui se passe, et les deux se cassent mutuellement à la maintenance.

Leçon de la PR #31 : `includes/usage/situation.php` réécrivait par filtres (`on_visibility_condition_options` et `should_render`) ce que fait déjà `includes/products/restrict-magazines.php`. La logique devait aller directement dans `restrict-magazines.php`, pour avoir un seul endroit à lire et à maintenir.

## Règles
- **Avant d'écrire du code** : chercher où le comportement vit déjà (`grep` du nom du filtre, de la meta, de la fonction). Le module concerné se trouve dans `includes/<sujet>/`.
- **Modifier la fonction existante** (ajouter un paramètre, une branche, un cas) plutôt que d'ajouter un filtre qui corrige sa sortie.
- **Un filtre ou une action n'est justifié que si** le plugin le déclare déjà pour ça, ou si l'extension tierce (Elementor, WooCommerce, Pods) impose ce crochet pour s'enregistrer. Brancher une fonction sur un crochet de l'extension reste normal : c'est le point d'entrée, pas un contournement.
- **Pas de nouveau fichier** pour un comportement qui tient dans un fichier existant. Un nouveau fichier se justifie par un nouveau sujet, avec son bloc de chargement (skill `chargement-fichiers`).
- **Un seul propriétaire par règle** : si deux fichiers décident de la même chose (visibilité, prix, accès), regrouper dans celui du module concerné et supprimer l'autre.
- **Tests** : adapter ou ajouter le test du fichier modifié (skill `tests-php`), pas un test de plus qui simule le crochet.

## Vérifier
- [ ] Aucun nouveau filtre ni nouvelle action ne sert à réécrire le résultat d'un autre fichier du plugin.
- [ ] Un `grep` du comportement ne renvoie qu'un seul fichier qui le décide.
- [ ] Les fichiers modifiés sont ceux du module concerné (skill `decoupage-pr`).

Skills liées : `decoupage-pr`, `chargement-fichiers`, `fonctions-on`.
