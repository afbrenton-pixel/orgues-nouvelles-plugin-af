# Code court `[on_playlist_cd]` : pistes du CD sur la page du numéro

À poser dans un widget « Code court » d'Elementor, sur le modèle de la page d'un numéro. Il affiche le lecteur de pistes du CD du numéro, avec le même lecteur Cue que la page du CD.

## Ce que le code lit
- Sur la page du numéro : le champ Pods **« page_cd »**, qui désigne la page du CD.
- Sur la page du CD (publiée) : le champ Pods **« playlist »**, qui désigne la playlist Cue.

Le code court affiche la playlist de cette page du CD. Il n'affiche rien (ni message ni erreur) si la page n'a pas de CD relié, si la page du CD n'est pas publiée, si elle n'a pas de playlist ou si l'extension Cue n'est pas active.

## Fichiers
- `includes/frontend/playlist-cd.php` (chargé avec les modules qui dépendent de Pods) ;
- `tests/PlaylistCdTest.php`.
