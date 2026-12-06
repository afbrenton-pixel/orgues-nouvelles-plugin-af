---
name: fonctionnalite-prete
description: Checklist « fonctionnalité prête » du plugin orgues-nouvelles-plugin. À parcourir avant de déclarer terminée une fonctionnalité ou une correction : nommage, chargement des fichiers, tests PHP, commentaires en français, CI.
---

# Fonctionnalité prête : checklist

Skills liées : `fonctions-on`, `chargement-fichiers`, `tests-php`, `commentaires-francais`, `decoupage-pr`, `modifier-existant`.

Chaque case se prouve (commande lancée, lien du run CI), elle ne se coche pas de mémoire.

## 1. Nommage
- [ ] Fonctions `on_...`, classes et constantes `ON_...`, filtres `on_...` (skill `fonctions-on`).

## 2. Chargement
- [ ] Chaque nouveau fichier est chargé dans le bloc `is_plugin_active` des extensions dont il dépend, et commence par la garde `ABSPATH` (skill `chargement-fichiers`).

## 3. Tests
- [ ] Un test PHPUnit couvre le comportement nouveau ou corrigé (skill `tests-php`).
- [ ] `vendor/bin/phpunit` passe en entier, `php -l` propre.

## 4. Français
- [ ] Commentaires, docblocks, documentation, commit et PR en français ; textes affichés traduits en anglais (skill `commentaires-francais`).

## 5. CI et hygiène
- [ ] Le workflow « Tests » est vert sur la PR.
- [ ] La PR ne contient qu'une fonctionnalité, rien de hors sujet dans le diff (skill `decoupage-pr`).
- [ ] Aucun secret ni fichier local committé.
- [ ] Comportement existant modifié dans son fichier, pas réécrit par un nouveau fichier branché par un hook (skill `modifier-existant`).
- [ ] PR en brouillon tant que ce qui précède n'est pas vrai, aucune fusion sans accord du mainteneur.
