# Changelog — Maxcode_Popup

Toutes les évolutions notables du module sont consignées ici.
Format : [Keep a Changelog](https://keepachangelog.com/fr/1.0.0/), versionnage [SemVer](https://semver.org/lang/fr/).

## [1.1.2] - 2026-12-18 — Maxcode Core installé avec le module

### Modifié
- `maxcode/module-core` (^1.0.11) est requis par composer et `Maxcode_Core` figure dans la `sequence` du module : Maxcode Core est toujours installé avec lui. Aucun changement de code.

## [1.1.1] - 2026-12-09 — Onglet Maxcode by eBusiness360.fr

### Modifié
- Onglet de configuration renommé « Maxcode by eBusiness360.fr ».

## [1.1.0] - 2026-12-04 — Dates de début et de fin

### Ajouté
- **Période d'affichage** : réglages « Afficher à partir du » et « Afficher jusqu'au » (par vue de magasin), au format
  `AAAA-MM-JJ` ou `AAAA-MM-JJ HH:MM`, à l'heure du fuseau de la boutique. Une date de fin sans heure inclut toute la journée.
  Une date mal formée ou impossible est refusée à l'enregistrement.
- Les dates sont aussi vérifiées par le script : une page servie par le cache de page complète ou Varnish respecte
  l'heure de début et de fin. Après la fin, le contenu n'est plus rendu dans la page. L'aperçu `?mxc-popup=preview` ignore
  les dates.

## [1.0.3] — 2026-11-20

### Modifié
- Documentation : badge de version Packagist dans le README. Aucun changement de code.

## [1.0.2] - 2026-11-19 — Module gratuit

### Modifié
- Le module est publié gratuitement : le fichier `LICENSE` est le CLUF des modules gratuits (nombre illimité d'installations, code source complet, sans engagement de support ni de mise à jour).
- Documentation : `README.md` (anglais) et `README.fr.md` (français), prérequis et réglages détaillés.

## [1.0.1] - 2026-11-10

### Corrigé
- Commentaires du script de la popup en `/* */` au lieu de `//` : avec la minification HTML de Magento (`dev/template/minify_html`),
  un commentaire `//` avalait la suite du script une fois les lignes aplaties, et le site répondait en erreur 500.

## [1.0.0] - 2026-10-12 — Première version

### Ajouté
- **Popup d'accueil** affichée une seule fois à chaque nouveau visiteur, sur la page où il arrive, après un délai réglable.
- **Contenu éditable** : c'est un bloc CMS (Contenu > Blocs), un par vue de magasin avec le même identifiant, donc un texte
  par boutique, modifiable avec l'éditeur habituel.
- **Réglages** (Stores > Configuration > Maxcode > Popup, par vue de magasin) : activation, identifiant du bloc, nom de
  campagne (le changer réaffiche la popup à tous), délai, durée d'oubli, largeur maximale.
- Boîte `<dialog>` native : focus géré, fermeture par Échap, par la croix, par le fond ou par tout élément
  `data-mxc-popup-close`. Aucune bibliothèque JavaScript.
- Cookie fonctionnel `mxc_popup_<campagne>` sans donnée personnelle ; la popup ne s'ouvre ni dans le panier ni dans la
  commande, ni pour les robots d'indexation ; `?mxc-popup=preview` l'affiche à chaque chargement pour relire un texte.
- Réglage « attendre la disparition d'un élément » (sélecteur CSS) : la popup ne s'ouvre pas tant qu'un bandeau de cookies
  est affiché.
- Habillage par propriétés CSS personnalisées (`--mxc-popup-*`), redéfinissables par le thème.
- Traductions françaises embarquées.
