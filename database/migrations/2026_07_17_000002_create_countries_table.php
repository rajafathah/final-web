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
        Schema::create('countries', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('iso_code', 3)->unique()->index();
            $table->string('iso2_code', 2)->unique()->nullable()->index();
            $table->string('currency_code', 3);
            $table->unsignedBigInteger('population')->nullable();
            $table->decimal('gdp', 20, 2)->nullable(); // PDB nominal dalam USD (skala triliunan)
            $table->decimal('inflation', 5, 2)->nullable(); // Laju inflasi (persen)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('countries');
    }
};
