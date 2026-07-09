<?php
/**
 * api/pricing.php
 * Calcul du prix total d'un séjour avec prorata saisonnier.
 *
 * Principe : chaque NUIT du séjour est facturée individuellement.
 * Si la nuit tombe dans une saison (seasons_pricing), on applique
 * son multiplicateur au prix de base ; sinon multiplicateur = 1.0.
 * Ex : 4 nuits dont 2 en haute saison (x1.5) :
 *      total = 2 x base + 2 x base x 1.5
 */

declare(strict_types=1);

/**
 * @return array{nights:int, totalPrice:float, breakdown:array}
 */
function compute_stay_price(float $basePrice, string $checkIn, string $checkOut): array
{
    // Récupère uniquement les saisons qui chevauchent le séjour
    $stmt = db()->prepare(
        'SELECT name, start_date, end_date, multiplier
           FROM seasons_pricing
          WHERE start_date < ? AND end_date >= ?'
    );
    $stmt->execute([$checkOut, $checkIn]);
    $seasons = $stmt->fetchAll();

    $night = new DateTimeImmutable($checkIn);
    $end = new DateTimeImmutable($checkOut);

    $totalPrice = 0.0;
    $nights = 0;
    $groups = []; // regroupe les nuits par saison pour un détail lisible

    while ($night < $end) {
        $day = $night->format('Y-m-d');
        // Première saison couvrant cette nuit (les saisons du seed ne se chevauchent pas)
        $multiplier = 1.0;
        $label = 'standard';
        foreach ($seasons as $season) {
            if ($day >= $season['start_date'] && $day <= $season['end_date']) {
                $multiplier = (float) $season['multiplier'];
                $label = $season['name'];
                break;
            }
        }

        $price = $basePrice * $multiplier;
        if (!isset($groups[$label])) {
            $groups[$label] = ['season' => $label, 'multiplier' => $multiplier, 'nights' => 0, 'subtotal' => 0.0];
        }
        $groups[$label]['nights']++;
        $groups[$label]['subtotal'] += $price;

        $totalPrice += $price;
        $nights++;
        $night = $night->modify('+1 day');
    }

    $breakdown = array_values(array_map(function (array $g): array {
        $g['subtotal'] = round($g['subtotal'], 2);
        return $g;
    }, $groups));

    return [
        'nights' => $nights,
        'totalPrice' => round($totalPrice, 2),
        'breakdown' => $breakdown,
    ];
}
