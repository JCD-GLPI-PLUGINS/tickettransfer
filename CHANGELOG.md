# Journal des changements

## 1.1.5 — 2026-12-23

- **Mail de transfert** : nouvelle présentation, sobre et neutre (ni logo, ni nom de société). Les mêmes balises, le même objet et les mêmes destinataires.
- Sans commentaire, la ligne « Commentaire » n'apparaît plus.
- **Carte « Modèles de mails »** en bas des réglages : elle dit si le modèle est à jour ou modifié, avec un bouton pour reprendre celui du plugin.
- Mise à jour : un modèle jamais modifié prend la nouvelle présentation ; un modèle modifié est gardé.
- Sans modèle choisi, le mail part avec cette même présentation.
- Une image ajoutée au modèle est jointe au mail, même quand la file d'attente de GLPI est indisponible.

Copier le dossier de la version prévue pour votre GLPI, puis choisir « Mettre à jour » et « Activer » dans **Configuration → Plugins**.

## 1.1.4 — 2026-12-10

Les options de statut et le gabarit de notification sont présentés dans deux cartes, avec les champs natifs de GLPI.

Copier le dossier de la version prévue pour votre GLPI, puis choisir « Mettre à jour » et « Activer » dans **Configuration → Plugins**.

## 1.1.3 — 2026-11-20

Licence (20/11/2026) : GNU GPL v3 ou ultérieure, la même pour tous les plugins ; texte complet dans `LICENSE`.

**Numéro commun avec GLPI 11.** La version pour GLPI 12 porte désormais le même numéro que celle pour GLPI 11 : **1.1.3** (elle s'appelait 1.2.2). Seule l'étiquette dit la série : `tickettransfer-1.1.3_glpi11` et `tickettransfer-1.1.3_glpi12`.

Depuis la 1.2.2 : liens vers la documentation sur le Forgejo de JCD.

Aucun changement de base. Mise à jour : remplacer le dossier du plugin, puis « Mettre à jour » dans Configuration → Plugins (GLPI le propose, le numéro ayant changé), puis « Activer ».

## 1.2.2 — 2026-11-05

### Republication du 08/11/2026 (même numéro de version)

Copier les fichiers suffit : pas de « Mettre à jour » à lancer.

- **Accès** : la fenêtre de transfert refuse un ticket que l'utilisateur ne peut pas consulter (le droit de
  modifier les entités l'ouvrait sur n'importe quel ticket, même hors de ses entités).
- **Textes accentués** : fenêtre, messages, préférences, configuration, objet du mail de secours et ligne
  d'historique (« a transféré le ticket à »). La reprise des lignes d'historique reconnaît les deux textes.
- Le lien du plugin (Configuration → Plugins) mène à sa documentation (il était vide).
- **Documentation** : https://jcd-glpi-plugins.github.io/tickettransfer/ (guides utilisateur, administrateur et développeur).
- CI : les règles ci-dessus sont vérifiées sur un vrai GLPI (`.github/ci/test_regles.php`).

**Après la mise à jour : cliquer « Mettre à jour » dans Configuration → Plugins.**

- **Historique du ticket** : la ligne « X a transfere le ticket a : … » affiche « Transfert de ticket » dans la
  colonne « Champ », et une bulle (i) dont le survol montre le commentaire envoyé dans le mail (seulement s'il y en
  a un). Mécanisme natif de GLPI pour les plugins (`Log::HISTORY_PLUGIN`, `getHistoryEntry()`).
- **Nouvelle table `glpi_plugin_tickettransfer_transfers`** : un enregistrement par transfert (ticket, auteur,
  date, commentaire complet, sans la limite de 255 caractères de l'historique). La ligne d'historique pointe dessus
  par `glpi_logs.new_id`.
- **Migration** : les transferts déjà dans l'historique prennent aussi « Transfert de ticket » dans la colonne
  « Champ » ; leur commentaire n'avait jamais été enregistré, ils n'ont donc pas de bulle.
- **Désinstallation** : les lignes de transfert redeviennent de simples messages, lisibles sans le plugin, et la
  table des transferts est supprimée.
- Plugin désactivé : GLPI masque les lignes de transfert de l'historique (c'est le plugin qui les affiche) ; elles
  restent en base et réapparaissent à la réactivation.
- `plugin.xml` aligné sur la version du plugin (il indiquait encore 1.2.0).

## 1.2.1 — 2026-11-02

**Après la mise à jour : cliquer « Mettre à jour » dans Configuration → Plugins.**

- Mails texte sans pièce jointe envoyés par la file d'attente de GLPI : plus d'avertissement « Undefined array
  key "attach_documents_to_notifications_for_anonymous" » quand ce réglage manque dans la base de GLPI (vu en
  production le 02/11/2026).
- CI GitHub : syntaxe sur PHP 8.3 à 8.5, installation réelle dans GLPI 12.0.1, chargement de chaque classe,
  parcours des pages et de leurs onglets.

## 1.2.0 — 2026-10-12

Première version pour GLPI 12 (12.0.x). La série 1.1.x reste celle de GLPI 11.

- **Compatible GLPI 12 uniquement.** GLPI 12 déclare le type des propriétés de ses classes (`$rightname`,
  `$dohistory`…) ; une classe du plugin qui les redéfinit doit porter le même type, ce que GLPI 11 refuse. Les deux
  séries ne sont donc pas interchangeables.
- API retirées par GLPI 12 remplacées : `QueryExpression` global, `Html::entities_deep()` / `cleanInputText()`,
  `Html::displayErrorAndDie()` / `displayRightError()`.
- **Plus de jeton CSRF.** GLPI 12 contrôle l'origine de la requête (en-têtes `Sec-Fetch-Site` / `Origin`) : les
  champs `_glpi_csrf_token`, les en-têtes `X-Glpi-Csrf-Token` et les appels à `Session::checkCSRF()` /
  `getNewCSRFToken()` sont retirés.
- Inclusion de `inc/includes.php` retirée (obsolète).
- Aucune migration de base.

## 1.1.1 — 2026-10-06

- **Garanties d'envoi** : si la file d'attente est indisponible (écriture refusée, erreur de base), le mail part en direct comme avant — la file n'empêche jamais un envoi. Un mail envoyé aussitôt est mis en file avec une heure d'envoi décalée de 5 minutes, pour que la tâche « queuednotification » ne l'envoie pas une seconde fois pendant l'envoi immédiat.
- **Mail de transfert envoyé par la file d'attente des notifications de GLPI**, aussitôt : le résultat s'affiche
  toujours tout de suite. En cas d'échec, le transfert est enregistré (historique du ticket) et le mail reste en
  file : GLPI le renvoie automatiquement, un avertissement le dit. Un mail par destinataire : chacun ne voit plus les
  adresses des autres. Visible dans Administration → File d'attente des notifications. Aucune migration de base.
