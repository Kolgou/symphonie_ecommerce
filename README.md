# Stubborn

Boutique en ligne Symfony pour la marque de sweat-shirts Stubborn.

## Fonctionnalités

- Accueil avec présentation de la société et produits mis en avant
- Inscription, connexion et vérification d'e-mail
- Catalogue avec filtre par tranche de prix
- Fiche produit avec ajout au panier par taille
- Panier avec suppression d'article, total et paiement Stripe simulé en mode développement
- Back-office administrateur pour ajouter, modifier et supprimer des sweat-shirts
- Jeu de données initial avec utilisateurs et catalogue complet

## Comptes de démonstration

- Administrateur: `admin@stubborn.com` / `admin123`
- Client: `client@stubborn.com` / `client123`

## Installation locale

1. Configurer MySQL et créer la base `stubborn`.
2. Ajuster `.env` si besoin avec vos identifiants MySQL et Stripe.
3. Installer les dépendances avec Composer.
4. Créer le schéma et charger les fixtures.

```bash
(php bin/console doctrine:database:drop --force --if-exists)
php bin/console doctrine:database:create
php bin/console doctrine:schema:create
php bin/console doctrine:fixtures:load
```

## Lancement

```bash
php -S 127.0.0.1:8000 -t public/
```

## Tests

```bash
$env:COMPOSER_BINARY='C:\Users\ayoub\AppData\Local\Programs\Composer\composer.phar'
.\vendor\bin\simple-phpunit
```

## Stripe

Le service de paiement simule le règlement en mode test/développement. Avec une clé Stripe de test valide, le projet peut basculer vers un vrai checkout Stripe.
