---
title: Architecture
parent: Documentation développeur
nav_order: 1
---

# Architecture

## Les fichiers

| Fichier | Rôle |
|---|---|
| `setup.php` | Version, bornes GLPI, crochets (`plugin_init_tickettransfer`). |
| `hook.php` | Installation et désinstallation ; `plugin_tickettransfer_timeline_actions` : bouton et fenêtre dans le ticket. |
| `sql/install.php` | Tables, gabarit de notification par défaut, reprise des anciennes lignes d'historique, désinstallation. |
| `front/ticket.transfer.php` | La fenêtre (dans un cadre) et le transfert : contrôles, destinataires, attribution, statut, mail, historique. |
| `front/ajax/transfertargets.php` | Recherche combinée utilisateurs + groupes de la liste des destinataires. |
| `inc/transfer.class.php` | `PluginTickettransferTransfer` : un transfert (auteur, commentaire) et sa ligne d'historique. |
| `inc/mailqueue.class.php` | Mail par la file des notifications de GLPI, envoi immédiat, repli en envoi direct. |
| `inc/mailtemplate.class.php` | `PluginTickettransferMailtemplate` : présentation du mail, suivi du modèle, carte « Modèles de mails », images en envoi direct. |
| `inc/config.class.php`, `front/config.form.php` | Réglages généraux (statut, autorisations, gabarit) ; `mailDefs()` décrit le modèle du mail. |
| `inc/preference.class.php`, `front/preference.form.php` | Préférences de l'utilisateur, statut effectif (`getEffectiveStatusSetting`). |
| `inc/profile.class.php` | Droit `plugin_tickettransfer` : transférer (1), préférences (2). |

## Crochets GLPI

| Crochet | Effet |
|---|---|
| `timeline_actions` | Bouton dans la barre d'actions du ticket (actions « héritées » de GLPI). |
| `config_page`, `registerClass` (`Config`, `Preference`, `Profile`) | Onglets de configuration, de préférences et de profil. |
| `change_profile` | Droit rechargé au changement de profil. |

## Le parcours d'un transfert

```mermaid
sequenceDiagram
    participant T as Technicien
    participant F as ticket.transfer.php
    participant G as GLPI
    participant Q as File des notifications
    T->>F: destinataires, options, commentaire
    F->>F: droit, ticket visible et modifiable,<br/>adresses des utilisateurs et membres des groupes
    F->>G: attribution (Ticket_User, Group_Ticket), statut (Ticket::update)
    F->>Q: un mail par destinataire, envoi immédiat
    Q-->>F: envoyé / en file / échec
    F->>G: Log::history (action de plugin, new_id = transfert)
    F-->>T: « Ticket transféré. »
```

## Le modèle du mail

`PluginTickettransferConfig::mailDefs()` décrit le modèle : numéro, objet, HTML, texte, et empreintes des textes livrés
avant (`previous`). Le modèle en base est reconnu par son commentaire, `Created by the plugin tickettransfer`.

À « Mettre à jour », `installNotificationTemplate()` compare l'empreinte du modèle en base (`fingerprint()` : objet et
HTML, sans les espaces) :

- c'est celle d'un ancien texte : le texte actuel le remplace, sur place (même numéro) ;
- sinon : le modèle a été modifié, il n'est pas touché.

**Changer le texte livré** : ajoutez d'abord l'empreinte du texte actuel à `previous`, sinon les modèles installés
seront pris pour des modèles modifiés.

## Données

| Table | Contenu |
|---|---|
| `glpi_plugin_tickettransfer_configs` | Une ligne : statut par défaut et son activation, autorisations (préférences, fenêtre), gabarit. |
| `glpi_plugin_tickettransfer_preferences` | Une ligne par utilisateur : attribuer, remplacer, statut. |
| `glpi_plugin_tickettransfer_transfers` | Un transfert : ticket, auteur, commentaire, date. |

La ligne d'historique est une action de plugin (`linked_action = Log::HISTORY_PLUGIN + 1`, `itemtype_link` =
`PluginTickettransferTransfer`) : GLPI affiche *Transfert de ticket* dans la colonne *Champ* et appelle
`getHistoryEntry()`, qui ajoute la bulle du commentaire (`new_id` = numéro du transfert). Les lignes d'avant la
1.1.3, de simples messages, sont reprises à l'installation par leur texte.
