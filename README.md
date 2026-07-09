# 🏨 Hôtel Teranga — Application de réservation

Projet DIC1 — Technologie Web.

**Deux versions dans ce dépôt :**

| Dossier | Stack | Statut |
|---|---|---|
| [`laravel-app/`](laravel-app/) | **Laravel 12** + Eloquent + Blade + MySQL | ✅ **Version principale (exigée par le cours)** |
| `public/` + `database/` | PHP vanilla + JS + MySQL | Version précédente (conservée en référence) |

---

## 🚀 Version Laravel (laravel-app/)

### Installation

```bash
cd laravel-app

# 1. Dépendances PHP
composer install

# 2. Configuration
cp .env.example .env
php artisan key:generate
#    puis dans .env : DB_DATABASE=hotel_teranga, DB_USERNAME=root, DB_PASSWORD=

# 3. Créer la base "hotel_teranga" dans MySQL (phpMyAdmin ou CLI), puis :
php artisan migrate --seed

# 4. Lancer le serveur
php artisan serve          # http://localhost:8000
```

> 💻 **Sur cette machine (XAMPP sans PHP dans le PATH)** : remplacer
> `php` par `C:\xampp\php\php.exe` et `composer` par
> `C:\xampp\php\php.exe C:\xampp\php\composer.phar`.

> ⚠️ **Antivirus Avast** : Avast supprime les scripts « routeur » du serveur
> de développement (`server.php` de Laravel — faux positif connu), ce qui
> casse `php artisan serve` sur cette machine. **Solution** : ajouter le
> dossier du projet aux exceptions Avast (Menu ☰ → Paramètres → Général →
> Exceptions → Ajouter un dossier), puis restaurer le fichier supprimé :
> `composer reinstall laravel/framework` (ré-extrait le paquet complet).

### Comptes de test

| Rôle   | Email            | Mot de passe |
|--------|------------------|--------------|
| Admin  | admin@hotel.sn   | `Admin@123`  |
| Client | client@test.sn   | `Client@123` |

### Architecture Laravel

```
laravel-app/
├── app/
│   ├── Models/               # Eloquent : User, Room, RoomImage, Season, Booking
│   ├── Services/
│   │   └── PricingService.php    # Prorata saisonnier (prix par nuit)
│   ├── Http/Controllers/
│   │   ├── RoomController.php    # accueil, recherche/filtres, détails+devis
│   │   ├── BookingController.php # réserver (transaction + verrou), historique, annuler
│   │   ├── AuthController.php    # sessions Laravel, Nom + Prénom séparés
│   │   └── AdminController.php   # API JSON admin (chambres, saisons, résas)
│   └── Http/Middleware/
│       ├── SetLocale.php         # langue FR/EN en session
│       └── EnsureAdmin.php       # garde du rôle admin
├── database/
│   ├── migrations/           # users, rooms, room_images, seasons_pricing, bookings
│   └── seeders/DatabaseSeeder.php   # données de test (6 chambres, 3 saisons...)
├── resources/views/          # Blade : layout, home, reservation, rooms/show,
│   │                         #         auth/login, auth/register, bookings/index
├── routes/web.php            # pages + auth + réservations + API admin
├── lang/fr.json, en.json     # i18n Laravel (bascule via /lang/{locale})
└── public/css, public/js     # design d'origine conservé (thème sombre, carousel...)
```

### Fonctionnalités

- **Rôles** : visiteur (consultation), client (réserver / annuler), admin (API de gestion).
- **Recherche** : dates de disponibilité, type, capacité, prix max — requêtes Eloquent.
- **Prix saisonniers** : chaque nuit facturée selon sa saison (`seasons_pricing`),
  total **toujours recalculé côté serveur** (`PricingService`).
- **Réservation** : devis détaillé avant confirmation, transaction + `lockForUpdate`
  contre les doubles réservations, redirection login → **retour automatique**
  sur la chambre avec les dates conservées (`redirect()->intended`).
- **UI** : mode sombre/clair persistant, FR/EN (sessions Laravel), carousel photos,
  transitions de page, design responsive inchangé.
- **Sécurité** : bcrypt (`cast hashed`), CSRF Blade (`@csrf`), validation serveur,
  échappement Blade (anti-XSS), middleware de rôles, anti open-redirect.

### Routes principales

| Méthode | Route | Accès | Description |
|---|---|---|---|
| GET | `/` | Public | Accueil (grille des chambres) |
| GET | `/reservation` | Public | Recherche + filtres |
| GET | `/chambres/{id}` | Public | Détails + devis saisonnier |
| GET/POST | `/connexion`, `/inscription` | Invité | Auth (Nom + Prénom séparés) |
| POST | `/deconnexion` | Connecté | Déconnexion |
| GET | `/mes-reservations` | Client | Historique |
| POST | `/reservations` | Client | Réserver |
| POST | `/reservations/{id}/annuler` | Client | Annuler |
| GET | `/lang/{fr,en}` | Public | Changer de langue |
| * | `/api/admin/...` | Admin | Chambres, saisons, toutes les résas (JSON) |

---

## 📦 Ancienne version (PHP vanilla)

Conservée en référence : front dans `public/`, API dans `public/api/`,
schéma dans `database/schema.sql` (init : `C:\xampp\php\php.exe database\init_db.php`,
serveur : `C:\xampp\php\php.exe -S localhost:3000 -t public`).
