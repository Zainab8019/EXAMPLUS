# 03 — GitHub : chacune pousse sa partie sans écraser les autres

## 1. Mise en place (UNE personne : M1)
```bash
cd examplus
git init -b main
git add . && git commit -m "EXAM-1 initialisation du projet Laravel + documentation"
# Sur github.com : New repository "examplus" (privé) -> copier l'URL
git remote add origin https://github.com/<compte>/examplus.git
git push -u origin main
git switch -c develop && git push -u origin develop
```
Sur GitHub : **Settings → Collaborators** : ajoutez les 3 autres + l'encadrant.
**Settings → Branches → Add rule** pour `main` ET `develop` : *Require a pull request before merging* + *Require approvals (1)*. Personne ne pousse directement sur `main`/`develop`.
(Le workflow `.github/workflows/ci.yml` lance les tests automatiquement à chaque PR.)

## 2. Les 3 autres membres : récupérer le projet (une fois)
```bash
git clone https://github.com/<compte>/examplus.git
cd examplus
git switch develop
composer install && cp .env.example .env && php artisan key:generate
# créer la base MySQL locale (ou utiliser docker-compose.local.yml), puis :
php artisan migrate --seed
```

## 3. Stratégie de branches
```
main        ← versions stables (fin de sprint, démo)
 └─ develop ← intégration continue de l'équipe
     ├─ feature/EXAM-16-banque-questions     (M2)
     ├─ feature/EXAM-23-chrono-serveur       (M3)
     └─ feature/EXAM-29-correction-auto      (M4)
```
Règle : **1 ticket Jira = 1 branche `feature/EXAM-xx-nom-court`**, créée depuis `develop`.

## 4. Le cycle de travail quotidien (à répéter pour chaque ticket)
```bash
git switch develop && git pull                      # 1. partir d'un develop à jour
git switch -c feature/EXAM-16-banque-questions      # 2. créer sa branche
# ... coder ... tester dans le navigateur ...
git status                                          # 3. vérifier qu'on ne touche QUE ses fichiers
git add app/Http/Controllers/Teacher resources/views/teacher
git commit -m "EXAM-16 ajoute le CRUD des questions QCM"
git push -u origin feature/EXAM-16-banque-questions # 4. pousser SA branche
```
5. Sur GitHub : **Compare & pull request** → base `develop` ← compare `feature/...` → remplir le modèle → **Reviewers : un autre membre** (idéalement le propriétaire du bloc touché).
6. Le relecteur commente / approuve → **Squash and merge** → supprimer la branche.
7. Tout le monde : `git switch develop && git pull`.

### Convention de commit
`EXAM-<n°> <verbe à l'infinitif/présent> <quoi>` — ex. `EXAM-24 corrige le calcul de la deadline`. Petits commits fréquents.

## 5. Éviter / résoudre les conflits
- Chacune reste dans ses dossiers (doc 01) → peu de conflits. Les routes sont déjà séparées en `routes/admin.php`, `teacher.php`, `student.php`.
- Avant de pousser : `git fetch && git rebase origin/develop` (ou `git merge origin/develop`) pour intégrer le travail des autres.
- Si conflit : Git marque `<<<<<<<` / `>>>>>>>` dans le fichier → garder le bon code → `git add <fichier>` → `git rebase --continue` (ou `git commit`). VS Code propose « Accept Current / Incoming / Both ».
- **Jamais** `git push --force` sur develop/main.
- **Ne commitez jamais** `.env`, `vendor/`, mots de passe (déjà dans `.gitignore`).

## 6. Fin de sprint
M-Scrum Master ouvre une PR `develop → main` (« Release Sprint N »), l'encadrant voit la démo, merge, puis `git tag sprint-N && git push --tags`.

## 7. Commandes de secours
| Problème | Commande |
|---|---|
| J'ai codé sur la mauvaise branche (pas encore commité) | `git stash` → `git switch bonne-branche` → `git stash pop` |
| Annuler le dernier commit (garder les modifs) | `git reset --soft HEAD~1` |
| Voir qui a modifié une ligne | `git blame fichier` |
| Voir l'historique graphique | `git log --oneline --graph --all` |

## 8. Où chaque membre pousse (rappel)
| Membre | Branches typiques | Dossiers |
|---|---|---|
| M1 | `feature/EXAM-*-auth`, `-admin`, `-docker` | Admin, Auth, models, migrations, docker, lang |
| M2 | `feature/EXAM-*-questions`, `-exams` | Teacher/QuestionController, ExamController, views teacher/questions & exams |
| M3 | `feature/EXAM-*-passation`, `-chrono`, `-antitriche` | Student/*, views student/*, CloseExpiredAttempts |
| M4 | `feature/EXAM-*-correction`, `-sanctions`, `-tests` | modèle Attempt (correction), CorrectionController, views grading, tests |
