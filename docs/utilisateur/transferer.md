---
title: Transférer un ticket
parent: Guide utilisateur
nav_order: 1
---

# Transférer un ticket

## Ouvrir la fenêtre

Dans le ticket, l'icône de partage de la barre d'actions (bulle *Transférer ticket* au survol) ouvre la fenêtre.

![Le bouton dans la barre d'actions du ticket](../images/bouton.png)

Le bouton n'apparaît que si vous pouvez modifier le ticket et qu'il n'est ni résolu ni clos (un profil qui peut
modifier les entités le voit aussi sur un ticket résolu ou clos).

## Remplir la fenêtre

![La fenêtre de transfert](../images/fenetre.png)

| Champ | Effet |
|---|---|
| **Destinataires (utilisateurs / groupes)** | Une liste unique : tapez un nom, choisissez des utilisateurs et des groupes. L'adresse mail d'un utilisateur s'affiche au survol. Un groupe envoie le mail à tous ses membres actifs. |
| **Associer les utilisateurs transférés dans « Attribué à »** | Les destinataires (groupes compris) sont ajoutés aux attributions du ticket. |
| **Remplacer les utilisateurs déjà attribués** | Avec la case précédente : les attributions existantes (utilisateurs, groupes, fournisseurs) sont retirées avant. Le cadre gris rappelle ce qui va se passer. |
| **Statut** | Présent seulement si l'administrateur l'autorise : le statut que prendra le ticket après le transfert. |
| **Commentaire** | Texte libre, envoyé dans le mail et gardé avec le transfert. |

Cliquez sur **Transférer**. La fenêtre se ferme, le ticket se recharge et un message confirme *Ticket transféré.*

## Ce qui se passe à l'envoi

- **Un mail par destinataire** (chacun ne voit que sa propre adresse), avec le numéro, le titre et le lien du ticket,
  votre nom et le commentaire. Son texte vient du gabarit choisi par l'administrateur.
- Les mails passent par la **file d'attente des notifications** de GLPI : ils partent aussitôt, et un envoi en échec
  reste en file pour que GLPI le renvoie. Dans ce cas, un message vous prévient, mais le transfert est fait.
- Si la case est cochée, les destinataires sont **attribués** au ticket.
- Si un statut est prévu (par vos préférences, l'administrateur ou la fenêtre), le ticket le **prend**.

## La trace dans l'historique

L'onglet **Historique** du ticket montre une ligne *Transfert de ticket* : « X a transféré le ticket à : … ». Une bulle
**(i)** affiche au survol le commentaire envoyé dans le mail.

## Si le transfert est refusé

| Message | Cause |
|---|---|
| *Veuillez sélectionner au moins un utilisateur ou un groupe.* | Aucun destinataire. |
| *Adresse email manquante pour : …* | Un utilisateur sans adresse mail, ou un groupe dont aucun membre n'en a. Rien n'est envoyé : retirez-le ou demandez qu'on complète son adresse. |
| *Vous n'avez pas le droit d'attribuer ce ticket.* | La case d'attribution est cochée mais votre profil ne peut pas attribuer. Décochez-la. |
| *Échec de l'envoi de l'email.* | Aucun mail n'a pu partir ni être mis en file : prévenez l'administrateur. |
