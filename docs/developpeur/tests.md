---
title: Tests et CI
parent: Documentation développeur
nav_order: 2
---

# Tests et CI

Le workflow `.github/workflows/ci.yml` tourne à chaque poussée sur la branche (`GLPI_11` ou `GLPI_12`), sur les
demandes de fusion, et à la demande (*workflow_dispatch*).

| Tâche | Ce qu'elle vérifie |
|---|---|
| **Syntaxe** | `php -l` sur chaque fichier, PHP 8.2 à 8.5 (GLPI 11) ou 8.3 à 8.5 (GLPI 12). |
| **GLPI — installation** | Vrai GLPI (11.0.12 ou 12.0.1) sur MariaDB, plugin installé et activé. |
| **GLPI — mise à jour** | Même chose en partant de la dernière release de la branche, puis `plugin:install --force`. |
| **Chargement des classes** | `.github/ci/load_classes.php`. |
| **Parcours des pages** | `.github/ci/smoke.py` : pages de GLPI et du plugin, dont un ticket avec ses onglets ; échoue sur une erreur 500 ou une ligne nouvelle dans `php-errors.log`. |
| **Règles du plugin** | `.github/ci/test_regles.php` (ci-dessous). |

## Le test des règles

| Règle | Contrôle |
|---|---|
| Accès | La fenêtre refuse un ticket que l'utilisateur ne peut pas consulter (`canViewItem`). |
| Historique | La reprise des lignes d'historique reconnaît l'ancien texte et le texte accentué ; sur la base de la CI, une ligne de chaque forme est reprise. |
| Textes | Plus de textes sans accents connus ; lien vers la documentation. |

Le transfert lui-même se vérifie à la main sur le GLPI 12 de test : fenêtre, destinataires, attribution, statut,
mail en file, ligne d'historique et sa bulle.

## Avant de pousser

- `php -l` sur les fichiers touchés ;
- les fichiers sont en LF : contrôler avec `git ls-files --eol` ;
- appliquer d'abord sur `GLPI_12`, puis sur `GLPI_11`.

## Publier une version

1. Monter `PLUGIN_TICKETTRANSFER_VERSION` dans `setup.php` et écrire la section du `CHANGELOG.md`.
2. Si la base change : compléter `sql/install.php` sans recréer les tables.
3. Pousser, attendre la CI verte, créer la release (`tickettransfer-x.y.z_glpi11` et `_glpi12`, même numéro sur les deux branches).
