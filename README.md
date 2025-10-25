# AfriCleverAccounting

Une plateforme web de gestion financière pensée pour les micro-entrepreneurs, artisans et commerçants du Sénégal et d'Afrique de l'Ouest.

## 🎯 Objectifs principaux

- Simplifier la facturation et le suivi des recettes/dépenses
- Permettre la génération automatique de devis et factures conformes
- Centraliser les transactions et justificatifs dans un espace sécurisé
- Fournir un tableau de bord clair et des alertes intelligentes
- Intégrer une approche pédagogique pour aider les utilisateurs à comprendre la gestion comptable
- Soutenir la formalisation et la croissance des petites entreprises locales

## ⚙️ Fonctionnalités

### Authentification et gestion des rôles
- Système d'authentification Laravel Breeze
- Gestion des utilisateurs avec rôles (admin, utilisateur)

### Gestion des comptes financiers
- Création et gestion de multiples comptes (compte courant, épargne, Orange Money, Wave, espèces)
- Suivi des soldes en temps réel
- Support multi-devises (XOF par défaut)

### Enregistrement des transactions
- Enregistrement des recettes, dépenses et transferts
- Catégorisation des transactions
- Mise à jour automatique des soldes
- Historique complet des transactions

### Gestion des devis et factures
- Création de devis avec numérotation automatique
- Conversion de devis en factures
- Génération automatique de numéros de facture
- Gestion des clients et informations de facturation
- Calcul automatique de la TVA

### Gestion des paiements
- Enregistrement des paiements (Orange Money, Wave, virement, chèque, espèces)
- Suivi du statut des paiements
- Liaison avec les factures
- Historique des paiements

### Alertes & notifications
- Notifications pour factures impayées
- Rappels d'échéances
- Alertes de paiements reçus
- Rapports quotidiens

### Tableau de bord
- Vue d'ensemble des finances
- Statistiques des revenus et dépenses
- Transactions récentes
- Alertes importantes

## 🏗️ Architecture technique

- **Backend**: Laravel 12
- **Frontend**: Blade (avec Tailwind CSS)
- **Base de données**: SQLite (configurable pour MySQL/PostgreSQL)
- **Authentification**: Laravel Breeze
- **API**: RESTful API complète

## 📦 Installation

### Prérequis
- PHP 8.2+
- Composer
- Node.js et npm
- SQLite (ou MySQL/PostgreSQL)

### Installation

1. **Cloner le projet**
```bash
git clone <repository-url>
cd africlever-accounting
```

2. **Installer les dépendances PHP**
```bash
composer install
```

3. **copier le fichier .env.example en .env**
```bash
configurer le fichier ".env" pour le base de données
```

3. **Installer les dépendances Node.js**
```bash
npm install
```

4. **Configuration de l'environnement**
```bash
cp .env.example .env
php artisan key:generate
```

5. **Configuration de la base de données**
Le projet est configuré pour utiliser SQLite par défaut. Pour utiliser MySQL :
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=AfriCleverAccounting
DB_USERNAME=root
DB_PASSWORD=your_password
```

6. **Exécuter les migrations**
```bash
php artisan migrate
```

7. **Compiler les assets**
```bash
npm run build
```

8. **Démarrer le serveur**
```bash
php artisan serve
```

Le serveur sera accessible sur `http://localhost:8000`

## 🚀 Utilisation

### Interface Web
1. Accédez à `http://localhost:8000`
2. Créez un compte utilisateur
3. Connectez-vous à votre compte
4. Commencez par créer vos comptes financiers
5. Enregistrez vos premières transactions

### API REST
L'API est disponible sur `/api/` avec les endpoints suivants :

#### Comptes
- `GET /api/comptes` - Liste des comptes
- `POST /api/comptes` - Créer un compte
- `GET /api/comptes/{id}` - Détails d'un compte
- `PUT /api/comptes/{id}` - Modifier un compte
- `DELETE /api/comptes/{id}` - Supprimer un compte

#### Transactions
- `GET /api/transactions` - Liste des transactions
- `POST /api/transactions` - Créer une transaction
- `GET /api/transactions/{id}` - Détails d'une transaction
- `PUT /api/transactions/{id}` - Modifier une transaction
- `DELETE /api/transactions/{id}` - Supprimer une transaction

#### Factures
- `GET /api/factures` - Liste des factures
- `POST /api/factures` - Créer une facture
- `GET /api/factures/{id}` - Détails d'une facture
- `PUT /api/factures/{id}` - Modifier une facture
- `DELETE /api/factures/{id}` - Supprimer une facture

#### Devis
- `GET /api/devis` - Liste des devis
- `POST /api/devis` - Créer un devis
- `GET /api/devis/{id}` - Détails d'un devis
- `PUT /api/devis/{id}` - Modifier un devis
- `DELETE /api/devis/{id}` - Supprimer un devis

#### Paiements
- `GET /api/paiements` - Liste des paiements
- `POST /api/paiements` - Enregistrer un paiement
- `GET /api/paiements/{id}` - Détails d'un paiement
- `PUT /api/paiements/{id}` - Modifier un paiement
- `DELETE /api/paiements/{id}` - Supprimer un paiement

#### Notifications
- `GET /api/notifications` - Liste des notifications
- `POST /api/notifications` - Créer une notification
- `GET /api/notifications/{id}` - Détails d'une notification
- `PUT /api/notifications/{id}` - Modifier une notification
- `DELETE /api/notifications/{id}` - Supprimer une notification
- `POST /api/notifications/{id}/marquer-lu` - Marquer comme lue

#### Rapports
- `GET /api/rapports` - Liste des rapports
- `POST /api/rapports` - Créer un rapport
- `GET /api/rapports/{id}` - Détails d'un rapport
- `PUT /api/rapports/{id}` - Modifier un rapport
- `DELETE /api/rapports/{id}` - Supprimer un rapport
- `GET /api/rapports/generer/{type}` - Générer un rapport (quotidien, mensuel, annuel)

#### Tableau de bord
- `GET /api/dashboard` - Données du tableau de bord

## 🔧 Configuration

### Variables d'environnement importantes

```env
APP_NAME=AfriCleverAccounting
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost

# Base de données
DB_CONNECTION=sqlite
# ou pour MySQL :
# DB_CONNECTION=mysql
# DB_HOST=127.0.0.1
# DB_PORT=3306
# DB_DATABASE=AfriCleverAccounting
# DB_USERNAME=root
# DB_PASSWORD=your_password

# Session
SESSION_DRIVER=database
SESSION_LIFETIME=120

# Cache
CACHE_STORE=database

# Queue
QUEUE_CONNECTION=database
```

## 📊 Structure de la base de données

### Tables principales
- `users` - Utilisateurs du système
- `comptes` - Comptes financiers des utilisateurs
- `transactions` - Transactions financières
- `factures` - Factures émises
- `devis` - Devis créés
- `paiements` - Paiements reçus
- `notifications` - Notifications utilisateur
- `rapports` - Rapports générés

## 🛠️ Développement

### Structure du projet
```
app/
├── Http/Controllers/Api/     # Contrôleurs API
├── Models/                   # Modèles Eloquent
database/
├── migrations/               # Migrations de base de données
routes/
├── api.php                  # Routes API
├── web.php                  # Routes web
resources/
├── views/                   # Vues Blade
```

### Commandes utiles
```bash
# Créer un nouveau modèle avec migration
php artisan make:model NomModel -m

# Créer un nouveau contrôleur API
php artisan make:controller Api/NomController --api

# Exécuter les migrations
php artisan migrate

# Créer un seeder
php artisan make:seeder NomSeeder

# Exécuter les seeders
php artisan db:seed
```

## 🚀 Déploiement

### Production
1. Configurer les variables d'environnement pour la production
2. Optimiser l'application :
```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```
3. Compiler les assets :
```bash
npm run build
```

### Docker (optionnel)
Un fichier `docker-compose.yml` peut être créé pour faciliter le déploiement.

## 📝 Licence

Ce projet est sous licence MIT.

## 🤝 Contribution

Les contributions sont les bienvenues ! N'hésitez pas à :
1. Fork le projet
2. Créer une branche pour votre fonctionnalité
3. Commiter vos changements
4. Pousser vers la branche
5. Ouvrir une Pull Request

## 📞 Support

Pour toute question ou problème, n'hésitez pas à ouvrir une issue sur le repository.

---

**AfriCleverAccounting** - Simplifiez votre gestion financière en Afrique de l'Ouest ! 🌍