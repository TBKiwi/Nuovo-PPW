<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('taggables', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tag_id')->constrained()->onDelete('cascade');
            $table->string('taggable_type');       // modello a cui è collegato
            $table->unsignedBigInteger('taggable_id'); // id del record del modello
            $table->timestamps();

            $table->unique(['tag_id', 'taggable_type', 'taggable_id']); // evita duplicati
            $table->index(['taggable_type', 'taggable_id']); // ottimizza le query polimorfiche
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('taggables');
    }
};

