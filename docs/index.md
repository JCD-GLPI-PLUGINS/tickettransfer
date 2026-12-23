---
title: Accueil
nav_order: 1
permalink: /
---

# Transfert de ticket

Transfert de ticket (*tickettransfer*) est un plugin pour GLPI qui ajoute au ticket un bouton **Transférer** : il
envoie le ticket par mail à un ou plusieurs **utilisateurs** ou **groupes**, avec un commentaire, et peut au passage
les **attribuer** au ticket et en **changer le statut**. Le transfert est tracé dans l'historique du ticket.

![La fenêtre de transfert](images/fenetre.png)

## Par où commencer ?

| Vous êtes… | Lisez | Ce que vous y trouverez |
|---|---|---|
| **Utilisateur** : technicien | [Guide utilisateur](utilisateur/index.md) | Transférer un ticket, vos préférences |
| **Administrateur** : vous installez et réglez le plugin | [Guide administrateur](administrateur/index.md) | Installation, droits, statut après transfert, gabarit du mail, dépannage |
| **Développeur** : vous reprenez le code | [Documentation développeur](developpeur/index.md) | Architecture, données, tests |

## Le parcours d'un transfert

```mermaid
flowchart LR
    A["Ticket : bouton<br/>Transférer"] --> B["Destinataires<br/>(utilisateurs, groupes)<br/>et commentaire"]
    B --> C["Mail à chacun<br/>(file de GLPI)"]
    B --> D["Attribution et<br/>statut (au choix)"]
    C --> E["Ligne dans<br/>l'historique du ticket"]
```

## Versions

| GLPI | Version du plugin | Branche |
|---|---|---|
| GLPI 11.0.x | 1.1.5 | `GLPI_11` |
| GLPI 12.0.x | 1.1.5 | `GLPI_12` |

Le plugin ne dépend d'aucun autre. Les écrans sont les mêmes dans les deux versions. Les captures de cette
documentation viennent d'une instance de test : **toutes les données sont fictives**.
