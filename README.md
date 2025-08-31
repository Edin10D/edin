# **Driv’n Cook** 🚚

Application complète de gestion d’un réseau de **food trucks en franchise**.  
Le projet inclut :
- Un **panneau d’administration** (Filament Admin) pour gérer les franchises, camions, commandes et ventes.
- Un **panneau franchisé** pour la gestion autonome des franchises.
- Des rapports de ventes et commandes exportables en **PDF**.
- Un suivi automatisé des performances.

---

## **1. Prérequis**

Assurez-vous d’avoir installé :
- **PHP** ≥ 8.2
- **Composer** ≥ 2.5
- **MySQL** ≥ 8.0
- **Node.js** ≥ 18 + **npm** ≥ 9 *(pour assets Vite/Filament)*
- **Redis** *(optionnel mais recommandé pour les queues)*
- **Git**

---

## **2. Installation du projet**

```bash
# Cloner le dépôt
git clone <url-du-repo>
cd drivncook

# Installer les dépendances PHP
composer install

# Installer les dépendances JS pour Filament
npm install
npm run build
```

---

## **3. Configuration de l’environnement**

Copiez le fichier `.env` :

```bash
cp .env.example .env
```

Puis configurez **MySQL** dans `.env` :

```ini
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=drivncook
DB_USERNAME=root
DB_PASSWORD=
```

⚠️ **Astuce :**  
Si vous utilisez Laragon, Valet ou Docker, adaptez `DB_HOST` et `DB_PORT`.

---

## **4. Génération de la clé d’application**

```bash
php artisan key:generate
```

---

## **5. Initialisation de la base de données**

```bash
php artisan migrate:fresh --seed
```

### Contenu injecté automatiquement :
- **Rôles** : `ADMIN`, `FRANCHISE`
- **Comptes utilisateurs** :
    - Admin global : `admin@drivncook.test` / **password**
    - 3 franchises : Paris, Lyon, Nantes
- **Entrepôts** : Paris & Lyon
- **Camions** : 5 camions fictifs
- **Commandes** : Générées avec respect de la règle 80/20
- **Ventes** : Générées pour simuler du chiffre d’affaires

---

## **6. Informations d’accès**

### **Panneau Admin** (Filament Admin)
- URL : [http://localhost/admin](http://localhost/admin)
- **Email** : `admin@drivncook.test`
- **Password** : `password`

### **Panneau Franchisé**
- URL : [http://localhost/app](http://localhost/app)
- Comptes disponibles :
    | Franchise        | Email                          | Mot de passe |
    |-----------------|--------------------------------|-------------|
    | Paris          | `paris.owner@drivncook.test`   | `password`  |
    | Lyon           | `lyon.owner@drivncook.test`    | `password`  |
    | Nantes         | `nantes.owner@drivncook.test`  | `password`  |

---

## **7. Structure principale**

```
drivncook/
├── app/
│   ├── Filament/
│   │   ├── Admin/       # Panneau d'administration
│   │   ├── Franchise/   # Panneau pour franchisés
│   │   └── Widgets/     # KPI & graphiques
│   ├── Models/          # Modèles principaux
│   ├── Providers/       # Config panels & auth
│   └── ...
├── database/
│   ├── migrations/      # Migrations DB
│   ├── seeders/         # DatabaseSeeder.php
│   └── factories/
├── public/
├── resources/
├── routes/
└── ...
```

---

## **8. Fonctionnalités principales**

### **🔹 Gestion des franchises**
- Création et suivi des franchises
- Suivi de l’état (active / inactive)
- Suivi du chiffre d’affaires

### **🔹 Gestion de la flotte de camions**
- Ajout, édition et suppression
- Suivi des entretiens
- Historique des emplacements

### **🔹 Gestion des commandes d’approvisionnement**
- Création par les franchisés
- Suivi côté admin en **lecture seule**
- Distinction des sources : **Driv’n Cook** (entrepôt interne) vs **Fournisseur externe**
- Règle **80/20** automatique → minimum 80% interne

### **🔹 Gestion des ventes**
- Suivi des ventes par franchise
- Calcul automatique de la redevance (**4% du CA**)
- Tableaux récapitulatifs

### **🔹 Tableaux de bord dynamiques**
- **Admin :** Vue globale sur toutes les franchises
    - Nombre de camions (en service / panne / maintenance)
    - Franchises actives/inactives
    - Redevances globales
    - Graphiques d’évolution des commandes
- **Franchise :** Vue locale sur sa propre activité
    - CA mensuel
    - Commandes récentes
    - Historique de ventes

### **🔹 Export PDF**
- Export des **ventes** et **commandes** sur une période donnée.
- Disponible côté **Admin** et **Franchise**.

---

## **9. Gestion des rôles et autorisations**

Le projet utilise **Spatie Laravel Permission** :
- `ADMIN`
    - Accès complet au panneau `/admin`
    - Gestion globale des franchises, camions, commandes, ventes
- `FRANCHISE`
    - Accès restreint à `/app`
    - Gestion autonome de **ses propres commandes** et **ses ventes**

---

## **10. Commandes utiles**

```bash
# Lancer le serveur de dev
php artisan serve

# Rafraîchir la base + seeds
php artisan migrate:fresh --seed

# Lancer les assets Filament
npm run dev

# Compiler pour la prod
npm run build

# Vider le cache Laravel
php artisan optimize:clear
```

---

## **11. Variables importantes du `.env`**

| Variable             | Description                        | Valeur par défaut   |
|---------------------|-----------------------------------|---------------------|
| `APP_URL`          | URL de l’app                       | `http://localhost` |
| `DB_DATABASE`      | Nom de la base                    | `drivncook`        |
| `DB_USERNAME`      | Identifiant MySQL                 | `root`             |
| `DB_PASSWORD`      | Mot de passe MySQL                | *(vide)*           |
| `APP_LOCALE`       | Langue principale                 | `fr`               |
| `QUEUE_CONNECTION` | File d’attente                    | `sync`             |
| `MAIL_MAILER`      | Mode d’envoi des emails           | `log`              |

---

## **12. Améliorations futures**

Le projet est **fonctionnel** mais plusieurs optimisations sont envisageables :

### **🔹 Système d’achats et ventes**
- Actuellement, **aucun produit** n’est géré.
- Les commandes et ventes enregistrent **uniquement des montants**.
- Une évolution possible : intégrer une vraie **gestion de catalogue produit**.

### **🔹 Tableaux de bord & widgets**
- Les KPIs sont aujourd’hui calculés **en temps réel** → impact potentiel sur les performances.
- Possibilité de **filtrer par période** (jour, semaine, mois, année).
- Ajouter des **graphiques dynamiques** comparant plusieurs franchises ou plusieurs années.

### **🔹 Exports PDF**
- Actuellement limités à des exports simples.
- Ajouter des **rapports consolidés** avec graphiques et statistiques détaillées.

### **🔹 Notifications et suivi en temps réel**
- Intégrer **Laravel Echo + WebSockets** pour prévenir les admins en temps réel :
    - Nouvelles ventes
    - Camions en panne
    - Commandes validées

---

## **13. Prochaines étapes**
- [ ] Gestion des produits dans les ventes et achats
- [ ] Filtres temporels avancés pour les widgets
- [ ] Exports PDF détaillés
- [ ] Notifications temps réel

## **14. Accès à l’environnement de production**

L’application est déployée sur **AlwaysData** et accessible publiquement :

### **Panneau Admin**  
- **URL** : [https://dugalicedin16.alwaysdata.net/admin/login](https://dugalicedin16.alwaysdata.net/admin/login)  
- **Identifiants par défaut** :
    - **Email** : `admin@drivncook.test`
    - **Mot de passe** : `password`

### **Panneau Franchisé**  
- **URL** : [https://dugalicedin16.alwaysdata.net/app/login](https://dugalicedin16.alwaysdata.net/app/login)  
- Comptes de test disponibles :
    | Franchise | Email                          | Mot de passe |
    |----------|-------------------------------|-------------|
    | Paris    | `paris.owner@drivncook.test`  | `password`  |
    | Lyon     | `lyon.owner@drivncook.test`   | `password`  |
    | Nantes   | `nantes.owner@drivncook.test` | `password`  |