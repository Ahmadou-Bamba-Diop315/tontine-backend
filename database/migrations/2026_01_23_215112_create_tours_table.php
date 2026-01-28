<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up()
{
    Schema::create('tours', function (Blueprint $table) {
        $table->id();

        $table->foreignId('id_tontine')
              ->constrained('tontines')
              ->onDelete('cascade');

        $table->integer('numero_tour');

        $table->foreignId('id_beneficiaire')
              ->constrained('utilisateurs')
              ->onDelete('cascade');

        $table->decimal('montant', 10, 2);

        $table->enum('statut', ['prevu', 'effectue']);

        $table->date('date_debut');

        $table->date('date_fin');

        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tours');
    }
};
