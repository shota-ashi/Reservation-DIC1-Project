<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table hotels : la chaîne compte plusieurs établissements.
     * Chaque chambre (rooms.hotel_id) appartient à un hôtel ;
     * tout le reste (comptes, réservations, tarifs saisonniers)
     * est partagé entre les hôtels.
     */
    public function up(): void
    {
        Schema::create('hotels', function (Blueprint $table) {
            $table->id();
            $table->string('name', 120);
            $table->string('city', 120);
            $table->unsignedTinyInteger('stars')->default(4);
            $table->text('description')->nullable();
            $table->string('image_url', 500)->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hotels');
    }
};
