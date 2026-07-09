# 🏨 Hôtel Teranga — Application de réservation (V2)

Projet DIC1 — Technologie Web.
Stack : **HTML/CSS/JS Vanilla** (front) · **PHP 8** (back, sessions natives) · **MySQL/MariaDB** (BDD via XAMPP).

## 📂 Architecture

```
Reservation-DIC1-Project/
├── database/
│   ├── schema.sql              # Création BDD + tables + données de test
│   └── init_db.php             # Exécute schema.sql (php database\init_db.php)
├── public/                     # Racine du serveur web
│   ├── index.html              # Accueil : hero + grille des chambres (sans formulaire)
│   ├── reservation.html        # Recherche/filtres + résultats + bouton Réserver
│   ├── chambre-details.html    # Carousel photos, équipements, devis, réservation
│   ├── login.html              # Connexion / inscription (Nom + Prénom séparés)
│   ├── mes-reservations.html   # Historique + annulation
│   ├── api/                    # Backend PHP
│   │   ├── config.php          # PDO, session, helpers (json, require_auth...)
│   │   ├── pricing.php         # Calcul du prix avec prorata saisonnier
│   │   ├── auth.php            # register / login / logout / me (sessions PHP)
│   │   ├── rooms.php           # liste + filtres + détail + devis + disponibilité
│   │   ├── bookings.php        # créer / lister / annuler (client connecté)
│   │   └── admin.php           # CRUD chambres, saisons, toutes les résas (admin)
│   ├── css/style.css           # Variables CSS, thèmes light/dark, responsive
│   ├── js/
│   │   ├── api.js              # Client fetch (session PHP côté serveur)
│   │   ├── navbar.js           # Header partagé (logo | nav | actions) + thème + notifications
│   │   ├── i18n.js             # FR/EN via fichiers JSON (persisté en localStorage)
│   │   ├── rooms-ui.js         # Rendu partagé des cartes de chambres
│   │   ├── home.js / reservation.js / details.js / auth.js / bookings.js
│   └── locales/fr.json, en.json
└── README.md
```

## 🚀 Installation (XAMPP)

```powershell
# 1. Démarrer MySQL depuis le panneau XAMPP

# 2. Créer la base de données + données de test — au choix :
C:\xampp\php\php.exe database\init_db.php
#    ou :
Get-Content database\schema.sql | C:\xampp\mysql\bin\mysql.exe -u root

# 3. Lancer le serveur PHP intégré (depuis la racine du projet)
C:\xampp\php\php.exe -S localhost:3000 -t public

# 4. Ouvrir http://localhost:3000
```

> ℹ️ L'import par pipe n'est fiable que parce que `schema.sql` commence par
> `SET NAMES utf8mb4` : ne supprimez pas ces lignes, sinon les accents
> seront corrompus à l'insertion (« été » → « ├®t├® »).

## 👥 Comptes de test

| Rôle   | Email            | Mot de passe |
|--------|------------------|--------------|
| Admin  | admin@hotel.sn   | `Admin@123`  |
| Client | client@test.sn   | `Client@123` |

## 🧭 Parcours utilisateur

1. **Accueil** : grille des chambres → « Voir les détails ».
2. **Chambres** (navbar) : formulaire de recherche (dates, type, personnes, prix max)
   → résultats filtrés par disponibilité → « Réserver ».
3. **Détails** : carousel photos, équipements, devis dynamique (prorata saisonnier),
   vérification de disponibilité → « Confirmer la réservation ».
4. Non connecté ? Redirection vers **login.html** puis **retour automatique**
   sur la page d'origine avec les dates conservées (`?redirect=`).
5. **Mes réservations** : historique, statut, annulation (avant la date d'arrivée).

## 🔌 API PHP

| Méthode | Endpoint | Accès | Description |
|---|---|---|---|
| POST | `api/auth.php?action=register` | Public | Inscription (nom + prénom, bcrypt) |
| POST | `api/auth.php?action=login` | Public | Connexion → session PHP |
| POST | `api/auth.php?action=logout` | Connecté | Déconnexion |
| GET | `api/auth.php?action=me` | Public | Utilisateur en session (ou null) |
| GET | `api/rooms.php` | Public | Liste + filtres `type, capacity, maxPrice, checkIn, checkOut` |
| GET | `api/rooms.php?id=3` | Public | Détail + galerie photos |
| GET | `api/rooms.php?id=3&action=quote&checkIn=..&checkOut=..` | Public | Devis saisonnier + disponibilité |
| POST | `api/bookings.php` | Client | Réserver (prix recalculé serveur, transaction + verrou) |
| GET | `api/bookings.php?action=mine` | Client | Historique de ses réservations |
| POST | `api/bookings.php?action=cancel&id=5` | Client | Annuler sa réservation |
| * | `api/admin.php?resource=rooms|bookings|seasons` | Admin | Gestion chambres / saisons / toutes les résas |

## 💰 Logique des prix saisonniers

Chaque **nuit** du séjour est facturée individuellement :
si la nuit tombe dans une saison (`seasons_pricing`), son `multiplier`
s'applique au `base_price` de la chambre ; sinon le tarif standard (x1.0).
Exemple : 4 nuits dont 3 en haute saison (x1.5) → `3×1.5×P + 1×P`.
Le total est **toujours recalculé côté serveur** à la réservation.

## 🔒 Sécurité

- Mots de passe hachés avec **password_hash / password_verify** (bcrypt).
- **Requêtes préparées PDO** partout → anti-injection SQL.
- **Sessions PHP** (cookie HttpOnly + SameSite=Lax, `session_regenerate_id` à la connexion).
- Contrôle de rôle serveur (`require_auth`, `require_admin`).
- Rendu front via `textContent` → anti-XSS ; redirection post-login limitée aux chemins relatifs (anti open-redirect).
- Transaction + `SELECT ... FOR UPDATE` contre les doubles réservations.

## 🗺️ Prochaines étapes

- Tableau de bord admin (les API `admin.php` sont prêtes).
- Paiement, emails de confirmation, upload d'images.
