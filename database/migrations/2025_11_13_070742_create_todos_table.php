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
        Schema::create('todos', function (Blueprint $table) {
            $table->id();
            $table->string('nimi');
            $table->text('desc')->nullable();
            $table->enum('status',[
                'idea',
                'toteutetaan',
                'aloitettu',
                'tehty50',
                'tehty70',
                'valmis',
                'hylataan',
                'seuraava'
            ])->default('idea');
            $table->date('date')->nullable();
            $table->text('urgency')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('todos');
    }
};
