<?php

namespace App\Services;

use App\Models\Season;
use DateTimeImmutable;

/**
 * Calcul du prix total d'un séjour avec prorata saisonnier.
 *
 * Principe : chaque NUIT du séjour est facturée individuellement.
 * Si la nuit tombe dans une saison (seasons_pricing), on applique
 * son multiplicateur au prix de base ; sinon multiplicateur = 1.0.
 * Ex : 4 nuits dont 2 en haute saison (x1.5) :
 *      total = 2 x base + 2 x base x 1.5
 */
class PricingService
{
    /**
     * @return array{nights:int, totalPrice:float, breakdown:array}
     */
    public function quote(float $basePrice, string $checkIn, string $checkOut): array
    {
        // Uniquement les saisons qui chevauchent le séjour
        $seasons = Season::query()
            ->where('start_date', '<', $checkOut)
            ->where('end_date', '>=', $checkIn)
            ->get();

        $night = new DateTimeImmutable($checkIn);
        $end = new DateTimeImmutable($checkOut);

        $totalPrice = 0.0;
        $nights = 0;
        $groups = []; // nuits regroupées par saison pour un détail lisible

        while ($night < $end) {
            $day = $night->format('Y-m-d');

            // Première saison couvrant cette nuit (le seed ne se chevauche pas)
            $multiplier = 1.0;
            $label = 'standard';
            foreach ($seasons as $season) {
                if ($day >= $season->start_date && $day <= $season->end_date) {
                    $multiplier = $season->multiplier;
                    $label = $season->name;
                    break;
                }
            }

            $price = $basePrice * $multiplier;
            $groups[$label] ??= ['season' => $label, 'multiplier' => $multiplier, 'nights' => 0, 'subtotal' => 0.0];
            $groups[$label]['nights']++;
            $groups[$label]['subtotal'] += $price;

            $totalPrice += $price;
            $nights++;
            $night = $night->modify('+1 day');
        }

        return [
            'nights' => $nights,
            'totalPrice' => round($totalPrice, 2),
            'breakdown' => array_values(array_map(function (array $g): array {
                $g['subtotal'] = round($g['subtotal'], 2);
                return $g;
            }, $groups)),
        ];
    }
}
