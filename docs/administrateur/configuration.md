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

Le gabarit se modifie dans **Configuration → Notifications → Modèles de notifications → Transfert de ticket**, une
traduction par langue (celle de la session de l'expéditeur est prise, sinon la traduction par défaut). Balises
reconnues :

| Balise | Valeur |
|---|---|
| `##ticket.id##` | Numéro du ticket |
| `##ticket.title##` | Titre du ticket |
| `##ticket.url##` | Lien vers le ticket (adresse de GLPI de la configuration générale) |
| `##transfer.author##` | Nom de la personne qui transfère |
| `##transfer.recipients##` | Noms des destinataires |
| `##transfer.comment##` | Commentaire saisi |

Sans commentaire, la ligne du tableau qui contient cette balise est retirée du mail. Placée ailleurs, la balise donne
*(aucun)*.

Sans gabarit choisi, ou s'il est vide, le mail part avec le texte du plugin.

### Ajouter un logo ou un texte

Le modèle livré est neutre : ni logo, ni nom de société. Pour y mettre les vôtres :

1. **Configuration → Notifications → Modèles de notifications → Transfert de ticket**, puis ouvrez sa traduction.
2. Cliquez dans la case vide à gauche du titre, insérez l'image et réglez sa taille.
3. Ajoutez votre texte où vous voulez, puis enregistrez.

### La carte « Modèles de mails »

En bas de la page de réglages, elle donne l'état du modèle :

- **À jour** : c'est le texte du plugin. Une mise à jour du plugin le remplace s'il change.
- **Modifié, texte conservé** : vous l'avez changé, aucune mise à jour n'y touche. **Reprendre le nouveau modèle**
  remet le texte du plugin ; votre texte et votre logo sont alors perdus.
