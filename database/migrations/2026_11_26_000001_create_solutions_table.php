<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('solutions', function (Blueprint $table) {
            $table->id();
            $table->string('name');                 // Nom court (onglet) : « Tigmma »
            $table->string('slug')->unique();
            $table->string('title');                // Titre : « Simplifie vos opérations… »
            $table->text('description');            // Un paragraphe par ligne
            $table->string('image')->nullable();    // Chemin relatif à public/ : images/solutions/…
            $table->string('link')->nullable();     // URL complète ou chemin interne (/solutions/…)
            $table->unsignedInteger('position')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('solutions');
    }
};
