<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('tontine_utilisateur');
    }

    public function down(): void
    {
        Schema::create('tontine_utilisateur', function (Blueprint $table) {
            $table->id();

            $table->foreignId('id_tontine')
                  ->constrained('tontines')
                  ->onDelete('cascade');

            $table->foreignId('id_utilisateur')
                  ->constrained('utilisateurs')
                  ->onDelete('cascade');

            $table->timestamps();
        });
    }
};
