<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table seasons_pricing : tarification saisonnière.
     * Multiplicateur appliqué au prix de base pour chaque nuit
     * comprise dans [start_date, end_date].
     * Ex : haute saison = 1.50 (+50%), basse saison = 0.80 (-20%).
     * Une nuit hors de toute saison => multiplicateur 1.00.
     */
    public function up(): void
    {
        Schema::create('seasons_pricing', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->date('start_date');
            $table->date('end_date');
            $table->decimal('multiplier', 4, 2)->default(1.00);
            $table->timestamps();
            $table->index(['start_date', 'end_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('seasons_pricing');
    }
};
