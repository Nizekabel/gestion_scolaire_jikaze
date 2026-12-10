<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

In addition, [Laracasts](https://laracasts.com) contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

You can also watch bite-sized lessons with real-world projects on [Laravel Learn](https://laravel.com/learn), where you will be guided through building a Laravel application from scratch while learning PHP fundamentals.

## Agentic Development

Laravel's predictable structure and conventions make it ideal for AI coding agents like Claude Code, Cursor, and GitHub Copilot. Install [Laravel Boost](https://laravel.com/docs/ai) to supercharge your AI workflow:

```bash
composer require laravel/boost --dev

php artisan boost:install
```

Boost provides your agent 15+ tools and skills that help agents build Laravel applications while following best practices.

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

## Accueil public et administration

L'accueil public présente l'Institut JIKAZE et reste accessible sans connexion. Les modules scolaires et financiers sont réservés aux utilisateurs authentifiés.
La page utilise les composants Bootstrap (navigation, carrousel, cartes, grille et pied de page) ainsi que trois photos locales stockées dans `public/images/`.

- Accueil public : `http://127.0.0.1:8000/`
- Connexion : `http://127.0.0.1:8000/connexion`
- Tableau de bord : `http://127.0.0.1:8000/administration`
- Cahier de côtes : `http://127.0.0.1:8000/cahiers-cotes`

Le compte initial de démonstration est `admin` / `admin`. Son mot de passe est stocké avec le hachage Laravel et sa création est idempotente. Ces identifiants doivent être remplacés avant toute mise en production.
Configurez `ADMIN_INITIAL_USERNAME`, `ADMIN_INITIAL_EMAIL` et `ADMIN_INITIAL_PASSWORD` dans `.env` avant le premier seeding : le seeder ne réinitialise pas un compte déjà créé.

La migration d'authentification ajoute uniquement `users.username`, nullable et unique. Elle ne modifie aucun compte existant. Après sauvegarde et vérification de la base, appliquez uniquement cette migration, puis créez le compte initial :

```sh
php artisan migrate --path=database/migrations/2026_12_10_084802_add_username_to_users_table.php --no-interaction
php artisan db:seed --class=AdminUserSeeder --no-interaction
```

La connexion est limitée à six tentatives par minute. La déconnexion invalide la session.

## Cahier de côtes

Le cahier de côtes réutilise les années, classes, inscriptions, matières, périodes, évaluations et notes déjà enregistrées. Son accès est protégé par la connexion.

- Connexion : `http://127.0.0.1:8000/connexion`
- Liste et sélection : `http://127.0.0.1:8000/cahiers-cotes`
- Impression : ouvrir un cahier puis choisir **Imprimer (A4 paysage)**.
- Excel : ouvrir un cahier puis choisir **Exporter en Excel**.

Le mode de conversion se configure dans la fiche de chaque matière. Par défaut, les matières existantes ne sont pas converties sur 10. Les évaluations de type `Examen` sont regroupées par semestre selon la période qui leur est associée. Les coefficients ne sont pas intégrés aux totaux.

La migration additive qui ajoute ce paramètre n'a pas été exécutée automatiquement. Après sauvegarde et vérification de la base, l'administrateur peut l'appliquer seule avec :

```sh
php artisan migrate --path=database/migrations/2026_12_09_183836_add_conversion_sur_dix_to_matieres_table.php
```

Cette migration ajoute une colonne à `matieres`; elle ne supprime ni ne met à jour les autres données scolaires.

Évitez de relancer toutes les migrations sans les avoir vérifiées : la migration existante `2026_12_09_075745_modifier_tarifs_frais_scolaires_par_niveau.php` contient une suppression de tarifs et présente aussi une incompatibilité SQLite. La commande ciblée ci-dessus évite de relancer cette migration historique.

## Dépendances Composer

Le fichier [`requirements/composer.json`](requirements/composer.json) contient les dépendances PHP directes nécessaires à l'application. Il utilise le dossier `vendor/` de la racine du projet.

Pour installer ou restaurer ces dépendances :

```sh
composer install --working-dir=requirements --no-interaction
```

Le fichier principal [`composer.json`](composer.json) reste la source officielle de l'application. Le manifeste dédié sert uniquement à documenter et restaurer les exigences Composer.

## Utilisation locale du tableau de bord

Le tableau de bord charge Bootstrap 5.3.9 depuis les fichiers versionnés dans `public/vendor/bootstrap/` (CSS, JavaScript avec Popper, cartes source et licence). Il n'a pas besoin d'accéder à un CDN et n'exige pas Node.js/npm pour afficher cette page.

Le bouton **Thème sombre / Thème clair** du tableau de bord suit le thème de l'appareil au premier accès, puis mémorise le choix dans le navigateur.

Pour lancer l'application avec le serveur Laravel :

1. Démarrez MySQL depuis XAMPP et vérifiez que les paramètres de connexion existants dans `.env` correspondent à votre base locale.
2. À la racine du projet, lancez `php artisan serve --host=127.0.0.1 --port=8000`.
3. Ouvrez `http://127.0.0.1:8000`.

Si l'application utilise Apache/XAMPP au lieu du serveur Laravel, le document root doit pointer vers le dossier `public/`. Ne lancez pas `migrate:fresh`, `db:wipe` ni toutes les migrations sans avoir vérifié chacune d'elles.
