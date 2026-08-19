# AgriStock

Application web de gestion de stock et de vente d'aliments pour bétail — achats, ventes (au sac ou au kilogramme), stock, clients, fournisseurs, crédits, dépenses, marges et rapports.

Construite avec Laravel 12, MySQL, Blade + Tailwind CSS + Alpine.js.

## Sommaire

- [Principe de gestion du stock](#principe-de-gestion-du-stock)
- [Stack technique](#stack-technique)
- [Installation](#installation)
- [Comptes par défaut](#comptes-par-défaut)
- [Rôles et permissions](#rôles-et-permissions)
- [Architecture](#architecture)
- [Modules](#modules)
- [Modèle de données](#modèle-de-données)

## Principe de gestion du stock

Le kilogramme est l'unité de référence de tout le stock. Chaque produit peut définir un **poids de sac** (`weight_per_bag`) ; les ventes et achats peuvent alors se faire indifféremment **au sac** ou **au kilogramme**, avec conversion automatique.

```
Achat de 100 sacs de 50 kg  → stock += 5 000 kg
Vente de 4 sacs (50 kg)     → stock -= 200 kg
Vente de 25 kg              → stock -= 25 kg
```

L'interface affiche systématiquement le stock en kg et son équivalent en sacs + reste (`Product::stockAsBagsAndKg()`).

## Stack technique

| Domaine | Choix |
|---|---|
| Backend | PHP 8.2+, Laravel 12 |
| Base de données | MySQL / MariaDB |
| Frontend | Blade, Tailwind CSS, Alpine.js |
| Authentification | Laravel Breeze |
| Rôles / permissions | Spatie Laravel-Permission |
| PDF (factures) | barryvdh/laravel-dompdf |
| Export Excel | maatwebsite/excel |

## Installation

Prérequis : PHP 8.2+, Composer, MySQL/MariaDB (ex. via XAMPP), Node.js.

```bash
composer install
npm install

cp .env.example .env
php artisan key:generate
```

Configurer la base de données dans `.env` :

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=agristock
DB_USERNAME=root
DB_PASSWORD=
```

Créer la base, migrer et peupler les données de référence (rôles, catégories de dépenses, catégories produits, utilisateur admin) :

```bash
php artisan migrate --seed
npm run build
```

Lancer le serveur de développement :

```bash
php artisan serve
```

L'application est disponible sur `http://127.0.0.1:8000`.

> L'extension PHP `gd` doit être activée (`extension=gd` dans `php.ini`) pour `maatwebsite/excel`.

## Comptes par défaut

Créé par `RolesAndUsersSeeder` :

| Email | Mot de passe | Rôle |
|---|---|---|
| `admin@agristock.test` | `password` | Administrateur |

À changer immédiatement en production (page **Utilisateurs**, réservée à l'Administrateur).

## Rôles et permissions

Gérés via Spatie Permission (`config/permission.php`, tables `roles`/`permissions`). Trois rôles seedés dans `database/seeders/RolesAndUsersSeeder.php` :

| Rôle | Accès |
|---|---|
| **Administrateur** | Toutes les permissions |
| **Vendeur** | Ventes, clients, paiements, consultation du stock, consultation des produits |
| **Gestionnaire** | Produits, catégories, achats, fournisseurs, stock, inventaires, paiements |

Les permissions sont nommées `<module>.view` / `<module>.manage` (ex. `products.manage`, `sales.view`). Elles sont vérifiées :
- côté routes via le middleware `permission:xxx` (voir `bootstrap/app.php` pour l'alias, `routes/web.php` pour l'usage) ;
- côté vues via `@can('xxx.manage')`.

## Architecture

```
app/
├── Models/          Eloquent — relations, casts, helpers métier (ex. Product::stockAsBagsAndKg)
├── Http/Controllers/ Contrôleurs fins : validation + délégation aux Services
├── Services/        Logique métier centralisée
│   ├── StockService.php     Entrées/sorties de stock, conversion sac↔kg, inventaire
│   ├── PurchaseService.php  Création d'un achat (lignes, stock, dette fournisseur)
│   ├── SaleService.php      Création d'une vente (lignes, stock, dette client)
│   ├── PaymentService.php   Paiements, soldes clients/fournisseurs (grand livre)
│   ├── AuditService.php     Journal d'audit
│   └── ReportService.php    Tableau de bord, rapports financiers
└── Exceptions/
    └── InsufficientStockException.php
```

Flux type d'une vente :

```
SaleController::store
    → SaleService::create (transaction DB)
        → StockService::decrease (par ligne, verrouillage produit)
        → PaymentService::debitCustomer / record (si acompte)
```

Chaque mouvement de stock est tracé dans `stock_movements` (type, quantité signée, référence polymorphe vers l'achat/la vente/l'ajustement, utilisateur). Les soldes clients/fournisseurs sont tracés dans `customer_accounts` / `supplier_accounts` (grand livre débit/crédit avec solde après opération), en plus du champ `balance` dénormalisé sur `customers`/`suppliers` pour un accès rapide.

## Modules

Tableau de bord · Produits & catégories · Fournisseurs · Clients · Achats · Ventes (sac/kg) · Stock (mouvements + inventaire) · Paiements & crédits · Dépenses · Marges & bénéfices · Facture PDF · Rapports · Utilisateurs & rôles · Paramètres (informations d'entreprise pour les factures).

## Modèle de données

Tables principales : `products`, `categories`, `suppliers`, `customers`, `purchases`/`purchase_items`, `sales`/`sale_items`, `payments`, `customer_accounts`, `supplier_accounts`, `stock_movements`, `stock_adjustments`, `expenses`/`expense_categories`, `audit_logs`, `settings`, plus les tables Spatie (`roles`, `permissions`, ...).

Voir `database/migrations/` pour le détail des colonnes et `app/Models/` pour les relations.
