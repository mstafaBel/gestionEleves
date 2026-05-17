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
        Schema::create('activite_eleve', function (Blueprint $table) {
            $table->foreignId('eleve_id')->constrained();
            $table->foreignId('activite_id')->constrained();
            $table->primary(['eleve_id', 'activite_id']);
            $table->timestamps();
        });
    }

    // php artisan make:migration create_talbe_pivot_activte_eleve
    // php artisan make:migration create_activite_eleve_table

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('activite_eleve');
    }
};
