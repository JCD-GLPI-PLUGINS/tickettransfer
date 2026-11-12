---
title: Installation et mise à jour
parent: Guide administrateur
nav_order: 1
---

# Installation et mise à jour

## Prérequis

| Composant | GLPI 11 (branche `GLPI_11`) | GLPI 12 (branche `GLPI_12`) |
|---|---|---|
| GLPI | 11.0.x | 12.0.x |
| Version du plugin | 1.1.x | 1.2.x |
| PHP | 8.2 ou plus | 8.3 ou plus |
| Mails | Envoi des mails de GLPI configuré (**Configuration → Notifications**) | idem |

Aucun autre plugin n'est nécessaire.

## Installer

1. Téléchargez l'archive de la version qui correspond à votre GLPI, depuis les
   [releases du dépôt](https://jcd-forgejo.francecentral.cloudapp.azure.com/GLPI_PLUGIN_JORIS/tickettransfer/releases).
2. Décompressez-la dans le dossier `plugins` de GLPI : le dossier doit s'appeler `tickettransfer`.
3. **Configuration → Plugins** : **Installer**, puis **Activer** le plugin **Transfert de ticket**.

L'installation crée :

- trois tables (réglages, préférences des utilisateurs, transferts) ;
- le gabarit de notification **Transfert de ticket** (mail en français, modifiable) ;
- le droit *Transfert de ticket*, donné en entier (transférer et gérer ses préférences) au profil de la personne qui
  installe.

## Mettre à jour

1. Remplacez le dossier `plugins/tickettransfer` par celui de la nouvelle version.
2. **Configuration → Plugins** : cliquez sur **Mettre à jour** en face du plugin, puis **Activer** si GLPI le demande.

En ligne de commande : `php bin/console plugin:install tickettransfer --force`, puis
`php bin/console plugin:activate tickettransfer` (en tant qu'utilisateur du serveur web).

Les réglages, les préférences et le gabarit (s'il a été modifié) sont conservés. La mise à jour vers 1.1.3 / 1.2.2 a
rangé les anciennes lignes d'historique sous *Transfert de ticket*.

## Désinstaller

**Configuration → Plugins** : **Désactiver**, puis **Désinstaller**. Les tables, le gabarit et le droit sont
supprimés. Les lignes d'historique des tickets restent lisibles, comme simples messages ; les commentaires des
transferts, rangés dans la table du plugin, disparaissent.
