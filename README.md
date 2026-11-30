<p align="center"><img src="public/images/chez-aka/logo-chez-aka.png" alt="Chez Aka logo" width="115"></p>

<h1 align="center">Chez Aka — Restaurant · Bar · Live Music</h1>

<p align="center"><strong>A responsive restaurant web application built with Symfony</strong><br>Table reservations · Click & Collect · Stripe test payments · Back-office</p>

<p align="center"><strong>English</strong> | <a href="#français">Français</a></p>

> **Project status — November 2026:** developed and tested locally as part of the French *Développeur Web et Web Mobile (DWWM)* training programme. **Not yet deployed to a public hosting service.** Online payments are tested with Stripe's test environment only.

## About the project

Chez Aka is a musical restaurant concept based in Bordeaux, France. The website brings the venue, its food and its live-music atmosphere together in one place. Beyond presenting the restaurant, the application lets visitors request a table, customers order food for collection, and staff manage day-to-day operations.

I designed and developed this application to practise the complete web development workflow: requirements analysis, wireframes, desktop/mobile mockups, relational database modelling, front-end integration, Symfony back-end development, payment integration, security and testing.

**Designed and developed by Mohammed BENERROUA** as a DWWM training project.

## Features

| Area | Implemented functionality |
| --- | --- |
| Public website | Home page, restaurant presentation, digital menu and event listings |
| Digital menu | Categories and products loaded from MySQL, with descriptions, prices and visibility settings |
| Reservations | Date, time, party size and preferred area; availability checked against service days and capacity |
| Reservation management | Requests initially pending; confirmation or refusal by restaurant staff |
| Click & Collect | Eligible products, session-based cart, quantity updates, removal and server-side total calculation |
| Customer accounts | Registration and login; authentication required to finalise a collection order |
| Checkout | Selection of a configured service day and collection time; order and order-line creation |
| Stripe | Hosted Stripe Checkout in **test mode**, payment-attempt records and signature-verified webhook |
| Order management | Administrative monitoring of payment, preparation and collection statuses |
| Emails | Reservation/order notifications using Symfony Mailer, tested with a development mail service |
| Back-office | Product/category management, events, service days, reservations and customer orders |
| Legal information | `/mentions-legales` page, linked in the common footer; currently describes the local training version |

### Restaurant rules

- Regular opening days: **Wednesday to Saturday**, with exceptional openings/closures handled through service days.
- Dinner service: **7:30 p.m.–10:30 p.m.**; reservation time slots: approximately **8:00 p.m.–9:30 p.m.**
- Default reservation capacities: **25 indoor seats** and **14 terrace seats**, configurable per service day.
- Online table requests are limited to **12 guests**; larger parties require direct contact.
- The intended Click & Collect collection window is **8:30 p.m.–10:30 p.m.**; an older 8:00 p.m. option must be reconciled before public launch.
- Recurring music jams are part of the venue's programme; one-off concerts can be published as events.

## Technology stack

| Layer | Technologies |
| --- | --- |
| Language & framework | PHP **8.2+**, Symfony **7.4**, object-oriented PHP |
| Server-side rendering | Twig, Symfony Forms and Validator |
| Interface | HTML5, CSS3, responsive/mobile-first layouts, JavaScript |
| Front-end assets | Symfony AssetMapper / Importmap, Stimulus and Turbo |
| Database | MySQL, Doctrine ORM, repositories and migrations |
| Authentication & security | Symfony Security, role-based access, password hashing and CSRF protection |
| Payments | Stripe PHP SDK, Checkout Sessions and webhooks |
| Emails | Symfony Mailer; development email testing |
| Tools | Composer, Git/GitHub, VS Code, browser developer tools, Lighthouse, W3C validators and PHPUnit |

**Visual identity:** dark backgrounds (`#120D10`), burgundy (`#8F2435`), gold (`#D7AD67`) and cream (`#F7F2ED`). The CSS font stack is `Arial, Helvetica, sans-serif`. The interface was designed from wireframes and desktop/mobile mockups.

## Application structure

```text
assets/                 CSS and JavaScript source files
config/                 Symfony configuration
migrations/             Doctrine database migrations
public/                 Public entry point and images
src/
  Controller/            HTTP routes and request handling
  Entity/                Doctrine entities
  Repository/            Database queries
  Service/               Cart, Stripe and email services
  Form/                  Symfony forms
  Command/               CLI commands, including admin creation
templates/               Twig templates (public pages and back-office)
tests/                   PHPUnit tests
composer.json            PHP dependencies
importmap.php            JavaScript import map
phpunit.dist.xml         PHPUnit configuration
```

A typical page follows **browser → Symfony route/controller → service/repository → Doctrine/MySQL → Twig response**. Stripe notifies the application through a separate signed webhook; the browser return page alone does not confirm payment.

## Local installation

### Requirements

- PHP **8.2 or higher**, with the extensions required by Symfony and Doctrine
- Composer
- MySQL server
- Symfony CLI (recommended) or another local PHP web server
- Optional for payment/email testing: Stripe test account and CLI, plus a development SMTP provider

### 1. Get the code and dependencies

```bash
git clone https://github.com/bener-mohammed/chez-aka.git
cd chez-aka
composer install
```

### 2. Configure your environment

Create a local `.env.local` file (ignored by Git) and adapt the values to your machine and test accounts:

```dotenv
APP_ENV=dev
APP_SECRET=replace_with_a_local_random_secret
DATABASE_URL="mysql://USER:PASSWORD@127.0.0.1:3306/chez_aka?serverVersion=8.0.0&charset=utf8mb4"
MAILER_DSN="smtp://USER:PASSWORD@MAIL_HOST:MAIL_PORT"
STRIPE_SECRET_KEY="sk_test_replace_me"
STRIPE_WEBHOOK_SECRET="whsec_replace_me"
```

The database connection string and MySQL version are **examples**, not production credentials. Replace all placeholder values. Never commit `.env.local`, test credentials or real secrets.

### 3. Create the database

```bash
php bin/console doctrine:database:create
php bin/console doctrine:migrations:migrate
```

The database schema is created by the project's Doctrine migrations. Restaurant data (products, categories, events and service days) must then be entered through the available administration features or an authorised local dataset.

### 4. Start the application

```bash
symfony server:start
```

Visit `http://127.0.0.1:8000` (or the address shown by the server).

To create an administrator locally, run the application's interactive command:

```bash
php bin/console app:create-admin
```

### 5. Optional: test a Stripe webhook

Use **test API keys only**. With the local server running, the Stripe CLI can forward events to:

```bash
stripe listen --forward-to localhost:8000/stripe/webhook
```

Set `STRIPE_WEBHOOK_SECRET` to the webhook signing secret printed by that CLI session, then restart/reload the application as required. Use Stripe's test cards, never a real payment card for these tests.

## Tests and quality checks

The following checks were performed during development; their scope is intentionally limited:

| Check | Observed result |
| --- | --- |
| Symfony Twig lint | **47 Twig templates** passed at the time of the check |
| W3C HTML | **No errors or warnings** on the home and reservation pages checked |
| W3C CSS | **No errors** in `assets/styles/app.css` at the time of the check |
| PHPUnit | **5 CartService unit tests**, **13 assertions**, no notices |
| Responsive | Manual desktop/mobile checks and navigation corrections |
| Lighthouse | Sample local performance score improved from **68 to 97** after optimisation, including WebP images |
| Functional tests | Reservations, cart, Stripe payment/cancellation, webhook, database statuses and order management |

Reproduce the automated checks:

```bash
php bin/console lint:twig templates/
php bin/phpunit tests/Service/CartServiceTest.php --testdox
```

The unit tests cover unavailable products, invalid quantities, removing an item, clearing the cart and calculating total quantity. They use a simulated repository and an in-memory session, **without connecting to MySQL**.

These results are not a claim of full test coverage. The CSS/Twig checks were performed before the latest legal-page changes and should be rerun before a release. W3C validation and Lighthouse scores are **not** a complete accessibility or security audit.

## Security, privacy and accessibility

- Symfony authentication and access controls protect customer-specific and administrative operations.
- CSRF tokens protect relevant state-changing actions.
- Payment confirmation relies on the Stripe webhook and signature verification, rather than solely on the browser redirect.
- Card details are entered on Stripe's hosted Checkout page, not stored directly in the Chez Aka database.
- The legal-notices page explains the **current local/project status**. It does not yet replace a complete privacy policy or fully verified production legal notices.
- GDPR-related work and accessibility considerations were documented. **No complete GDPR compliance assessment or RGAA audit has been performed.**

## Known limitations and next steps

This is a working **training project**, not a production-ready public service. Before deploying it, the following areas need further work:

1. Prevent multiple simultaneously payable Stripe Checkout Sessions for the same order and strengthen webhook/payment consistency checks.
2. Align all collection-time options with the intended 8:30 p.m. start.
3. Complete production configuration, HTTPS, secrets handling, backups and operational monitoring.
4. Identify the actual publisher and hosting provider; complete legal notices, privacy information, retention periods and user-rights processes.
5. Perform deeper accessibility (including applicable RGAA-related checks), security and end-to-end testing.
6. Rerun validation checks after the latest changes and prepare the real email and payment environment before launch.

**Hosting:** OVHcloud is being considered, but **the application is not currently hosted there**.

## Author and repository

**Mohammed BENERROUA** — design and development, DWWM training project (2026).

Repository: [github.com/bener-mohammed/chez-aka](https://github.com/bener-mohammed/chez-aka)

**Usage / licence:** `composer.json` identifies this project as `proprietary`. No open-source licence has been granted by this README.

---

<a id="français"></a>

# Chez Aka — Restaurant · Bar · Musique

**Application web responsive développée avec Symfony**  
Réservation de tables · Click & Collect · Paiements de test Stripe · Administration

[English](#chez-aka--restaurant--bar--live-music) | **Français**

> **État du projet — novembre 2026 :** application développée et testée localement dans le cadre de ma formation *Développeur Web et Web Mobile (DWWM)*. **Elle n'est pas encore déployée sur un hébergement public.** Les paiements utilisent uniquement le mode test de Stripe.

## Présentation du projet

Chez Aka est un concept de restaurant musical à Bordeaux. Le site présente le lieu, sa cuisine et son ambiance musicale. Il permet aussi aux visiteurs de demander une réservation, aux clients de commander à emporter et à l'équipe de gérer l'activité du restaurant.

J'ai conçu et développé cette application pour mettre en pratique l'ensemble des étapes d'un projet web : analyse des besoins, wireframes, maquettes ordinateur/mobile, modélisation de la base de données, intégration front-end, développement back-end Symfony, paiement en ligne, sécurité et tests.

**Site conçu et développé par Mohammed BENERROUA**, dans le cadre de ma formation DWWM.

## Fonctionnalités

| Partie | Fonctionnalités réalisées |
| --- | --- |
| Site public | Accueil, présentation du restaurant, carte et événements |
| Carte dynamique | Catégories et produits depuis MySQL, descriptions, prix et visibilité |
| Réservations | Choix du jour, de l'heure, du nombre de personnes et de l'espace ; vérification des disponibilités |
| Gestion des réservations | Demandes d'abord en attente, puis acceptées ou refusées par le restaurant |
| Click & Collect | Produits autorisés, panier en session, modification des quantités, suppression et calcul du total côté serveur |
| Comptes clients | Inscription et connexion ; connexion obligatoire pour finaliser la commande |
| Commandes | Choix d'un jour de service et d'un créneau de retrait, enregistrement de la commande et de ses lignes |
| Stripe | **Mode test**, Checkout hébergé, historique des tentatives et webhook avec vérification de signature |
| Suivi des commandes | Statuts du paiement, de la préparation et du retrait dans l'administration |
| E-mails | Notifications de réservation et de commande via Symfony Mailer, testées avec un service de messagerie de développement |
| Administration | Produits, catégories, événements, jours de service, réservations et commandes |
| Mentions légales | Page `/mentions-legales`, accessible depuis le pied de page, adaptée au contexte local actuel |

### Règles de fonctionnement du restaurant

- Ouverture habituelle **du mercredi au samedi**, avec gestion des exceptions par les jours de service.
- Dîner de **19 h 30 à 22 h 30** ; créneaux de réservation d'environ **20 h à 21 h 30**.
- Capacité par défaut : **25 personnes en salle** et **14 en terrasse**, paramétrable par jour de service.
- Réservation en ligne jusqu'à **12 personnes** ; au-delà, contact direct avec le restaurant.
- Retrait Click & Collect prévu de **20 h 30 à 22 h 30** ; une ancienne option à 20 h doit être harmonisée avant la mise en ligne.
- Les jams habituelles font partie du fonctionnement du lieu ; les concerts ponctuels peuvent être publiés comme événements.

## Technologies utilisées

| Domaine | Technologies |
| --- | --- |
| Langage et framework | PHP **8.2 minimum**, Symfony **7.4**, programmation orientée objet |
| Pages et formulaires | Twig, Symfony Forms et Validator |
| Interface | HTML5, CSS3, JavaScript, responsive et Mobile First |
| Ressources front-end | Symfony AssetMapper / Importmap, Stimulus et Turbo |
| Base de données | MySQL, Doctrine ORM, repositories et migrations |
| Connexion et sécurité | Symfony Security, gestion des rôles, hachage des mots de passe et CSRF |
| Paiement | SDK Stripe pour PHP, Checkout Sessions et webhooks |
| E-mails | Symfony Mailer et environnement de test |
| Outils | Composer, Git/GitHub, VS Code, outils du navigateur, Lighthouse, validateurs W3C et PHPUnit |

**Identité visuelle :** fonds sombres (`#120D10`), bordeaux (`#8F2435`), doré (`#D7AD67`) et crème (`#F7F2ED`). La police définie dans le CSS est `Arial, Helvetica, sans-serif`. L'interface a été préparée à partir de wireframes et de maquettes ordinateur/mobile.

## Organisation de l'application

```text
assets/                 Fichiers CSS et JavaScript
config/                 Configuration Symfony
migrations/             Migrations Doctrine
public/                 Point d'entrée public et images
src/
  Controller/            Routes et traitement HTTP
  Entity/                Entités Doctrine
  Repository/            Requêtes à la base de données
  Service/               Panier, Stripe et e-mails
  Form/                  Formulaires Symfony
  Command/               Commandes CLI, dont création d'un administrateur
templates/               Templates Twig publics et back-office
tests/                   Tests PHPUnit
composer.json            Dépendances PHP
importmap.php            Configuration des modules JavaScript
phpunit.dist.xml         Configuration PHPUnit
```

Pour une page classique : **navigateur → route/contrôleur Symfony → service/repository → Doctrine/MySQL → réponse Twig**. Stripe communique séparément avec l'application via un webhook signé ; le simple retour du navigateur ne valide pas le paiement.

## Installation en local

### Prérequis

- PHP **8.2 ou supérieur**, avec les extensions requises par Symfony et Doctrine
- Composer
- Un serveur MySQL
- Symfony CLI (recommandé) ou un autre serveur PHP local
- Pour les essais facultatifs : un compte Stripe test, Stripe CLI et un service SMTP de développement

### 1. Récupérer le projet

```bash
git clone https://github.com/bener-mohammed/chez-aka.git
cd chez-aka
composer install
```

### 2. Configurer l'environnement

Créer un fichier `.env.local` (ignoré par Git) avec les paramètres adaptés à son poste. Exemple :

```dotenv
APP_ENV=dev
APP_SECRET=remplacer_par_une_valeur_aleatoire_locale
DATABASE_URL="mysql://USER:PASSWORD@127.0.0.1:3306/chez_aka?serverVersion=8.0.0&charset=utf8mb4"
MAILER_DSN="smtp://USER:PASSWORD@MAIL_HOST:MAIL_PORT"
STRIPE_SECRET_KEY="sk_test_a_remplacer"
STRIPE_WEBHOOK_SECRET="whsec_a_remplacer"
```

La chaîne MySQL et la version du serveur sont fournies **à titre d'exemple**. Il faut remplacer toutes les valeurs fictives. Ne jamais envoyer de vrais mots de passe ou clés secrètes sur GitHub.

### 3. Créer la base

```bash
php bin/console doctrine:database:create
php bin/console doctrine:migrations:migrate
```

Les migrations Doctrine créent la structure de la base. Il faut ensuite renseigner les produits, catégories, événements et jours de service depuis l'administration ou avec des données locales autorisées.

### 4. Démarrer le site

```bash
symfony server:start
```

Ouvrir `http://127.0.0.1:8000` ou l'adresse indiquée par le serveur.

Une commande interactive permet de créer un administrateur local :

```bash
php bin/console app:create-admin
```

### 5. Tester les webhooks Stripe (facultatif)

Utiliser uniquement les **clés de test Stripe**. Avec le serveur local démarré, Stripe CLI peut transférer les événements vers :

```bash
stripe listen --forward-to localhost:8000/stripe/webhook
```

Renseigner `STRIPE_WEBHOOK_SECRET` avec le secret de signature affiché par la commande, puis recharger l'application si nécessaire. Pour les essais, utiliser les cartes de test Stripe, jamais une vraie carte bancaire.

## Tests et qualité

Les contrôles suivants ont été effectués pendant le développement. Leurs résultats concernent les fichiers et les pages vérifiés :

| Vérification | Résultat observé |
| --- | --- |
| Syntaxe Twig | **47 templates valides** lors du contrôle |
| HTML W3C | **Aucune erreur ni avertissement** sur l'accueil et la réservation |
| CSS W3C | **Aucune erreur** dans `assets/styles/app.css` lors du contrôle |
| PHPUnit | **5 tests unitaires CartService**, **13 assertions**, aucune notice |
| Responsive | Vérifications manuelles ordinateur/mobile et correction de la navigation |
| Lighthouse | Performance mesurée en local passée de **68 à 97** sur des audits ponctuels, notamment après conversion WebP |
| Tests fonctionnels | Réservation, panier, paiement/annulation Stripe, webhook, statuts MySQL et suivi des commandes |

Commandes pour relancer les tests automatisés :

```bash
php bin/console lint:twig templates/
php bin/phpunit tests/Service/CartServiceTest.php --testdox
```

Les tests PHPUnit vérifient le refus des produits indisponibles, les quantités incorrectes, la suppression d'un article, le vidage du panier et le calcul de la quantité totale. Ils utilisent un repository simulé et une session en mémoire, **sans accès à MySQL**.

Ces contrôles ne signifient pas que toute l'application est couverte par des tests. Les vérifications CSS/Twig ont été réalisées avant les dernières modifications de la page légale : elles devront être relancées avant la mise en ligne. Les validateurs W3C et Lighthouse ne remplacent pas un audit complet de sécurité ou d'accessibilité.

## Sécurité, RGPD et accessibilité

- Symfony gère l'authentification et les contrôles d'accès aux opérations personnelles et administratives.
- Les actions sensibles concernées utilisent une protection CSRF.
- La confirmation du paiement dépend du webhook Stripe signé, pas uniquement de la redirection du navigateur.
- Les données de carte bancaire sont saisies sur la page Stripe Checkout, et non enregistrées directement dans la base de Chez Aka.
- La page « Mentions légales » décrit la situation actuelle du projet en local. Elle ne remplace pas encore une politique de confidentialité complète ni des informations juridiques de production vérifiées.
- Le RGPD et l'accessibilité ont été pris en compte dans la démarche. **Aucun audit complet de conformité RGPD ou RGAA n'a été réalisé.**

## Limites connues et améliorations prévues

Chez Aka est un **projet de formation fonctionnel en local**, mais pas encore un service prêt pour une exploitation publique. Avant le déploiement, il faudra notamment :

1. Empêcher plusieurs sessions Stripe encore payables pour une même commande et renforcer les contrôles de cohérence du paiement/webhook.
2. Harmoniser tous les créneaux de retrait avec le début prévu à 20 h 30.
3. Préparer l'environnement de production : HTTPS, secrets, sauvegardes et suivi des erreurs.
4. Compléter l'identité de l'éditeur et les coordonnées de l'hébergeur, ainsi que l'information RGPD, la conservation des données et l'exercice des droits.
5. Approfondir les contrôles d'accessibilité, notamment au regard des exigences applicables et du RGAA, ainsi que les tests de sécurité et de bout en bout.
6. Relancer les validations après les dernières modifications et configurer les vrais services de messagerie/paiement avant ouverture.

**Hébergement :** OVHcloud est envisagé, mais **le site n'y est pas actuellement hébergé**.

## Auteur et dépôt

**Mohammed BENERROUA** — conception et développement dans le cadre de ma formation DWWM (2026).

Dépôt : [github.com/bener-mohammed/chez-aka](https://github.com/bener-mohammed/chez-aka)

**Utilisation / licence :** le fichier `composer.json` indique `proprietary`. Ce README n'accorde pas de licence open source.
