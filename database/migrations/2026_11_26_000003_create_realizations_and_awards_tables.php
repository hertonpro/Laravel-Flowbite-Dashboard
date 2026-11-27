<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('realizations', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('client')->nullable();
            $table->string('summary', 500);              // Résumé (carte + en-tête)
            $table->text('content');                     // Description détaillée (un paragraphe par ligne)
            $table->string('image')->nullable();         // Chemin relatif à public/
            $table->string('categories')->nullable();    // « Réseaux, Sécurité »
            $table->text('services')->nullable();        // Un service par ligne
            $table->string('technologies')->nullable();  // « Cisco, Ubiquiti »
            $table->string('duration')->nullable();      // « 6 mois »
            $table->string('team_size')->nullable();     // « 4 techniciens »
            $table->date('completed_at')->nullable();
            $table->unsignedInteger('position')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('awards', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('description')->nullable();
            $table->unsignedSmallInteger('year')->nullable();
            $table->string('image');
            $table->string('link')->nullable();
            $table->unsignedInteger('position')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('awards');
        Schema::dropIfExists('realizations');
    }
};
