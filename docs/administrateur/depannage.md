---
title: Dépannage
parent: Guide administrateur
nav_order: 3
---

# Dépannage

## Le bouton Transférer n'apparaît pas

- Le profil n'a pas le droit *Transférer un ticket*.
- Le ticket est résolu ou clos, ou l'utilisateur ne peut pas le modifier.
- Le plugin est *À mettre à jour* ou désactivé.
- Le ticket s'est ouvert sur un autre onglet que **Ticket** : le bouton est dans la barre d'actions, en bas de cet
  onglet.

## « Adresse email manquante pour : … »

L'utilisateur n'a pas d'adresse mail par défaut dans sa fiche, ou aucun membre actif du groupe n'en a. Complétez
la fiche, ou retirez ce destinataire. Rien n'est envoyé tant qu'un destinataire n'a pas d'adresse.

## Le mail n'arrive pas

- **Administration → File d'attente des notifications** : un envoi en échec y reste, avec son erreur, et GLPI le
  réessaie (tâche automatique *queuednotification*).
- Vérifiez l'envoi des mails de GLPI (**Configuration → Notifications → Configuration des suivis par courriels**, bouton
  de test).
- Les journaux `files/_log/mail.log` et `mail-error.log` tracent chaque envoi.

## Le statut ne change pas après un transfert

Aucun des réglages de statut n'est actif (voir [Configuration](configuration.md)), ou la préférence de l'utilisateur
est ignorée parce que la modification dans les préférences n'est pas autorisée.

## Accès refusé à la fenêtre de transfert

Le ticket n'est pas visible avec le profil et l'entité actifs de l'utilisateur, ou ce dernier ne peut pas le modifier.
Changez d'entité active si le ticket est dans une autre entité.

## Journaux

| Fichier | Contenu |
|---|---|
| `files/_log/php-errors.log` | Erreurs PHP de GLPI et des plugins. |
| `files/_log/mail.log`, `mail-error.log` | Envois de mails, réussis et en échec. |
