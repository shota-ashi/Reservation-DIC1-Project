<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Hotel;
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

        /* ---------- Hôtels de la chaîne Teranga ---------- */
        $hotels = [
            'sarene' => Hotel::create([
                'name' => 'Hôtel Teranga Pointe Sarène',
                'city' => 'Pointe Sarène, Petite Côte',
                'stars' => 5,
                'description' => 'Notre resort emblématique entre baobabs centenaires et océan Atlantique : piscines à débordement, spa et plage privée.',
                'image_url' => 'https://images.unsplash.com/photo-1571896349842-33c89424de2d?w=900',
            ]),
            'dakar' => Hotel::create([
                'name' => 'Hôtel Teranga Dakar',
                'city' => 'Dakar — Plateau',
                'stars' => 4,
                'description' => 'En plein cœur de la capitale, à deux pas de la corniche : idéal pour les séjours d\'affaires et les escapades urbaines.',
                'image_url' => 'https://images.unsplash.com/photo-1566073771259-6a8506099945?w=900',
            ]),
            'saly' => Hotel::create([
                'name' => 'Hôtel Teranga Saly',
                'city' => 'Saly Portudal',
                'stars' => 4,
                'description' => 'Les pieds dans le sable sur la station balnéaire la plus animée du pays : farniente, sports nautiques et couchers de soleil.',
                'image_url' => 'https://images.unsplash.com/photo-1520250497591-112f2f40a3f4?w=900',
            ]),
        ];

        /* ---------- Chambres + galeries photos (clé 'hotel' = établissement) ---------- */
        $rooms = [
            [
                'hotel' => 'sarene', 'room_number' => '101', 'name' => 'Chambre Simple Vue Jardin', 'type' => 'simple',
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
                'hotel' => 'dakar', 'room_number' => '102', 'name' => 'Chambre Simple Standard', 'type' => 'simple',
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
                'hotel' => 'sarene', 'room_number' => '201', 'name' => 'Chambre Double Confort', 'type' => 'double',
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
                'hotel' => 'sarene', 'room_number' => '202', 'name' => 'Chambre Double Vue Mer', 'type' => 'double',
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
                'hotel' => 'sarene', 'room_number' => '301', 'name' => 'Suite Junior', 'type' => 'suite',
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
                'hotel' => 'sarene', 'room_number' => '302', 'name' => 'Suite Présidentielle', 'type' => 'suite',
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
            [
                'hotel' => 'dakar', 'room_number' => '103', 'name' => 'Chambre Simple Zen', 'type' => 'simple',
                'capacity' => 1, 'base_price' => 22000,
                'description' => 'Ambiance épurée, literie premium et douche à l\'italienne pour un séjour ressourçant.',
                'amenities' => 'wifi,clim,tv,bureau',
                'image_url' => 'https://images.unsplash.com/photo-1512918728675-ed5a9ecdebfd?w=800',
                'images' => [
                    'https://images.unsplash.com/photo-1512918728675-ed5a9ecdebfd?w=1200',
                    'https://images.unsplash.com/photo-1505693416388-ac5ce068fe85?w=1200',
                    'https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?w=1200',
                ],
            ],
            [
                'hotel' => 'saly', 'room_number' => '104', 'name' => 'Chambre Simple Vue Piscine', 'type' => 'simple',
                'capacity' => 2, 'base_price' => 28000,
                'description' => 'Lit queen size et balcon donnant directement sur la piscine principale.',
                'amenities' => 'wifi,clim,tv,balcon',
                'image_url' => 'https://images.unsplash.com/photo-1583847268964-b28dc8f51f92?w=800',
                'images' => [
                    'https://images.unsplash.com/photo-1583847268964-b28dc8f51f92?w=1200',
                    'https://images.unsplash.com/photo-1520250497591-112f2f40a3f4?w=1200',
                    'https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?w=1200',
                ],
            ],
            [
                'hotel' => 'saly', 'room_number' => '203', 'name' => 'Chambre Double Familiale', 'type' => 'double',
                'capacity' => 4, 'base_price' => 60000,
                'description' => 'Deux lits doubles et grand espace de rangement : idéale pour les familles avec enfants.',
                'amenities' => 'wifi,clim,tv,coffre,petitdej',
                'image_url' => 'https://images.unsplash.com/photo-1560185007-cde436f6a4d0?w=800',
                'images' => [
                    'https://images.unsplash.com/photo-1560185007-cde436f6a4d0?w=1200',
                    'https://images.unsplash.com/photo-1560185127-6ed189bf02f4?w=1200',
                    'https://images.unsplash.com/photo-1587985064135-0366536eab42?w=1200',
                ],
            ],
            [
                'hotel' => 'dakar', 'room_number' => '204', 'name' => 'Chambre Double Prestige', 'type' => 'double',
                'capacity' => 2, 'base_price' => 48000,
                'description' => 'Décoration contemporaine, lit king size et vue apaisante sur les jardins de baobabs.',
                'amenities' => 'wifi,clim,tv,minibar,balcon',
                'image_url' => 'https://images.unsplash.com/photo-1618773928121-c32242e63f39?w=800',
                'images' => [
                    'https://images.unsplash.com/photo-1618773928121-c32242e63f39?w=1200',
                    'https://images.unsplash.com/photo-1611892440504-42a792e24d32?w=1200',
                    'https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?w=1200',
                ],
            ],
            /* ----- Chambres supplémentaires : Pointe Sarène ----- */
            [
                'hotel' => 'sarene', 'room_number' => '105', 'name' => 'Chambre Double Jardin Tropical', 'type' => 'double',
                'capacity' => 2, 'base_price' => 45000,
                'description' => 'Au rez-de-jardin, entourée de bougainvilliers, avec terrasse privative ombragée.',
                'amenities' => 'wifi,clim,tv,balcon,petitdej',
                'image_url' => 'https://images.unsplash.com/photo-1598928506311-c55ded91a20c?w=800',
                'images' => [
                    'https://images.unsplash.com/photo-1598928506311-c55ded91a20c?w=1200',
                    'https://images.unsplash.com/photo-1505693416388-ac5ce068fe85?w=1200',
                    'https://images.unsplash.com/photo-1540541338287-41700207dee6?w=1200',
                ],
            ],
            [
                'hotel' => 'sarene', 'room_number' => '305', 'name' => 'Suite Panorama', 'type' => 'suite',
                'capacity' => 4, 'base_price' => 110000,
                'description' => 'Au dernier étage, baies vitrées à 180° sur l\'Atlantique et terrasse avec bain de soleil.',
                'amenities' => 'wifi,clim,tv,vuemer,salon,terrasse,minibar',
                'image_url' => 'https://images.unsplash.com/photo-1591088398332-8a7791972843?w=800',
                'images' => [
                    'https://images.unsplash.com/photo-1591088398332-8a7791972843?w=1200',
                    'https://images.unsplash.com/photo-1571003123894-1f0594d2b5d9?w=1200',
                    'https://images.unsplash.com/photo-1544551763-46a013bb70d5?w=1200',
                ],
            ],

            /* ----- Chambres supplémentaires : Dakar ----- */
            [
                'hotel' => 'dakar', 'room_number' => '104', 'name' => 'Chambre Simple Confort', 'type' => 'simple',
                'capacity' => 1, 'base_price' => 18000,
                'description' => 'L\'essentiel du confort urbain à petit prix, au calme côté cour.',
                'amenities' => 'wifi,clim,tv',
                'image_url' => 'https://images.unsplash.com/photo-1507652313519-d4e9174996dd?w=800',
                'images' => [
                    'https://images.unsplash.com/photo-1507652313519-d4e9174996dd?w=1200',
                    'https://images.unsplash.com/photo-1631049307264-da0ec9d70304?w=1200',
                    'https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?w=1200',
                ],
            ],
            [
                'hotel' => 'dakar', 'room_number' => '201', 'name' => 'Chambre Double Corniche', 'type' => 'double',
                'capacity' => 2, 'base_price' => 42000,
                'description' => 'Vue dégagée sur la corniche ouest et les couchers de soleil sur l\'océan.',
                'amenities' => 'wifi,clim,tv,vuemer,minibar',
                'image_url' => 'https://images.unsplash.com/photo-1611892440504-42a792e24d32?w=800',
                'images' => [
                    'https://images.unsplash.com/photo-1611892440504-42a792e24d32?w=1200',
                    'https://images.unsplash.com/photo-1590490360182-c33d57733427?w=1200',
                    'https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?w=1200',
                ],
            ],
            [
                'hotel' => 'dakar', 'room_number' => '202', 'name' => 'Chambre Double Affaires', 'type' => 'double',
                'capacity' => 2, 'base_price' => 38000,
                'description' => 'Grand bureau, fauteuil ergonomique et wifi renforcé : votre bureau loin du bureau.',
                'amenities' => 'wifi,clim,tv,bureau,coffre',
                'image_url' => 'https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?w=800',
                'images' => [
                    'https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?w=1200',
                    'https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?w=1200',
                    'https://images.unsplash.com/photo-1512918728675-ed5a9ecdebfd?w=1200',
                ],
            ],
            [
                'hotel' => 'dakar', 'room_number' => '301', 'name' => 'Suite Executive', 'type' => 'suite',
                'capacity' => 3, 'base_price' => 80000,
                'description' => 'Salon de réception, dressing et service pressing prioritaire au dernier étage.',
                'amenities' => 'wifi,clim,tv,salon,minibar,coffre',
                'image_url' => 'https://images.unsplash.com/photo-1601565415267-724db0e9fbdf?w=800',
                'images' => [
                    'https://images.unsplash.com/photo-1601565415267-724db0e9fbdf?w=1200',
                    'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?w=1200',
                    'https://images.unsplash.com/photo-1584132967334-10e028bd69f7?w=1200',
                ],
            ],

            /* ----- Chambres supplémentaires : Saly ----- */
            [
                'hotel' => 'saly', 'room_number' => '101', 'name' => 'Chambre Simple Cocotiers', 'type' => 'simple',
                'capacity' => 1, 'base_price' => 19000,
                'description' => 'Bungalow simple au cœur de la cocoteraie, à 50 mètres de la plage.',
                'amenities' => 'wifi,clim,tv',
                'image_url' => 'https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?w=800',
                'images' => [
                    'https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?w=1200',
                    'https://images.unsplash.com/photo-1544551763-46a013bb70d5?w=1200',
                    'https://images.unsplash.com/photo-1505693416388-ac5ce068fe85?w=1200',
                ],
            ],
            [
                'hotel' => 'saly', 'room_number' => '201', 'name' => 'Chambre Double Lagune', 'type' => 'double',
                'capacity' => 2, 'base_price' => 44000,
                'description' => 'Terrasse sur la lagune, hamac privé et petit-déjeuner servi les pieds dans le sable.',
                'amenities' => 'wifi,clim,tv,balcon,petitdej',
                'image_url' => 'https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?w=800',
                'images' => [
                    'https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?w=1200',
                    'https://images.unsplash.com/photo-1540541338287-41700207dee6?w=1200',
                    'https://images.unsplash.com/photo-1520250497591-112f2f40a3f4?w=1200',
                ],
            ],
            [
                'hotel' => 'saly', 'room_number' => '202', 'name' => 'Chambre Double Front de Mer', 'type' => 'double',
                'capacity' => 3, 'base_price' => 52000,
                'description' => 'Première ligne face à l\'océan : endormez-vous au son des vagues.',
                'amenities' => 'wifi,clim,tv,vuemer,minibar',
                'image_url' => 'https://images.unsplash.com/photo-1571003123894-1f0594d2b5d9?w=800',
                'images' => [
                    'https://images.unsplash.com/photo-1571003123894-1f0594d2b5d9?w=1200',
                    'https://images.unsplash.com/photo-1566665797739-1674de7a421a?w=1200',
                    'https://images.unsplash.com/photo-1544551763-46a013bb70d5?w=1200',
                ],
            ],
            [
                'hotel' => 'saly', 'room_number' => '301', 'name' => 'Suite Horizon', 'type' => 'suite',
                'capacity' => 4, 'base_price' => 88000,
                'description' => 'Suite d\'angle avec rooftop privé, douche extérieure et vue mer panoramique.',
                'amenities' => 'wifi,clim,tv,vuemer,salon,terrasse',
                'image_url' => 'https://images.unsplash.com/photo-1595576508898-0ad5c879a061?w=800',
                'images' => [
                    'https://images.unsplash.com/photo-1595576508898-0ad5c879a061?w=1200',
                    'https://images.unsplash.com/photo-1578683010236-d716f9a3f461?w=1200',
                    'https://images.unsplash.com/photo-1414235077428-338989a2e8c0?w=1200',
                ],
            ],
            [
                'hotel' => 'saly', 'room_number' => '303', 'name' => 'Suite Océan', 'type' => 'suite',
                'capacity' => 4, 'base_price' => 95000,
                'description' => 'Suite d\'angle avec vue panoramique sur l\'Atlantique, double salon et baignoire balnéo.',
                'amenities' => 'wifi,clim,tv,vuemer,salon,minibar,balneo',
                'image_url' => 'https://images.unsplash.com/photo-1615874959474-d609969a20ed?w=800',
                'images' => [
                    'https://images.unsplash.com/photo-1615874959474-d609969a20ed?w=1200',
                    'https://images.unsplash.com/photo-1571003123894-1f0594d2b5d9?w=1200',
                    'https://images.unsplash.com/photo-1544551763-46a013bb70d5?w=1200',
                ],
            ],
            [
                'hotel' => 'sarene', 'room_number' => '304', 'name' => 'Suite Familiale Baobab', 'type' => 'suite',
                'capacity' => 6, 'base_price' => 120000,
                'description' => 'Deux chambres communicantes, terrasse privée et coin repas : parfaite pour les tribus.',
                'amenities' => 'wifi,clim,tv,salon,terrasse,petitdej',
                'image_url' => 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?w=800',
                'images' => [
                    'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?w=1200',
                    'https://images.unsplash.com/photo-1591088398332-8a7791972843?w=1200',
                    'https://images.unsplash.com/photo-1414235077428-338989a2e8c0?w=1200',
                ],
            ],
        ];

        foreach ($rooms as $data) {
            $images = $data['images'];
            $data['hotel_id'] = $hotels[$data['hotel']]->id;
            unset($data['images'], $data['hotel']);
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
