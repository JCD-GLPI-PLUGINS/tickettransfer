---
title: Documentation développeur
nav_order: 4
has_children: true
permalink: /developpeur/
---

# Documentation développeur

Pour qui reprend le code du plugin. Clé technique : `tickettransfer` (dossier, tables, droit) ; nom affiché :
« Transfert de ticket ».

| Page | Contenu |
|---|---|
| [Architecture](architecture.md) | Fichiers, crochets GLPI, parcours d'un transfert (schéma), données |
| [Tests et CI](tests.md) | Ce que vérifie la CI, le test des règles, publier une version |

## Deux branches, deux versions de GLPI

| Branche | GLPI | Version | Particularités |
|---|---|---|---|
| `GLPI_11` | 11.0.x | 1.1.x | Branche par défaut ; ce site est publié depuis son dossier `docs/`. Jeton CSRF, `Html::entities_deep()`. |
| `GLPI_12` | 12.0.x | 1.2.x | Propriétés typées, pas de jeton CSRF (contrôle d'origine du noyau), `htmlescape()`, exceptions HTTP. |

Toute correction se fait sur les **deux** branches. Releases : `tickettransfer-x.y.z_glpi11` et `_glpi12`, même numéro sur les deux branches.
