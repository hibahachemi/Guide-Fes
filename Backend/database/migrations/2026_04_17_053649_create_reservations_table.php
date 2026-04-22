<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up(): void
{
    Schema::create('reservations', function (Blueprint $table) {
        $table->id();

        $table->date('date_reservation');
        $table->time('heure_reservation');
        $table->string('ville');

        $table->unsignedBigInteger('touriste_id');
        $table->unsignedBigInteger('guide_id');

        $table->timestamps();

        // 🔥 FOREIGN KEYS (IMPORTANT)
        $table->foreign('touriste_id')->references('id')->on('users')->onDelete('cascade');
        $table->foreign('guide_id')->references('id')->on('users')->onDelete('cascade');
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};
