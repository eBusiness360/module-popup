<div align="center">

[English](README.md) · **Français**

# Maxcode Popup pour Magento 2

**Une popup d'accueil éditable, affichée une seule fois à chaque nouveau visiteur. Son contenu est un bloc CMS, par vue de magasin. Gratuit, sans dépendance externe.**

![Licence : CLUF gratuit](https://img.shields.io/badge/licence-CLUF%20gratuit-1E4FA3)
![Magento 2.4](https://img.shields.io/badge/Magento-2.4.x-F26322)
![PHP 8.2+](https://img.shields.io/badge/PHP-8.2%2B-777BB4)
![Packagist](https://img.shields.io/packagist/v/maxcode/module-popup?color=0F1E4D)

</div>

## Ce que fait le module

- **Une popup d'accueil affichée une seule fois**, sur la page où le visiteur arrive, après un délai que vous réglez.
- **Un contenu que vous modifiez dans l'admin.** C'est un bloc CMS (Contenu > Blocs), un par vue de magasin avec le
  même identifiant : un texte par boutique, modifiable avec l'éditeur habituel.
- **Des campagnes.** Le choix du visiteur est gardé par campagne. Changer le nom de la campagne réaffiche la popup à
  tout le monde : à faire pour chaque nouvelle annonce.
- **Compatible avec un bandeau de cookies.** Une popup modale rend le reste de la page inactif, bandeau compris.
  Indiquez le sélecteur CSS de votre bandeau : la popup attend qu'il ait disparu.
- **Prudente par défaut.** Jamais dans le panier, la commande, la page de confirmation ni la page de suivi de colis,
  et jamais pour les robots d'indexation. Un cookie fonctionnel, sans donnée personnelle.
- **Facile à relire.** Ajoutez `?mxc-popup=preview` à l'adresse d'une page pour afficher la popup à chaque
  chargement, sans cookie.
- **Légère.** Le contenu est dans un `<template>` : il n'est pas rendu dans la page et ses images ne se chargent qu'à
  l'ouverture. Aucune bibliothèque JavaScript.
- **Accessible.** Élément `<dialog>` natif (focus enfermé, Échap pour fermer), bouton de fermeture étiqueté, mouvement
  réduit respecté.
- **Traduit** en anglais et en français.

## Installation

```bash
bin/magento maintenance:enable
composer require "maxcode/module-popup:*"
bin/magento setup:upgrade
bin/magento setup:di:compile
bin/magento setup:static-content:deploy fr_FR en_US
bin/magento cache:flush
bin/magento maintenance:disable
```

- **Mise à jour** : les mêmes commandes, avec `composer update "maxcode/*"` à la place de la ligne `composer require`.
- Remplacez `fr_FR en_US` par les langues de votre boutique et de son administration.
- Mode développeur : sautez `setup:di:compile` et `setup:static-content:deploy`.

Le module n'a pas de schéma de base de données. Prérequis : Magento Open Source ou Adobe Commerce 2.4.x, PHP 8.2 ou
plus récent.

## Utilisation

1. **Contenu > Blocs** : créez un bloc par vue de magasin, tous avec **le même identifiant** (par défaut
   `maxcode_popup`), chacun rattaché à sa seule vue.
2. **Stores > Configuration > Maxcode by eBusiness360.fr > Popup**, à la portée voulue (défaut, site web ou vue de magasin) :

| Réglage | Effet |
|---|---|
| Activer la popup | active ou coupe la popup |
| Afficher à partir du | début facultatif, `AAAA-MM-JJ` ou `AAAA-MM-JJ HH:MM`, à l'heure de la boutique |
| Afficher jusqu'au | fin facultative, même format, par exemple `2026-12-18 12:00` ; une date sans heure inclut toute la journée |
| Identifiant du bloc CMS | le bloc affiché, `maxcode_popup` par défaut |
| Nom de la campagne | le changer réaffiche la popup à tout le monde |
| Délai avant l'ouverture (secondes) | 3 par défaut, 0 = dès que la page est prête |
| Ne pas réafficher pendant (jours) | 365 par défaut, 0 = jusqu'à la fermeture du navigateur |
| Attendre la disparition de cet élément (sélecteur CSS) | facultatif, pour un bandeau de cookies |
| Largeur maximale (pixels) | 520 par défaut |

3. Videz les caches `config`, `block_html` et `full_page`.

### Écrire le contenu

Le bloc est du HTML ordinaire. Classes fournies : `mxc-popup__title`, `mxc-popup__text`, `mxc-popup__btn`. Tout
élément portant l'attribut `data-mxc-popup-close` ferme la popup (un bouton « Découvrir », un lien…).

```html
<h2 class="mxc-popup__title">Un nouveau design</h2>
<p class="mxc-popup__text">Les mêmes produits, le même service.</p>
<button type="button" class="mxc-popup__btn" data-mxc-popup-close>Découvrir le site</button>
```

## Habillage

Votre thème peut redéfinir ces propriétés sur `:root` : `--mxc-popup-bg`, `--mxc-popup-color`, `--mxc-popup-radius`,
`--mxc-popup-accent`, `--mxc-popup-accent-contrast`, `--mxc-popup-focus`. Le fond sombre se règle sur
`.mxc-popup::backdrop`.

## À savoir

- **Les dates de début et de fin fonctionnent avec le cache de page complète et Varnish.** Le navigateur vérifie aussi
  les dates : une page mise en cache avant le début ou la fin ouvre ou masque quand même la popup à la bonne heure. Après
  la fin, la popup disparaît de la page dès que le cache est renouvelé. `?mxc-popup=preview` ignore les dates, pour
  relire une popup à l'avance.

- Google pénalise les fenêtres qui masquent le contenu dès l'arrivée depuis une recherche, surtout sur mobile.
  Gardez un message court, un délai de quelques secondes et une fermeture évidente.
- Le choix du visiteur est gardé dans le cookie `mxc_popup_<campagne>` (fonctionnel, sans donnée personnelle : il
  n'exige pas de consentement mais peut être cité dans la politique de cookies).

## Journal des modifications

Voir [CHANGELOG.md](CHANGELOG.md).

## Licence et support

Gratuit pour un nombre illimité d'installations Magento que vous possédez ou exploitez. Vous recevez le code
source complet et pouvez l'adapter à vos besoins ; la redistribution est interdite. Voir [LICENSE](LICENSE)
(CLUF des modules gratuits).

Fourni en l'état, **sans engagement de support ni de mise à jour**. Pour toute question et les services payants :
[ebusiness360.fr](https://www.ebusiness360.fr/contact/).
