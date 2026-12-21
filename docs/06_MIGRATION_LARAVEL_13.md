# 06 — Laravel 13 : prérequis et différences avec Laravel 12

**Ce projet est construit sur le squelette officiel Laravel 13** (`composer.json` : `laravel/framework ^13.17`, `php ^8.3`).

## Prérequis IMPORTANT : PHP 8.3 minimum
Laravel 13 (sorti le 17 mars 2026) n'accepte plus PHP 8.2. Vérifiez : `php -v`.
- Si vous avez PHP 8.2 (cas fréquent avec un vieux XAMPP/Laragon) : installez PHP 8.3 ou 8.4, ou travaillez avec Docker (`docker-compose.local.yml` utilise déjà PHP 8.3, rien à installer à part Docker).
- Après changement de PHP : `composer install` (si Composer se plaint, `composer update`).

## Votre installation Laravel 12 locale
Elle ne gêne pas : le projet embarque son propre `composer.json`, donc `composer install` télécharge Laravel 13 dans `vendor/`. Il n'y a rien à « upgrader » globalement. Pour créer d'autres projets en 13 : `composer global update laravel/installer`.

## Ce qui a changé par rapport au squelette 12 (vérifié en comparant les deux squelettes officiels)
| Élément | Laravel 13 |
|---|---|
| PHP | ^8.3 |
| Paquets de dev | PHPUnit ^12.5, Tinker ^3.0, Pint ^1.27 (Sail retiré, `laravel/pao` ajouté) |
| Sessions | nouvelle option `serialization => json` (durcissement sécurité) |
| Cache | `serializable_classes => false` (le cache n'« unserialize » plus de classes PHP) ; nouveau driver `storage` ; verrous dans `framework/cache/locks` |
| Table `jobs` | `attempts` en `unsignedSmallInteger`, `connection`/`queue` en `string` |
| `bootstrap/app.php` | `shouldRenderJsonWhen(...)` pour les erreurs JSON (déjà intégré) |
| Modèle `User` | attributs PHP `#[Fillable]` / `#[Hidden]` **optionnels** : notre code garde la syntaxe `$fillable` qui reste valide |
| CSRF | formalisé sous le nom `PreventRequestForgery` (le comportement par défaut est conservé : `@csrf` et l'en-tête `X-CSRF-TOKEN` fonctionnent comme avant) |

Notre application n'utilise aucune API retirée : elle n'a pas de sérialisation de classes dans le cache ni dans la session.

## Si un jour vous devez migrer un autre projet 12 → 13
1. Nouvelle branche Git. 2. PHP ≥ 8.3. 3. Dans `composer.json` : `laravel/framework: ^13.0` et alignez les paquets de dev comme ci-dessus. 4. `composer update`. 5. `php artisan test` + test manuel. 6. Lire le guide officiel : https://laravel.com/docs/13.x/upgrade (la plupart des changements y sont notés « faible impact »).

## À dire à la soutenance
« Application développée avec Laravel 13 et PHP 8.3, déployée avec Docker (image php:8.3-fpm). »
