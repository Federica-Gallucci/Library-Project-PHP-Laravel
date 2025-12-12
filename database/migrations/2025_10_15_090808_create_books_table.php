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
        Schema::create('books', function (Blueprint $table) {
            $table->id();
            $table->string("titolo", 50);
            $table->string("autore", 50);
            $table->string("editore", 50);
            $table->decimal("prezzo");
            $table->decimal("sconto");
            $table->decimal("prezzo_scontato");
            $table->text("descrizione");
      
            
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};
