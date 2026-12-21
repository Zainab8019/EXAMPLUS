# 02 — Scrum avec Jira (équipe de 4)

## 1. Créer le projet Jira (une seule personne, ex. M1 = Scrum Master du Sprint 1)
1. https://www.atlassian.com/software/jira → compte gratuit (jusqu'à 10 utilisateurs).
2. **Create project → Software development → Scrum**. Nom : `ExamPlus`, clé : `EXAM`. Type : *team-managed* (plus simple).
3. **Project settings → People → Add people** : invitez les 3 autres membres + l'encadrant (rôle *Product Owner*, droits Admin ou Member).
4. Colonnes du board : `À faire` → `En cours` → `En revue (PR)` → `Terminé`. (Project settings → Board → Columns)

## 2. Importer le backlog prêt à l'emploi
`docs/jira_backlog.csv` contient ~35 user stories avec points d'effort, priorité et sprint.
Jira → **⚙ Settings → System → External system import → CSV** (ou "Import work items" selon la version) → choisir le fichier, mapper : Summary, Issue Type, Description, Priority, Labels, Sprint, Story point estimate.
Si l'import pose problème : créez les tickets à la main (copiez-collez depuis le CSV), c'est 20 minutes.
Puis assignez chaque ticket à son propriétaire (doc 01).

## 3. Les rôles Scrum
| Rôle | Qui | Fait quoi |
|---|---|---|
| Product Owner | L'encadrant (M. Ikdid) | Valide les besoins, priorise le backlog, accepte le résultat à la review |
| Scrum Master | Tournant : S1 M1, S2 M2, S3 M3, S4 M4, S5 M1, S6 M2 | Anime les réunions, lève les blocages, vérifie que Jira est à jour |
| Équipe dev | Les 4 | Analyse, code, tests, documentation |

## 4. Le rythme d'un sprint (1 semaine)
| Quand | Cérémonie | Durée | Contenu |
|---|---|---|---|
| Jour 1 | **Sprint Planning** | 45 min | Choisir les tickets du sprint, estimer, assigner, définir l'objectif |
| Chaque jour | **Daily Scrum** | 10 min (WhatsApp/Discord ok) | « Hier j'ai fait… / Aujourd'hui je fais… / Je suis bloquée par… » |
| Dernier jour | **Sprint Review** | 30 min | Démo à l'encadrant, il accepte ou refuse chaque ticket |
| Dernier jour | **Rétrospective** | 20 min | Ce qui a marché / à améliorer / 1 action concrète |

**Lancer un sprint dans Jira** : onglet *Backlog* → créer le sprint → glisser les tickets dedans → *Start sprint* (durée 1 semaine) → le board *Active sprint* se remplit.
**Terminer** : *Complete sprint* → les tickets non finis retournent au backlog (ou vont au sprint suivant).

## 5. Définition de « Terminé » (DoD) — à afficher dans l'équipe
- [ ] Code poussé sur une branche et **Pull Request mergée** dans `develop` après relecture
- [ ] Fonctionne en local (testé par une autre personne si possible)
- [ ] Pas de régression (`php artisan test` vert)
- [ ] Ticket Jira déplacé en *Terminé*

## 6. Lien Jira ↔ GitHub (traçabilité)
- Nommez branches et commits avec la clé du ticket : `feature/EXAM-12-banque-questions`, `git commit -m "EXAM-12 ajoute le CRUD des questions"`.
- Jira → **Apps → Explore more apps → GitHub for Jira** → connecter le dépôt : les commits/PR apparaissent dans le ticket.
- Option : *Project settings → Automation* → « Quand une PR est mergée → passer le ticket en Terminé ».

## 7. Les artefacts à montrer à l'encadrant / dans le rapport
- **Product Backlog** (liste priorisée), **Sprint Backlog** (tickets du sprint), **Burndown chart** (Reports → Burndown), **Velocity chart** (Reports → Velocity), compte rendu de chaque rétrospective.
- Faites une **capture d'écran du board à la fin de chaque sprint** : ça va directement dans le rapport.

## 8. Planning des 6 sprints (du cahier des charges)
| Sprint | Objectif | Livrable |
|---|---|---|
| S1 | Conception + socle | UML, maquettes Figma, dépôt Git, Laravel initialisé, auth + 3 rôles |
| S2 | Utilisateurs et structure pédagogique | Comptes, permissions, groupes, modules |
| S3 | Gestion des examens | Banque de questions, création/planification, barèmes |
| S4 | Passation + détection de triche | Chrono serveur, autosave, plein écran, incidents |
| S5 | Correction, résultats, sanctions | Auto-correction, correction manuelle, notes, sanctions |
| S6 | Stabilisation + déploiement | Tests, sécurité, Docker 2 serveurs, soutenance |

> Astuce soutenance : l'encadrant adore voir un Jira **vivant** (commentaires, tickets bougés, burndown). Ne remplissez pas tout la veille.
