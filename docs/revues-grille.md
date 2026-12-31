# Revues hors abonnement : choix papier / numérique / cahier et un seul bouton d'ajout au panier

La page se compose **dans Elementor** avec des éléments ordinaires et deux éléments du plugin.

| Élément | Où | Rôle |
|---|---|---|
| **Grille de boucle** (Elementor Pro) | page | Source : Produits. Dans « Requête », mettre l'**ID de requête** `revues_numeros` (français) ou `revues_numeros_en` (anglais) : le plugin choisit alors lui-même un produit par numéro, du plus récent au plus ancien, sur une seule page. Colonnes et espaces se règlent dans la grille. |
| **Modèle de boucle** (Elementor) | modèle « Boucle » des produits | Dessin libre d'une carte : image à la une du produit (balise dynamique), titre, et l'élément du plugin ci-dessous. |
| **Choix d'achat du numéro** (plugin) | dans le modèle de boucle | Le titre « Orgues Nouvelles n°N » et les cases à cocher du numéro : Papier (numérique inclus), Numérique, Cahier de partitions seul. Prix lus dans WooCommerce ; « Inclus » à la place de 0 € pour qui a déjà les droits ; ligne Papier grisée « épuisé » si le numéro n'existe plus en papier (champ « Papier épuisé » vide = ligne masquée). Le modèle de boucle n'a donc que l'image à la une (balise dynamique) et cet élément. |
| **Total du choix** (plugin) | page, sous la grille | « 2 articles · 27 € » et les messages. |
| **Bouton** (Elementor ordinaire) | page, à côté du total | À qui l'on donne la classe CSS `on-revues-add` (Avancé > Classes CSS). Un clic ajoute tous les choix au panier puis ouvre le panier. Style, texte, survol : réglages Elementor habituels. |

La barre du bas collante est un conteneur Elementor (Avancé > Effets de mouvement > Sticky > Bas) qui contient le total et le bouton.

## Comment un numéro est reconnu
Par deux champs Pods du produit, jamais par son nom :

| Champ | Contenu |
|---|---|
| `numero` | le numéro de la revue (ex. 74) |
| `type_magazine` | liste « Simple » : `papier` (Papier), `numerique` (Numérique), `cahier` (Cahier de partitions) |

Le champ `type_magazine` se crée dans Pods (pod « product »). Un produit sans l'un des deux champs n'apparaît pas. La langue Polylang du produit sépare la grille française de la grille anglaise. Un numéro n'est affiché qu'une fois : par son produit papier, sinon son numérique, sinon son cahier. Ne pas remplir `plans` sur un produit papier : la règle de gratuité changerait son prix.

## Limites connues
- Le prix affiché est le prix courant du produit (promotion comprise). Pour un compte qui a déjà les droits, le site rend ces produits gratuits : le prix affiché est alors 0 €.

## Sans pages produits (à l'essai)
- **Couverture de la grille** : lien de l'image = balise « Page du numéro » (vide avant le n°59 ou sans page : pas de lien).
- **Page du numéro et page du cahier** : « Choix d'achat du numéro » (titre masqué), « Total du choix » et un bouton de classe `on-revues-add`, le choix complet avec la condition « Abonnés Magazine » N'est pas, et en français un second choix réglé sur « Papier seulement » avec la condition Est (un abonné peut recommander un numéro papier).
- **CD** : la page du numéro porte deux éléments « Pistes du CD » : le lecteur (condition « Abonnés Magazine » : droits sur le numéro) et le verso de la jaquette avec les détails des pistes (visibles par tous). La page du CD renvoie vers la page du numéro.
- **Cahier** : sur la page du numéro, élément « Lecteur en ligne » réglé sur « Le cahier de partitions du numéro » (mêmes droits que sur la page du cahier).
- **Redirections** (`includes/products/revues-redirect.php`) : page produit d'une revue vers la page du numéro ; catégorie « telechargements » vers « magazine ». Filtre `on_revues_page_numero_min`.

## Version anglaise
Pas de papier en anglais : créer un second modèle de boucle (image + « Choix d'achat du numéro », « Papier épuisé » vide, libellés en anglais), une page liée en anglais avec l'ID de requête `revues_numeros_en`, et les textes du « Total du choix » et du bouton en anglais.

## À recréer sur le site en ligne (rien de tout cela n'est dans le code)
1. Le modèle de boucle (français, et anglais).
2. La page : texte d'introduction, grille de boucle, conteneur flottant (position fixe, en bas à droite, ~30 % de large, pleine largeur sur téléphone) avec « Total du choix » et un bouton Elementor de classe CSS `on-revues-add`.
3. Remplacer ou rediriger la page de catégorie `/product-category/magazine/`.
4. Créer le champ `type_magazine` et le remplir, compléter `numero`.

## Remarque technique
La requête de la grille charge des produits WooCommerce, ce qui lance d'autres requêtes WordPress : le filtre de requête a une garde contre la rappel infini (sans elle, la page ne s'affiche plus).
