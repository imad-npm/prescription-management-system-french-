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
        Schema::create('ordonnance_template_medicament', function (Blueprint $table) {
            $table->foreignId('ordonnance_template_id')->constrained()->onDelete('cascade');
            $table->foreignId('medicament_id')->constrained()->onDelete('cascade');
            $table->string('posologie')->nullable();
            $table->string('duree')->nullable();
            $table->text('instructions')->nullable();
            $table->string('quantite')->default('1');

            $table->primary(['ordonnance_template_id', 'medicament_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ordonnance_template_medicament');
    }
};
