<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table rooms : chambres de l'hôtel.
     * base_price = prix par nuit HORS saison (multiplicateur 1.0).
     * amenities  = clés d'équipements séparées par des virgules
     *              (traduites côté vue : wifi, clim, tv, ...).
     */
    public function up(): void
    {
        Schema::create('rooms', function (Blueprint $table) {
            $table->id();
            $table->foreignId('hotel_id')->constrained()->cascadeOnDelete();
            $table->string('room_number', 10);
            $table->unique(['hotel_id', 'room_number']); // n° unique PAR hôtel
            $table->string('name', 100);
            $table->enum('type', ['simple', 'double', 'suite'])->index();
            $table->unsignedTinyInteger('capacity')->default(1)->index();
            $table->decimal('base_price', 10, 2)->index();   // FCFA / nuit
            $table->text('description')->nullable();
            $table->string('amenities', 500)->nullable();
            $table->string('image_url', 500)->nullable();     // image principale (cartes)
            $table->boolean('is_active')->default(true);      // soft delete côté admin
            $table->timestamps();
        });

        // Galerie photo de chaque chambre (carousel de la page détails)
        Schema::create('room_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('room_id')->constrained()->cascadeOnDelete();
            $table->string('url', 500);
            $table->unsignedTinyInteger('position')->default(0);
            $table->index(['room_id', 'position']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('room_images');
        Schema::dropIfExists('rooms');
    }
};
