# Élément Elementor « Pistes du CD » : pistes du CD sur la page du numéro

À poser sur le modèle de la page d'un numéro (Elementor > Éléments > « Pistes du CD », catégorie « Général »). Il affiche le lecteur de pistes du CD du numéro, avec le même lecteur Cue que la page du CD. Dans l'éditeur, le lecteur du numéro prévisualisé s'affiche, comme sur le site.

## Ce que l'élément lit
- Sur la page du numéro : le champ Pods **« page_cd »**, qui désigne la page du CD.
- Sur la page du CD (publiée) : le champ Pods **« playlist »**, qui désigne la playlist Cue.

L'élément affiche la playlist de cette page du CD. Sur le site, il n'affiche rien (ni message ni erreur) si la page n'a pas de CD relié, si la page du CD n'est pas publiée, si elle n'a pas de playlist ou si l'extension Cue n'est pas active. Dans l'éditeur seulement, une note indique alors pourquoi rien ne s'affiche.

## Fichiers
- `includes/frontend/playlist-cd.php` : la recherche du CD et de sa playlist (fonction `on_playlist_cd_html()`), chargée avec les modules qui dépendent de Pods ;
- `includes/elementor/widgets/playlist-cd.php` : l'élément Elementor (classe `ON_Playlist_CD`), enregistré avec les autres éléments dans `orgues-nouvelles-plugin.php` ;
- `tests/PlaylistCdTest.php`.
