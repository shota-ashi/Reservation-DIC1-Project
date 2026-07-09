<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Room;
use App\Models\Season;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Données de test (équivalent du seed de l'ancien schema.sql).
 * Usage : php artisan migrate --seed  (ou php artisan db:seed)
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        /* ---------- Utilisateurs (mots de passe hachés par le cast) ---------- */
        User::create([
            'last_name' => 'Diop',
            'first_name' => 'Ben',
            'email' => 'admin@hotel.sn',
            'password' => 'Admin@123',
            'role' => 'admin',
        ]);

        $client = User::create([
            'last_name' => 'Faye',
            'first_name' => 'Cécile',
            'email' => 'client@test.sn',
            'password' => 'Client@123',
            'role' => 'client',
        ]);

        /* ---------- Chambres + galeries photos ---------- */
        $rooms = [
            [
                'room_number' => '101', 'name' => 'Chambre Simple Vue Jardin', 'type' => 'simple',
                'capacity' => 1, 'base_price' => 25000,
                'description' => 'Chambre cosy avec lit simple, bureau et vue sur le jardin. Wifi et climatisation.',
                'amenities' => 'wifi,clim,bureau,coffre',
                'image_url' => 'https://images.unsplash.com/photo-1505693416388-ac5ce068fe85?w=800',
                'images' => [
                    'https://images.unsplash.com/photo-1505693416388-ac5ce068fe85?w=1200',
                    'https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?w=1200',
                    'https://images.unsplash.com/photo-1507652313519-d4e9174996dd?w=1200',
                ],
            ],
            [
                'room_number' => '102', 'name' => 'Chambre Simple Standard', 'type' => 'simple',
                'capacity' => 1, 'base_price' => 20000,
                'description' => 'Chambre simple fonctionnelle, idéale pour les voyageurs d\'affaires.',
                'amenities' => 'wifi,clim,tv',
                'image_url' => 'https://images.unsplash.com/photo-1631049307264-da0ec9d70304?w=800',
                'images' => [
                    'https://images.unsplash.com/photo-1631049307264-da0ec9d70304?w=1200',
                    'https://images.unsplash.com/photo-1598928506311-c55ded91a20c?w=1200',
                    'https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?w=1200',
                ],
            ],
            [
                'room_number' => '201', 'name' => 'Chambre Double Confort', 'type' => 'double',
                'capacity' => 2, 'base_price' => 40000,
                'description' => 'Lit double queen size, balcon privé, petit-déjeuner inclus.',
                'amenities' => 'wifi,clim,tv,balcon,petitdej',
                'image_url' => 'https://images.unsplash.com/photo-1590490360182-c33d57733427?w=800',
                'images' => [
                    'https://images.unsplash.com/photo-1590490360182-c33d57733427?w=1200',
                    'https://images.unsplash.com/photo-1611892440504-42a792e24d32?w=1200',
                    'https://images.unsplash.com/photo-1587985064135-0366536eab42?w=1200',
                ],
            ],
            [
                'room_number' => '202', 'name' => 'Chambre Double Vue Mer', 'type' => 'double',
                'capacity' => 3, 'base_price' => 55000,
                'description' => 'Grande chambre double avec vue imprenable sur l\'océan et lit d\'appoint.',
                'amenities' => 'wifi,clim,tv,vuemer,minibar',
                'image_url' => 'https://images.unsplash.com/photo-1566665797739-1674de7a421a?w=800',
                'images' => [
                    'https://images.unsplash.com/photo-1566665797739-1674de7a421a?w=1200',
                    'https://images.unsplash.com/photo-1571003123894-1f0594d2b5d9?w=1200',
                    'https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?w=1200',
                ],
            ],
            [
                'room_number' => '301', 'name' => 'Suite Junior', 'type' => 'suite',
                'capacity' => 3, 'base_price' => 75000,
                'description' => 'Suite avec salon séparé, minibar et baignoire balnéo.',
                'amenities' => 'wifi,clim,tv,minibar,salon,balneo',
                'image_url' => 'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?w=800',
                'images' => [
                    'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?w=1200',
                    'https://images.unsplash.com/photo-1591088398332-8a7791972843?w=1200',
                    'https://images.unsplash.com/photo-1601565415267-724db0e9fbdf?w=1200',
                ],
            ],
            [
                'room_number' => '302', 'name' => 'Suite Présidentielle', 'type' => 'suite',
                'capacity' => 5, 'base_price' => 150000,
                'description' => 'Notre plus belle suite : 120m², terrasse panoramique, service majordome.',
                'amenities' => 'wifi,clim,tv,minibar,salon,terrasse,majordome',
                'image_url' => 'https://images.unsplash.com/photo-1578683010236-d716f9a3f461?w=800',
                'images' => [
                    'https://images.unsplash.com/photo-1578683010236-d716f9a3f461?w=1200',
                    'https://images.unsplash.com/photo-1595576508898-0ad5c879a061?w=1200',
                    'https://images.unsplash.com/photo-1584132967334-10e028bd69f7?w=1200',
                ],
            ],
        ];

        foreach ($rooms as $data) {
            $images = $data['images'];
            unset($data['images']);
            $room = Room::create($data);
            foreach ($images as $position => $url) {
                $room->images()->create(['url' => $url, 'position' => $position]);
            }
        }

        /* ---------- Saisons tarifaires ---------- */
        Season::create(['name' => 'Haute saison été 2026', 'start_date' => '2026-06-15', 'end_date' => '2026-09-15', 'multiplier' => 1.50]);
        Season::create(['name' => 'Fêtes de fin d\'année 2026', 'start_date' => '2026-12-20', 'end_date' => '2027-01-05', 'multiplier' => 1.75]);
        Season::create(['name' => 'Basse saison hiver 2026', 'start_date' => '2026-11-01', 'end_date' => '2026-12-19', 'multiplier' => 0.80]);

        /* ---------- Réservation d'exemple (chambre 201, 20→23 juillet 2026) ---------- */
        Booking::create([
            'user_id' => $client->id,
            'room_id' => Room::where('room_number', '201')->value('id'),
            'check_in' => '2026-07-20',
            'check_out' => '2026-07-23',
            'guests' => 2,
            'total_price' => 180000, // 3 nuits x 40000 x 1.5 (haute saison)
            'status' => 'confirmed',
        ]);
    }
}
