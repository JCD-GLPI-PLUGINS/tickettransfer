# Transfert de ticket

[![Documentation](https://img.shields.io/badge/documentation-en%20ligne-1f6feb?style=for-the-badge)](https://glpi-jcd.github.io/tickettransfer/) ![GLPI](https://img.shields.io/badge/GLPI-11%20%7C%2012-0e8a16) ![Licence](https://img.shields.io/badge/licence-GPL%20v3-6e7781)

> 📖 **Documentation complète : [glpi-jcd.github.io/tickettransfer](https://glpi-jcd.github.io/tickettransfer/)**
>
> Guide utilisateur pas à pas, guide administrateur et documentation développeur, avec des captures.

Transfert de ticket (*tickettransfer*) est un plugin pour GLPI qui ajoute au ticket un bouton **Transférer** : il envoie le ticket par mail à un ou plusieurs **utilisateurs** ou **groupes**, avec un commentaire, et peut au passage les **attribuer** au ticket et en **changer le statut**. Le transfert est tracé dans l'historique du ticket.

![La fenêtre de transfert](https://glpi-jcd.github.io/tickettransfer/images/fenetre.png)

## Ce que fait le plugin

- **Bouton Transférer** dans la barre d'actions du ticket, fenêtre adaptée au téléphone.
- **Destinataires mêlés** : utilisateurs et groupes dans une même liste ; un groupe écrit à tous ses membres.
- **Attribution** des destinataires au ticket, en ajout ou en remplacement.
- **Statut après transfert** : réglage général, préférence de chacun, ou choix dans la fenêtre.
- **Mail par gabarit GLPI** modifiable, envoyé par la file des notifications (réessayé en cas d'échec).
- **Historique** : ligne « Transfert de ticket », commentaire en bulle au survol.

## Versions

| GLPI | Branche | Version du plugin | Téléchargement |
|---|---|---|---|
| 12.0.x | [`GLPI_12`](https://github.com/GLPI-JCD/tickettransfer/tree/GLPI_12) | 1.2.2 | [tickettransfer-1.2.2_glpi12](https://github.com/GLPI-JCD/tickettransfer/releases/tag/tickettransfer-1.2.2_glpi12) |
| 11.0.x | [`GLPI_11`](https://github.com/GLPI-JCD/tickettransfer/tree/GLPI_11) | 1.1.3 | [tickettransfer-1.1.3_glpi11](https://github.com/GLPI-JCD/tickettransfer/releases/tag/tickettransfer-1.1.3_glpi11) |

Prenez la version qui correspond à votre GLPI : une version prévue pour une série de GLPI ne s'installe pas sur une autre.

## Prérequis

- GLPI : la série indiquée dans le tableau des versions, avec la version de PHP qu'elle demande.
- L'envoi des mails de GLPI configuré. Aucun autre plugin n'est nécessaire.

## Installation

1. Téléchargez l'archive de la version qui correspond à votre GLPI (tableau ci-dessus).
2. Décompressez-la dans le dossier `plugins` de GLPI : le dossier doit s'appeler `tickettransfer`.
3. Dans GLPI, ouvrez **Configuration > Plugins**, cliquez sur **Installer**, puis sur **Activer**.

Pour une mise à jour, les droits et les réglages, suivez le [guide administrateur](https://glpi-jcd.github.io/tickettransfer/administrateur/).

## Documentation

- [Guide utilisateur](https://glpi-jcd.github.io/tickettransfer/utilisateur/) : transférer un ticket, préférences
- [Guide administrateur](https://glpi-jcd.github.io/tickettransfer/administrateur/) : installation, droits, statut après transfert, gabarit du mail, dépannage
- [Documentation développeur](https://glpi-jcd.github.io/tickettransfer/developpeur/) : architecture, données, tests
- [Journal des modifications](CHANGELOG.md)

## Licence

Distribué sous licence GNU GPL v3. © JCD Groupe — Joris Reinert.
