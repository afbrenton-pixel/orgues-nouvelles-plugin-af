---
name: commentaires-francais
description: Langue du code du plugin orgues-nouvelles-plugin. À utiliser pour écrire des commentaires, des docblocks, des textes affichés, de la documentation, des messages de commit ou des descriptions de PR : tout en français.
---

# Tout en français

Le plugin est maintenu en français. Le code, lui, garde des noms techniques (`on_...`) en anglais ou en français selon le sujet existant.

## Règles
- **Commentaires** (`//`, `/* */`, docblocks `/** */`) : en français, phrases courtes, qui disent **pourquoi** plus que quoi.
- **Docblocks** : une phrase de description, puis `@param` et `@return` avec le type et un libellé français.
  ```php
  /**
   * Adresse de téléchargement du fichier demandé, ou ''.
   *
   * @return string
   */
  function on_usage_download_url() {
  ```
- **Textes affichés** : écrits en français dans `__()` / `esc_html__()` avec le domaine `orgues-nouvelles`. L'anglais passe par `languages/orgues-nouvelles.pot`, `orgues-nouvelles-en_GB.po` et le `.mo` compilé. Le code ne choisit jamais un texte selon la langue.
- **Documentation** (`docs/*.md`, README) : en français, orientée usage (quoi faire sur le site, dans Elementor).
- **Tests** : noms de méthodes en anglais à la manière des tests existants (`test_...`), commentaires en français.
- **Commits et PR** : titre et description en français. La description dit pourquoi, ce qui change, ce qui est vérifié et ce qui ne l'est pas.
- Écrire en phrases normales : pas de tirets longs, pas de formules d'introduction vides.

## Vérifier
- [ ] Aucun commentaire ni docblock en anglais dans le code ajouté.
- [ ] Les textes affichés sont dans `__()` avec le domaine `orgues-nouvelles` et leur traduction anglaise est dans le `.po` et le `.mo`.
- [ ] La doc correspondante est à jour.

Skills liées : `fonctions-on`, `tests-php`.
