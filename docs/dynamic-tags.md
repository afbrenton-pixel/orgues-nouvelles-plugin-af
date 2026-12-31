# Balises dynamiques Elementor reprises de « Dynamic Tags »

Le plugin « Dynamic Tags » (fork RTO) n'est plus nécessaire : les balises que le site utilise réellement sont maintenant dans ce plugin, avec le même nom interne. Les modèles et pages Elementor existants n'ont donc pas à être modifiés.

Fichiers : `includes/elementor/dynamic-tags/` (chargé si Elementor est actif). Test : `tests/DynamicTagsTest.php`.

## Balises reprises

Relevé fait sur le site de test (copie de la production) en cherchant `dynamic-tags-` dans les modèles et pages Elementor :

| Balise | Nom interne | Utilisée dans |
| --- | --- | --- |
| Cookies | `dynamic-tags-cookies` | pages produit et abonnement, « Votre commande » / « Your order » (cookie `cookieyes-consent`) |
| Current-URL | `dynamic-tags-current-url` | « Résultats de la recherche », « Search Result EN » |
| Post-Type | `dynamic-tags-post-type` | « Boucle ressources », « Boucle résultat recherche » |
| Custom Callback | `dynamic-tags-custom-callback` | fonctions `on_lien_ressources`, `on_magazine_title`, `on_url_ressources` |
| Pods Field Relation Permalink | `dynamic-tags-pods-relation-permalink` | modèles « CD », « CD EN », « Page Magazine archivé » |

Les autres balises du plugin d'origine n'apparaissent dans aucun modèle ni page : elles ne sont pas reprises.

## Nouvelles balises à la place de Custom Callback

Trois balises dédiées remplacent les trois appels faits par « Custom Callback » (`includes/elementor/dynamic-tags/ressources-tags.php`). « Custom Callback » reste disponible pour la compatibilité : rien ne casse tant qu'on ne change pas les modèles.

| Fonction appelée | Nouvelle balise (groupe Site) | Modèles à modifier |
| --- | --- | --- |
| `on_lien_ressources` | « Lien de la ressource » (`on-lien-ressources`) | « Boucle ressources », « Boucle résultat recherche » |
| `on_magazine_title` | « Titre du numéro » (`on-magazine-title`) | « Boucle résultat recherche » (les paramètres `magazine` et `1` n'étaient pas utilisés par la fonction) |
| `on_url_ressources` | « Adresse avec la recherche » (`on-url-ressources`) | « Ressources Conteneur » et « Resources Conteneur EN » (une balise par catégorie : audio, partitions, photos…) |

Dans chaque modèle, remplacer la balise dynamique « Custom Callback » par la nouvelle. Pour « Adresse avec la recherche », mettre l'adresse de catégorie (ex. `/en/resource-kind/audio/`) dans le champ « Adresse » et garder le texte de repli.

## Différence avec l'ancien plugin

« Custom Callback » n'appelle plus n'importe quelle fonction PHP saisie dans Elementor, seulement une liste du plugin (`on_dynamic_tags_allowed_callbacks()`). Pour en autoriser une autre :

```php
add_filter('on_dynamic_tags_allowed_callbacks', function ($callbacks) {
    $callbacks[] = 'ma_fonction';
    return $callbacks;
});
```

« Current-URL » renvoie une adresse nettoyée (`esc_url_raw`) et détecte HTTPS avec `is_ssl()`.

## Retirer l'ancien plugin

1. Déployer cette version.
2. Désactiver « Dynamic Tags ». Tant qu'il est actif, les balises ci-dessus ne sont pas enregistrées par ce plugin, pour ne pas les déclarer deux fois.
3. Vérifier les pages qui utilisent les balises (recherche, ressources, pages CD et magazines archivés, produit, commande).
4. Supprimer le plugin.

Le plugin « Dynamic Conditions » est un autre plugin : il n'est pas touché par cette reprise.
