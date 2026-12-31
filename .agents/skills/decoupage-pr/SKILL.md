---
name: decoupage-pr
description: Découpage des pull requests du plugin orgues-nouvelles-plugin. À utiliser avant d'ouvrir une PR et pendant sa relecture : une fonctionnalité par PR, aucune modification sans rapport avec elle.
---

# Une fonctionnalité par PR

Une PR porte une seule fonctionnalité ou un seul correctif. Le plugin regroupe des modules indépendants (gratuité, comptage d'usage, vignettes, lecture en ligne, balises dynamiques, Elementor, AcyMailing…). Mélanger deux sujets rend la relecture difficile, empêche de fusionner l'un sans l'autre et complique le retour en arrière.

Leçon des PR #30 et #31 : des modifications hors sujet s'y étaient glissées, par exemple la suppression du « > » du bouton dans `includes/elementor/widgets/online-reader.php`, sans rapport avec ces PR.

## Règles
- **Un sujet par PR**, une branche par sujet, créée depuis `main` à jour. Pas de branche empilée sur une autre PR non fusionnée sans le dire dans la description.
- **Pas de modification « au passage »** : formatage d'un fichier voisin, renommage, correction de texte, ajustement de style ou de marque HTML sans lien avec la fonctionnalité. Si c'est utile, c'est une autre PR, courte, avec son titre.
- **Fichiers touchés = fichiers du module concerné**, plus ses tests et sa doc. Un fichier d'un autre module dans le diff est un signal d'alerte.
- **Les tests et la doc de la fonctionnalité restent dans sa PR.** Les outils transverses (CI, stubs de tests, skills) ont leur propre PR.
- **Contributions générées avec un assistant** : lire tout le diff avant d'ouvrir la PR. Les assistants touchent volontiers des fichiers voisins.
- **Fonctionnalités du plugin séparées** : une nouvelle fonctionnalité se range dans son dossier `includes/<sujet>/` et se charge dans son propre bloc de `orgues-nouvelles-plugin.php` (skill `chargement-fichiers`). Ne pas la fondre dans un fichier d'un autre sujet.

## Vérifier avant d'ouvrir la PR
- [ ] `git diff --stat main...HEAD` : chaque fichier listé s'explique par la fonctionnalité.
- [ ] Relire le diff ligne à ligne : aucune ligne modifiée seulement pour le style ou par effet de bord (espaces, fin de ligne, caractères d'un bouton ou d'un texte).
- [ ] Le titre et la description tiennent en une phrase, sans « et aussi ».
- [ ] Un sujet découvert en route est noté (issue ou autre PR), pas inclus.

## En relecture
- Signaler tout changement hors sujet et demander de le retirer ou de le sortir dans une autre PR.
- Une PR qui change plusieurs sujets sans lien se découpe avant d'être relue en détail.

Skills liées : `modifier-existant`, `fonctionnalite-prete`, `chargement-fichiers`, `commentaires-francais`.
