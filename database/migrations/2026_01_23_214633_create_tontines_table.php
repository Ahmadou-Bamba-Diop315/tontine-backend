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
    Schema::create('tontines', function (Blueprint $table) {
        $table->id();

        $table->string('nom_tontine');

        $table->decimal('montant', 10, 2);
        $table->date('date_paiement');
        $table->enum('frequence', ['journalier', 'hebdomadaire', 'mensuel']);

        $table->integer('duree');

        $table->foreignId('id_tresorier')
              ->constrained('utilisateurs')
              ->onDelete('cascade');

        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tontines');
    }
};
