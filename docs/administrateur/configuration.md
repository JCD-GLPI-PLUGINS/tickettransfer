---
title: Configuration et droits
parent: Guide administrateur
nav_order: 2
---

# Configuration et droits

## Les droits

**Administration → Profils → (le profil) → onglet Transfert de ticket** :

| Droit | Effet |
|---|---|
| **Transférer un ticket** | Le bouton dans les tickets et la fenêtre de transfert. |
| **Gérer la configuration depuis les préférences** | L'onglet *Transfert de ticket* de **Mes préférences**. |

Le bouton n'apparaît en plus que sur un ticket que l'utilisateur peut modifier, ni résolu ni clos. Un profil qui a le
droit de modifier les **entités** le voit sur tous les tickets qu'il peut consulter, résolus et clos compris.

## La configuration générale

**Configuration → Générale → onglet Transfert de ticket**, ou **Configuration → Plugins → Transfert de ticket**. Il
faut le droit *Configuration : mettre à jour* ; GLPI 12 redemande en plus votre mot de passe (*Zone sensible*).

Les cases de la carte **Transfert de ticket** contrôlent le statut et les possibilités de modification. Le gabarit d’e-mail figure dans sa propre carte. Le bouton **Sauvegarder** est en bas à droite.

![Les réglages généraux de Transfert de ticket](../images/admin_config.png)

| Réglage | Effet |
|---|---|
| **Modifier le statut du ticket après transfert (valeur par défaut globale)** et **Statut par défaut après transfert** | Le statut que prend le ticket après un transfert, pour tout le monde. |
| **Autoriser la modification dans les préférences utilisateur** | Chacun peut fixer son propre statut dans ses préférences. Désactivé : le réglage est masqué et ignoré. |
| **Autoriser la modification depuis le modal de transfert** | Une liste des statuts apparaît dans la fenêtre, pour choisir à chaque transfert. Désactivé : pas de liste, le statut prévu s'applique quand même. |
| **Gabarit de notification (e-mail de transfert)** | Le gabarit utilisé pour le mail (par défaut : *Transfert de ticket*). |

### Quel statut s'applique ?

| Réglage général | Préférence de l'utilisateur | Résultat |
|---|---|---|
| Non | Non | Statut inchangé |
| Oui | Non | Statut du réglage général |
| Non | Oui | Statut de la préférence |
| Oui | Oui | Statut de la préférence (le choix de l'utilisateur passe avant) |

Si la fenêtre propose la liste des statuts, le choix fait au moment du transfert l'emporte.

## Le mail

Le gabarit se modifie dans **Configuration → Notifications → Gabarits de notifications → Transfert de ticket**, une
traduction par langue (celle de la session de l'expéditeur est prise, sinon la traduction par défaut). Balises
reconnues :

| Balise | Valeur |
|---|---|
| `##ticket.id##` | Numéro du ticket |
| `##ticket.title##` | Titre du ticket |
| `##ticket.url##` | Lien vers le ticket (adresse de GLPI de la configuration générale) |
| `##transfer.author##` | Nom de la personne qui transfère |
| `##transfer.recipients##` | Noms des destinataires |
| `##transfer.comment##` | Commentaire saisi, ou *(aucun)* |

Sans gabarit utilisable, le plugin envoie un mail simple : numéro, titre, lien et commentaire.
