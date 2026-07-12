# Hôtel Teranga — Application de réservation

Projet DIC1 — Technologie Web.

**Version actuelle : Laravel 12** (le dossier `public/` + `database/` avec PHP vanilla est conservé à titre de référence uniquement).

---

## Installation et lancement

### 1. Prérequis

- **MySQL/MariaDB** (XAMPP fourni) : démarrer via le panneau de contrôle XAMPP
- **PHP 8.2+** (XAMPP) + **Composer** (installé via l'installateur Windows)
- Le projet : `laravel-app/`

### 2. Setup initial (une seule fois)

```powershell
cd laravel-app

# 1. Dépendances PHP
composer install

# 2. Configuration (le .env.example est déjà pré-configuré : MySQL + français)
copy .env.example .env
php artisan key:generate

# 3. Créer la base "hotel_teranga" dans MySQL (phpMyAdmin), puis :
php artisan migrate --seed
```

Le `.env.example` fournit : `APP_LOCALE=fr`, `DB_DATABASE=hotel_teranga` (MySQL local, root, sans mot de passe).

### 3. Lancer le serveur (chaque fois)

```powershell
cd laravel-app
php artisan serve
# → Ouvrir http://localhost:8000
```

**Si `php` n'est pas reconnu** (fenêtre PowerShell ouverte avant l'installation) :
```powershell
$env:Path = [Environment]::GetEnvironmentVariable('Path','Machine') + ';' + [Environment]::GetEnvironmentVariable('Path','User')
```
ou utilisez le chemin complet : `C:\xampp\php\php.exe artisan serve`

---

## Note antivirus (spécifique à cette machine)

Avast supprime le fichier routeur `vendor/laravel/framework/.../server.php` (faux positif connu),
ce qui casse `php artisan serve`. Si cela se reproduit : ajouter le dossier du projet aux
exceptions Avast (Menu ☰ → Paramètres → Général → Exceptions), restaurer le fichier depuis
la Quarantaine d'Avast (« Restaurer et ajouter une exception »), ou relancer :
```powershell
composer reinstall laravel/framework
```

### Comptes de test prêts à l'emploi

| Rôle   | Email            | Mot de passe | Accès |
|--------|------------------|--------------|-------|
| Admin  | admin@hotel.sn   | `Admin@123`  | Pages + API admin (`/api/admin/...`) |
| Client | client@test.sn   | `Client@123` | Réservations, historique |

**Créer un compte** : bouton « S'inscrire » sur la page de connexion (rôle client automatique).

### Architecture

```
laravel-app/
├── app/
│   ├── Models/
│   │   ├── User.php              # nom/prénom séparés, rôle admin/client
│   │   ├── Hotel.php             # établissements de la chaîne (multi-hôtels)
│   │   ├── Room.php              # type, prix, amenities, scopes dispo, hotel_id
│   │   ├── RoomImage.php         # galerie carousel
│   │   ├── Season.php            # tarification saisonnière
│   │   └── Booking.php           # réservations, status
│   ├── Http/Controllers/
│   │   ├── RoomController.php    # accueil, filtres, détails+devis
│   │   ├── BookingController.php # réserver (tx+verrou), historique, annuler
│   │   ├── AuthController.php    # sessions, login/register
│   │   └── AdminController.php   # API JSON admin
│   ├── Http/Middleware/
│   │   ├── SetLocale.php         # FR/EN en session
│   │   └── EnsureAdmin.php       # garde rôle
│   └── Services/
│       └── PricingService.php    # prorata saisonnier
├── database/
│   ├── migrations/               # users, hotels, rooms, seasons, bookings
│   └── seeders/DatabaseSeeder.php # 3 hôtels, 22 chambres, 3 saisons, comptes test
├── resources/views/Blade/        # 7 vues : layout, home, reservation, rooms/show,
│   │                             # auth/login, auth/register, bookings/index
├── routes/web.php                # 19 routes (pages + auth + API admin)
├── lang/                         # FR/EN translations
└── public/                       # CSS (dark/light), JS (carousel, i18n, fade)
```

### Fonctionnalités principales

| Fonctionnalité | Détail |
|---|---|
| **Multi-hôtels** | 3 établissements Teranga (Pointe Sarène, Dakar, Saly) ; chaque chambre appartient à un hôtel, filtre par hôtel dans la recherche |
| **Accueil** | Design « resort » : hero immersif, barre de réservation, section hôtels, galerie, 8 services, 22 chambres, avis clients |
| **Contact** | Page dédiée : email/téléphone cliquables + formulaire (ouvre le client mail) |
| **Recherche/filtres** | Dates (dispo), type, capacité, prix max → Eloquent queries |
| **Détails chambre** | Carousel photos, équipements traduits, devis saisonnier en temps réel |
| **Tarification** | Prorata par nuit × multiplicateur de saison (`PricingService`) — **recalcul côté serveur** |
| **Réservation** | Devis détaillé, transaction MySQL + verrou (`lockForUpdate`) → pas de double-réservation |
| **Login** | Sessions Laravel, retour auto sur la chambre/dates après connexion (`intended`) |
| **Historique** | « Mes réservations » : liste avec status, prix, bouton annulation (future seulement) |
| **Thème** | Dark/Light mode persistant (`localStorage`) |
| **Langue** | FR/EN via sessions Laravel + fichiers `lang/fr.json`, `lang/en.json` |
| **Sécurité** | bcrypt (cast hashed), CSRF (`@csrf`), validation serveur, Blade escape (XSS), middleware rôles |

### Routes (19 au total)

| Méthode | Route | Rôle | Action |
|---|---|---|---|
| **Pages** | | | |
| GET | `/` | Tous | Accueil (hôtels + grille des chambres) |
| GET | `/reservation` | Tous | Recherche + filtres |
| GET | `/chambres/{id}` | Tous | Détails + devis + carousel/lightbox |
| GET | `/contact` | Tous | Page contact (infos + formulaire) |
| **Auth** | | | |
| GET/POST | `/connexion` | Invité | Login (sessions Laravel) |
| GET/POST | `/inscription` | Invité | Register (nom + prénom séparés) |
| POST | `/deconnexion` | Connecté | Logout |
| GET | `/lang/{locale}` | Tous | Bascule FR/EN |
| **Réservations** | | | |
| GET | `/mes-reservations` | Client | Historique (confirmée/annulée) |
| POST | `/reservations` | Client | Créer réservation (tx + verrou) |
| POST | `/reservations/{id}/annuler` | Client | Annuler (future seulement) |
| **API Admin** | | | |
| GET | `/api/admin/bookings` | Admin | Toutes les résas (JSON) |
| POST/PUT/DELETE | `/api/admin/rooms` | Admin | CRUD chambres |
| POST/GET/DELETE | `/api/admin/seasons` | Admin | Gestion tarification saisonnière |

---

## Autres ressources

- **Comptes de test** : voir tableau ci-dessus
- **Base de données** : `hotel_teranga` (MySQL), créée + peuplée par `php artisan migrate --seed`
- **Langue par défaut** : Français (`.env.example` pré-configuré)
- **Design** : CSS d'origine conservé (dark/light mode, carousel, transitions fade)
